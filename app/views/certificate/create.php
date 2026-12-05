<?php
$households = isset($households) && is_array($households) ? $households : array();
$members = isset($members) && is_array($members) ? $members : array();
$selectedHouseholdId = isset($selected_household_id) ? (int)$selected_household_id : 0;
$types = array('Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency');
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-semibold mb-0">Issue Certificate</h1>
        <p class="text-muted small mb-0">Generate a barangay certificate with control number.</p>
    </div>
    <a href="<?php echo escape(route('certificates.index')); ?>" class="btn btn-outline-secondary btn-sm">Back to list</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('certificates.create')); ?>" class="mb-3">
            <label class="form-label">Household (load residents)</label>
            <div class="d-flex gap-2">
                <select name="household_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Select household</option>
                    <?php foreach ($households as $h): ?>
                        <?php $hid = isset($h['id']) ? (int)$h['id'] : (int)(isset($h['household_id']) ? $h['household_id'] : 0); ?>
                        <option value="<?php echo escape($hid); ?>" <?php echo ($selectedHouseholdId === $hid) ? 'selected' : ''; ?>>
                            <?php echo escape(isset($h['household_no']) ? $h['household_no'] : ''); ?><?php $hn = isset($h['husband_name']) ? trim((string)$h['husband_name']) : ''; echo $hn !== '' ? ' - ' . escape($hn) : ''; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline-secondary">Load</button>
            </div>
        </form>

        <form method="post" action="<?php echo escape(route('certificates.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="household_id" value="<?php echo escape($selectedHouseholdId); ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Certificate type <span class="text-danger">*</span></label>
                    <select name="certificate_type" class="form-select" required>
                        <option value="">Select type</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?php echo escape($t); ?>"><?php echo escape($t); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Resident (optional)</label>
                    <select name="member_id" class="form-select" <?php echo $selectedHouseholdId <= 0 ? 'disabled' : ''; ?>>
                        <option value="">Household head / not specific</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?php echo escape(isset($m['member_id']) ? $m['member_id'] : 0); ?>">
                                <?php echo escape(isset($m['full_name']) ? $m['full_name'] : ''); ?><?php $rel = isset($m['relationship']) ? trim((string)$m['relationship']) : ''; echo $rel !== '' ? ' (' . escape($rel) . ')' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Select a household above to load residents.</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Purpose <span class="text-danger">*</span></label>
                    <input type="text" name="purpose" class="form-control" required placeholder="e.g. Employment requirement, school requirement, financial assistance">
                </div>
                <div class="col-12">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="3" placeholder="Optional remarks"></textarea>
                </div>
            </div>
            <?php if ($selectedHouseholdId <= 0): ?><div class="text-danger small mt-3">Select a household above before issuing a certificate.</div><?php endif; ?>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?php echo escape(route('certificates.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn text-white" style="background-color:#800020;border-color:#800020;" <?php echo $selectedHouseholdId <= 0 ? 'disabled' : ''; ?>>Issue Certificate</button>
            </div>
        </form>
    </div>
</div>
