<?php
$stats = isset($stats) && is_array($stats) ? $stats : array();
$totals = isset($stats['totals']) && is_array($stats['totals']) ? $stats['totals'] : array();
$utilities = isset($stats['utilities']) && is_array($stats['utilities']) ? $stats['utilities'] : array();
$avg = isset($stats['avg_members_per_household']) ? $stats['avg_members_per_household'] : 0;

$kpis = array(
    array('label' => 'Households', 'value' => isset($totals['households']) ? $totals['households'] : 0),
    array('label' => 'Families', 'value' => isset($totals['families']) ? $totals['families'] : 0),
    array('label' => 'Residents', 'value' => isset($totals['residents']) ? $totals['residents'] : 0),
    array('label' => 'Pregnant', 'value' => isset($totals['pregnant']) ? $totals['pregnant'] : 0),
);
$kpis2 = array(
    array('label' => 'Avg Members / HH', 'value' => $avg),
    array('label' => 'Family Planning', 'value' => isset($totals['family_planning']) ? $totals['family_planning'] : 0),
    array('label' => 'Hospitalizations', 'value' => isset($totals['hospitalizations']) ? $totals['hospitalizations'] : 0),
    array('label' => 'Deaths', 'value' => isset($totals['deaths']) ? $totals['deaths'] : 0),
);

$breakdowns = array(
    array('title' => 'House Status', 'key' => 'house_status'),
    array('title' => 'Dwelling Type', 'key' => 'dwelling_type'),
    array('title' => 'Immunization', 'key' => 'immunization'),
    array('title' => 'Water Sources', 'key' => 'water_sources'),
    array('title' => 'Food Production', 'key' => 'food_production'),
);

$householdCount = isset($totals['households']) ? (int)$totals['households'] : 0;
$meralcoCount = isset($utilities['meralco']) ? (int)$utilities['meralco'] : 0;
$telephoneCount = isset($utilities['telephone']) ? (int)$utilities['telephone'] : 0;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Dashboard</h1>
        <p class="text-mute lead mb-0">Barangay overview and household statistics</p>
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-3">
    <?php foreach ($kpis as $c): ?>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body bg-gradient-primary rounded">
                <div class="text-muted small mb-1"><?php echo escape($c['label']); ?></div>
                <div class="fs-2 fw-bold lh-1"><?php echo escape($c['value']); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <?php foreach ($kpis2 as $c): ?>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><?php echo escape($c['label']); ?></div>
                <div class="fs-3 fw-bold lh-1"><?php echo escape($c['value']); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Utilities Coverage</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Meralco (Electricity)</span>
                            <span class="fw-semibold"><?php echo escape($meralcoCount); ?> / <?php echo escape($householdCount); ?> households</span>
                        </div>
                        <?php $mp = $householdCount > 0 ? round(($meralcoCount / $householdCount) * 100) : 0; ?>
                        <div class="progress" role="progressbar" aria-valuenow="<?php echo escape($mp); ?>" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                            <div class="progress-bar bg-danger" style="width: <?php echo escape($mp); ?>%"></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Telephone</span>
                            <span class="fw-semibold"><?php echo escape($telephoneCount); ?> / <?php echo escape($householdCount); ?> households</span>
                        </div>
                        <?php $tp = $householdCount > 0 ? round(($telephoneCount / $householdCount) * 100) : 0; ?>
                        <div class="progress" role="progressbar" aria-valuenow="<?php echo escape($tp); ?>" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                            <div class="progress-bar bg-danger" style="width: <?php echo escape($tp); ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <?php foreach ($breakdowns as $b): ?>
    <?php $rows = isset($stats[$b['key']]) && is_array($stats[$b['key']]) ? $stats[$b['key']] : array(); ?>
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><?php echo escape($b['title']); ?></div>
            <div class="card-body p-0">
                <?php if (empty($rows)): ?>
                    <p class="text-muted mb-0 p-3">No data available.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <tbody>
                                <?php foreach ($rows as $r): ?>
                                <?php
                                    $label = isset($r['label']) ? trim((string)$r['label']) : '';
                                    if ($label === '') { $label = 'Unspecified'; }
                                    $count = isset($r['c']) ? (int)$r['c'] : 0;
                                ?>
                                <tr>
                                    <td class="ps-3"><?php echo escape($label); ?></td>
                                    <td class="pe-3 text-end fw-semibold" style="width: 80px;"><?php echo escape($count); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
