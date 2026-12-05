<?php
class RiskModel extends Core_Model
{
    function getHouseholdRiskSummaries($filters = array())
    {
        $alertModel = model('Alert');
        $alerts = $alertModel->getAlerts(array());
        $byHousehold = array();

        foreach ($alerts as $a) {
            $hid = isset($a['household_id']) ? (int)$a['household_id'] : 0;
            if ($hid <= 0) { continue; }
            if (!isset($byHousehold[$hid])) {
                $byHousehold[$hid] = array(
                    'household_id' => $hid,
                    'household_no' => isset($a['household_no']) ? $a['household_no'] : '',
                    'husband_name' => isset($a['husband_name']) ? $a['husband_name'] : '',
                    'alerts' => array(),
                    'alert_count' => 0,
                    'risk_score' => 0,
                    'risk_level' => 'None',
                    'reasons' => array(),
                    'trend' => 'new',
                    'previous_score' => null,
                );
            }
            $byHousehold[$hid]['alerts'][] = $a;
            $byHousehold[$hid]['alert_count']++;
        }

        // include households with no alerts? no, only at-risk households
        $this->_attachFollowupSignals($byHousehold);

        foreach ($byHousehold as $hid => $row) {
            $scoreData = $this->_scoreAlerts($row['alerts'], isset($row['overdue_followups']) ? (int)$row['overdue_followups'] : 0, isset($row['pending_followups']) ? (int)$row['pending_followups'] : 0);
            $byHousehold[$hid]['risk_score'] = $scoreData['score'];
            $byHousehold[$hid]['risk_level'] = $scoreData['level'];
            $byHousehold[$hid]['reasons'] = $scoreData['reasons'];
            $byHousehold[$hid]['reason_summary'] = implode('; ', $scoreData['reasons']);
        }

        $this->_attachTrends($byHousehold);

        // apply filters
        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        $level = isset($filters['risk_level']) ? trim((string)$filters['risk_level']) : '';
        $out = array();
        foreach ($byHousehold as $row) {
            if ($level !== '' && (!isset($row['risk_level']) || $row['risk_level'] !== $level)) { continue; }
            if ($q !== '') {
                $hay = (isset($row['household_no']) ? $row['household_no'] : '') . ' ' . (isset($row['husband_name']) ? $row['husband_name'] : '') . ' ' . (isset($row['reason_summary']) ? $row['reason_summary'] : '');
                if (stripos($hay, $q) === false) { continue; }
            }
            $out[] = $row;
        }

        usort($out, array($this, '_sortRiskRows'));
        return $out;
    }

    function _sortRiskRows($a, $b)
    {
        $sa = isset($a['risk_score']) ? (int)$a['risk_score'] : 0;
        $sb = isset($b['risk_score']) ? (int)$b['risk_score'] : 0;
        if ($sa === $sb) {
            $ha = isset($a['household_no']) ? $a['household_no'] : '';
            $hb = isset($b['household_no']) ? $b['household_no'] : '';
            return strcmp($ha, $hb);
        }
        return ($sa > $sb) ? -1 : 1;
    }

    function _scoreAlerts($alerts, $overdueFollowups, $pendingFollowups)
    {
        $score = 0;
        $counts = array();
        $reasons = array();
        foreach ($alerts as $a) {
            $type = isset($a['type']) ? $a['type'] : 'Other';
            if (!isset($counts[$type])) { $counts[$type] = 0; }
            $counts[$type]++;
        }

        if (isset($counts['Pregnancy'])) {
            $score += 30;
            $reasons[] = 'Pregnancy case needs monitoring (+30)';
        }
        if (isset($counts['Sanitation'])) {
            $score += 25;
            $reasons[] = 'Sanitation risk (+25)';
        }
        if (isset($counts['Water'])) {
            $score += 15;
            $reasons[] = 'No water source recorded (+15)';
        }
        if (isset($counts['Immunization'])) {
            $immPoints = $counts['Immunization'] * 10;
            if ($immPoints > 20) { $immPoints = 20; }
            $score += $immPoints;
            $reasons[] = 'Immunization gaps (' . $counts['Immunization'] . ') (+' . $immPoints . ')';
        }
        if (isset($counts['Hospitalization'])) {
            $hPoints = $counts['Hospitalization'] * 15;
            if ($hPoints > 30) { $hPoints = 30; }
            $score += $hPoints;
            $reasons[] = 'Hospitalization history (' . $counts['Hospitalization'] . ') (+' . $hPoints . ')';
        }
        if (isset($counts['Death'])) {
            $score += 10;
            $reasons[] = 'Death record present (+10)';
        }
        if ($overdueFollowups > 0) {
            $score += 10;
            $reasons[] = 'Overdue follow-up(s) (+' . 10 . ')';
        } elseif ($pendingFollowups > 0) {
            $score += 5;
            $reasons[] = 'Pending follow-up(s) (+' . 5 . ')';
        }

        if ($score > 100) { $score = 100; }
        $level = 'None';
        if ($score >= 60) { $level = 'High'; }
        elseif ($score >= 30) { $level = 'Medium'; }
        elseif ($score > 0) { $level = 'Low'; }

        return array('score' => $score, 'level' => $level, 'reasons' => $reasons);
    }

    function _attachFollowupSignals(&$byHousehold)
    {
        foreach ($byHousehold as $hid => $row) {
            $byHousehold[$hid]['overdue_followups'] = 0;
            $byHousehold[$hid]['pending_followups'] = 0;
        }
        if (!$this->ready() || count($byHousehold) === 0) { return; }
        $ids = array_keys($byHousehold);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT household_id,
                       SUM(CASE WHEN status = 'Pending' AND next_visit_date IS NOT NULL AND next_visit_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_count,
                       SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count
                FROM household_followups
                WHERE household_id IN (" . $placeholders . ")
                GROUP BY household_id";
        $res = $this->db->query($sql, $ids);
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return; }
        foreach ($rows as $r) {
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : 0;
            if (isset($byHousehold[$hid])) {
                $byHousehold[$hid]['overdue_followups'] = isset($r['overdue_count']) ? (int)$r['overdue_count'] : 0;
                $byHousehold[$hid]['pending_followups'] = isset($r['pending_count']) ? (int)$r['pending_count'] : 0;
            }
        }
    }

    function _attachTrends(&$byHousehold)
    {
        foreach ($byHousehold as $hid => $row) {
            $byHousehold[$hid]['trend'] = 'new';
            $byHousehold[$hid]['previous_score'] = null;
        }
        if (!$this->ready() || count($byHousehold) === 0) { return; }
        $ids = array_keys($byHousehold);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT household_id, risk_score, snapshot_date
                FROM risk_snapshots
                WHERE household_id IN (" . $placeholders . ")
                ORDER BY household_id ASC, snapshot_date DESC, snapshot_id DESC";
        $res = $this->db->query($sql, $ids);
        $rows = $this->db->fetchAll($res);
        if (!is_array($rows)) { return; }

        $latest = array();
        foreach ($rows as $r) {
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : 0;
            if (!isset($latest[$hid])) { $latest[$hid] = array(); }
            if (count($latest[$hid]) < 2) { $latest[$hid][] = $r; }
        }
        foreach ($latest as $hid => $snaps) {
            if (!isset($byHousehold[$hid])) { continue; }
            if (count($snaps) >= 1) {
                $prev = isset($snaps[0]['risk_score']) ? (int)$snaps[0]['risk_score'] : 0;
                $byHousehold[$hid]['previous_score'] = $prev;
                $cur = isset($byHousehold[$hid]['risk_score']) ? (int)$byHousehold[$hid]['risk_score'] : 0;
                if ($cur > $prev) { $byHousehold[$hid]['trend'] = 'rising'; }
                elseif ($cur < $prev) { $byHousehold[$hid]['trend'] = 'falling'; }
                else { $byHousehold[$hid]['trend'] = 'stable'; }
            }
        }
    }

    function snapshotCurrentRisks()
    {
        if (!$this->ready()) { return array('ok' => false, 'message' => 'Database unavailable.'); }
        $rows = $this->getHouseholdRiskSummaries();
        $today = date('Y-m-d');
        $now = date('Y-m-d H:i:s');
        $saved = 0;
        foreach ($rows as $r) {
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : 0;
            if ($hid <= 0) { continue; }
            // one snapshot per household per day (update if exists)
            $res = $this->db->query("SELECT snapshot_id FROM risk_snapshots WHERE household_id = ? AND snapshot_date = ? LIMIT 1", array($hid, $today));
            $existing = $this->db->fetch($res);
            if ($existing && isset($existing['snapshot_id'])) {
                $ok = $this->db->execute("UPDATE risk_snapshots SET risk_score=?, risk_level=?, alert_count=?, reason_summary=?, created_at=? WHERE snapshot_id=?",
                    array((int)$r['risk_score'], $r['risk_level'], (int)$r['alert_count'], $r['reason_summary'], $now, (int)$existing['snapshot_id']));
            } else {
                $ok = $this->db->execute("INSERT INTO risk_snapshots (household_id, risk_score, risk_level, alert_count, reason_summary, snapshot_date, created_at) VALUES (?,?,?,?,?,?,?)",
                    array($hid, (int)$r['risk_score'], $r['risk_level'], (int)$r['alert_count'], $r['reason_summary'], $today, $now));
            }
            if ($ok !== false) { $saved++; }
        }
        return array('ok' => true, 'saved' => $saved, 'total' => count($rows));
    }

    function getSummary()
    {
        $rows = $this->getHouseholdRiskSummaries();
        $summary = array('households' => count($rows), 'high' => 0, 'medium' => 0, 'low' => 0, 'rising' => 0);
        foreach ($rows as $r) {
            $lvl = isset($r['risk_level']) ? $r['risk_level'] : 'Low';
            if ($lvl === 'High') { $summary['high']++; }
            elseif ($lvl === 'Medium') { $summary['medium']++; }
            elseif ($lvl === 'Low') { $summary['low']++; }
            if (isset($r['trend']) && $r['trend'] === 'rising') { $summary['rising']++; }
        }
        return $summary;
    }
}
