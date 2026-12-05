<?php
$stats = isset($stats) && is_array($stats) ? $stats : array();
$totals = isset($stats['totals']) && is_array($stats['totals']) ? $stats['totals'] : array();
$utilities = isset($stats['utilities']) && is_array($stats['utilities']) ? $stats['utilities'] : array();
$avg = isset($stats['avg_members_per_household']) ? $stats['avg_members_per_household'] : 0;
$householdCount = isset($totals['households']) ? (int)$totals['households'] : 0;
$meralcoCount = isset($utilities['meralco']) ? (int)$utilities['meralco'] : 0;
$telephoneCount = isset($utilities['telephone']) ? (int)$utilities['telephone'] : 0;
$meralcoPct = $householdCount > 0 ? round(($meralcoCount / $householdCount) * 100) : 0;
$telephonePct = $householdCount > 0 ? round(($telephoneCount / $householdCount) * 100) : 0;

$kpis = array(
    array('label' => 'Households', 'value' => isset($totals['households']) ? $totals['households'] : 0, 'icon' => 'bi-houses', 'color' => '#800020', 'bg' => '#f9f1f3'),
    array('label' => 'Families', 'value' => isset($totals['families']) ? $totals['families'] : 0, 'icon' => 'bi-people', 'color' => '#2b6da8', 'bg' => '#f2f7fb'),
    array('label' => 'Residents', 'value' => isset($totals['residents']) ? $totals['residents'] : 0, 'icon' => 'bi-person-vcard', 'color' => '#2f7d66', 'bg' => '#f2f8f6'),
    array('label' => 'Avg. members / household', 'value' => $avg, 'icon' => 'bi-bar-chart', 'color' => '#b7791f', 'bg' => '#fbf7f0'),
);

$records = array(
    array('label' => 'Pregnant', 'value' => isset($totals['pregnant']) ? $totals['pregnant'] : 0, 'icon' => 'bi-heart-pulse', 'color' => '#c0566a'),
    array('label' => 'Family planning', 'value' => isset($totals['family_planning']) ? $totals['family_planning'] : 0, 'icon' => 'bi-clipboard2-pulse', 'color' => '#5a7a52'),
    array('label' => 'Hospitalizations', 'value' => isset($totals['hospitalizations']) ? $totals['hospitalizations'] : 0, 'icon' => 'bi-hospital', 'color' => '#c06a3a'),
    array('label' => 'Deaths', 'value' => isset($totals['deaths']) ? $totals['deaths'] : 0, 'icon' => 'bi-file-medical', 'color' => '#6c757d'),
);

$alertSummary = isset($alertSummary) && is_array($alertSummary) ? $alertSummary : array('total' => 0, 'high' => 0, 'medium' => 0, 'low' => 0);
$followupSummary = isset($followupSummary) && is_array($followupSummary) ? $followupSummary : array('pending' => 0, 'overdue' => 0, 'done' => 0);
$riskSummary = isset($riskSummary) && is_array($riskSummary) ? $riskSummary : array('households' => 0, 'high' => 0, 'medium' => 0, 'low' => 0, 'rising' => 0);
$caseSummary = isset($caseSummary) && is_array($caseSummary) ? $caseSummary : array('open' => 0, 'in_progress' => 0, 'closed' => 0, 'overdue' => 0);
$qualitySummary = isset($qualitySummary) && is_array($qualitySummary) ? $qualitySummary : array('open' => 0, 'high' => 0, 'resolved' => 0);

$breakdowns = array(
    array('title' => 'House status', 'key' => 'house_status', 'bar' => '#800020'),
    array('title' => 'Dwelling type', 'key' => 'dwelling_type', 'bar' => '#2b6da8'),
    array('title' => 'Immunization', 'key' => 'immunization', 'bar' => '#2f7d66'),
    array('title' => 'Water sources', 'key' => 'water_sources', 'bar' => '#3a8f9c'),
    array('title' => 'Food production', 'key' => 'food_production', 'bar' => '#b7791f'),
);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-4">
    <div>
        <h1 class="h3 fw-semibold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Barangay overview <span class="mx-1">&middot;</span> <?php echo escape(date('F j, Y')); ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($kpis as $kpi): ?>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm" style="border-top: 3px solid <?php echo $kpi['color']; ?> !important;">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="text-muted small mb-1"><?php echo escape($kpi['label']); ?></div>
                        <div class="fs-3 fw-semibold lh-1" style="color:#2d2d2d;"><?php echo escape($kpi['value']); ?></div>
                    </div>
                    <div class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;background:<?php echo $kpi['bg']; ?>;color:<?php echo $kpi['color']; ?>;">
                        <i class="bi <?php echo escape($kpi['icon']); ?>" style="font-size:1.1rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">Utilities coverage</span>
                <span class="small text-muted"><?php echo escape($householdCount); ?> households</span>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-medium">Meralco (electricity)</span>
                        <span class="small text-muted"><?php echo escape($meralcoCount); ?> / <?php echo escape($householdCount); ?> <span class="fw-semibold" style="color:#800020;"><?php echo escape($meralcoPct); ?>%</span></span>
                    </div>
                    <div class="progress" style="height:8px;background-color:#f0e8ea;">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo escape($meralcoPct); ?>%; background-color:#800020;" aria-valuenow="<?php echo escape($meralcoPct); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-medium">Telephone</span>
                        <span class="small text-muted"><?php echo escape($telephoneCount); ?> / <?php echo escape($householdCount); ?> <span class="fw-semibold" style="color:#800020;"><?php echo escape($telephonePct); ?>%</span></span>
                    </div>
                    <div class="progress" style="height:8px;background-color:#f0e8ea;">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo escape($telephonePct); ?>%; background-color:#800020;" aria-valuenow="<?php echo escape($telephonePct); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($breakdowns as $b): ?>
            <?php
                $rows = isset($stats[$b['key']]) && is_array($stats[$b['key']]) ? $stats[$b['key']] : array();
                $breakdownTotal = 0;
                foreach ($rows as $r) { $breakdownTotal += isset($r['c']) ? (int)$r['c'] : 0; }
            ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold"><?php echo escape($b['title']); ?></span>
                        <span class="badge rounded-pill text-bg-light border fw-normal"><?php echo escape($breakdownTotal); ?></span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($rows)): ?>
                            <p class="text-muted small mb-0">No data available.</p>
                        <?php else: ?>
                            <?php foreach ($rows as $idx => $r): ?>
                            <?php
                                $label = isset($r['label']) ? trim((string)$r['label']) : '';
                                if ($label === '') { $label = 'Unspecified'; }
                                $count = isset($r['c']) ? (int)$r['c'] : 0;
                                $pct = $breakdownTotal > 0 ? round(($count / $breakdownTotal) * 100) : 0;
                            ?>
                            <div class="<?php echo $idx < count($rows) - 1 ? 'mb-3' : ''; ?>">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-body"><?php echo escape($label); ?></span>
                                    <span class="text-muted"><?php echo escape($count); ?> <span class="ms-1" style="min-width:2.5rem;display:inline-block;text-align:right;"><?php echo escape($pct); ?>%</span></span>
                                </div>
                                <div class="progress" style="height:6px;background-color:#eef1f4;">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo escape($pct); ?>%; background-color: <?php echo $b['bar']; ?>;" aria-valuenow="<?php echo escape($pct); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <span class="fw-semibold">Health &amp; planning</span>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($records as $rec): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded" style="width:30px;height:30px;background:#f7f7f8;color:<?php echo $rec['color']; ?>;">
                            <i class="bi <?php echo escape($rec['icon']); ?>"></i>
                        </span>
                        <span class="small"><?php echo escape($rec['label']); ?></span>
                    </div>
                    <span class="fw-semibold"><?php echo escape($rec['value']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Risk &amp; care workflow</span>
                <a href="<?php echo escape(route('alerts.index')); ?>" class="small text-decoration-none">Open</a>
            </div>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="small"><i class="bi bi-graph-up-arrow me-2 text-danger"></i>High-risk households</span>
                    <span class="badge text-bg-danger"><?php echo escape(isset($riskSummary['high']) ? $riskSummary['high'] : 0); ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="small"><i class="bi bi-arrow-up-right-circle me-2 text-warning"></i>Rising risk trends</span>
                    <span class="fw-semibold"><?php echo escape(isset($riskSummary['rising']) ? $riskSummary['rising'] : 0); ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="small"><i class="bi bi-kanban me-2" style="color:#800020;"></i>Open care cases</span>
                    <span class="fw-semibold"><?php echo escape(isset($caseSummary['open']) ? $caseSummary['open'] : 0); ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="small"><i class="bi bi-calendar-x me-2 text-danger"></i>Overdue cases/follow-ups</span>
                    <span class="fw-semibold"><?php echo escape((isset($caseSummary['overdue']) ? (int)$caseSummary['overdue'] : 0) + (isset($followupSummary['overdue']) ? (int)$followupSummary['overdue'] : 0)); ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="small"><i class="bi bi-shield-exclamation me-2 text-danger"></i>Data quality issues (open)</span>
                    <span class="fw-semibold"><?php echo escape(isset($qualitySummary['open']) ? $qualitySummary['open'] : 0); ?></span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <span class="fw-semibold">Quick actions</span>
            </div>
            <div class="list-group list-group-flush">
                <a href="<?php echo escape(route('household.create')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-plus-circle me-2" style="color:#800020;"></i>Add household</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('household.list')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-card-list me-2" style="color:#800020;"></i>View households</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('alerts.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-exclamation-triangle me-2" style="color:#800020;"></i>Review alerts</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('followups.create')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-calendar-plus me-2" style="color:#800020;"></i>Log follow-up</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('certificates.create')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-file-earmark-plus me-2" style="color:#800020;"></i>Issue certificate</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('cases.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-kanban me-2" style="color:#800020;"></i>Manage care cases</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
                <a href="<?php echo escape(route('quality.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-shield-check me-2" style="color:#800020;"></i>Run data quality scan</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>
