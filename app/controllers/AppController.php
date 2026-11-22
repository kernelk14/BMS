<?php
class AppController extends Core_Controller
{
    function requireAuth()
    {
        if (!auth_check()) {
            redirect(url('/'));
            return false;
        }
        return true;
    }

    function renderLayout($template, $data = null, $layout = null)
    {
        if ($data === null) { $data = array(); }
        if ($layout === null) { $layout = 'layouts/main'; }
        $data['content'] = $this->render($template, $data);
        $this->view($layout, $data);
    }
}
