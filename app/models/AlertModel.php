<?php
class AlertModel extends Core_Model
{
    function getAlerts($filters = array())
    {
        if (!$this->ready()) { return array(); }
        if (!is_array($filters)) { $filters = array(); }

        $type = isset($filters['type']) ? trim((string)$filters['type']) : '';
        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';

        $alerts = array();
        $alerts = array_merge($alerts, $this->_pregnancyAlerts());
        $alerts = array_merge($alerts, $this->_sanitationAlerts());
        $alerts = array_merge($alerts, $this->_waterAlerts());
        $alerts = array_merge($alerts, $this->_immunizationAlerts());
        $alerts = array_merge($alerts, $this->_hospitalizationAlerts());
        $alerts = array_merge($alerts, $this->_deathAlerts());

        $out = array();
        foreach ($alerts as $a) {
            if ($type !== '' && (!isset($a['type']) || $a['type'] !== $type)) { continue; }
            if ($q !== '') {
                $hay = '';
                $hay .= isset($a['household_no']) ? $a['household_no'] : '';
                $hay .= ' ' . (isset($a['husband_name']) ? $a['husband_name'] : '');
                $hay .= ' ' . (isset($a['member_name']) ? $a['member_name'] : '');
                $hay .= ' ' . (isset($a['message']) ? $a['message'] : '');
                if (stripos($hay, $q) === false) { continue; }
            }
            $out[] = $a;
        }
        return $out;
    }

    function getSummary()
    {
        $alerts = $this->getAlerts();
        $summary = array(
            'total' => count($alerts),
            'high' => 0,
            'medium' => 0,
            'low' => 0,
            'by_type' => array(),
        );
        foreach ($alerts as $a) {
            $sev = isset($a['severity']) ? $a['severity'] : 'low';
            if (isset($summary[$sev])) { $summary[$sev]++; }
            $type = isset($a['type']) ? $a['type'] : 'Other';
            if (!isset($summary['by_type'][$type])) { $summary['by_type'][$type] = 0; }
            $summary['by_type'][$type]++;
        }
        return $summary;
    }

    function _baseHouseholdSql($extraSelect, $joins, $where, $params)
    {
        $sql = "SELECT h.household_id, h.household_no,
                       (SELECT fm.full_name FROM family_members fm
                         JOIN families fa ON fm.family_id = fa.family_id
                        WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                        ORDER BY fm.member_id ASC LIMIT 1) AS husband_name" . $extraSelect . "
                FROM households h " . $joins . " WHERE " . $where . " ORDER BY h.household_no ASC";
        $res = $this->db->query($sql, $params);
        $rows = $this->db->fetchAll($res);
        return is_array($rows) ? $rows : array();
    }

    function _pregnancyAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            ", m.full_name AS member_name, m.member_id, mh.lmp, mh.edd",
            "JOIN families f ON f.household_id = h.household_id
             JOIN family_members m ON m.family_id = f.family_id
             JOIN maternal_health mh ON mh.member_id = m.member_id",
            "mh.is_pregnant = 1",
            array()
        );
        $out = array();
        foreach ($rows as $r) {
            $detail = 'Pregnant member needs monitoring.';
            $lmp = isset($r['lmp']) ? trim((string)$r['lmp']) : '';
            $edd = isset($r['edd']) ? trim((string)$r['edd']) : '';
            if ($lmp !== '' || $edd !== '') { $detail .= ' LMP: ' . ($lmp !== '' ? $lmp : '-') . ', EDD: ' . ($edd !== '' ? $edd : '-') . '.'; }
            $out[] = $this->_alert($r, 'Pregnancy', 'high', $detail, isset($r['member_name']) ? $r['member_name'] : '');
        }
        return $out;
    }

    function _sanitationAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            ", h.toilet_type",
            "",
            "(h.toilet_type IS NULL OR h.toilet_type = '' OR h.toilet_type = 'No toilet' OR h.toilet_type = 'Open pit (hukay)')",
            array()
        );
        $out = array();
        foreach ($rows as $r) {
            $toilet = isset($r['toilet_type']) ? trim((string)$r['toilet_type']) : '';
            $msg = ($toilet === '') ? 'No toilet type recorded.' : ('Sanitation risk: toilet type is "' . $toilet . '".');
            $out[] = $this->_alert($r, 'Sanitation', 'high', $msg, '');
        }
        return $out;
    }

    function _waterAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            "",
            "LEFT JOIN household_water_sources ws ON ws.household_id = h.household_id",
            "ws.household_water_source_id IS NULL",
            array()
        );
        $out = array();
        $seen = array();
        foreach ($rows as $r) {
            $hid = isset($r['household_id']) ? (int)$r['household_id'] : 0;
            if (isset($seen[$hid])) { continue; }
            $seen[$hid] = true;
            $out[] = $this->_alert($r, 'Water', 'medium', 'No water source recorded for this household.', '');
        }
        return $out;
    }

    function _immunizationAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            ", m.full_name AS member_name, m.member_id, m.immunization",
            "JOIN families f ON f.household_id = h.household_id
             JOIN family_members m ON m.family_id = f.family_id",
            "(m.immunization = 'Incomplete' OR m.immunization = 'Not immunized')",
            array()
        );
        $out = array();
        foreach ($rows as $r) {
            $imm = isset($r['immunization']) ? $r['immunization'] : '';
            $out[] = $this->_alert($r, 'Immunization', 'medium', 'Member immunization status: ' . $imm . '.', isset($r['member_name']) ? $r['member_name'] : '');
        }
        return $out;
    }

    function _hospitalizationAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            ", hz.hospitalization_date, hz.reason",
            "JOIN hospitalizations hz ON hz.household_id = h.household_id",
            "1=1",
            array()
        );
        $out = array();
        foreach ($rows as $r) {
            $date = isset($r['hospitalization_date']) ? trim((string)$r['hospitalization_date']) : '';
            $reason = isset($r['reason']) ? trim((string)$r['reason']) : '';
            $msg = 'Hospitalization record' . ($date !== '' ? ' (' . $date . ')' : '') . ($reason !== '' ? ': ' . $reason : '.');
            $out[] = $this->_alert($r, 'Hospitalization', 'medium', $msg, '');
        }
        return $out;
    }

    function _deathAlerts()
    {
        $rows = $this->_baseHouseholdSql(
            ", d.member_name, d.death_date, d.details",
            "JOIN family_deaths d ON d.household_id = h.household_id",
            "1=1",
            array()
        );
        $out = array();
        foreach ($rows as $r) {
            $name = isset($r['member_name']) ? trim((string)$r['member_name']) : '';
            $date = isset($r['death_date']) ? trim((string)$r['death_date']) : '';
            $msg = 'Death record' . ($name !== '' ? ' for ' . $name : '') . ($date !== '' ? ' (' . $date . ')' : '') . '.';
            $out[] = $this->_alert($r, 'Death', 'low', $msg, $name);
        }
        return $out;
    }

    function _alert($row, $type, $severity, $message, $memberName)
    {
        return array(
            'household_id' => isset($row['household_id']) ? (int)$row['household_id'] : 0,
            'household_no' => isset($row['household_no']) ? $row['household_no'] : '',
            'husband_name' => isset($row['husband_name']) ? $row['husband_name'] : '',
            'member_name' => $memberName,
            'type' => $type,
            'severity' => $severity,
            'message' => $message,
        );
    }

    function getHouseholdScorecard($householdId)
    {
        $householdId = (int)$householdId;
        $result = array(
            'score' => 0,
            'max' => 100,
            'label' => 'Unknown',
            'color' => '#6c757d',
            'items' => array(),
        );
        if (!$this->ready() || $householdId <= 0) { return $result; }
        $db = $this->db;

        $score = 0;
        $items = array();

        // Sanitation / toilet (20)
        $res = $db->query("SELECT toilet_type FROM households WHERE household_id = ? LIMIT 1", array($householdId));
        $row = $db->fetch($res);
        $toilet = $row && isset($row['toilet_type']) ? trim((string)$row['toilet_type']) : '';
        $goodToilet = ($toilet === 'Water-sealed toilet (di buhos)' || $toilet === 'Flush');
        $pts = $goodToilet ? 20 : ($toilet === '' ? 5 : 10);
        $score += $pts;
        $items[] = array('label' => 'Sanitation (toilet)', 'points' => $pts, 'max' => 20, 'note' => $toilet !== '' ? $toilet : 'No record', 'ok' => $goodToilet);

        // Water source (15)
        $res = $db->query("SELECT COUNT(*) AS c FROM household_water_sources WHERE household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $waterCount = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        $pts = $waterCount > 0 ? 15 : 0;
        $score += $pts;
        $items[] = array('label' => 'Water source', 'points' => $pts, 'max' => 15, 'note' => $waterCount > 0 ? ($waterCount . ' source(s) recorded') : 'No water source recorded', 'ok' => $waterCount > 0);

        // Utilities (10)
        $res = $db->query("SELECT meralco, telephone FROM households WHERE household_id = ? LIMIT 1", array($householdId));
        $row = $db->fetch($res);
        $meralco = ($row && isset($row['meralco']) && (int)$row['meralco'] === 1);
        $tel = ($row && isset($row['telephone']) && (int)$row['telephone'] === 1);
        $pts = 0;
        if ($meralco) { $pts += 7; }
        if ($tel) { $pts += 3; }
        $score += $pts;
        $note = array();
        $note[] = 'Meralco: ' . ($meralco ? 'Yes' : 'No');
        $note[] = 'Telephone: ' . ($tel ? 'Yes' : 'No');
        $items[] = array('label' => 'Utilities', 'points' => $pts, 'max' => 10, 'note' => implode(', ', $note), 'ok' => $meralco);

        // Food security / production (10)
        $res = $db->query("SELECT COUNT(*) AS c FROM household_food_production WHERE household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $foodCount = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        $pts = $foodCount > 0 ? 10 : 0;
        $score += $pts;
        $items[] = array('label' => 'Food production', 'points' => $pts, 'max' => 10, 'note' => $foodCount > 0 ? ($foodCount . ' type(s) recorded') : 'No food production recorded', 'ok' => $foodCount > 0);

        // Immunization (20)
        $res = $db->query("SELECT COUNT(*) AS total,
                                  SUM(CASE WHEN m.immunization = 'Complete' THEN 1 ELSE 0 END) AS complete_cnt,
                                  SUM(CASE WHEN m.immunization = 'Incomplete' OR m.immunization = 'Not immunized' THEN 1 ELSE 0 END) AS risk_cnt
                           FROM family_members m
                           JOIN families f ON m.family_id = f.family_id
                           WHERE f.household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $totalMembers = ($row && isset($row['total'])) ? (int)$row['total'] : 0;
        $complete = ($row && isset($row['complete_cnt'])) ? (int)$row['complete_cnt'] : 0;
        $riskImm = ($row && isset($row['risk_cnt'])) ? (int)$row['risk_cnt'] : 0;
        $pts = 10;
        if ($totalMembers > 0) {
            $ratio = $complete / $totalMembers;
            $pts = (int)round(20 * $ratio);
        }
        if ($riskImm > 0 && $pts > 10) { $pts = 10; }
        $score += $pts;
        $items[] = array('label' => 'Immunization', 'points' => $pts, 'max' => 20, 'note' => $totalMembers > 0 ? ($complete . '/' . $totalMembers . ' complete; ' . $riskImm . ' at-risk') : 'No members recorded', 'ok' => $riskImm === 0 && $totalMembers > 0);

        // Maternal care (15)
        $res = $db->query("SELECT COUNT(*) AS c FROM maternal_health mh
                           JOIN family_members m ON mh.member_id = m.member_id
                           JOIN families f ON m.family_id = f.family_id
                           WHERE f.household_id = ? AND mh.is_pregnant = 1", array($householdId));
        $row = $db->fetch($res);
        $preg = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        $res = $db->query("SELECT COUNT(*) AS c FROM household_followups WHERE household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $followups = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        if ($preg === 0) {
            $pts = 15;
            $note = 'No pregnant member recorded.';
            $ok = true;
        } else {
            $pts = $followups > 0 ? 15 : 5;
            $note = $preg . ' pregnant member(s); ' . $followups . ' follow-up record(s).';
            $ok = $followups > 0;
        }
        $score += $pts;
        $items[] = array('label' => 'Maternal care / follow-up', 'points' => $pts, 'max' => 15, 'note' => $note, 'ok' => $ok);

        // Health incidents / follow-up (10)
        $res = $db->query("SELECT COUNT(*) AS c FROM hospitalizations WHERE household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $hosp = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        $res = $db->query("SELECT COUNT(*) AS c FROM family_deaths WHERE household_id = ?", array($householdId));
        $row = $db->fetch($res);
        $deaths = ($row && isset($row['c'])) ? (int)$row['c'] : 0;
        if ($hosp === 0 && $deaths === 0) {
            $pts = 10;
            $note = 'No hospitalization/death records.';
            $ok = true;
        } else {
            $pts = $followups > 0 ? 7 : 3;
            $note = $hosp . ' hospitalization(s), ' . $deaths . ' death record(s); ' . $followups . ' follow-up(s).';
            $ok = $followups > 0;
        }
        $score += $pts;
        $items[] = array('label' => 'Health incident follow-up', 'points' => $pts, 'max' => 10, 'note' => $note, 'ok' => $ok);

        if ($score < 0) { $score = 0; }
        if ($score > 100) { $score = 100; }
        $label = 'Needs attention';
        $color = '#dc3545';
        if ($score >= 80) { $label = 'Good'; $color = '#198754'; }
        elseif ($score >= 60) { $label = 'Fair'; $color = '#d39e00'; }

        $result['score'] = $score;
        $result['label'] = $label;
        $result['color'] = $color;
        $result['items'] = $items;
        return $result;
    }
}
