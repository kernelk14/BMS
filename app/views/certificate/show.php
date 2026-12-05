<?php $c = isset($cert) && is_array($cert) ? $cert : array(); ?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <a href="<?php echo escape(route('certificates.index')); ?>" class="text-decoration-none small">&larr; Back to Certificates</a>
        <h1 class="h3 fw-semibold mb-0 mt-1">Certificate Details</h1>
    </div>
    <a class="btn btn-sm btn-outline-primary" target="_blank" href="<?php echo escape(route('certificates.print', array(isset($c['certificate_id']) ? $c['certificate_id'] : 0))); ?>"><i class="bi bi-printer me-1"></i>Print</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">Control No.</div><div class="fw-semibold"><?php echo escape(isset($c['control_no']) ? $c['control_no'] : ''); ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Type</div><div class="fw-semibold"><?php echo escape(isset($c['certificate_type']) ? $c['certificate_type'] : ''); ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Issued At</div><div><?php echo escape(isset($c['issued_at']) ? $c['issued_at'] : ''); ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Resident</div><div><?php echo escape(isset($c['member_name']) && $c['member_name'] !== '' ? $c['member_name'] : (isset($c['husband_name']) ? $c['husband_name'] : '-')); ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Household No.</div><div><?php echo escape(isset($c['household_no']) ? $c['household_no'] : ''); ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Issued By</div><div><?php echo escape(isset($c['issued_by']) && $c['issued_by'] !== '' ? $c['issued_by'] : '-'); ?></div></div>
            <div class="col-12"><div class="text-muted small">Purpose</div><div><?php echo escape(isset($c['purpose']) ? $c['purpose'] : ''); ?></div></div>
            <div class="col-12"><div class="text-muted small">Remarks</div><div><?php echo escape(isset($c['remarks']) && $c['remarks'] !== '' ? $c['remarks'] : '-'); ?></div></div>
        </div>
    </div>
</div>
