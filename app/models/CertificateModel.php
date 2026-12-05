<?php
class CertificateModel extends Core_Model
{
    var $table = 'certificates';
    var $primaryKey = 'certificate_id';

    function paginateCertificates($perPage = 15, $page = null, $pageParam = 'page', $filters = array())
    {
        $perPage = (int)$perPage;
        if ($perPage < 1) { $perPage = 15; }
        $pageParam = $pageParam ? (string)$pageParam : 'page';
        if ($page === null) {
            $page = function_exists('input') ? input($pageParam, 1) : (isset($_GET[$pageParam]) ? $_GET[$pageParam] : 1);
        }
        $page = (int)$page;
        if ($page < 1) { $page = 1; }
        if (!$this->ready()) { return new Core_Paginator(array(), 0, $perPage, $page, $pageParam); }

        $f = $this->_filters($filters);
        $db = $this->db;
        $res = $db->query("SELECT COUNT(*) AS aggregate
                           FROM certificates c
                           JOIN households h ON c.household_id = h.household_id
                           LEFT JOIN family_members m ON c.member_id = m.member_id" . $f['sql'], $f['params']);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;
        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT c.*, h.household_no,
                       m.full_name AS member_name,
                       (SELECT fm.full_name FROM family_members fm
                         JOIN families fa ON fm.family_id = fa.family_id
                        WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                        ORDER BY fm.member_id ASC LIMIT 1) AS husband_name
                FROM certificates c
                JOIN households h ON c.household_id = h.household_id
                LEFT JOIN family_members m ON c.member_id = m.member_id" . $f['sql'] . "
                ORDER BY c.issued_at DESC, c.certificate_id DESC
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $res = $db->query($sql, $f['params']);
        $rows = $db->fetchAll($res);
        if (!is_array($rows)) { $rows = array(); }
        return new Core_Paginator($rows, $total, $perPage, $page, $pageParam);
    }

    function _filters($filters)
    {
        $where = array();
        $params = array();
        if (!is_array($filters)) { $filters = array(); }
        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = "(c.control_no LIKE ? OR c.purpose LIKE ? OR m.full_name LIKE ? OR h.household_no LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $type = isset($filters['certificate_type']) ? trim((string)$filters['certificate_type']) : '';
        if ($type !== '') {
            $where[] = 'c.certificate_type = ?';
            $params[] = $type;
        }
        $sql = '';
        if (count($where) > 0) { $sql = ' WHERE ' . implode(' AND ', $where); }
        return array('sql' => $sql, 'params' => $params);
    }

    function get($id)
    {
        if (!$this->ready()) { return null; }
        $id = (int)$id;
        if ($id <= 0) { return null; }
        $sql = "SELECT c.*, h.household_no, h.house_status, h.dwelling_type,
                       m.full_name AS member_name, m.relationship AS member_relationship, m.date_of_birth AS member_dob,
                       (SELECT fm.full_name FROM family_members fm
                         JOIN families fa ON fm.family_id = fa.family_id
                        WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                        ORDER BY fm.member_id ASC LIMIT 1) AS husband_name
                FROM certificates c
                JOIN households h ON c.household_id = h.household_id
                LEFT JOIN family_members m ON c.member_id = m.member_id
                WHERE c.certificate_id = ?
                LIMIT 1";
        $res = $this->db->query($sql, array($id));
        $row = $this->db->fetch($res);
        return $row ? $row : null;
    }

    function createCertificate($data)
    {
        if (!$this->ready()) { return array('ok' => false, 'message' => 'Database connection unavailable.'); }
        $householdId = isset($data['household_id']) ? (int)$data['household_id'] : 0;
        $memberId = isset($data['member_id']) ? (int)$data['member_id'] : 0;
        $type = isset($data['certificate_type']) ? trim((string)$data['certificate_type']) : '';
        $purpose = isset($data['purpose']) ? trim((string)$data['purpose']) : '';
        $issuedBy = isset($data['issued_by']) ? trim((string)$data['issued_by']) : '';
        $remarks = isset($data['remarks']) ? trim((string)$data['remarks']) : '';

        $allowed = array('Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency');
        if (!in_array($type, $allowed, true)) { return array('ok' => false, 'message' => 'Invalid certificate type.'); }
        if ($householdId <= 0) { return array('ok' => false, 'message' => 'Household is required.'); }
        if ($purpose === '') { return array('ok' => false, 'message' => 'Purpose is required.'); }

        $db = $this->db;
        $res = $db->query("SELECT household_id FROM households WHERE household_id = ? LIMIT 1", array($householdId));
        $hh = $db->fetch($res);
        if (!$hh) { return array('ok' => false, 'message' => 'Household not found.'); }

        if ($memberId > 0) {
            $res = $db->query("SELECT m.member_id FROM family_members m JOIN families f ON m.family_id = f.family_id WHERE m.member_id = ? AND f.household_id = ? LIMIT 1", array($memberId, $householdId));
            $m = $db->fetch($res);
            if (!$m) { return array('ok' => false, 'message' => 'Selected resident does not belong to the household.'); }
        }

        $controlNo = $this->_generateControlNo($type);
        $ok = $db->execute(
            "INSERT INTO certificates (household_id, member_id, certificate_type, purpose, control_no, issued_by, issued_at, remarks)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            array(
                $householdId,
                $memberId > 0 ? $memberId : null,
                $type,
                $purpose,
                $controlNo,
                $issuedBy !== '' ? $issuedBy : null,
                date('Y-m-d H:i:s'),
                $remarks !== '' ? $remarks : null,
            )
        );
        if ($ok === false) { return array('ok' => false, 'message' => 'Could not save certificate.'); }
        return array('ok' => true, 'id' => $db->lastInsertId(), 'control_no' => $controlNo);
    }

    function _generateControlNo($type)
    {
        $prefix = 'CRT';
        if ($type === 'Barangay Clearance') { $prefix = 'BRC'; }
        elseif ($type === 'Certificate of Residency') { $prefix = 'COR'; }
        elseif ($type === 'Certificate of Indigency') { $prefix = 'COI'; }
        $date = date('Ymd');
        for ($i = 0; $i < 10; $i++) {
            $rand = mt_rand(1000, 9999);
            $candidate = $prefix . '-' . $date . '-' . $rand;
            $res = $this->db->query("SELECT certificate_id FROM certificates WHERE control_no = ? LIMIT 1", array($candidate));
            $row = $this->db->fetch($res);
            if (!$row) { return $candidate; }
        }
        return $prefix . '-' . $date . '-' . mt_rand(10000, 99999);
    }
}
