<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'status' => '', 'severity' => '');
$summary = isset($summary) && is_array($summary) ? $summary : array('open' => 0, 'in_progress' => 0, 'closed' => 0, 'overdue' => 0);
$cases = isset($cases) && is_array($cases) ? $cases : array();
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Care-Path Cases</h1>
        <p class="text-muted small mb-0">Auto-tracked cases from alerts with recommended actions, due dates, and outcomes.</p>
    </div>
    <form method="post" action="<?php echo escape(route('cases.generate')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Generate from Alerts</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Open</div><div class="fs-3 fw-semibold"><?php echo escape(isset($summary['open']) ? $summary['open'] : 0); ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">In Progress</div><div class="fs-3 fw-semibold text-primary"><?php echo escape(isset($summary['in_progress']) ? $summary['in_progress'] : 0); ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm border-start border-4 border-danger"><div class="card-body"><div class="text-muted small">Overdue</div><div class="fs-3 fw-semibold text-danger"><?php echo escape(isset($summary['overdue']) ? $summary['overdue'] : 0); ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm border-start border-4 border-success"><div class="card-body"><div class="text-muted small">Closed</div><div class="fs-3 fw-semibold text-success"><?php echo escape(isset($summary['closed']) ? $summary['closed'] : 0); ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('cases.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Household, member, case type, title">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (array('Open','In Progress','Closed') as $opt): ?><option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['status'])?$filters['status']:'')===$opt)?'selected':''; ?>><?php echo escape($opt); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Severity</label>
                <select name="severity" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (array('High','Medium','Low') as $opt): ?><option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['severity'])?$filters['severity']:'')===$opt)?'selected':''; ?>><?php echo escape($opt); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <a href="<?php echo escape(route('cases.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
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
                    <th>Severity</th>
                    <th>Household</th>
                    <th>Case</th>
                    <th>Recommended action</th>
                    <th>Due</th>
                    <th style="min-width:260px;">Update</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cases)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No cases found. Use "Generate from Alerts" to create care cases.</td></tr>
                <?php else: ?>
                    <?php foreach ($cases as $c): ?>
                        <?php
                            $status = isset($c['status']) ? $c['status'] : 'Open';
                            $sev = isset($c['severity']) ? $c['severity'] : 'Medium';
                            $due = isset($c['due_date']) ? trim((string)$c['due_date']) : '';
                            $overdue = ($status !== 'Closed' && $due !== '' && strtotime($due) < strtotime(date('Y-m-d')));
                            $statusBadge = 'text-bg-warning';
                            if ($status === 'Closed') { $statusBadge = 'text-bg-success'; }
                            elseif ($status === 'In Progress') { $statusBadge = 'text-bg-primary'; }
                            elseif ($overdue) { $statusBadge = 'text-bg-danger'; }
                            $sevBadge = 'text-bg-secondary';
                            if ($sev === 'High') { $sevBadge = 'text-bg-danger'; }
                            elseif ($sev === 'Medium') { $sevBadge = 'text-bg-warning'; }
                        ?>
                        <tr>
                            <td class="ps-3"><span class="badge <?php echo $statusBadge; ?>"><?php echo escape($overdue && $status !== 'Closed' ? $status . ' (Overdue)' : $status); ?></span></td>
                            <td><span class="badge <?php echo $sevBadge; ?>"><?php echo escape($sev); ?></span></td>
                            <td>
                                <div><?php echo escape(isset($c['household_no']) ? $c['household_no'] : ''); ?></div>
                                <div class="small text-muted"><?php echo escape(isset($c['husband_name']) ? $c['husband_name'] : ''); ?></div>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo escape(isset($c['title']) ? $c['title'] : ''); ?></div>
                                <div class="small text-muted"><?php echo escape(isset($c['case_type']) ? $c['case_type'] : ''); ?></div>
                            </td>
                            <td class="small"><?php echo escape(isset($c['recommended_action']) ? $c['recommended_action'] : ''); ?></td>
                            <td><?php echo escape($due !== '' ? $due : '-'); ?></td>
                            <td>
                                <form method="post" action="<?php echo escape(route('cases.update', array(isset($c['case_id']) ? $c['case_id'] : 0))); ?>" class="d-flex flex-column gap-1">
                                    <?php echo csrf_field(); ?>
                                    <div class="d-flex gap-1">
                                        <select name="status" class="form-select form-select-sm">
                                            <?php foreach (array('Open','In Progress','Closed') as $opt): ?><option value="<?php echo escape($opt); ?>" <?php echo ($status===$opt)?'selected':''; ?>><?php echo escape($opt); ?></option><?php endforeach; ?>
                                        </select>
                                        <input type="date" name="due_date" class="form-control form-control-sm" value="<?php echo escape($due); ?>">
                                    </div>
                                    <input type="text" name="outcome" class="form-control form-control-sm" placeholder="Outcome (if closed)" value="<?php echo escape(isset($c['outcome']) ? $c['outcome'] : ''); ?>">
                                    <div class="d-flex gap-1">
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Notes" value="<?php echo escape(isset($c['notes']) ? $c['notes'] : ''); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                    </div>
                                </form>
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
