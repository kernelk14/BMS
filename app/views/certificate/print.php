<?php
$c = isset($cert) && is_array($cert) ? $cert : array();
$name = isset($c['member_name']) && trim((string)$c['member_name']) !== '' ? $c['member_name'] : (isset($c['husband_name']) ? $c['husband_name'] : '____________________');
$type = isset($c['certificate_type']) ? $c['certificate_type'] : 'Certificate';
$purpose = isset($c['purpose']) ? $c['purpose'] : '';
$control = isset($c['control_no']) ? $c['control_no'] : '';
$issuedAt = isset($c['issued_at']) ? $c['issued_at'] : '';
$issuedDate = $issuedAt !== '' ? date('jS \d\a\y \o\f F Y', strtotime($issuedAt)) : date('jS \d\a\y \o\f F Y');
$issuedBy = isset($c['issued_by']) && trim((string)$c['issued_by']) !== '' ? $c['issued_by'] : 'Barangay Official';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($type . ' - ' . $control); ?></title>
    <style>
        body { font-family: "Times New Roman", serif; color: #111; margin: 28px; }
        .paper { max-width: 800px; margin: 0 auto; border: 1px solid #999; padding: 36px 40px; }
        .center { text-align: center; }
        .title { font-size: 28px; font-weight: bold; margin: 18px 0 8px; text-transform: uppercase; }
        .subtitle { font-size: 14px; margin: 0; }
        .control { font-size: 12px; margin-top: 10px; color: #444; }
        .content { margin-top: 28px; font-size: 16px; line-height: 1.8; text-align: justify; }
        .name { font-weight: bold; text-decoration: underline; text-transform: uppercase; }
        .sig { margin-top: 60px; text-align: right; }
        .sig .line { display: inline-block; min-width: 260px; border-top: 1px solid #111; padding-top: 4px; text-align: center; }
        .actions { margin: 0 auto 16px; max-width: 800px; }
        .btn { padding: 6px 10px; border: 1px solid #555; background: #fff; cursor: pointer; }
        @media print { .actions { display: none; } body { margin: 0; } .paper { border: none; padding: 10mm; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Print</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>
    <div class="paper">
        <div class="center">
            <p class="subtitle">Republic of the Philippines</p>
            <p class="subtitle">City of Manila</p>
            <p class="subtitle" style="font-weight:bold;">BARANGAY TABORA CITY</p>
            <div class="title"><?php echo h($type); ?></div>
            <div class="control">Control No.: <?php echo h($control); ?></div>
        </div>

        <div class="content">
            <p>TO WHOM IT MAY CONCERN:</p>
            <p>
                This is to certify that <span class="name"><?php echo h($name); ?></span>,
                a resident of Barangay Tabora City, Manila, is known to this office to be a person of good moral character and has no derogatory record on file as of the date of issuance of this certificate.
            </p>
            <p>
                This <?php echo h(strtolower($type)); ?> is being issued upon the request of the above-named person for the purpose of
                <strong><?php echo h($purpose !== '' ? $purpose : '____________________'); ?></strong>.
            </p>
            <p>Issued this <?php echo h($issuedDate); ?> at Barangay Tabora City, Manila.</p>
        </div>

        <div class="sig">
            <div class="line">
                <div><strong><?php echo h($issuedBy); ?></strong></div>
                <div style="font-size:12px;">Authorized Barangay Personnel</div>
            </div>
        </div>
    </div>
</body>
</html>
