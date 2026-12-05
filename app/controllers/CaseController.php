<?php
class CaseController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }
        $filters = array(
            'q' => trim((string)input('q', '')),
            'status' => trim((string)input('status', '')),
            'severity' => trim((string)input('severity', '')),
        );
        $allowedStatus = array('Open', 'In Progress', 'Closed');
        $allowedSeverity = array('High', 'Medium', 'Low');
        if (!in_array($filters['status'], $allowedStatus, true)) { $filters['status'] = ''; }
        if (!in_array($filters['severity'], $allowedSeverity, true)) { $filters['severity'] = ''; }

        $paginator = model('Case')->paginateCases(15, null, 'page', $filters);
        $summary = model('Case')->getSummary();
        $data = array(
            'title' => 'Care Cases | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'cases',
            'cases' => $paginator->items(),
            'paginator' => $paginator,
            'filters' => $filters,
            'summary' => $summary,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('case/index', $data, 'layouts/main');
    }

    function generate()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('cases.index')); return; }
        $result = model('Case')->generateFromAlerts();
        $created = (is_array($result) && isset($result['created'])) ? (int)$result['created'] : 0;
        session()->flash('message', $created > 0 ? ('Generated ' . $created . ' new care case(s) from alerts.') : 'No new care cases to generate.');
        session()->flash('messageType', 'success');
        redirect(route('cases.index'));
    }

    function update($id)
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('cases.index')); return; }
        $id = (int)$id;
        $data = array(
            'status' => input('status', 'Open'),
            'outcome' => input('outcome', ''),
            'notes' => input('notes', ''),
            'due_date' => input('due_date', ''),
        );
        $ok = model('Case')->updateCase($id, $data);
        session()->flash('message', $ok ? 'Case updated.' : 'Could not update case.');
        session()->flash('messageType', $ok ? 'success' : 'danger');
        redirect(route('cases.index'));
    }
}
