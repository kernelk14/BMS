<?php
class HomeController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $app = config('app');
        $data = array(
            'title' => isset($app['name']) ? $app['name'] : 'Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'home',
        );
        $this->renderLayout('home/index', $data, 'layouts/main');
    }
}
