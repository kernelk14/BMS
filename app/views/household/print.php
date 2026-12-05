<?php
$h = isset($household) && is_array($household) ? $household : array();
$members = isset($h['members']) && is_array($h['members']) ? $h['members'] : array();
$families = isset($h['families']) && is_array($h['families']) ? $h['families'] : array();
$water = isset($h['water_sources']) && is_array($h['water_sources']) ? $h['water_sources'] : array();
$food = isset($h['food_production']) && is_array($h['food_production']) ? $h['food_production'] : array();
$hosp = isset($h['hospitalizations']) && is_array($h['hospitalizations']) ? $h['hospitalizations'] : array();
$deaths = isset($h['deaths']) && is_array($h['deaths']) ? $h['deaths'] : array();
$fp = isset($h['family_planning']) && is_array($h['family_planning']) ? $h['family_planning'] : array();
$mhMap = isset($h['maternal_health']) && is_array($h['maternal_health']) ? $h['maternal_health'] : array();
function pval($v, $fallback = '-') { $v = ($v === null) ? '' : trim((string)$v); return $v === '' ? $fallback : $v; }
$familyOrder = array();
foreach ($families as $f) { $familyOrder[] = (int)(isset($f['family_id']) ? $f['family_id'] : 0); }
$membersByFamily = array();
foreach ($members as $m) {
    $fid = (int)(isset($m['family_id']) ? $m['family_id'] : (isset($m['fam_id']) ? $m['fam_id'] : 0));
    if (!isset($membersByFamily[$fid])) { $membersByFamily[$fid] = array(); }
    $membersByFamily[$fid][] = $m;
    if (!in_array($fid, $familyOrder, true)) { $familyOrder[] = $fid; }
}
$ws = array(); foreach ($water as $w) { $ws[] = isset($w['water_source']) ? $w['water_source'] : ''; }
$fpList = array(); foreach ($food as $fd) { $fpList[] = isset($fd['production_type']) ? $fd['production_type'] : ''; }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Household <?php echo htmlspecialchars(pval(isset($h['household_no']) ? $h['household_no'] : ''), ENT_QUOTES, 'UTF-8'); ?> - Print</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 18px 0 6px; border-bottom: 1px solid #999; padding-bottom: 3px; }
        .muted { color: #555; }
        .meta { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #999; padding: 4px 6px; vertical-align: top; text-align: left; }
        th { background: #f3f3f3; }
        .kv th { width: 28%; }
        .actions { margin-bottom: 16px; }
        .btn { display: inline-block; padding: 6px 10px; border: 1px solid #555; background: #fff; cursor: pointer; font-size: 12px; margin-right: 6px; }
        @media print { .actions { display: none; } body { margin: 10mm; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Print</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>
    <h1>Household <?php echo htmlspecialchars(pval(isset($h['household_no']) ? $h['household_no'] : ''), ENT_QUOTES, 'UTF-8'); ?></h1>
    <div class="meta muted">Barangay Tabora City &middot; Generated <?php echo htmlspecialchars(date('F j, Y g:i A'), ENT_QUOTES, 'UTF-8'); ?></div>

    <h2>Household Information</h2>
    <table class="kv">
        <tr><th>Household No.</th><td><?php echo htmlspecialchars(pval(isset($h['household_no']) ? $h['household_no'] : ''), ENT_QUOTES, 'UTF-8'); ?></td><th>House Status</th><td><?php echo htmlspecialchars(pval(isset($h['house_status']) ? $h['house_status'] : ''), ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><th>Dwelling Type</th><td><?php echo htmlspecialchars(pval(isset($h['dwelling_type']) ? $h['dwelling_type'] : ''), ENT_QUOTES, 'UTF-8'); ?></td><th>Drainage</th><td><?php echo htmlspecialchars(pval(isset($h['drainage']) ? $h['drainage'] : ''), ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><th>Fence</th><td><?php echo htmlspecialchars(pval(isset($h['fence']) ? $h['fence'] : ''), ENT_QUOTES, 'UTF-8'); ?></td><th>Toilet Type</th><td><?php echo htmlspecialchars(pval(isset($h['toilet_type']) ? $h['toilet_type'] : ''), ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><th>Meralco</th><td><?php echo (isset($h['meralco']) && (int)$h['meralco'] === 1) ? 'Yes' : 'No'; ?></td><th>Telephone</th><td><?php echo (isset($h['telephone']) && (int)$h['telephone'] === 1) ? 'Yes' : 'No'; ?></td></tr>
        <tr><th>Salt Type</th><td><?php echo htmlspecialchars(pval(isset($h['salt_type']) ? $h['salt_type'] : ''), ENT_QUOTES, 'UTF-8'); ?></td><th>Families / Members</th><td><?php echo htmlspecialchars(pval(isset($h['families_count']) ? $h['families_count'] : count($families)), ENT_QUOTES, 'UTF-8'); ?> / <?php echo htmlspecialchars(pval(isset($h['members_count']) ? $h['members_count'] : count($members)), ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><th>Water Sources</th><td colspan="3"><?php echo htmlspecialchars(!empty($ws) ? implode(', ', $ws) : '-', ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><th>Food Production</th><td colspan="3"><?php echo htmlspecialchars(!empty($fpList) ? implode(', ', $fpList) : '-', ENT_QUOTES, 'UTF-8'); ?></td></tr>
    </table>

    <h2>Family Members</h2>
    <?php if (empty($members)): ?>
        <p class="muted">No members recorded.</p>
    <?php else: ?>
        <?php $fnum = 0; foreach ($familyOrder as $fid): $fnum++; $fMembers = isset($membersByFamily[$fid]) ? $membersByFamily[$fid] : array(); ?>
            <div style="font-weight:bold;margin:8px 0 4px;">Family <?php echo $fnum; ?></div>
            <table>
                <thead><tr><th>Name</th><th>Relationship</th><th>DOB</th><th>Occupation</th><th>Income</th><th>Immunization</th><th>Pregnant/LMP/EDD</th></tr></thead>
                <tbody>
                    <?php foreach ($fMembers as $m): ?>
                        <?php
                        $mid = isset($m['member_id']) ? $m['member_id'] : null;
                        $mhr = ($mid !== null && isset($mhMap[$mid])) ? $mhMap[$mid] : null;
                        $preg = ($mhr && isset($mhr['is_pregnant']) && (int)$mhr['is_pregnant'] === 1);
                        $pregText = $preg ? ('Yes / ' . pval(isset($mhr['lmp'])?$mhr['lmp']:'') . ' / ' . pval(isset($mhr['edd'])?$mhr['edd']:'')) : 'No';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars(pval(isset($m['full_name']) ? $m['full_name'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars(pval(isset($m['relationship']) ? $m['relationship'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars(pval(isset($m['date_of_birth']) ? $m['date_of_birth'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars(pval(isset($m['occupation']) ? $m['occupation'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars(pval(isset($m['income']) ? $m['income'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars(pval(isset($m['immunization']) ? $m['immunization'] : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($pregText, ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endforeach; ?>
    <?php endif; ?>

    <h2>Health &amp; Welfare Scorecard</h2>
    <?php $scorecard = isset($scorecard) && is_array($scorecard) ? $scorecard : array('score' => 0, 'label' => 'Unknown', 'items' => array()); ?>
    <p><strong>Score:</strong> <?php echo htmlspecialchars((isset($scorecard['score']) ? $scorecard['score'] : 0) . '/100 (' . (isset($scorecard['label']) ? $scorecard['label'] : '') . ')', ENT_QUOTES, 'UTF-8'); ?></p>
    <table>
        <thead><tr><th>Indicator</th><th>Score</th><th>Note</th></tr></thead>
        <tbody>
            <?php foreach ((isset($scorecard['items']) && is_array($scorecard['items']) ? $scorecard['items'] : array()) as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars(isset($item['label']) ? $item['label'] : '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((isset($item['points']) ? $item['points'] : 0) . '/' . (isset($item['max']) ? $item['max'] : 0), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars(isset($item['note']) ? $item['note'] : '', ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Hospitalizations</h2>
    <?php if (empty($hosp)): ?><p class="muted">No records.</p><?php else: ?>
    <table><thead><tr><th>Date</th><th>Reason</th></tr></thead><tbody>
        <?php foreach ($hosp as $r): ?><tr><td><?php echo htmlspecialchars(pval(isset($r['hospitalization_date'])?$r['hospitalization_date']:''), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(pval(isset($r['reason'])?$r['reason']:''), ENT_QUOTES, 'UTF-8'); ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>

    <h2>Family Planning</h2>
    <?php if (empty($fp)): ?><p class="muted">No records.</p><?php else: ?>
    <table><thead><tr><th>Family</th><th>Method</th><th>Date Started</th><th>Date of Ligation</th></tr></thead><tbody>
        <?php foreach ($fp as $i => $r): $fpfid=(int)(isset($r['family_id'])?$r['family_id']:0); $fpn=array_search($fpfid,$familyOrder,true); $fpn=($fpn===false)?($i+1):($fpn+1); ?>
        <tr><td><?php echo $fpn; ?></td><td><?php echo htmlspecialchars(pval(isset($r['method'])?$r['method']:''), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(pval(isset($r['date_started'])?$r['date_started']:''), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(pval(isset($r['date_of_ligation'])?$r['date_of_ligation']:''), ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <?php endforeach; ?>
    </tbody></table><?php endif; ?>

    <h2>Deaths</h2>
    <?php if (empty($deaths)): ?><p class="muted">No records.</p><?php else: ?>
    <table><thead><tr><th>Name</th><th>Date</th><th>Details</th></tr></thead><tbody>
        <?php foreach ($deaths as $r): ?><tr><td><?php echo htmlspecialchars(pval(isset($r['member_name'])?$r['member_name']:''), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(pval(isset($r['death_date'])?$r['death_date']:''), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(pval(isset($r['details'])?$r['details']:''), ENT_QUOTES, 'UTF-8'); ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
</body>
</html>
