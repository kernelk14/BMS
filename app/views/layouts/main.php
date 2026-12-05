<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo escape(isset($title) ? $title : 'Barangay Management System'); ?></title>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-400-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-600-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-700-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link href="<?php echo escape(url('assets/bootstrap/css/bootstrap.css')); ?>" rel="stylesheet">
    <link href="<?php echo escape(url('assets/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo escape(url('assets/js/swal2/sweetalert2.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo escape(url('assets/css/app.css')); ?>" rel="stylesheet">
    <style>
        .app-topbar { background-color: #870d0d; min-height: 58px; }
        .app-brand { width: 220px; font-size: 13px; font-weight: 700; line-height: 1.1; }
        .app-sidebar { width: 220px; background-color: #292929; }
        .app-sidebar .nav-link { color: #fff; border-radius: 0; padding: 0.65rem 0.75rem; font-size: 13px; }
        .app-sidebar .nav-link:hover { background-color: #191919; color: #fff; }
        .app-sidebar .nav-link.active { background-color: #870d0d; color: #fff; }
        .app-sidebar .nav-section { color: #ccc; font-size: 11px; padding: 1rem 0.75rem 0.25rem; }
        @media (max-width: 767.98px) {
            .app-brand { width: auto; }
            .app-sidebar { width: 180px; }
        }
    </style>
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
    <nav class="navbar navbar-dark app-topbar px-3">
        <div class="navbar-brand app-brand mb-0 p-0 d-flex align-items-center gap-2 text-wrap lh-sm">
            <img src="<?php echo escape(url('assets/images/logo.jpg')); ?>" alt="Barangay Tabora City logo" height="40" class="flex-shrink-0">
            <span class="fs-6">BARANGAY TABORA CITY</span>
        </div>
        <div class="d-flex align-items-center gap-3 ms-auto text-white">
            <small>Hello, <?php echo escape(isset($username) ? $username : 'USER'); ?>!</small>
            <a href="<?php echo escape(route('logout')); ?>" class="btn btn-dark btn-sm">Logout</a>
        </div>
    </nav>

    <div class="d-flex flex-grow-1 align-items-stretch">
        <aside class="app-sidebar d-flex flex-column flex-shrink-0 text-white">
            <nav class="nav nav-pills flex-column pb-2 mt-3">
                <a href="<?php echo escape(route('home')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'home') ? 'active' : ''; ?>"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>

                <div class="nav-section">Management Tools</div>
                <a href="<?php echo escape(route('household.create')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'add_household') ? 'active' : ''; ?>"><i class="bi bi-house-add"></i><span>Add Household</span></a>
                <a href="<?php echo escape(route('household.list')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'list_household') ? 'active' : ''; ?>"><i class="bi bi-card-list"></i><span>Households</span></a>
                <a href="<?php echo escape(route('residents.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'residents') ? 'active' : ''; ?>"><i class="bi bi-people"></i><span>Residents</span></a>

                <div class="nav-section">Services</div>
                <a href="<?php echo escape(route('alerts.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'alerts') ? 'active' : ''; ?>"><i class="bi bi-exclamation-triangle"></i><span>At-Risk Alerts</span></a>
                <a href="<?php echo escape(route('followups.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'followups') ? 'active' : ''; ?>"><i class="bi bi-calendar-check"></i><span>Follow-ups</span></a>
                <a href="<?php echo escape(route('certificates.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'certificates') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i><span>Certificates</span></a>
                <a href="<?php echo escape(route('cases.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'cases') ? 'active' : ''; ?>"><i class="bi bi-kanban"></i><span>Care Cases</span></a>
                <a href="<?php echo escape(route('quality.index')); ?>" class="nav-link d-flex align-items-center gap-2 <?php echo (isset($active) && $active === 'quality') ? 'active' : ''; ?>"><i class="bi bi-shield-check"></i><span>Data Quality</span></a>
            </nav>
        </aside>

        <main class="flex-grow-1 p-3 p-md-4 overflow-auto">
            <?php if (isset($content)) { echo $content; } ?>
        </main>
    </div>
    <script src="<?php echo escape(url('assets/js/swal2/sweetalert2.min.js')); ?>"></script>
</body>
</html>
