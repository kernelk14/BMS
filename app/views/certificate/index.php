<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'certificate_type' => '');
$certificates = isset($certificates) && is_array($certificates) ? $certificates : array();
$types = array('Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency');
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Certificates</h1>
        <p class="text-muted small mb-0">Issue and track barangay certificates/clearances.</p>
    </div>
    <a href="<?php echo escape(route('certificates.create')); ?>" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Issue Certificate</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('certificates.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Control no., resident, household, purpose">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Type</label>
                <select name="certificate_type" class="form-select form-select-sm">
                    <option value="">All types</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?php echo escape($t); ?>" <?php echo ((isset($filters['certificate_type']) ? $filters['certificate_type'] : '') === $t) ? 'selected' : ''; ?>><?php echo escape($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <a href="<?php echo escape(route('certificates.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Control No.</th>
                    <th>Type</th>
                    <th>Resident</th>
                    <th>Household</th>
                    <th>Purpose</th>
                    <th>Issued</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($certificates)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No certificates found.</td></tr>
                <?php else: ?>
                    <?php foreach ($certificates as $c): ?>
                        <tr>
                            <td class="ps-3 fw-medium"><?php echo escape(isset($c['control_no']) ? $c['control_no'] : ''); ?></td>
                            <td><?php echo escape(isset($c['certificate_type']) ? $c['certificate_type'] : ''); ?></td>
                            <td><?php echo escape(isset($c['member_name']) && $c['member_name'] !== '' ? $c['member_name'] : (isset($c['husband_name']) ? $c['husband_name'] : '-')); ?></td>
                            <td><?php echo escape(isset($c['household_no']) ? $c['household_no'] : ''); ?></td>
                            <td><?php echo escape(isset($c['purpose']) ? $c['purpose'] : ''); ?></td>
                            <td><?php echo escape(isset($c['issued_at']) ? $c['issued_at'] : ''); ?></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('certificates.show', array(isset($c['certificate_id']) ? $c['certificate_id'] : 0))); ?>">View</a>
                                    <a class="btn btn-sm btn-outline-primary" target="_blank" href="<?php echo escape(route('certificates.print', array(isset($c['certificate_id']) ? $c['certificate_id'] : 0))); ?>">Print</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($paginator) && $paginator->hasPages()): ?>
        <div class="card-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Showing <?php echo escape($paginator->from()); ?>-<?php echo escape($paginator->to()); ?> of <?php echo escape($paginator->total()); ?></small>
            <div><?php echo $paginator->links(); ?></div>
        </div>
    <?php endif; ?>
</div>
