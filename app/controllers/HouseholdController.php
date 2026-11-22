<?php
class HouseholdController extends AppController
{
    function create()
    {
        if (!$this->requireAuth()) { return; }

        $errs = errors();
        session()->clearErrors();

        $data = array(
            'title' => 'Add Household',
            'username' => session_get('uname', 'USER'),
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'danger'),
            'errors' => $errs,
            'active' => 'add_household',
        );
        $this->renderLayout('household/create', $data, 'layouts/main');
    }

    function store()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) {
            redirect(route('household.create'));
            return;
        }

        $form = $this->request->all();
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

        if (count($errs) > 0) {
            with_errors($errs);
            session()->flash('message', 'Please correct the highlighted fields.');
            session()->flash('messageType', 'danger');
            redirect(route('household.create'));
            return;
        }

        $result = model('Household')->saveFromRequest($form);
        if (is_array($result) && !empty($result['ok'])) {
            session()->flash('message', 'Household details saved successfully.');
            session()->flash('messageType', 'success');
        } else {
            $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not save the household.';
            session()->flash('message', $msg);
            session()->flash('messageType', 'danger');
        }

        redirect(route('household.create'));
    }

    function list_household() {
        if (!$this->requireAuth()) { return; }

        $errs = errors();
        session()->clearErrors();
        $paginator = model('Household')->paginateHouseholds(15);

        $data = array(
            'title' => "Household list | Barangay Management System",
            'username' => session_get('uname', 'USER'),
            'message' => session()->getFlash('message', ''),
            'households' => $paginator->items(),
            'paginator' => $paginator,
            'messageType' => session()->getFlash('messageType', 'danger'),
            'errors' => $errs,
            'active' => 'list_household',
        );
        $this->renderLayout('household/list', $data, 'layouts/main');
    }

    function show($id) {
        if (!$this->requireAuth()) {return;}
        $id = (int)$id;
        $household = model('Household')->getHousehold($id);
        if (!$household) { abort(404); return; }

        $data = array(
            'title' => 'Household Details | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'list_household',
            'household' => $household,
        );
        $this->renderLayout('household/show', $data, 'layouts/main');
    }
}
