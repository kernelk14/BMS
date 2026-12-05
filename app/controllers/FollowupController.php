<?php
class FollowupController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $filters = array(
            'q' => trim((string)input('q', '')),
            'status' => trim((string)input('status', '')),
        );
        $allowed = array('Pending', 'Done', 'Overdue');
        if (!in_array($filters['status'], $allowed, true)) { $filters['status'] = ''; }

        $paginator = model('Followup')->paginateFollowups(15, null, 'page', $filters);
        $summary = model('Followup')->getSummary();
        $data = array(
            'title' => 'Follow-ups | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'followups',
            'followups' => $paginator->items(),
            'paginator' => $paginator,
            'filters' => $filters,
            'summary' => $summary,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('followup/index', $data, 'layouts/main');
    }

    function create()
    {
        if (!$this->requireAuth()) { return; }
        $households = model('Household')->getHouseholds();
        $selectedHouseholdId = (int)input('household_id', 0);
        $members = array();
        if ($selectedHouseholdId > 0) {
            $members = $this->_membersForHousehold($selectedHouseholdId);
        }
        $data = array(
            'title' => 'Add Follow-up | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'followups',
            'households' => $households,
            'members' => $members,
            'selected_household_id' => $selectedHouseholdId,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'danger'),
        );
        $this->renderLayout('followup/create', $data, 'layouts/main');
    }

    function store()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('followups.create')); return; }

        $data = array(
            'household_id' => input('household_id', 0),
            'member_id' => input('member_id', 0),
            'visit_date' => input('visit_date', ''),
            'findings' => input('findings', ''),
            'next_visit_date' => input('next_visit_date', ''),
            'status' => input('status', 'Pending'),
            'created_by' => session_get('uname', ''),
        );
        $result = model('Followup')->createFollowup($data);
        if (is_array($result) && !empty($result['ok'])) {
            session()->flash('message', 'Follow-up saved successfully.');
            session()->flash('messageType', 'success');
            redirect(route('followups.index'));
            return;
        }
        $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not save follow-up.';
        session()->flash('message', $msg);
        session()->flash('messageType', 'danger');
        redirect(route('followups.create') . '?household_id=' . urlencode((string)(int)$data['household_id']));
    }

    function done($id)
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('followups.index')); return; }
        $ok = model('Followup')->markDone((int)$id);
        session()->flash('message', $ok ? 'Follow-up marked as done.' : 'Could not update follow-up.');
        session()->flash('messageType', $ok ? 'success' : 'danger');
        redirect(route('followups.index'));
    }

    function _membersForHousehold($householdId)
    {
        $householdId = (int)$householdId;
        if ($householdId <= 0) { return array(); }
        $db = db();
        $res = $db->query("SELECT m.member_id, m.full_name, m.relationship
                           FROM family_members m
                           JOIN families f ON m.family_id = f.family_id
                           WHERE f.household_id = ?
                           ORDER BY m.full_name ASC", array($householdId));
        $rows = $db->fetchAll($res);
        return is_array($rows) ? $rows : array();
    }
}
