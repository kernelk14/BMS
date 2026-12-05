<?php
class FollowupModel extends Core_Model
{
    var $table = 'household_followups';
    var $primaryKey = 'followup_id';

    function paginateFollowups($perPage = 15, $page = null, $pageParam = 'page', $filters = array())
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
        $whereSql = $f['sql'];
        $params = $f['params'];
        $db = $this->db;

        $countSql = "SELECT COUNT(*) AS aggregate
                     FROM household_followups fu
                     JOIN households h ON fu.household_id = h.household_id
                     LEFT JOIN family_members m ON fu.member_id = m.member_id" . $whereSql;
        $res = $db->query($countSql, $params);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;

        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT fu.*, h.household_no,
                       (SELECT fm.full_name FROM family_members fm
                         JOIN families fa ON fm.family_id = fa.family_id
                        WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                        ORDER BY fm.member_id ASC LIMIT 1) AS husband_name,
                       m.full_name AS member_name
                FROM household_followups fu
                JOIN households h ON fu.household_id = h.household_id
                LEFT JOIN family_members m ON fu.member_id = m.member_id" . $whereSql . "
                ORDER BY
                    CASE WHEN fu.status = 'Pending' AND fu.next_visit_date IS NOT NULL AND fu.next_visit_date < CURDATE() THEN 0
                         WHEN fu.status = 'Pending' THEN 1
                         ELSE 2 END ASC,
                    fu.next_visit_date ASC,
                    fu.visit_date DESC,
                    fu.followup_id DESC
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $res = $db->query($sql, $params);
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
            $where[] = "(h.household_no LIKE ? OR m.full_name LIKE ? OR fu.findings LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $status = isset($filters['status']) ? trim((string)$filters['status']) : '';
        if ($status === 'Overdue') {
            $where[] = "fu.status = 'Pending' AND fu.next_visit_date IS NOT NULL AND fu.next_visit_date < CURDATE()";
        } elseif ($status !== '') {
            $where[] = 'fu.status = ?';
            $params[] = $status;
        }

        $householdId = isset($filters['household_id']) ? (int)$filters['household_id'] : 0;
        if ($householdId > 0) {
            $where[] = 'fu.household_id = ?';
            $params[] = $householdId;
        }

        $sql = '';
        if (count($where) > 0) { $sql = ' WHERE ' . implode(' AND ', $where); }
        return array('sql' => $sql, 'params' => $params);
    }

    function createFollowup($data)
    {
        if (!$this->ready()) { return array('ok' => false, 'message' => 'Database connection unavailable.'); }
        $householdId = isset($data['household_id']) ? (int)$data['household_id'] : 0;
        $visitDate = isset($data['visit_date']) ? trim((string)$data['visit_date']) : '';
        $findings = isset($data['findings']) ? trim((string)$data['findings']) : '';
        $nextVisit = isset($data['next_visit_date']) ? trim((string)$data['next_visit_date']) : '';
        $status = isset($data['status']) ? trim((string)$data['status']) : 'Pending';
        $memberId = isset($data['member_id']) ? (int)$data['member_id'] : 0;
        $createdBy = isset($data['created_by']) ? trim((string)$data['created_by']) : '';

        if ($householdId <= 0) { return array('ok' => false, 'message' => 'Household is required.'); }
        if ($visitDate === '') { return array('ok' => false, 'message' => 'Visit date is required.'); }
        if ($status !== 'Pending' && $status !== 'Done') { $status = 'Pending'; }

        $db = $this->db;
        $res = $db->query("SELECT household_id FROM households WHERE household_id = ? LIMIT 1", array($householdId));
        $hh = $db->fetch($res);
        if (!$hh) { return array('ok' => false, 'message' => 'Household not found.'); }

        $ok = $db->execute(
            "INSERT INTO household_followups (household_id, member_id, visit_date, findings, next_visit_date, status, created_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            array(
                $householdId,
                $memberId > 0 ? $memberId : null,
                $visitDate,
                $findings !== '' ? $findings : null,
                $nextVisit !== '' ? $nextVisit : null,
                $status,
                $createdBy !== '' ? $createdBy : null,
                date('Y-m-d H:i:s'),
            )
        );
        if ($ok === false) { return array('ok' => false, 'message' => 'Could not save follow-up.'); }
        return array('ok' => true, 'id' => $db->lastInsertId());
    }

    function markDone($id)
    {
        if (!$this->ready()) { return false; }
        $id = (int)$id;
        if ($id <= 0) { return false; }
        return $this->db->execute("UPDATE household_followups SET status = 'Done' WHERE followup_id = ?", array($id));
    }

    function getSummary()
    {
        $out = array('pending' => 0, 'overdue' => 0, 'done' => 0);
        if (!$this->ready()) { return $out; }
        $db = $this->db;
        $res = $db->query("SELECT
            SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status = 'Pending' AND next_visit_date IS NOT NULL AND next_visit_date < CURDATE() THEN 1 ELSE 0 END) AS overdue,
            SUM(CASE WHEN status = 'Done' THEN 1 ELSE 0 END) AS done
            FROM household_followups", array());
        $row = $db->fetch($res);
        if ($row) {
            $out['pending'] = isset($row['pending']) ? (int)$row['pending'] : 0;
            $out['overdue'] = isset($row['overdue']) ? (int)$row['overdue'] : 0;
            $out['done'] = isset($row['done']) ? (int)$row['done'] : 0;
        }
        return $out;
    }

    function forHousehold($householdId, $limit = 10)
    {
        if (!$this->ready()) { return array(); }
        $householdId = (int)$householdId;
        $limit = (int)$limit;
        if ($limit < 1) { $limit = 10; }
        $sql = "SELECT fu.*, m.full_name AS member_name
                FROM household_followups fu
                LEFT JOIN family_members m ON fu.member_id = m.member_id
                WHERE fu.household_id = ?
                ORDER BY fu.visit_date DESC, fu.followup_id DESC
                LIMIT " . $limit;
        $res = $this->db->query($sql, array($householdId));
        $rows = $this->db->fetchAll($res);
        return is_array($rows) ? $rows : array();
    }
}
