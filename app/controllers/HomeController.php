<?php
class HomeController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $app = config('app');
        $stats = model('Household')->getDashboardStats();
        $data = array(
            'title' => isset($app['name']) ? $app['name'] : 'Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'home',
            'stats' => $stats,
        );
        $this->renderLayout('home/index', $data, 'layouts/main');
    }
}
