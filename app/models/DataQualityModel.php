<?php
class DataQualityModel extends Core_Model
{
    var $table = 'data_quality_issues';
    var $primaryKey = 'issue_id';

    function paginateIssues($perPage = 20, $page = null, $pageParam = 'page', $filters = array())
    {
        $perPage = (int)$perPage;
        if ($perPage < 1) { $perPage = 20; }
        $pageParam = $pageParam ? (string)$pageParam : 'page';
        if ($page === null) {
            $page = function_exists('input') ? input($pageParam, 1) : (isset($_GET[$pageParam]) ? $_GET[$pageParam] : 1);
        }
        $page = (int)$page; if ($page < 1) { $page = 1; }
        if (!$this->ready()) { return new Core_Paginator(array(), 0, $perPage, $page, $pageParam); }

        $where = array(); $params = array();
        if (!is_array($filters)) { $filters = array(); }
        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        if ($q !== '') { $like = '%' . $q . '%'; $where[] = '(title LIKE ? OR details LIKE ? OR issue_key LIKE ?)'; $params[] = $like; $params[] = $like; $params[] = $like; }
        $status = isset($filters['status']) ? trim((string)$filters['status']) : '';
        if ($status !== '') { $where[] = 'status = ?'; $params[] = $status; }
        $severity = isset($filters['severity']) ? trim((string)$filters['severity']) : '';
        if ($severity !== '') { $where[] = 'severity = ?'; $params[] = $severity; }
        $whereSql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $db = $this->db;
        $res = $db->query("SELECT COUNT(*) AS aggregate FROM data_quality_issues" . $whereSql, $params);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;
        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT qi.*, h.household_no
                FROM data_quality_issues qi
                LEFT JOIN households h ON qi.household_id = h.household_id" . $whereSql . "
                ORDER BY CASE WHEN qi.status='Open' THEN 0 ELSE 1 END ASC,
                         CASE qi.severity WHEN 'High' THEN 0 WHEN 'Medium' THEN 1 ELSE 2 END ASC,
                         qi.detected_at DESC, qi.issue_id DESC
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $res = $db->query($sql, $params);
        $rows = $db->fetchAll($res);
        if (!is_array($rows)) { $rows = array(); }
        return new Core_Paginator($rows, $total, $perPage, $page, $pageParam);
    }

    function scan()
    {
        if (!$this->ready()) { return array('ok' => false, 'found' => 0); }
        $found = 0;
        $found += $this->_scanDuplicateHouseholdNos();
        $found += $this->_scanMemberIssues();
        $found += $this->_scanMaternalIssues();
        $found += $this->_scanHealthEventIssues();
        $found += $this->_scanDuplicateMembers();
        return array('ok' => true, 'found' => $found);
    }

    function _upsert($issueKey, $entityType, $entityId, $householdId, $severity, $title, $details)
    {
        $db = $this->db;
        $res = $db->query("SELECT issue_id, status FROM data_quality_issues WHERE issue_key = ? LIMIT 1", array($issueKey));
        $existing = $db->fetch($res);
        $now = date('Y-m-d H:i:s');
        if ($existing && isset($existing['issue_id'])) {
            // keep resolved issues resolved, but update details
            $status = isset($existing['status']) ? $existing['status'] : 'Open';
            $db->execute("UPDATE data_quality_issues SET entity_type=?, entity_id=?, household_id=?, severity=?, title=?, details=?, detected_at=? WHERE issue_id=?",
                array($entityType, $entityId, $householdId, $severity, $title, $details, $now, (int)$existing['issue_id']));
            return $status === 'Open' ? 1 : 0;
        }
        $ok = $db->execute("INSERT INTO data_quality_issues (entity_type, entity_id, household_id, severity, status, issue_key, title, details, detected_at, resolved_at) VALUES (?,?,?,?, 'Open', ?, ?, ?, ?, NULL)",
            array($entityType, $entityId, $householdId, $severity, $issueKey, $title, $details, $now));
        return $ok !== false ? 1 : 0;
    }

    function _scanDuplicateHouseholdNos()
    {
        $count = 0;
        $sql = "SELECT household_no, COUNT(*) AS c, MIN(household_id) AS first_id
                FROM households
                WHERE household_no IS NOT NULL AND household_no <> ''
                GROUP BY household_no
                HAVING COUNT(*) > 1";
        $res = $this->db->query($sql, array());
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return 0; }
        foreach ($rows as $r) {
            $no = isset($r['household_no']) ? $r['household_no'] : '';
            $c = isset($r['c']) ? (int)$r['c'] : 0;
            $hid = isset($r['first_id']) ? (int)$r['first_id'] : null;
            $count += $this->_upsert('household:duplicate_no:' . strtolower(trim($no)), 'household', $hid, $hid, 'High', 'Duplicate household number', 'Household number "' . $no . '" is used by ' . $c . ' households.');
        }
        return $count;
    }

    function _scanMemberIssues()
    {
        $count = 0;
        $res = $this->db->query("SELECT m.member_id, m.full_name, m.date_of_birth, m.relationship, f.household_id, h.household_no
                                 FROM family_members m
                                 JOIN families f ON m.family_id = f.family_id
                                 JOIN households h ON f.household_id = h.household_id", array());
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return 0; }
        $today = date('Y-m-d');
        foreach ($rows as $r) {
            $mid = isset($r['member_id']) ? (int)$r['member_id'] : 0;
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : null;
            $name = isset($r['full_name']) ? trim((string)$r['full_name']) : '';
            $dob = isset($r['date_of_birth']) ? trim((string)$r['date_of_birth']) : '';
            $rel = isset($r['relationship']) ? trim((string)$r['relationship']) : '';
            $hh = isset($r['household_no']) ? $r['household_no'] : '';
            if ($name === '') {
                $count += $this->_upsert('member:missing_name:' . $mid, 'member', $mid, $hid, 'High', 'Member missing name', 'Household ' . $hh . ' has a member record with no name (member_id=' . $mid . ').');
            }
            if ($dob === '') {
                $count += $this->_upsert('member:missing_dob:' . $mid, 'member', $mid, $hid, 'Medium', 'Member missing date of birth', 'Member "' . $name . '" (Household ' . $hh . ') has no date of birth.');
            } elseif ($dob > $today) {
                $count += $this->_upsert('member:future_dob:' . $mid, 'member', $mid, $hid, 'High', 'Member has future date of birth', 'Member "' . $name . '" (Household ' . $hh . ') has DOB ' . $dob . '.');
            }
            if ($rel === '') {
                $count += $this->_upsert('member:missing_relationship:' . $mid, 'member', $mid, $hid, 'Low', 'Member missing relationship', 'Member "' . $name . '" (Household ' . $hh . ') has no relationship.');
            }
        }
        return $count;
    }

    function _scanMaternalIssues()
    {
        $count = 0;
        $sql = "SELECT mh.maternal_health_id, mh.member_id, mh.lmp, mh.edd, m.full_name, f.household_id, h.household_no
                FROM maternal_health mh
                JOIN family_members m ON mh.member_id = m.member_id
                JOIN families f ON m.family_id = f.family_id
                JOIN households h ON f.household_id = h.household_id
                WHERE mh.is_pregnant = 1";
        $res = $this->db->query($sql, array());
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return 0; }
        $today = date('Y-m-d');
        foreach ($rows as $r) {
            $mhId = isset($r['maternal_health_id']) ? (int)$r['maternal_health_id'] : 0;
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : null;
            $name = isset($r['full_name']) ? $r['full_name'] : '';
            $hh = isset($r['household_no']) ? $r['household_no'] : '';
            $lmp = isset($r['lmp']) ? trim((string)$r['lmp']) : '';
            $edd = isset($r['edd']) ? trim((string)$r['edd']) : '';
            if ($lmp === '' || $edd === '') {
                $count += $this->_upsert('maternal:missing_dates:' . $mhId, 'maternal_health', $mhId, $hid, 'Medium', 'Pregnancy record missing LMP/EDD', 'Pregnant member "' . $name . '" (Household ' . $hh . ') is missing ' . ($lmp === '' ? 'LMP' : '') . (($lmp === '' && $edd === '') ? ' and ' : '') . ($edd === '' ? 'EDD' : '') . '.');
            }
            if ($lmp !== '' && $lmp > $today) {
                $count += $this->_upsert('maternal:future_lmp:' . $mhId, 'maternal_health', $mhId, $hid, 'High', 'Pregnancy LMP is in the future', 'Member "' . $name . '" (Household ' . $hh . ') has LMP ' . $lmp . '.');
            }
            if ($edd !== '' && $lmp !== '' && $edd < $lmp) {
                $count += $this->_upsert('maternal:edd_before_lmp:' . $mhId, 'maternal_health', $mhId, $hid, 'High', 'EDD is before LMP', 'Member "' . $name . '" (Household ' . $hh . ') has EDD before LMP (' . $lmp . ' / ' . $edd . ').');
            }
        }
        return $count;
    }

    function _scanHealthEventIssues()
    {
        $count = 0;
        $today = date('Y-m-d');
        $res = $this->db->query("SELECT hospitalization_id, household_id, hospitalization_date, reason FROM hospitalizations", array());
        $rows = $this->db->fetchAll($res);
        if (is_array($rows)) {
            foreach ($rows as $r) {
                $id = isset($r['hospitalization_id']) ? (int)$r['hospitalization_id'] : 0;
                $hid = isset($r['household_id']) ? (int)$r['household_id'] : null;
                $date = isset($r['hospitalization_date']) ? trim((string)$r['hospitalization_date']) : '';
                $reason = isset($r['reason']) ? trim((string)$r['reason']) : '';
                if ($reason === '') {
                    $count += $this->_upsert('hospitalization:missing_reason:' . $id, 'hospitalization', $id, $hid, 'Medium', 'Hospitalization missing reason', 'Hospitalization record #' . $id . ' has no reason.');
                }
                if ($date !== '' && $date > $today) {
                    $count += $this->_upsert('hospitalization:future_date:' . $id, 'hospitalization', $id, $hid, 'High', 'Hospitalization date is in the future', 'Hospitalization record #' . $id . ' has future date ' . $date . '.');
                }
            }
        }

        $res = $this->db->query("SELECT death_id, household_id, member_name, death_date FROM family_deaths", array());
        $rows = $this->db->fetchAll($res);
        if (is_array($rows)) {
            foreach ($rows as $r) {
                $id = isset($r['death_id']) ? (int)$r['death_id'] : 0;
                $hid = isset($r['household_id']) ? (int)$r['household_id'] : null;
                $name = isset($r['member_name']) ? trim((string)$r['member_name']) : '';
                $date = isset($r['death_date']) ? trim((string)$r['death_date']) : '';
                if ($name === '') {
                    $count += $this->_upsert('death:missing_name:' . $id, 'death', $id, $hid, 'Medium', 'Death record missing name', 'Death record #' . $id . ' has no member name.');
                }
                if ($date !== '' && $date > $today) {
                    $count += $this->_upsert('death:future_date:' . $id, 'death', $id, $hid, 'High', 'Death date is in the future', 'Death record #' . $id . ' has future date ' . $date . '.');
                }
            }
        }
        return $count;
    }

    function _scanDuplicateMembers()
    {
        $count = 0;
        $sql = "SELECT f.household_id, h.household_no, LOWER(TRIM(m.full_name)) AS name_key, m.date_of_birth, COUNT(*) AS c, MIN(m.member_id) AS first_id
                FROM family_members m
                JOIN families f ON m.family_id = f.family_id
                JOIN households h ON f.household_id = h.household_id
                WHERE m.full_name IS NOT NULL AND TRIM(m.full_name) <> ''
                GROUP BY f.household_id, h.household_no, LOWER(TRIM(m.full_name)), m.date_of_birth
                HAVING COUNT(*) > 1";
        $res = $this->db->query($sql, array());
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return 0; }
        foreach ($rows as $r) {
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : null;
            $hh = isset($r['household_no']) ? $r['household_no'] : '';
            $name = isset($r['name_key']) ? $r['name_key'] : '';
            $dob = isset($r['date_of_birth']) ? $r['date_of_birth'] : '';
            $c = isset($r['c']) ? (int)$r['c'] : 0;
            $count += $this->_upsert('member:duplicate:' . $hid . ':' . md5($name . '|' . $dob), 'household', $hid, $hid, 'Medium', 'Possible duplicate member record', 'Household ' . $hh . ' has ' . $c . ' members with the same name/DOB (' . $name . ' / ' . ($dob !== '' ? $dob : 'no DOB') . ').');
        }
        return $count;
    }

    function resolve($id)
    {
        if (!$this->ready()) { return false; }
        $id = (int)$id;
        return $this->db->execute("UPDATE data_quality_issues SET status='Resolved', resolved_at=? WHERE issue_id=?", array(date('Y-m-d H:i:s'), $id));
    }

    function reopen($id)
    {
        if (!$this->ready()) { return false; }
        $id = (int)$id;
        return $this->db->execute("UPDATE data_quality_issues SET status='Open', resolved_at=NULL WHERE issue_id=?", array($id));
    }

    function getSummary()
    {
        $out = array('open' => 0, 'high' => 0, 'resolved' => 0);
        if (!$this->ready()) { return $out; }
        $res = $this->db->query("SELECT
            SUM(CASE WHEN status='Open' THEN 1 ELSE 0 END) AS open_count,
            SUM(CASE WHEN status='Open' AND severity='High' THEN 1 ELSE 0 END) AS high_count,
            SUM(CASE WHEN status='Resolved' THEN 1 ELSE 0 END) AS resolved_count
            FROM data_quality_issues", array());
        $row = $this->db->fetch($res);
        if ($row) {
            $out['open'] = isset($row['open_count']) ? (int)$row['open_count'] : 0;
            $out['high'] = isset($row['high_count']) ? (int)$row['high_count'] : 0;
            $out['resolved'] = isset($row['resolved_count']) ? (int)$row['resolved_count'] : 0;
        }
        return $out;
    }
}
