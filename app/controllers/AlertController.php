<?php
class AlertController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $filters = array(
            'q' => trim((string)input('q', '')),
            'type' => trim((string)input('type', '')),
        );
        $allowed = array('Pregnancy', 'Sanitation', 'Water', 'Immunization', 'Hospitalization', 'Death');
        if (!in_array($filters['type'], $allowed, true)) { $filters['type'] = ''; }

        $model = model('Alert');
        $alerts = $model->getAlerts($filters);
        $summary = $model->getSummary();
        $riskRows = model('Risk')->getHouseholdRiskSummaries(array('q' => $filters['q']));
        $riskSummary = model('Risk')->getSummary();

        $data = array(
            'title' => 'At-Risk Alerts | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'alerts',
            'alerts' => $alerts,
            'summary' => $summary,
            'riskRows' => $riskRows,
            'riskSummary' => $riskSummary,
            'filters' => $filters,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('alert/index', $data, 'layouts/main');
    }

    function snapshot()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('alerts.index')); return; }
        $result = model('Risk')->snapshotCurrentRisks();
        $saved = (is_array($result) && isset($result['saved'])) ? (int)$result['saved'] : 0;
        session()->flash('message', 'Risk snapshot saved for ' . $saved . ' household(s). Trends will compare against previous snapshots.');
        session()->flash('messageType', 'success');
        redirect(route('alerts.index'));
    }
}
