<?php
class CaseModel extends Core_Model
{
    var $table = 'care_cases';
    var $primaryKey = 'case_id';

    function paginateCases($perPage = 15, $page = null, $pageParam = 'page', $filters = array())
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
                           FROM care_cases c
                           JOIN households h ON c.household_id = h.household_id
                           LEFT JOIN family_members m ON c.member_id = m.member_id" . $f['sql'], $f['params']);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;
        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT c.*, h.household_no,
                       (SELECT fm.full_name FROM family_members fm
                         JOIN families fa ON fm.family_id = fa.family_id
                        WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                        ORDER BY fm.member_id ASC LIMIT 1) AS husband_name,
                       m.full_name AS member_name
                FROM care_cases c
                JOIN households h ON c.household_id = h.household_id
                LEFT JOIN family_members m ON c.member_id = m.member_id" . $f['sql'] . "
                ORDER BY
                    CASE WHEN c.status = 'Open' THEN 0 WHEN c.status = 'In Progress' THEN 1 ELSE 2 END ASC,
                    CASE c.severity WHEN 'High' THEN 0 WHEN 'Medium' THEN 1 ELSE 2 END ASC,
                    c.due_date ASC, c.case_id DESC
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
            $where[] = "(h.household_no LIKE ? OR m.full_name LIKE ? OR c.title LIKE ? OR c.case_type LIKE ?)";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        $status = isset($filters['status']) ? trim((string)$filters['status']) : '';
        if ($status !== '') { $where[] = 'c.status = ?'; $params[] = $status; }
        $severity = isset($filters['severity']) ? trim((string)$filters['severity']) : '';
        if ($severity !== '') { $where[] = 'c.severity = ?'; $params[] = $severity; }
        $sql = '';
        if (count($where) > 0) { $sql = ' WHERE ' . implode(' AND ', $where); }
        return array('sql' => $sql, 'params' => $params);
    }

    function get($id)
    {
        if (!$this->ready()) { return null; }
        $id = (int)$id;
        $sql = "SELECT c.*, h.household_no,
                       (SELECT fm.full_name FROM family_members fm JOIN families fa ON fm.family_id = fa.family_id WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband' ORDER BY fm.member_id ASC LIMIT 1) AS husband_name,
                       m.full_name AS member_name
                FROM care_cases c
                JOIN households h ON c.household_id = h.household_id
                LEFT JOIN family_members m ON c.member_id = m.member_id
                WHERE c.case_id = ? LIMIT 1";
        $res = $this->db->query($sql, array($id));
        $row = $this->db->fetch($res);
        return $row ? $row : null;
    }

    function generateFromAlerts($householdId = null)
    {
        if (!$this->ready()) { return array('ok' => false, 'created' => 0); }
        $alertModel = model('Alert');
        $alerts = $alertModel->getAlerts(array());
        $created = 0;
        $now = date('Y-m-d H:i:s');
        foreach ($alerts as $a) {
            $hid = isset($a['household_id']) ? (int)$a['household_id'] : 0;
            if ($hid <= 0) { continue; }
            if ($householdId !== null && (int)$householdId > 0 && $hid !== (int)$householdId) { continue; }

            $type = isset($a['type']) ? $a['type'] : 'General';
            $memberName = isset($a['member_name']) ? trim((string)$a['member_name']) : '';
            $severity = isset($a['severity']) ? ucfirst((string)$a['severity']) : 'Medium';
            if ($severity !== 'High' && $severity !== 'Medium' && $severity !== 'Low') { $severity = 'Medium'; }
            $title = $type . ' risk - Household ' . (isset($a['household_no']) ? $a['household_no'] : $hid);
            if ($memberName !== '') { $title .= ' (' . $memberName . ')'; }
            $source = $type;
            $recommended = $this->_recommendedAction($type);
            $due = $this->_dueDateForSeverity($severity);

            // idempotent: skip if open/in-progress case exists for same household+type+member name
            $sql = "SELECT case_id FROM care_cases WHERE household_id = ? AND case_type = ? AND status IN ('Open','In Progress') AND ((? = '' AND (member_id IS NULL)) OR (member_id IN (SELECT member_id FROM family_members WHERE full_name = ? LIMIT 1))) LIMIT 1";
            // simpler idempotency key using title+status
            $sql = "SELECT case_id FROM care_cases WHERE household_id = ? AND case_type = ? AND title = ? AND status IN ('Open','In Progress') LIMIT 1";
            $res = $this->db->query($sql, array($hid, $type, $title));
            $exists = $this->db->fetch($res);
            if ($exists) { continue; }

            $ok = $this->db->execute("INSERT INTO care_cases (household_id, member_id, case_type, severity, status, source_alert, title, recommended_action, due_date, outcome, notes, created_at, updated_at, closed_at)
                VALUES (?, NULL, ?, ?, 'Open', ?, ?, ?, ?, NULL, NULL, ?, ?, NULL)",
                array($hid, $type, $severity, $source, $title, $recommended, $due, $now, $now));
            if ($ok !== false) { $created++; }
        }
        return array('ok' => true, 'created' => $created);
    }

    function _recommendedAction($type)
    {
        switch ($type) {
            case 'Pregnancy':
                return 'Schedule prenatal follow-up, confirm LMP/EDD, verify maternal checkup and referral plan.';
            case 'Sanitation':
                return 'Conduct sanitation home visit, verify toilet facility, and provide sanitation improvement guidance.';
            case 'Water':
                return 'Verify safe water source/access and schedule barangay health/sanitation follow-up.';
            case 'Immunization':
                return 'Review immunization record and schedule catch-up immunization/referral.';
            case 'Hospitalization':
                return 'Conduct post-hospitalization follow-up, confirm recovery status and needed assistance.';
            case 'Death':
                return 'Conduct welfare check-in and document assistance/support needed by household.';
            default:
                return 'Review household condition and schedule follow-up.';
        }
    }

    function _dueDateForSeverity($severity)
    {
        $days = 14;
        if ($severity === 'High') { $days = 3; }
        elseif ($severity === 'Medium') { $days = 7; }
        return date('Y-m-d', strtotime('+' . $days . ' days'));
    }

    function updateCase($id, $data)
    {
        if (!$this->ready()) { return false; }
        $id = (int)$id;
        if ($id <= 0) { return false; }
        $status = isset($data['status']) ? trim((string)$data['status']) : 'Open';
        if (!in_array($status, array('Open', 'In Progress', 'Closed'), true)) { $status = 'Open'; }
        $outcome = isset($data['outcome']) ? trim((string)$data['outcome']) : '';
        $notes = isset($data['notes']) ? trim((string)$data['notes']) : '';
        $dueDate = isset($data['due_date']) ? trim((string)$data['due_date']) : '';
        $closedAt = null;
        if ($status === 'Closed') { $closedAt = date('Y-m-d H:i:s'); }
        return $this->db->execute("UPDATE care_cases SET status=?, outcome=?, notes=?, due_date=?, updated_at=?, closed_at=? WHERE case_id=?",
            array($status, $outcome !== '' ? $outcome : null, $notes !== '' ? $notes : null, $dueDate !== '' ? $dueDate : null, date('Y-m-d H:i:s'), $closedAt, $id));
    }

    function getSummary()
    {
        $out = array('open' => 0, 'in_progress' => 0, 'closed' => 0, 'overdue' => 0);
        if (!$this->ready()) { return $out; }
        $res = $this->db->query("SELECT
            SUM(CASE WHEN status='Open' THEN 1 ELSE 0 END) AS open_count,
            SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) AS in_progress_count,
            SUM(CASE WHEN status='Closed' THEN 1 ELSE 0 END) AS closed_count,
            SUM(CASE WHEN status IN ('Open','In Progress') AND due_date IS NOT NULL AND due_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_count
            FROM care_cases", array());
        $row = $this->db->fetch($res);
        if ($row) {
            $out['open'] = isset($row['open_count']) ? (int)$row['open_count'] : 0;
            $out['in_progress'] = isset($row['in_progress_count']) ? (int)$row['in_progress_count'] : 0;
            $out['closed'] = isset($row['closed_count']) ? (int)$row['closed_count'] : 0;
            $out['overdue'] = isset($row['overdue_count']) ? (int)$row['overdue_count'] : 0;
        }
        return $out;
    }
}
