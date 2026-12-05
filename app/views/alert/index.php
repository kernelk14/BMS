<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'type' => '');
$summary = isset($summary) && is_array($summary) ? $summary : array('total' => 0, 'high' => 0, 'medium' => 0, 'low' => 0, 'by_type' => array());
$alerts = isset($alerts) && is_array($alerts) ? $alerts : array();
$riskRows = isset($riskRows) && is_array($riskRows) ? $riskRows : array();
$riskSummary = isset($riskSummary) && is_array($riskSummary) ? $riskSummary : array('households' => 0, 'high' => 0, 'medium' => 0, 'low' => 0, 'rising' => 0);
$types = array('Pregnancy', 'Sanitation', 'Water', 'Immunization', 'Hospitalization', 'Death');
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">At-Risk Alerts & Predictive Risk</h1>
        <p class="text-muted small mb-0">Rule alerts + weighted household risk scoring with trend snapshots.</p>
    </div>
    <div class="d-flex gap-2">
        <form method="post" action="<?php echo escape(route('alerts.snapshot')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Save Risk Snapshot</button>
        </form>
        <form method="post" action="<?php echo escape(route('cases.generate')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Generate Care Cases</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">At-risk households</div><div class="fs-3 fw-semibold"><?php echo escape(isset($riskSummary['households']) ? $riskSummary['households'] : 0); ?></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm border-start border-4 border-danger"><div class="card-body"><div class="text-muted small">High risk / Rising</div><div class="fs-3 fw-semibold text-danger"><?php echo escape(isset($riskSummary['high']) ? $riskSummary['high'] : 0); ?> <span class="fs-6 text-muted">/ <?php echo escape(isset($riskSummary['rising']) ? $riskSummary['rising'] : 0); ?> rising</span></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm border-start border-4 border-warning"><div class="card-body"><div class="text-muted small">Medium risk</div><div class="fs-3 fw-semibold text-warning"><?php echo escape(isset($riskSummary['medium']) ? $riskSummary['medium'] : 0); ?></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm border-start border-4 border-secondary"><div class="card-body"><div class="text-muted small">Alert rules triggered</div><div class="fs-3 fw-semibold"><?php echo escape(isset($summary['total']) ? $summary['total'] : 0); ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Predictive household risk (explainable)</span>
        <span class="small text-muted">Compare snapshots to see rising/falling trends</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Household</th>
                    <th>Head</th>
                    <th>Risk</th>
                    <th>Score</th>
                    <th>Trend</th>
                    <th>Why</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($riskRows)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No at-risk households found.</td></tr>
                <?php else: ?>
                    <?php foreach ($riskRows as $r): ?>
                        <?php
                            $lvl = isset($r['risk_level']) ? $r['risk_level'] : 'Low';
                            $badge = 'text-bg-secondary';
                            if ($lvl === 'High') { $badge = 'text-bg-danger'; }
                            elseif ($lvl === 'Medium') { $badge = 'text-bg-warning'; }
                            elseif ($lvl === 'Low') { $badge = 'text-bg-info'; }
                            $trend = isset($r['trend']) ? $r['trend'] : 'new';
                            $trendLabel = ucfirst($trend);
                            $trendBadge = 'text-bg-light border';
                            if ($trend === 'rising') { $trendBadge = 'text-bg-danger'; }
                            elseif ($trend === 'falling') { $trendBadge = 'text-bg-success'; }
                            elseif ($trend === 'stable') { $trendBadge = 'text-bg-secondary'; }
                            $prev = isset($r['previous_score']) ? $r['previous_score'] : null;
                        ?>
                        <tr>
                            <td class="ps-3"><?php echo escape(isset($r['household_no']) ? $r['household_no'] : ''); ?></td>
                            <td><?php echo escape(isset($r['husband_name']) ? $r['husband_name'] : ''); ?></td>
                            <td><span class="badge <?php echo $badge; ?>"><?php echo escape($lvl); ?></span></td>
                            <td class="fw-semibold"><?php echo escape(isset($r['risk_score']) ? $r['risk_score'] : 0); ?><?php if ($prev !== null): ?><span class="text-muted fw-normal small"> (prev <?php echo escape($prev); ?>)</span><?php endif; ?></td>
                            <td><span class="badge <?php echo $trendBadge; ?>"><?php echo escape($trendLabel); ?></span></td>
                            <td class="small"><?php echo escape(isset($r['reason_summary']) ? $r['reason_summary'] : ''); ?></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('household.show', array(isset($r['household_id']) ? $r['household_id'] : 0))); ?>">Household</a>
                                    <a class="btn btn-sm btn-outline-primary" href="<?php echo escape(route('followups.create') . '?household_id=' . urlencode((string)(isset($r['household_id']) ? $r['household_id'] : 0))); ?>">Follow-up</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('alerts.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small mb-1">Search alerts</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Household no., head name, member, message">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Alert type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All types</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?php echo escape($t); ?>" <?php echo ((isset($filters['type']) ? $filters['type'] : '') === $t) ? 'selected' : ''; ?>><?php echo escape($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <a href="<?php echo escape(route('alerts.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold">Alert details (rule-based)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Severity</th>
                    <th>Type</th>
                    <th>Household</th>
                    <th>Head</th>
                    <th>Member</th>
                    <th>Alert</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($alerts)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No alerts found.</td></tr>
                <?php else: ?>
                    <?php foreach ($alerts as $a): ?>
                        <?php
                            $sev = isset($a['severity']) ? $a['severity'] : 'low';
                            $badge = 'text-bg-secondary';
                            if ($sev === 'high') { $badge = 'text-bg-danger'; }
                            elseif ($sev === 'medium') { $badge = 'text-bg-warning'; }
                        ?>
                        <tr>
                            <td class="ps-3"><span class="badge <?php echo $badge; ?>"><?php echo escape(ucfirst($sev)); ?></span></td>
                            <td><?php echo escape(isset($a['type']) ? $a['type'] : ''); ?></td>
                            <td><?php echo escape(isset($a['household_no']) ? $a['household_no'] : ''); ?></td>
                            <td><?php echo escape(isset($a['husband_name']) ? $a['husband_name'] : ''); ?></td>
                            <td><?php echo escape(isset($a['member_name']) && $a['member_name'] !== '' ? $a['member_name'] : '-'); ?></td>
                            <td><?php echo escape(isset($a['message']) ? $a['message'] : ''); ?></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('household.show', array(isset($a['household_id']) ? $a['household_id'] : 0))); ?>">Household</a>
                                    <a class="btn btn-sm btn-outline-primary" href="<?php echo escape(route('followups.create') . '?household_id=' . urlencode((string)(isset($a['household_id']) ? $a['household_id'] : 0))); ?>">Follow-up</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
