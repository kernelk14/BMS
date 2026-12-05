<?php
$households = isset($households) && is_array($households) ? $households : array();
$members = isset($members) && is_array($members) ? $members : array();
$selectedHouseholdId = isset($selected_household_id) ? (int)$selected_household_id : 0;
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-semibold mb-0">Add Follow-up</h1>
        <p class="text-muted small mb-0">Record a household visit and schedule the next follow-up.</p>
    </div>
    <a href="<?php echo escape(route('followups.index')); ?>" class="btn btn-outline-secondary btn-sm">Back to list</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('followups.create')); ?>" class="mb-3">
            <label class="form-label">Household (load members)</label>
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
            <div class="form-text">Select a household to load its members (optional).</div>
        </form>

        <form method="post" action="<?php echo escape(route('followups.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="household_id" value="<?php echo escape($selectedHouseholdId); ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Household <span class="text-danger">*</span></label>
                    <select class="form-select" disabled>
                        <option value=""><?php echo $selectedHouseholdId > 0 ? 'Selected above' : 'Select household above first'; ?></option>
                        <?php foreach ($households as $h): ?>
                            <?php $hid = isset($h['id']) ? (int)$h['id'] : (int)(isset($h['household_id']) ? $h['household_id'] : 0); ?>
                            <option value="<?php echo escape($hid); ?>" <?php echo ($selectedHouseholdId === $hid) ? 'selected' : ''; ?>><?php echo escape(isset($h['household_no']) ? $h['household_no'] : ''); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($selectedHouseholdId <= 0): ?><div class="text-danger small mt-1">Select a household above before saving.</div><?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Resident (optional)</label>
                    <select name="member_id" class="form-select" <?php echo $selectedHouseholdId <= 0 ? 'disabled' : ''; ?>>
                        <option value="">Whole household / not specific</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?php echo escape(isset($m['member_id']) ? $m['member_id'] : 0); ?>">
                                <?php echo escape(isset($m['full_name']) ? $m['full_name'] : ''); ?><?php $rel = isset($m['relationship']) ? trim((string)$m['relationship']) : ''; echo $rel !== '' ? ' (' . escape($rel) . ')' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Visit date <span class="text-danger">*</span></label>
                    <input type="date" name="visit_date" class="form-control" value="<?php echo escape(date('Y-m-d')); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Next visit date</label>
                    <input type="date" name="next_visit_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Pending" selected>Pending</option>
                        <option value="Done">Done</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Findings / notes</label>
                    <textarea name="findings" class="form-control" rows="4" placeholder="Visit findings, actions taken, needs follow-up..."></textarea>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?php echo escape(route('followups.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn text-white" style="background-color:#800020;border-color:#800020;" <?php echo $selectedHouseholdId <= 0 ? 'disabled' : ''; ?>>Save Follow-up</button>
            </div>
        </form>
    </div>
</div>
