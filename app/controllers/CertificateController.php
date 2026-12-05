<?php
class CertificateController extends AppController
{
    function index()
    {
        if (!$this->requireAuth()) { return; }
        $filters = array(
            'q' => trim((string)input('q', '')),
            'certificate_type' => trim((string)input('certificate_type', '')),
        );
        $allowed = array('Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency');
        if (!in_array($filters['certificate_type'], $allowed, true)) { $filters['certificate_type'] = ''; }

        $paginator = model('Certificate')->paginateCertificates(15, null, 'page', $filters);
        $data = array(
            'title' => 'Certificates | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'certificates',
            'certificates' => $paginator->items(),
            'paginator' => $paginator,
            'filters' => $filters,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('certificate/index', $data, 'layouts/main');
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
            'title' => 'Issue Certificate | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'certificates',
            'households' => $households,
            'members' => $members,
            'selected_household_id' => $selectedHouseholdId,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'danger'),
        );
        $this->renderLayout('certificate/create', $data, 'layouts/main');
    }

    function store()
    {
        if (!$this->requireAuth()) { return; }
        if (!is_post()) { redirect(route('certificates.create')); return; }
        $payload = array(
            'household_id' => input('household_id', 0),
            'member_id' => input('member_id', 0),
            'certificate_type' => input('certificate_type', ''),
            'purpose' => input('purpose', ''),
            'issued_by' => session_get('uname', ''),
            'remarks' => input('remarks', ''),
        );
        $result = model('Certificate')->createCertificate($payload);
        if (is_array($result) && !empty($result['ok'])) {
            session()->flash('message', 'Certificate issued successfully.');
            session()->flash('messageType', 'success');
            redirect(route('certificates.show', array(isset($result['id']) ? $result['id'] : 0)));
            return;
        }
        $msg = (is_array($result) && isset($result['message'])) ? $result['message'] : 'Could not issue certificate.';
        session()->flash('message', $msg);
        session()->flash('messageType', 'danger');
        redirect(route('certificates.create') . '?household_id=' . urlencode((string)(int)$payload['household_id']));
    }

    function show($id)
    {
        if (!$this->requireAuth()) { return; }
        $cert = model('Certificate')->get((int)$id);
        if (!$cert) { abort(404); return; }
        $data = array(
            'title' => 'Certificate Details | Barangay Management System',
            'username' => session_get('uname', 'USER'),
            'active' => 'certificates',
            'cert' => $cert,
            'message' => session()->getFlash('message', ''),
            'messageType' => session()->getFlash('messageType', 'success'),
        );
        $this->renderLayout('certificate/show', $data, 'layouts/main');
    }

    function print_view($id)
    {
        if (!$this->requireAuth()) { return; }
        $cert = model('Certificate')->get((int)$id);
        if (!$cert) { abort(404); return; }
        view('certificate/print', array('cert' => $cert));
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
