<?php
class QualityController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }
        $filters = array(
            'q' => trim((string)input('q', '')),
            'status' => trim((string)input('status', '')),
            'severity' => trim((string)input('severity', '')),
        );
        $allowedStatus = array('Open', 'Resolved');
        $allowedSeverity = array('High', 'Medium', 'Low');
        if (!in_array($filters['status'], $allowedStatus, true)) { $filters['status'] = ''; }
        if (!in_array($filters['severity'], $allowedSeverity, true)) { $filters['severity'] = ''; }

        $paginator = model('DataQuality')->paginateIssues(20, null, 'page', $filters);
        $summary = model('DataQuality')->getSummary();
        $data = array(
            'title' => 'Data Quality | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'quality',
            'issues' => $paginator->items(),
            'paginator' => $paginator,
            'filters' => $filters,
            'summary' => $summary,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('quality/index', $data, 'layouts/main');
    }

    function scan()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('quality.index')); return; }
        $result = model('DataQuality')->scan();
        $found = (is_array($result) && isset($result['found'])) ? (int)$result['found'] : 0;
        session()->flash('message', 'Scan complete. Open issues detected/updated: ' . $found . '.');
        session()->flash('messageType', 'success');
        redirect(route('quality.index'));
    }

    function resolve($id)
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('quality.index')); return; }
        $ok = model('DataQuality')->resolve((int)$id);
        session()->flash('message', $ok ? 'Issue marked as resolved.' : 'Could not update issue.');
        session()->flash('messageType', $ok ? 'success' : 'danger');
        redirect(route('quality.index'));
    }

    function reopen($id)
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('quality.index')); return; }
        $ok = model('DataQuality')->reopen((int)$id);
        session()->flash('message', $ok ? 'Issue reopened.' : 'Could not update issue.');
        session()->flash('messageType', $ok ? 'success' : 'danger');
        redirect(route('quality.index'));
    }
}
