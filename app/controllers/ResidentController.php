<?php
class ResidentController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }

        $filters = array(
            'q' => trim((string)input('q', '')),
            'relationship' => trim((string)input('relationship', '')),
        );
        $allowed = array('Husband', 'Wife', 'Child', 'Other');
        if (!in_array($filters['relationship'], $allowed, true)) { $filters['relationship'] = ''; }

        $paginator = model('Resident')->paginateResidents(20, null, 'page', $filters);
        $data = array(
            'title' => 'Residents | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'residents',
            'paginator' => $paginator,
            'residents' => $paginator->items(),
            'filters' => $filters,
        );
        $this->renderLayout('resident/index', $data, 'layouts/main');
    }
}
