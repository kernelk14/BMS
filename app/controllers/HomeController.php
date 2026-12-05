<?php
class HomeController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $app = config('app');
        $stats = model('Household')->getDashboardStats();
        $alertSummary = model('Alert')->getSummary();
        $followupSummary = model('Followup')->getSummary();
        $riskSummary = model('Risk')->getSummary();
        $caseSummary = model('Case')->getSummary();
        $qualitySummary = model('DataQuality')->getSummary();
        $data = array(
            'title' => isset($app['name']) ? $app['name'] : 'Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'home',
            'stats' => $stats,
            'alertSummary' => $alertSummary,
            'followupSummary' => $followupSummary,
            'riskSummary' => $riskSummary,
            'caseSummary' => $caseSummary,
            'qualitySummary' => $qualitySummary,
        );
        $this->renderLayout('home/index', $data, 'layouts/main');
    }
}
