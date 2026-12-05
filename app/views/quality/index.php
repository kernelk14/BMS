<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'status' => '', 'severity' => '');
$summary = isset($summary) && is_array($summary) ? $summary : array('open' => 0, 'high' => 0, 'resolved' => 0);
$issues = isset($issues) && is_array($issues) ? $issues : array();
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Data Quality Intelligence</h1>
        <p class="text-muted small mb-0">Detect inconsistent/missing records and track resolution.</p>
    </div>
    <form method="post" action="<?php echo escape(route('quality.scan')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Run Scan</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Open issues</div><div class="fs-3 fw-semibold"><?php echo escape(isset($summary['open']) ? $summary['open'] : 0); ?></div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm border-start border-4 border-danger"><div class="card-body"><div class="text-muted small">High severity (open)</div><div class="fs-3 fw-semibold text-danger"><?php echo escape(isset($summary['high']) ? $summary['high'] : 0); ?></div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm border-start border-4 border-success"><div class="card-body"><div class="text-muted small">Resolved</div><div class="fs-3 fw-semibold text-success"><?php echo escape(isset($summary['resolved']) ? $summary['resolved'] : 0); ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('quality.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Issue title, details, key">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (array('Open','Resolved') as $opt): ?><option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['status'])?$filters['status']:'')===$opt)?'selected':''; ?>><?php echo escape($opt); ?></option><?php endforeach; ?>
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
                <a href="<?php echo escape(route('quality.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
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
                    <th>Issue</th>
                    <th>Details</th>
                    <th>Detected</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($issues)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No issues found. Run a scan to detect data quality issues.</td></tr>
                <?php else: ?>
                    <?php foreach ($issues as $i): ?>
                        <?php
                            $status = isset($i['status']) ? $i['status'] : 'Open';
                            $sev = isset($i['severity']) ? $i['severity'] : 'Medium';
                            $sevBadge = 'text-bg-secondary';
                            if ($sev === 'High') { $sevBadge = 'text-bg-danger'; }
                            elseif ($sev === 'Medium') { $sevBadge = 'text-bg-warning'; }
                        ?>
                        <tr>
                            <td class="ps-3"><?php if ($status === 'Resolved'): ?><span class="badge text-bg-success">Resolved</span><?php else: ?><span class="badge text-bg-warning">Open</span><?php endif; ?></td>
                            <td><span class="badge <?php echo $sevBadge; ?>"><?php echo escape($sev); ?></span></td>
                            <td><?php echo escape(isset($i['household_no']) && $i['household_no'] !== '' ? $i['household_no'] : '-'); ?></td>
                            <td class="fw-medium"><?php echo escape(isset($i['title']) ? $i['title'] : ''); ?></td>
                            <td class="small text-muted"><?php echo escape(isset($i['details']) ? $i['details'] : ''); ?></td>
                            <td class="small"><?php echo escape(isset($i['detected_at']) ? $i['detected_at'] : ''); ?></td>
                            <td class="text-end pe-3">
                                <?php if ($status === 'Resolved'): ?>
                                    <form method="post" action="<?php echo escape(route('quality.reopen', array(isset($i['issue_id']) ? $i['issue_id'] : 0))); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Reopen</button>
                                    </form>
                                <?php else: ?>
                                    <div class="d-inline-flex gap-1">
                                        <?php if (!empty($i['household_id'])): ?><a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('household.show', array((int)$i['household_id']))); ?>">Household</a><?php endif; ?>
                                        <form method="post" action="<?php echo escape(route('quality.resolve', array(isset($i['issue_id']) ? $i['issue_id'] : 0))); ?>" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success">Resolve</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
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
