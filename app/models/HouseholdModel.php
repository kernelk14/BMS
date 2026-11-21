<?php
class HouseholdModel extends Core_Model
{
    var $table = 'households';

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
            $houseStatus = isset($post['house_status']) ? $post['house_status'] : '';
            $drainage = isset($post['drainage']) ? $post['drainage'] : '';
            $fence = isset($post['fence']) ? $post['fence'] : '';
            $dwellingType = isset($post['dwelling_type']) ? $post['dwelling_type'] : '';
            $meralco = (isset($post['meralco']) && $post['meralco'] === 'Yes') ? 1 : 0;
            $telephone = (isset($post['telephone']) && $post['telephone'] === 'Yes') ? 1 : 0;
            $toiletType = isset($post['toilet_type']) ? $post['toilet_type'] : '';
            $saltType = isset($post['salt_type']) ? $post['salt_type'] : '';

            $householdId = $this->insertInto('households', array(
                'household_no' => $householdNo,
                'house_status' => $this->nullIfEmpty($houseStatus),
                'drainage' => $this->nullIfEmpty($drainage),
                'fence' => $this->nullIfEmpty($fence),
                'dwelling_type' => $this->nullIfEmpty($dwellingType),
                'meralco' => $meralco,
                'telephone' => $telephone,
                'toilet_type' => $this->nullIfEmpty($toiletType),
                'salt_type' => $this->nullIfEmpty($saltType),
            ));
            if ($householdId === false) { throw new Exception('Could not insert household.'); }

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
            if ($method !== '' && isset($familyIds[1])) {
                $ok = $this->insertInto('family_planning', array(
                    'family_id' => $familyIds[1],
                    'method' => $method,
                    'date_started' => $this->nullIfEmpty(isset($post['method_start_date']) ? $post['method_start_date'] : ''),
                    'date_of_ligation' => $this->nullIfEmpty(isset($post['ligation_date']) ? $post['ligation_date'] : ''),
                ));
                if ($ok === false) { throw new Exception('Could not insert family planning.'); }
            }

            $db->commit();
            return array('ok' => true);
        } catch (Exception $e) {
            $db->rollBack();
            logger('Household save failed: ' . $e->getMessage(), 'error');
            return array('ok' => false, 'message' => 'Could not save the household. Check the form data and database schema.');
        }
    }
}
