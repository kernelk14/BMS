<?php
class HouseholdModel extends Core_Model
{
    var $table = 'households';
    var $primaryKey = 'household_id';

    function insertInto($table, $data)
    {
        $prev = $this->table;
        $this->table = $table;
        $id = $this->create($data);
        $this->table = $prev;
        return $id;
    }

    function nullIfEmpty($value)
    {
        if ($value === null) { return null; }
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }

    function saveFromRequest($post)
    {
        $db = $this->db;
        if (!$this->ready()) {
            return array('ok' => false, 'message' => 'Database connection unavailable.');
        }

        $householdNo = isset($post['household_no']) ? trim($post['household_no']) : '';
        $familyCount = isset($post['family_count']) ? (int)$post['family_count'] : 0;
        if ($householdNo === '' || $familyCount < 1 || $familyCount > 100) {
            return array('ok' => false, 'message' => 'Enter a household number and a family count between 1 and 100.');
        }

        $db->beginTransaction();
        try {
            $householdId = $this->insertInto('households', $this->_householdPayload($post, $householdNo));
            if ($householdId === false) { throw new Exception('Could not insert household.'); }
            $this->_saveHouseholdDetails($householdId, $familyCount, $post);
            $db->commit();
            return array('ok' => true, 'id' => $householdId);
        } catch (Exception $e) {
            $db->rollBack();
            logger('Household save failed: ' . $e->getMessage(), 'error');
            return array('ok' => false, 'message' => 'Could not save the household. Check the form data and database schema.');
        }
    }

    function updateFromRequest($householdId, $post)
    {
        $db = $this->db;
        if (!$this->ready()) {
            return array('ok' => false, 'message' => 'Database connection unavailable.');
        }
        $householdId = (int)$householdId;
        if ($householdId <= 0) { return array('ok' => false, 'message' => 'Invalid household.'); }

        $householdNo = isset($post['household_no']) ? trim($post['household_no']) : '';
        $familyCount = isset($post['family_count']) ? (int)$post['family_count'] : 0;
        if ($householdNo === '' || $familyCount < 1 || $familyCount > 100) {
            return array('ok' => false, 'message' => 'Enter a household number and a family count between 1 and 100.');
        }

        $db->beginTransaction();
        try {
            $payload = $this->_householdPayload($post, $householdNo);
            $ok = $db->execute(
                "UPDATE households SET household_no=?, house_status=?, drainage=?, fence=?, dwelling_type=?, meralco=?, telephone=?, toilet_type=?, salt_type=? WHERE household_id=?",
                array(
                    $payload['household_no'], $payload['house_status'], $payload['drainage'], $payload['fence'], $payload['dwelling_type'],
                    $payload['meralco'], $payload['telephone'], $payload['toilet_type'], $payload['salt_type'], $householdId
                )
            );
            if ($ok === false) { throw new Exception('Could not update household.'); }
            $this->_deleteHouseholdDetails($householdId);
            $this->_saveHouseholdDetails($householdId, $familyCount, $post);
            $db->commit();
            return array('ok' => true, 'id' => $householdId);
        } catch (Exception $e) {
            $db->rollBack();
            logger('Household update failed: ' . $e->getMessage(), 'error');
            return array('ok' => false, 'message' => 'Could not update the household. Check the form data and database schema.');
        }
    }

    function deleteHousehold($householdId)
    {
        $db = $this->db;
        if (!$this->ready()) { return array('ok' => false, 'message' => 'Database connection unavailable.'); }
        $householdId = (int)$householdId;
        if ($householdId <= 0) { return array('ok' => false, 'message' => 'Invalid household.'); }
        $db->beginTransaction();
        try {
            $this->_deleteHouseholdDetails($householdId);
            $ok = $db->execute("DELETE FROM households WHERE household_id = ?", array($householdId));
            if ($ok === false) { throw new Exception('Could not delete household.'); }
            $db->commit();
            return array('ok' => true);
        } catch (Exception $e) {
            $db->rollBack();
            logger('Household delete failed: ' . $e->getMessage(), 'error');
            return array('ok' => false, 'message' => 'Could not delete the household.');
        }
    }

    function _householdPayload($post, $householdNo)
    {
        $houseStatus = isset($post['house_status']) ? $post['house_status'] : '';
        $drainage = isset($post['drainage']) ? $post['drainage'] : '';
        $fence = isset($post['fence']) ? $post['fence'] : '';
        $dwellingType = isset($post['dwelling_type']) ? $post['dwelling_type'] : '';
        $meralco = (isset($post['meralco']) && $post['meralco'] === 'Yes') ? 1 : 0;
        $telephone = (isset($post['telephone']) && $post['telephone'] === 'Yes') ? 1 : 0;
        $toiletType = isset($post['toilet_type']) ? $post['toilet_type'] : '';
        $saltType = isset($post['salt_type']) ? $post['salt_type'] : '';
        return array(
            'household_no' => $householdNo,
            'house_status' => $this->nullIfEmpty($houseStatus),
            'drainage' => $this->nullIfEmpty($drainage),
            'fence' => $this->nullIfEmpty($fence),
            'dwelling_type' => $this->nullIfEmpty($dwellingType),
            'meralco' => $meralco,
            'telephone' => $telephone,
            'toilet_type' => $this->nullIfEmpty($toiletType),
            'salt_type' => $this->nullIfEmpty($saltType),
        );
    }

    function _deleteHouseholdDetails($householdId)
    {
        $db = $this->db;
        $householdId = (int)$householdId;
        $db->execute("DELETE FROM hospitalizations WHERE household_id = ?", array($householdId));
        $db->execute("DELETE FROM family_deaths WHERE household_id = ?", array($householdId));
        $db->execute("DELETE FROM household_water_sources WHERE household_id = ?", array($householdId));
        $db->execute("DELETE FROM household_food_production WHERE household_id = ?", array($householdId));
        $db->execute("DELETE fp FROM family_planning fp JOIN families f ON fp.family_id = f.family_id WHERE f.household_id = ?", array($householdId));
        $db->execute("DELETE mh FROM maternal_health mh JOIN family_members m ON mh.member_id = m.member_id JOIN families f ON m.family_id = f.family_id WHERE f.household_id = ?", array($householdId));
        $db->execute("DELETE m FROM family_members m JOIN families f ON m.family_id = f.family_id WHERE f.household_id = ?", array($householdId));
        $db->execute("DELETE FROM families WHERE household_id = ?", array($householdId));
    }

    function _saveHouseholdDetails($householdId, $familyCount, $post)
    {
        $familyIds = array();
        $i = 1;
        while ($i <= $familyCount) {
            $familyId = $this->insertInto('families', array('household_id' => $householdId));
            if ($familyId === false) { throw new Exception('Could not insert family.'); }
            $familyIds[$i] = $familyId;
            $i++;
        }

        $memberFamilies = isset($post['member_family']) ? $post['member_family'] : array();
        $relationships = isset($post['member_relationship']) ? $post['member_relationship'] : array();
        $names = isset($post['member_name']) ? $post['member_name'] : array();
        $dobs = isset($post['member_dob']) ? $post['member_dob'] : array();
        $occupations = isset($post['member_occupation']) ? $post['member_occupation'] : array();
        $incomes = isset($post['member_income']) ? $post['member_income'] : array();
        $immunizations = isset($post['member_immunization']) ? $post['member_immunization'] : array();
        $feedingMethods = isset($post['member_feeding_method']) ? $post['member_feeding_method'] : array();
        $pregnancies = isset($post['member_pregnant']) ? $post['member_pregnant'] : array();
        $lmps = isset($post['member_lmp']) ? $post['member_lmp'] : array();
        $edds = isset($post['member_edd']) ? $post['member_edd'] : array();

        $savedMembers = array();
        $countNames = is_array($names) ? count($names) : 0;
        $i = 0;
        while ($i < $countNames) {
            $name = trim(isset($names[$i]) ? $names[$i] : '');
            if ($name === '') { $i++; continue; }

            $familyNumber = (int)(isset($memberFamilies[$i]) ? $memberFamilies[$i] : 1);
            if (!isset($familyIds[$familyNumber])) { throw new Exception('A family member has an invalid family number.'); }
            $familyId = $familyIds[$familyNumber];

            $relationship = isset($relationships[$i]) ? $relationships[$i] : 'Other';
            $dob = isset($dobs[$i]) ? $dobs[$i] : '';
            $occupation = isset($occupations[$i]) ? $occupations[$i] : '';
            $income = isset($incomes[$i]) ? $incomes[$i] : '';
            $immunization = isset($immunizations[$i]) ? $immunizations[$i] : '';
            $feeding = isset($feedingMethods[$i]) ? $feedingMethods[$i] : '';

            $memberId = $this->insertInto('family_members', array(
                'family_id' => $familyId,
                'relationship' => $relationship,
                'full_name' => $name,
                'date_of_birth' => $this->nullIfEmpty($dob),
                'occupation' => $this->nullIfEmpty($occupation),
                'income' => $this->nullIfEmpty($income),
                'immunization' => $this->nullIfEmpty($immunization),
                'feeding_method' => $this->nullIfEmpty($feeding),
            ));
            if ($memberId === false) { throw new Exception('Could not insert family member.'); }

            $savedMembers[] = array(
                'member_id' => $memberId,
                'pregnant' => isset($pregnancies[$i]) ? $pregnancies[$i] : 'No',
                'lmp' => isset($lmps[$i]) ? $lmps[$i] : '',
                'edd' => isset($edds[$i]) ? $edds[$i] : '',
            );
            $i++;
        }

        foreach ($savedMembers as $member) {
            if (isset($member['pregnant']) && $member['pregnant'] === 'Yes') {
                $ok = $this->insertInto('maternal_health', array(
                    'member_id' => $member['member_id'],
                    'is_pregnant' => 1,
                    'lmp' => $this->nullIfEmpty($member['lmp']),
                    'edd' => $this->nullIfEmpty($member['edd']),
                ));
                if ($ok === false) { throw new Exception('Could not insert maternal health.'); }
            }
        }

        if (isset($post['water_sources']) && is_array($post['water_sources'])) {
            foreach ($post['water_sources'] as $waterSource) {
                $ok = $this->insertInto('household_water_sources', array(
                    'household_id' => $householdId,
                    'water_source' => $waterSource,
                ));
                if ($ok === false) { throw new Exception('Could not insert water source.'); }
            }
        }

        if (isset($post['food_production']) && is_array($post['food_production'])) {
            foreach ($post['food_production'] as $productionType) {
                $ok = $this->insertInto('household_food_production', array(
                    'household_id' => $householdId,
                    'production_type' => $productionType,
                ));
                if ($ok === false) { throw new Exception('Could not insert food production.'); }
            }
        }

        if (isset($post['hospitalized']) && $post['hospitalized'] === 'Yes') {
            $reason = trim(isset($post['hospitalization_reason']) ? $post['hospitalization_reason'] : '');
            $hospitalizationDate = isset($post['hospitalization_date']) ? $post['hospitalization_date'] : '';
            if ($reason !== '') {
                $ok = $this->insertInto('hospitalizations', array(
                    'household_id' => $householdId,
                    'hospitalization_date' => $this->nullIfEmpty($hospitalizationDate),
                    'reason' => $reason,
                ));
                if ($ok === false) { throw new Exception('Could not insert hospitalization.'); }
            }
        }

        if (isset($post['member_died']) && $post['member_died'] === 'Yes') {
            $deceasedName = trim(isset($post['deceased_name']) ? $post['deceased_name'] : '');
            $deathDate = isset($post['death_date']) ? $post['death_date'] : '';
            $deathDetails = trim(isset($post['death_details']) ? $post['death_details'] : '');
            if ($deceasedName !== '') {
                $ok = $this->insertInto('family_deaths', array(
                    'household_id' => $householdId,
                    'member_name' => $deceasedName,
                    'death_date' => $this->nullIfEmpty($deathDate),
                    'details' => $this->nullIfEmpty($deathDetails),
                ));
                if ($ok === false) { throw new Exception('Could not insert death record.'); }
            }
        }

        $method = trim(isset($post['family_method']) ? $post['family_method'] : '');
        $methodOther = trim(isset($post['family_method_other']) ? $post['family_method_other'] : '');
        if ($method === 'Other') { $method = $methodOther; }
        if ($method !== '' && isset($familyIds[1])) {
            $ok = $this->insertInto('family_planning', array(
                'family_id' => $familyIds[1],
                'method' => $method,
                'date_started' => $this->nullIfEmpty(isset($post['method_start_date']) ? $post['method_start_date'] : ''),
                'date_of_ligation' => $this->nullIfEmpty(isset($post['ligation_date']) ? $post['ligation_date'] : ''),
            ));
            if ($ok === false) { throw new Exception('Could not insert family planning.'); }
        }
    }

    function _normalizeHouseholdRows($rows)
    {
        if (!is_array($rows)) { $rows = array(); }
        $i = 0;
        while ($i < count($rows)) {
            $hid = isset($rows[$i]['household_id']) ? $rows[$i]['household_id'] : (isset($rows[$i]['id']) ? $rows[$i]['id'] : null);
            if (!isset($rows[$i]['id']) || $rows[$i]['id'] === null || $rows[$i]['id'] === '') {
                $rows[$i]['id'] = $hid;
            }
            if (!isset($rows[$i]['husband_name']) || $rows[$i]['husband_name'] === null) { $rows[$i]['husband_name'] = ''; }
            if (!isset($rows[$i]['families_count'])) { $rows[$i]['families_count'] = 0; }
            if (!isset($rows[$i]['members_count'])) { $rows[$i]['members_count'] = 0; }
            $i++;
        }
        return $rows;
    }

    function getHouseholds()
    {
        if (!$this->ready()) { return array(); }
        $db = $this->db;

        $sql = "SELECT h.*,
                       (SELECT fm.full_name
                          FROM family_members fm
                          JOIN families fa ON fm.family_id = fa.family_id
                         WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                         ORDER BY fm.member_id ASC
                         LIMIT 1) AS husband_name,
                       (SELECT COUNT(*) FROM families f WHERE f.household_id = h.household_id) AS families_count,
                       (SELECT COUNT(*) FROM family_members m
                          JOIN families f2 ON m.family_id = f2.family_id
                         WHERE f2.household_id = h.household_id) AS members_count
                FROM households h
                ORDER BY h.household_id ASC";
        $res = $db->query($sql, array());
        $rows = $db->fetchAll($res);

        if (!is_array($rows) || count($rows) === 0) {
            $res = $db->query("SELECT * FROM households ORDER BY household_id ASC", array());
            $rows = $db->fetchAll($res);
        }

        return $this->_normalizeHouseholdRows($rows);
    }

    function _householdFilters($filters)
    {
        $where = array();
        $params = array();
        if (!is_array($filters)) { $filters = array(); }

        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = "(h.household_no LIKE ? OR EXISTS (
                SELECT 1 FROM family_members fm2
                JOIN families fa2 ON fm2.family_id = fa2.family_id
                WHERE fa2.household_id = h.household_id
                  AND fm2.relationship = 'Husband'
                  AND fm2.full_name LIKE ?
            ))";
            $params[] = $like;
            $params[] = $like;
        }

        $houseStatus = isset($filters['house_status']) ? trim((string)$filters['house_status']) : '';
        if ($houseStatus !== '') {
            $where[] = 'h.house_status = ?';
            $params[] = $houseStatus;
        }

        $dwellingType = isset($filters['dwelling_type']) ? trim((string)$filters['dwelling_type']) : '';
        if ($dwellingType !== '') {
            $where[] = 'h.dwelling_type = ?';
            $params[] = $dwellingType;
        }

        $sql = '';
        if (count($where) > 0) { $sql = ' WHERE ' . implode(' AND ', $where); }
        return array('sql' => $sql, 'params' => $params);
    }

    function paginateHouseholds($perPage = 15, $page = null, $pageParam = 'page', $filters = array())
    {
        $perPage = (int)$perPage;
        if ($perPage < 1) { $perPage = 15; }
        $pageParam = $pageParam ? (string)$pageParam : 'page';

        if ($page === null) {
            if (function_exists('input')) {
                $page = input($pageParam, 1);
            } elseif (isset($_GET[$pageParam])) {
                $page = $_GET[$pageParam];
            } else {
                $page = 1;
            }
        }
        $page = (int)$page;
        if ($page < 1) { $page = 1; }

        if (!$this->ready()) {
            return new Core_Paginator(array(), 0, $perPage, $page, $pageParam);
        }
        $db = $this->db;
        $f = $this->_householdFilters($filters);
        $whereSql = $f['sql'];
        $params = $f['params'];

        $res = $db->query("SELECT COUNT(*) AS aggregate FROM households h" . $whereSql, $params);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;

        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT h.*,
                       (SELECT fm.full_name
                          FROM family_members fm
                          JOIN families fa ON fm.family_id = fa.family_id
                         WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                         ORDER BY fm.member_id ASC
                         LIMIT 1) AS husband_name,
                       (SELECT COUNT(*) FROM families f WHERE f.household_id = h.household_id) AS families_count,
                       (SELECT COUNT(*) FROM family_members m
                          JOIN families f2 ON m.family_id = f2.family_id
                         WHERE f2.household_id = h.household_id) AS members_count
                FROM households h" . $whereSql . "
                ORDER BY h.household_id ASC
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $res = $db->query($sql, $params);
        $rows = $db->fetchAll($res);

        if ((!is_array($rows) || count($rows) === 0) && $total > 0) {
            $res = $db->query("SELECT * FROM households h" . $whereSql . " ORDER BY h.household_id ASC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset, $params);
            $rows = $db->fetchAll($res);
        }

        $rows = $this->_normalizeHouseholdRows($rows);
        return new Core_Paginator($rows, $total, $perPage, $page, $pageParam);
    }

    function getHousehold($id)
    {
        $id = (int)$id;
        if (!$this->ready() || $id <= 0) { return null; }

        $sql = "SELECT h.*,
                       (SELECT fm.full_name
                          FROM family_members fm
                          JOIN families fa ON fm.family_id = fa.family_id
                         WHERE fa.household_id = h.household_id AND fm.relationship = 'Husband'
                         ORDER BY fm.member_id ASC
                         LIMIT 1) AS husband_name,
                       (SELECT COUNT(*) FROM families f WHERE f.household_id = h.household_id) AS families_count,
                       (SELECT COUNT(*) FROM family_members m
                          JOIN families f2 ON m.family_id = f2.family_id
                         WHERE f2.household_id = h.household_id) AS members_count
                FROM households h
                WHERE h.household_id = ?
                LIMIT 1";
        $res = $this->db->query($sql, array($id));
        $hh = $this->db->fetch($res);
        if (!$hh) { return null; }

        $hh['id'] = isset($hh['household_id']) ? $hh['household_id'] : $id;

        $res = $this->db->query("SELECT * FROM families WHERE household_id = ? ORDER BY family_id ASC", array($id));
        $hh['families'] = $this->db->fetchAll($res);
        if (!is_array($hh['families'])) { $hh['families'] = array(); }

        $res = $this->db->query(
            "SELECT m.*, f.family_id AS fam_id
               FROM family_members m
               JOIN families f ON m.family_id = f.family_id
              WHERE f.household_id = ?
              ORDER BY f.family_id ASC, m.member_id ASC",
            array($id)
        );
        $hh['members'] = $this->db->fetchAll($res);
        if (!is_array($hh['members'])) { $hh['members'] = array(); }

        $res = $this->db->query("SELECT water_source FROM household_water_sources WHERE household_id = ?", array($id));
        $hh['water_sources'] = $this->db->fetchAll($res);
        if (!is_array($hh['water_sources'])) { $hh['water_sources'] = array(); }

        $res = $this->db->query("SELECT production_type FROM household_food_production WHERE household_id = ?", array($id));
        $hh['food_production'] = $this->db->fetchAll($res);
        if (!is_array($hh['food_production'])) { $hh['food_production'] = array(); }

        $res = $this->db->query("SELECT * FROM hospitalizations WHERE household_id = ? ORDER BY hospitalization_date DESC", array($id));
        $hh['hospitalizations'] = $this->db->fetchAll($res);
        if (!is_array($hh['hospitalizations'])) { $hh['hospitalizations'] = array(); }

        $res = $this->db->query("SELECT * FROM family_deaths WHERE household_id = ? ORDER BY death_date DESC", array($id));
        $hh['deaths'] = $this->db->fetchAll($res);
        if (!is_array($hh['deaths'])) { $hh['deaths'] = array(); }

        $res = $this->db->query(
            "SELECT fp.*, f.family_id
               FROM family_planning fp
               JOIN families f ON fp.family_id = f.family_id
              WHERE f.household_id = ?
              ORDER BY f.family_id ASC",
            array($id)
        );
        $hh['family_planning'] = $this->db->fetchAll($res);
        if (!is_array($hh['family_planning'])) { $hh['family_planning'] = array(); }

        $res = $this->db->query(
            "SELECT mh.*
               FROM maternal_health mh
               JOIN family_members m ON mh.member_id = m.member_id
               JOIN families f ON m.family_id = f.family_id
              WHERE f.household_id = ?",
            array($id)
        );
        $mhRows = $this->db->fetchAll($res);
        $hh['maternal_health'] = array();
        if (is_array($mhRows)) {
            foreach ($mhRows as $mh) {
                $mid = isset($mh['member_id']) ? $mh['member_id'] : null;
                if ($mid !== null) { $hh['maternal_health'][$mid] = $mh; }
            }
        }

        return $hh;
    }

    function getDashboardStats()
    {
        $stats = array(
            'totals' => array(
                'households' => 0,
                'families' => 0,
                'residents' => 0,
                'pregnant' => 0,
                'hospitalizations' => 0,
                'deaths' => 0,
                'family_planning' => 0,
            ),
            'house_status' => array(),
            'dwelling_type' => array(),
            'immunization' => array(),
            'water_sources' => array(),
            'food_production' => array(),
            'utilities' => array('meralco' => 0, 'telephone' => 0),
            'avg_members_per_household' => 0,
        );

        if (!$this->ready()) { return $stats; }
        $db = $this->db;

        $res = $db->query("SELECT COUNT(*) AS c FROM households", array());
        $row = $db->fetch($res);
        $stats['totals']['households'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM families", array());
        $row = $db->fetch($res);
        $stats['totals']['families'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM family_members", array());
        $row = $db->fetch($res);
        $stats['totals']['residents'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM maternal_health WHERE is_pregnant = 1", array());
        $row = $db->fetch($res);
        $stats['totals']['pregnant'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM hospitalizations", array());
        $row = $db->fetch($res);
        $stats['totals']['hospitalizations'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM family_deaths", array());
        $row = $db->fetch($res);
        $stats['totals']['deaths'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        $res = $db->query("SELECT COUNT(*) AS c FROM family_planning", array());
        $row = $db->fetch($res);
        $stats['totals']['family_planning'] = ($row && isset($row['c'])) ? (int)$row['c'] : 0;

        if ($stats['totals']['households'] > 0) {
            $stats['avg_members_per_household'] = round($stats['totals']['residents'] / $stats['totals']['households'], 1);
        }

        $res = $db->query("SELECT SUM(CASE WHEN meralco = 1 THEN 1 ELSE 0 END) AS meralco, SUM(CASE WHEN telephone = 1 THEN 1 ELSE 0 END) AS telephone FROM households", array());
        $row = $db->fetch($res);
        if ($row) {
            $stats['utilities']['meralco'] = isset($row['meralco']) ? (int)$row['meralco'] : 0;
            $stats['utilities']['telephone'] = isset($row['telephone']) ? (int)$row['telephone'] : 0;
        }

        $res = $db->query("SELECT house_status AS label, COUNT(*) AS c FROM households GROUP BY house_status ORDER BY c DESC", array());
        $rows = $db->fetchAll($res);
        $stats['house_status'] = is_array($rows) ? $rows : array();

        $res = $db->query("SELECT dwelling_type AS label, COUNT(*) AS c FROM households GROUP BY dwelling_type ORDER BY c DESC", array());
        $rows = $db->fetchAll($res);
        $stats['dwelling_type'] = is_array($rows) ? $rows : array();

        $res = $db->query("SELECT immunization AS label, COUNT(*) AS c FROM family_members GROUP BY immunization ORDER BY c DESC", array());
        $rows = $db->fetchAll($res);
        $stats['immunization'] = is_array($rows) ? $rows : array();

        $res = $db->query("SELECT water_source AS label, COUNT(*) AS c FROM household_water_sources GROUP BY water_source ORDER BY c DESC", array());
        $rows = $db->fetchAll($res);
        $stats['water_sources'] = is_array($rows) ? $rows : array();

        $res = $db->query("SELECT production_type AS label, COUNT(*) AS c FROM household_food_production GROUP BY production_type ORDER BY c DESC", array());
        $rows = $db->fetchAll($res);
        $stats['food_production'] = is_array($rows) ? $rows : array();

        return $stats;
    }

    function listHouseholds()
    {
        return $this->getHouseholds();
    }
}
