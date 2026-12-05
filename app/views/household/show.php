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

$hhNo = isset($h['household_no']) ? $h['household_no'] : '';
$status = isset($h['house_status']) ? $h['house_status'] : '';
$husband = isset($h['husband_name']) ? $h['husband_name'] : '';
$famCount = isset($h['families_count']) ? $h['families_count'] : count($families);
$memCount = isset($h['members_count']) ? $h['members_count'] : count($members);
$meralco = (isset($h['meralco']) && (int)$h['meralco'] === 1) ? 'Yes' : 'No';
$telephone = (isset($h['telephone']) && (int)$h['telephone'] === 1) ? 'Yes' : 'No';

$membersByFamily = array();
foreach ($members as $m) {
    $fid = (int)(isset($m['family_id']) ? $m['family_id'] : (isset($m['fam_id']) ? $m['fam_id'] : 0));
    if (!isset($membersByFamily[$fid])) {
        $membersByFamily[$fid] = array();
    }
    $membersByFamily[$fid][] = $m;
}
$familyOrder = array();
foreach ($families as $f) {
    $familyOrder[] = (int)(isset($f['family_id']) ? $f['family_id'] : 0);
}
foreach ($membersByFamily as $fid => $_) {
    $fid = (int)$fid;
    if (!in_array($fid, $familyOrder, true)) {
        $familyOrder[] = $fid;
    }
}

function show_val($v, $fallback = '-')
{
    $v = ($v === null) ? '' : trim((string)$v);
    return $v === '' ? $fallback : $v;
}

?>

<?php $householdId = isset($h['household_id']) ? $h['household_id'] : (isset($h['id']) ? $h['id'] : 0); ?>
<?php
$scorecard = isset($scorecard) && is_array($scorecard) ? $scorecard : array('score' => 0, 'label' => 'Unknown', 'color' => '#6c757d', 'items' => array());
$followups = isset($followups) && is_array($followups) ? $followups : array();
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
        <a href="<?php echo escape(route('household.list')); ?>" class="text-decoration-none small">&larr; Back to Households</a>
        <h1 class="h2 fw-bold mb-1 mt-1">Household <?php echo escape(show_val($hhNo, '')); ?></h1>
        <div class="text-muted">Husband: <?php echo escape(show_val($husband, 'N/A')); ?></div>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <?php if ($status !== ''): ?><span class="badge text-bg-secondary fs-6"><?php echo escape($status); ?></span><?php endif; ?>
        <a href="<?php echo escape(route('followups.create') . '?household_id=' . urlencode((string)$householdId)); ?>" class="btn btn-sm btn-outline-success">Follow-up</a>
        <a href="<?php echo escape(route('certificates.create') . '?household_id=' . urlencode((string)$householdId)); ?>" class="btn btn-sm btn-outline-dark">Issue Cert</a>
        <a href="<?php echo escape(route('household.print', array($householdId))); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Print</a>
        <a href="<?php echo escape(route('household.edit', array($householdId))); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
        <form method="post" action="<?php echo escape(route('household.destroy', array($householdId))); ?>" class="d-inline" onsubmit="return confirm('Delete this household and all related records?');">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
        </form>
    </div>
</div>

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
    <?php foreach (
        array(
            array('label' => 'Families', 'value' => $famCount),
            array('label' => 'Members', 'value' => $memCount),
            array('label' => 'Meralco', 'value' => $meralco),
            array('label' => 'Telephone', 'value' => $telephone),
        ) as $kpi
    ): ?>
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1"><?php echo escape($kpi['label']); ?></div>
                    <div class="fs-3 fw-bold lh-1"><?php echo escape($kpi['value']); ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Household Information</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <th class="ps-3 text-muted fw-normal" style="width:40%">Household No.</th>
                            <td><?php echo escape(show_val($hhNo)); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">House Status</th>
                            <td><?php echo escape(show_val(isset($h['house_status']) ? $h['house_status'] : '')); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Dwelling Type</th>
                            <td><?php echo escape(show_val(isset($h['dwelling_type']) ? $h['dwelling_type'] : '')); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Salt Type</th>
                            <td><?php echo escape(show_val(isset($h['salt_type']) ? $h['salt_type'] : '')); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Environment / Utilities</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <th class="ps-3 text-muted fw-normal" style="width:40%">Drainage</th>
                            <td><?php echo escape(show_val(isset($h['drainage']) ? $h['drainage'] : '')); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Fence</th>
                            <td><?php echo escape(show_val(isset($h['fence']) ? $h['fence'] : '')); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Toilet Type</th>
                            <td><?php echo escape(show_val(isset($h['toilet_type']) ? $h['toilet_type'] : '')); ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Water Sources</th>
                            <td><?php
                                $ws = array();
                                foreach ($water as $w) {
                                    $ws[] = isset($w['water_source']) ? $w['water_source'] : '';
                                }
                                echo escape(!empty($ws) ? implode(', ', $ws) : '-');
                                ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 text-muted fw-normal">Food Production</th>
                            <td><?php
                                $fpList = array();
                                foreach ($food as $fd) {
                                    $fpList[] = isset($fd['production_type']) ? $fd['production_type'] : '';
                                }
                                echo escape(!empty($fpList) ? implode(', ', $fpList) : '-');
                                ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Family Members</div>
    <div class="card-body">
        <?php if (empty($members)): ?>
            <p class="text-muted mb-0">No members recorded.</p>
        <?php else: ?>
            <?php $fnum = 0;
            foreach ($familyOrder as $fid): $fnum++;
                $fMembers = isset($membersByFamily[$fid]) ? $membersByFamily[$fid] : array(); ?>
                <h6 class="fw-semibold mt-<?php echo $fnum === 1 ? '0' : '4'; ?> mb-2">Family <?php echo escape($fnum); ?></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Rel.</th>
                                <th>DOB</th>
                                <th>Occupation</th>
                                <th>Income</th>
                                <th>Immunization</th>
                                <th>Pregnant/LMP/EDD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fMembers as $m): ?>
                                <?php
                                $mid = isset($m['member_id']) ? $m['member_id'] : null;
                                $mhm = ($mid !== null && isset($mhMap[$mid])) ? $mhMap[$mid] : null;
                                $preg = ($mhm && isset($mhm['is_pregnant']) && (int)$mhm['is_pregnant'] === 1) ? 'Yes' : 'No';
                                $lmp = $mhm && !empty($mhm['lmp']) ? $mhm['lmp'] : '';
                                $edd = $mhm && !empty($mhm['edd']) ? $mhm['edd'] : '';
                                $pregText = $preg;
                                if ($preg === 'Yes') {
                                    $pregText .= ' / ' . show_val($lmp) . ' / ' . show_val($edd);
                                }
                                ?>
                                <tr>
                                    <td><?php echo escape(show_val(isset($m['full_name']) ? $m['full_name'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($m['relationship']) ? $m['relationship'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($m['date_of_birth']) ? $m['date_of_birth'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($m['occupation']) ? $m['occupation'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($m['income']) ? $m['income'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($m['immunization']) ? $m['immunization'] : '')); ?></td>
                                    <td><?php echo escape($pregText); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Hospitalizations</div>
            <div class="card-body p-0">
                <?php if (empty($hosp)): ?>
                    <p class="text-muted mb-0 p-3">No records.</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Date</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hosp as $r): ?>
                                <tr>
                                    <td class="ps-3"><?php echo escape(show_val(isset($r['hospitalization_date']) ? $r['hospitalization_date'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($r['reason']) ? $r['reason'] : '')); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Family Planning</div>
            <div class="card-body p-0">
                <?php if (empty($fp)): ?>
                    <p class="text-muted mb-0 p-3">No records.</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Family</th>
                                <th>Method</th>
                                <th>Started</th>
                                <th>Ligation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fp as $i => $r): ?>
                                <?php $fpfid = (int)(isset($r['family_id']) ? $r['family_id'] : 0);
                                $fpn = array_search($fpfid, $familyOrder, true);
                                $fpn = ($fpn === false) ? ($i + 1) : ($fpn + 1); ?>
                                <tr>
                                    <td class="ps-3"><?php echo escape($fpn); ?></td>
                                    <td><?php echo escape(show_val(isset($r['method']) ? $r['method'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($r['date_started']) ? $r['date_started'] : '')); ?></td>
                                    <td><?php echo escape(show_val(isset($r['date_of_ligation']) ? $r['date_of_ligation'] : '')); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span>Health &amp; Welfare Scorecard</span>
        <span class="badge" style="background-color:<?php echo escape(isset($scorecard['color']) ? $scorecard['color'] : '#6c757d'); ?>;"><?php echo escape(isset($scorecard['label']) ? $scorecard['label'] : ''); ?> (<?php echo escape(isset($scorecard['score']) ? $scorecard['score'] : 0); ?>/100)</span>
    </div>
    <div class="card-body">
        <div class="progress mb-3" style="height:10px;">
            <div class="progress-bar" role="progressbar" style="width: <?php echo escape(isset($scorecard['score']) ? (int)$scorecard['score'] : 0); ?>%; background-color:<?php echo escape(isset($scorecard['color']) ? $scorecard['color'] : '#6c757d'); ?>;" aria-valuenow="<?php echo escape(isset($scorecard['score']) ? (int)$scorecard['score'] : 0); ?>" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Indicator</th>
                        <th style="width:120px;">Score</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ((isset($scorecard['items']) && is_array($scorecard['items']) ? $scorecard['items'] : array()) as $item): ?>
                        <tr>
                            <td><?php echo escape(isset($item['label']) ? $item['label'] : ''); ?></td>
                            <td>
                                <span class="<?php echo !empty($item['ok']) ? 'text-success' : 'text-danger'; ?> fw-semibold"><?php echo escape(isset($item['points']) ? $item['points'] : 0); ?></span>
                                <span class="text-muted">/ <?php echo escape(isset($item['max']) ? $item['max'] : 0); ?></span>
                            </td>
                            <td class="text-muted"><?php echo escape(isset($item['note']) ? $item['note'] : ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span>Follow-up History</span>
        <a class="small text-decoration-none" href="<?php echo escape(route('followups.create') . '?household_id=' . urlencode((string)$householdId)); ?>">Add follow-up</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($followups)): ?>
            <p class="text-muted mb-0 p-3">No follow-up records yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Visit Date</th>
                            <th>Next Visit</th>
                            <th>Status</th>
                            <th>Member</th>
                            <th>Findings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($followups as $fu): ?>
                            <?php
                                $fuStatus = isset($fu['status']) ? $fu['status'] : 'Pending';
                                $fuNext = isset($fu['next_visit_date']) ? trim((string)$fu['next_visit_date']) : '';
                                $fuOverdue = ($fuStatus === 'Pending' && $fuNext !== '' && strtotime($fuNext) < strtotime(date('Y-m-d')));
                                $fuBadge = 'text-bg-warning';
                                $fuLabel = $fuStatus;
                                if ($fuStatus === 'Done') { $fuBadge = 'text-bg-success'; }
                                elseif ($fuOverdue) { $fuBadge = 'text-bg-danger'; $fuLabel = 'Overdue'; }
                            ?>
                            <tr>
                                <td class="ps-3"><?php echo escape(isset($fu['visit_date']) ? $fu['visit_date'] : ''); ?></td>
                                <td><?php echo escape($fuNext !== '' ? $fuNext : '-'); ?></td>
                                <td><span class="badge <?php echo $fuBadge; ?>"><?php echo escape($fuLabel); ?></span></td>
                                <td><?php echo escape(isset($fu['member_name']) && $fu['member_name'] !== '' ? $fu['member_name'] : 'Whole household'); ?></td>
                                <td><?php echo escape(isset($fu['findings']) ? $fu['findings'] : ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Deaths</div>
    <div class="card-body p-0">
        <?php if (empty($deaths)): ?>
            <p class="text-muted mb-0 p-3">No records.</p>
        <?php else: ?>
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Name</th>
                        <th>Date</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deaths as $r): ?>
                        <tr>
                            <td class="ps-3"><?php echo escape(show_val(isset($r['member_name']) ? $r['member_name'] : '')); ?></td>
                            <td><?php echo escape(show_val(isset($r['death_date']) ? $r['death_date'] : '')); ?></td>
                            <td><?php echo escape(show_val(isset($r['details']) ? $r['details'] : '')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
