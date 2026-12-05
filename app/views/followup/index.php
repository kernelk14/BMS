<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'status' => '');
$summary = isset($summary) && is_array($summary) ? $summary : array('pending' => 0, 'overdue' => 0, 'done' => 0);
$followups = isset($followups) && is_array($followups) ? $followups : array();
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Visit / Follow-ups</h1>
        <p class="text-muted small mb-0">Track household visits and due follow-ups.</p>
    </div>
    <a href="<?php echo escape(route('followups.create')); ?>" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Add Follow-up</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Pending</div><div class="fs-3 fw-semibold"><?php echo escape(isset($summary['pending']) ? $summary['pending'] : 0); ?></div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm border-start border-4 border-danger"><div class="card-body"><div class="text-muted small">Overdue</div><div class="fs-3 fw-semibold text-danger"><?php echo escape(isset($summary['overdue']) ? $summary['overdue'] : 0); ?></div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm border-start border-4 border-success"><div class="card-body"><div class="text-muted small">Done</div><div class="fs-3 fw-semibold text-success"><?php echo escape(isset($summary['done']) ? $summary['done'] : 0); ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('followups.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Household no., member, findings">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (array('Pending','Overdue','Done') as $opt): ?>
                        <option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['status']) ? $filters['status'] : '') === $opt) ? 'selected' : ''; ?>><?php echo escape($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <a href="<?php echo escape(route('followups.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Status</th>
                    <th>Household</th>
                    <th>Head</th>
                    <th>Member</th>
                    <th>Visit Date</th>
                    <th>Next Visit</th>
                    <th>Findings</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($followups)): ?>
                    <tr><td colspan="8" class="text-muted p-3">No follow-ups found.</td></tr>
                <?php else: ?>
                    <?php foreach ($followups as $f): ?>
                        <?php
                            $status = isset($f['status']) ? $f['status'] : 'Pending';
                            $next = isset($f['next_visit_date']) ? trim((string)$f['next_visit_date']) : '';
                            $isOverdue = ($status === 'Pending' && $next !== '' && strtotime($next) < strtotime(date('Y-m-d')));
                            $badge = 'text-bg-secondary';
                            $label = $status;
                            if ($status === 'Done') { $badge = 'text-bg-success'; }
                            elseif ($isOverdue) { $badge = 'text-bg-danger'; $label = 'Overdue'; }
                            elseif ($status === 'Pending') { $badge = 'text-bg-warning'; }
                        ?>
                        <tr>
                            <td class="ps-3"><span class="badge <?php echo $badge; ?>"><?php echo escape($label); ?></span></td>
                            <td><?php echo escape(isset($f['household_no']) ? $f['household_no'] : ''); ?></td>
                            <td><?php echo escape(isset($f['husband_name']) ? $f['husband_name'] : ''); ?></td>
                            <td><?php echo escape(isset($f['member_name']) && $f['member_name'] !== '' ? $f['member_name'] : '-'); ?></td>
                            <td><?php echo escape(isset($f['visit_date']) ? $f['visit_date'] : ''); ?></td>
                            <td><?php echo escape($next !== '' ? $next : '-'); ?></td>
                            <td><?php echo escape(isset($f['findings']) ? $f['findings'] : ''); ?></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('household.show', array(isset($f['household_id']) ? $f['household_id'] : 0))); ?>">Household</a>
                                    <?php if ($status !== 'Done'): ?>
                                        <form method="post" action="<?php echo escape(route('followups.done', array(isset($f['followup_id']) ? $f['followup_id'] : 0))); ?>" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success">Mark done</button>
                                        </form>
                                    <?php endif; ?>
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
