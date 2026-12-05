<?php
class HouseholdController extends AppController
{
    function create()
    {
        if (!$this->requireAuth()) { return; }

        $errs = errors();
        session()->clearErrors();
        $old = $this->oldForm();
        $memberRows = $this->memberRowsFromOldOrHousehold(null);
        session()->clearOld();

        $data = array(
            'title' => 'Add Household',
            'username' => session_get('uname', 'USER'),
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'danger'),
            'errors' => $errs,
            'old' => $old,
            'active' => 'add_household',
            'formAction' => route('household.store'),
            'formMode' => 'create',
            'submitLabel' => 'Save Household',
            'memberRows' => $memberRows,
        );
        $this->renderLayout('household/create', $data, 'layouts/main');
    }

    function store()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('household.create')); return; }

        $form = $this->request->all();
        $errs = $this->validateHousehold($form);
        if (count($errs) > 0) {
            with_input($form);
            with_errors($errs);
            session()->flash('message', 'Please correct the highlighted fields.');
            session()->flash('messageType', 'danger');
            redirect(route('household.create'));
            return;
        }

        $result = model('Household')->saveFromRequest($form);
        if (is_array($result) && !empty($result['ok'])) {
            $newId = isset($result['id']) ? (int)$result['id'] : 0;
            if ($newId > 0) {
                model('Case')->generateFromAlerts($newId);
                model('Risk')->snapshotCurrentRisks();
            }
            session()->flash('message', 'Household details saved successfully.');
            session()->flash('messageType', 'success');
            redirect(route('household.show', array($newId)));
            return;
        }
        $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not save the household.';
        with_input($form);
        session()->flash('message', $msg);
        session()->flash('messageType', 'danger');
        redirect(route('household.create'));
    }

    function list_household()
    {
        if (!$this->requireAuth()) { return; }

        $errs = errors();
        session()->clearErrors();

        $filters = array(
            'q' => trim((string)input('q', '')),
            'house_status' => trim((string)input('house_status', '')),
            'dwelling_type' => trim((string)input('dwelling_type', '')),
        );
        $allowedStatus = array('Owned', 'Rented', 'Mortgaged');
        $allowedDwelling = array('Concrete', 'Semi-concrete', 'Other');
        if (!in_array($filters['house_status'], $allowedStatus, true)) { $filters['house_status'] = ''; }
        if (!in_array($filters['dwelling_type'], $allowedDwelling, true)) { $filters['dwelling_type'] = ''; }

        $paginator = model('Household')->paginateHouseholds(15, null, 'page', $filters);

        $data = array(
            'title' => "Household list | Barangay Management System",
            'username' => session_get('uname', 'USER'),
            'message' => session()->getFlash('message', ''),
            'households' => $paginator->items(),
            'paginator' => $paginator,
            'filters' => $filters,
            'messageType' => session()->getFlash('messageType', 'danger'),
            'errors' => $errs,
            'active' => 'list_household',
        );
        $this->renderLayout('household/list', $data, 'layouts/main');
    }

    function show($id)
    {
        if (!$this->requireAuth()) { return; }
        $id = (int)$id;
        $household = model('Household')->getHousehold($id);
        if (!$household) { abort(404); return; }

        $scorecard = model('Alert')->getHouseholdScorecard($id);
        $followups = model('Followup')->forHousehold($id, 10);

        $data = array(
            'title' => 'Household Details | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'list_household',
            'household' => $household,
            'scorecard' => $scorecard,
            'followups' => $followups,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('household/show', $data, 'layouts/main');
    }

    function edit($id)
    {
        if (!$this->requireAuth()) { return; }
        $id = (int)$id;
        $household = model('Household')->getHousehold($id);
        if (!$household) { abort(404); return; }

        $errs = errors();
        session()->clearErrors();
        $old = $this->oldForm($household);
        $memberRows = $this->memberRowsFromOldOrHousehold($household);
        session()->clearOld();

        $data = array(
            'title' => 'Edit Household',
            'username' => session_get('uname', 'USER'),
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'danger'),
            'errors' => $errs,
            'old' => $old,
            'household' => $household,
            'memberRows' => $memberRows,
            'active' => 'list_household',
            'formAction' => route('household.update', array($id)),
            'formMode' => 'edit',
            'submitLabel' => 'Update Household',
        );
        $this->renderLayout('household/create', $data, 'layouts/main');
    }

    function update($id)
    {
        if (!$this->requireAuth()) { return; }
        $id = (int)$id;
        if (!is_post()) { redirect(route('household.edit', array($id))); return; }
        $household = model('Household')->getHousehold($id);
        if (!$household) { abort(404); return; }

        $form = $this->request->all();
        $errs = $this->validateHousehold($form);
        if (count($errs) > 0) {
            with_input($form);
            with_errors($errs);
            session()->flash('message', 'Please correct the highlighted fields.');
            session()->flash('messageType', 'danger');
            redirect(route('household.edit', array($id)));
            return;
        }

        $result = model('Household')->updateFromRequest($id, $form);
        if (is_array($result) && !empty($result['ok'])) {
            model('Case')->generateFromAlerts($id);
            model('Risk')->snapshotCurrentRisks();
            session()->flash('message', 'Household updated successfully.');
            session()->flash('messageType', 'success');
            redirect(route('household.show', array($id)));
            return;
        }
        $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not update the household.';
        with_input($form);
        session()->flash('message', $msg);
        session()->flash('messageType', 'danger');
        redirect(route('household.edit', array($id)));
    }

    function destroy($id)
    {
        if (!$this->requireAuth()) { return; }
        $id = (int)$id;
        if (!is_post()) { redirect(route('household.show', array($id))); return; }
        $result = model('Household')->deleteHousehold($id);
        if (is_array($result) && !empty($result['ok'])) {
            session()->flash('message', 'Household deleted.');
            session()->flash('messageType', 'success');
            redirect(route('household.list'));
            return;
        }
        $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not delete the household.';
        session()->flash('message', $msg);
        session()->flash('messageType', 'danger');
        redirect(route('household.show', array($id)));
    }

    function print_view($id)
    {
        if (!$this->requireAuth()) { return; }
        $id = (int)$id;
        $household = model('Household')->getHousehold($id);
        if (!$household) { abort(404); return; }
        $scorecard = model('Alert')->getHouseholdScorecard($id);
        $data = array(
            'title' => 'Household Print',
            'household' => $household,
            'scorecard' => $scorecard,
        );
        view('household/print', $data);
    }

    function validateHousehold(&$form)
    {
        $householdNo = trim((string)(isset($form['household_no']) ? $form['household_no'] : ''));
        $familyCount = isset($form['family_count']) ? (int)$form['family_count'] : 0;
        $form['household_no'] = $householdNo;
        $form['family_count'] = $familyCount;
        $errs = validate($form, array(
            'household_no' => 'required|max:100',
            'family_count' => 'required|numeric',
        ));
        if ($familyCount < 1 || $familyCount > 100) {
            $errs['family_count'] = 'Family count must be between 1 and 100';
        }
        return $errs;
    }

    function oldForm($household = null)
    {
        $defaultMethod = $household && !empty($household['family_planning']) ? (isset($household['family_planning'][0]['method']) ? $household['family_planning'][0]['method'] : '') : '';
        $knownMethods = array('Pills','Condom','IUD','Injectable','Implant','Ligation','Vasectomy','Natural','Other');
        $methodOther = '';
        if ($defaultMethod !== '' && !in_array($defaultMethod, $knownMethods, true)) {
            $methodOther = $defaultMethod;
            $defaultMethod = 'Other';
        }
        $old = array(
            'household_no' => old('household_no', $household ? (isset($household['household_no']) ? $household['household_no'] : '') : ''),
            'family_count' => old('family_count', $household ? (isset($household['families_count']) ? $household['families_count'] : 1) : '1'),
            'house_status' => old('house_status', $household ? (isset($household['house_status']) ? $household['house_status'] : '') : ''),
            'drainage' => old('drainage', $household ? (isset($household['drainage']) ? $household['drainage'] : '') : ''),
            'fence' => old('fence', $household ? (isset($household['fence']) ? $household['fence'] : '') : ''),
            'dwelling_type' => old('dwelling_type', $household ? (isset($household['dwelling_type']) ? $household['dwelling_type'] : '') : ''),
            'meralco' => old('meralco', $household ? ((isset($household['meralco']) && (int)$household['meralco'] === 1) ? 'Yes' : '') : ''),
            'telephone' => old('telephone', $household ? ((isset($household['telephone']) && (int)$household['telephone'] === 1) ? 'Yes' : '') : ''),
            'toilet_type' => old('toilet_type', $household ? (isset($household['toilet_type']) ? $household['toilet_type'] : '') : ''),
            'salt_type' => old('salt_type', $household ? (isset($household['salt_type']) ? $household['salt_type'] : '') : ''),
            'water_sources' => old('water_sources', $household ? $this->pluck($household, 'water_sources', 'water_source') : array()),
            'food_production' => old('food_production', $household ? $this->pluck($household, 'food_production', 'production_type') : array()),
            'hospitalized' => old('hospitalized', $household && !empty($household['hospitalizations']) ? 'Yes' : ''),
            'hospitalization_date' => old('hospitalization_date', $household && !empty($household['hospitalizations']) ? (isset($household['hospitalizations'][0]['hospitalization_date']) ? $household['hospitalizations'][0]['hospitalization_date'] : '') : ''),
            'hospitalization_reason' => old('hospitalization_reason', $household && !empty($household['hospitalizations']) ? (isset($household['hospitalizations'][0]['reason']) ? $household['hospitalizations'][0]['reason'] : '') : ''),
            'member_died' => old('member_died', $household && !empty($household['deaths']) ? 'Yes' : ''),
            'deceased_name' => old('deceased_name', $household && !empty($household['deaths']) ? (isset($household['deaths'][0]['member_name']) ? $household['deaths'][0]['member_name'] : '') : ''),
            'death_date' => old('death_date', $household && !empty($household['deaths']) ? (isset($household['deaths'][0]['death_date']) ? $household['deaths'][0]['death_date'] : '') : ''),
            'death_details' => old('death_details', $household && !empty($household['deaths']) ? (isset($household['deaths'][0]['details']) ? $household['deaths'][0]['details'] : '') : ''),
            'family_method' => old('family_method', $defaultMethod),
            'family_method_other' => old('family_method_other', $methodOther),
            'method_start_date' => old('method_start_date', $household && !empty($household['family_planning']) ? (isset($household['family_planning'][0]['date_started']) ? $household['family_planning'][0]['date_started'] : '') : ''),
            'ligation_date' => old('ligation_date', $household && !empty($household['family_planning']) ? (isset($household['family_planning'][0]['date_of_ligation']) ? $household['family_planning'][0]['date_of_ligation'] : '') : ''),
        );
        return $old;
    }

    function memberRowsFromOldOrHousehold($household)
    {
        $names = old('member_name', null);
        if (is_array($names)) {
            $rows = array();
            $families = old('member_family', array());
            $rels = old('member_relationship', array());
            $dobs = old('member_dob', array());
            $occs = old('member_occupation', array());
            $incomes = old('member_income', array());
            $imms = old('member_immunization', array());
            $feeds = old('member_feeding_method', array());
            $pregs = old('member_pregnant', array());
            $lmps = old('member_lmp', array());
            $edds = old('member_edd', array());
            foreach ($names as $i => $name) {
                $name = trim((string)$name);
                if ($name === '') { continue; }
                $rows[] = array(
                    'family_no' => isset($families[$i]) ? (int)$families[$i] : 1,
                    'relationship' => isset($rels[$i]) ? (string)$rels[$i] : '',
                    'full_name' => $name,
                    'dob' => isset($dobs[$i]) ? (string)$dobs[$i] : '',
                    'occupation' => isset($occs[$i]) ? (string)$occs[$i] : '',
                    'income' => isset($incomes[$i]) ? (string)$incomes[$i] : '',
                    'immunization' => isset($imms[$i]) ? (string)$imms[$i] : '',
                    'feeding' => isset($feeds[$i]) ? (string)$feeds[$i] : '',
                    'pregnant' => isset($pregs[$i]) ? (string)$pregs[$i] : 'No',
                    'lmp' => isset($lmps[$i]) ? (string)$lmps[$i] : '',
                    'edd' => isset($edds[$i]) ? (string)$edds[$i] : '',
                );
            }
            return $rows;
        }
        return $this->memberRowsFromHousehold($household);
    }

    function memberRowsFromHousehold($household)
    {
        $rows = array();
        if (!is_array($household)) { return $rows; }
        $members = (isset($household['members']) && is_array($household['members'])) ? $household['members'] : array();
        $families = (isset($household['families']) && is_array($household['families'])) ? $household['families'] : array();
        $mh = (isset($household['maternal_health']) && is_array($household['maternal_health'])) ? $household['maternal_health'] : array();
        $familyIndex = array();
        $n = 1;
        foreach ($families as $f) {
            $fid = isset($f['family_id']) ? (int)$f['family_id'] : 0;
            if ($fid > 0) { $familyIndex[$fid] = $n; $n++; }
        }
        foreach ($members as $m) {
            $fid = (int)(isset($m['family_id']) ? $m['family_id'] : (isset($m['fam_id']) ? $m['fam_id'] : 0));
            $familyNo = isset($familyIndex[$fid]) ? $familyIndex[$fid] : 1;
            $mid = isset($m['member_id']) ? $m['member_id'] : null;
            $mhr = ($mid !== null && isset($mh[$mid])) ? $mh[$mid] : null;
            $preg = ($mhr && isset($mhr['is_pregnant']) && (int)$mhr['is_pregnant'] === 1) ? 'Yes' : 'No';
            $rows[] = array(
                'family_no' => $familyNo,
                'relationship' => isset($m['relationship']) ? $m['relationship'] : '',
                'full_name' => isset($m['full_name']) ? $m['full_name'] : '',
                'dob' => isset($m['date_of_birth']) ? $m['date_of_birth'] : '',
                'occupation' => isset($m['occupation']) ? $m['occupation'] : '',
                'income' => isset($m['income']) ? $m['income'] : '',
                'immunization' => isset($m['immunization']) ? $m['immunization'] : '',
                'feeding' => isset($m['feeding_method']) ? $m['feeding_method'] : '',
                'pregnant' => $preg,
                'lmp' => ($mhr && isset($mhr['lmp'])) ? $mhr['lmp'] : '',
                'edd' => ($mhr && isset($mhr['edd'])) ? $mhr['edd'] : '',
            );
        }
        return $rows;
    }

    function pluck($household, $key, $field)
    {
        $out = array();
        $rows = isset($household[$key]) && is_array($household[$key]) ? $household[$key] : array();
        foreach ($rows as $r) {
            if (isset($r[$field]) && $r[$field] !== '') { $out[] = $r[$field]; }
        }
        return $out;
    }
}
