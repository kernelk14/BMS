<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo escape(isset($title) ? $title : 'Barangay Management System'); ?></title>
    <link href="<?php echo escape(url('assets/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #f3f3f3; margin: 0; }
        .topbar { height: 58px; background: #870d0d; color: #fff; }
        .brand { width: 220px; font-size: 13px; font-weight: 700; line-height: 1.1; }
        .sidebar { width: 220px; min-height: calc(100vh - 58px); background: #292929; color: #fff; flex-shrink: 0; }
        .sidebar a { display: block; margin: 5px 10px; padding: 7px 10px; border: 1px solid #555; border-radius: 4px; color: #fff; text-decoration: none; font-size: 13px; }
        .sidebar a:hover, .sidebar a.active { background: #870d0d; }
        .sidebar-label { margin: 18px 10px 5px; color: #ccc; font-size: 11px; }
        .search-box { margin: 12px 10px; }
        .main-content { min-width: 0; }
        @media (max-width: 767.98px) {
            .sidebar { width: 180px; }
            .brand { width: auto; }
        }
    </style>
</head>
<body>
<header class="topbar d-flex align-items-center justify-content-between px-3">
    <div class="brand">&#127963; BARANGAY TABORA<br>&nbsp;&nbsp;&nbsp;&nbsp;CITY</div>
    <div class="d-flex align-items-center gap-3">
        <small>Hello, <?php echo escape(isset($username) ? $username : 'USER'); ?>!</small>
        <a href="<?php echo escape(route('logout')); ?>" class="btn btn-dark btn-sm">Logout</a>
    </div>
</header>

<div class="d-flex">
    <aside class="sidebar py-2">
        <div class="search-box">
            <input type="search" class="form-control form-control-sm" placeholder="Search">
        </div>
        <a href="<?php echo escape(route('home')); ?>" class="<?php echo (isset($active) && $active === 'home') ? 'active' : ''; ?>">Dashboard</a>

        <div class="sidebar-label">Management Tools</div>
        <a href="<?php echo escape(route('household.create')); ?>" class="<?php echo (isset($active) && $active === 'add_household') ? 'active' : ''; ?>">Add Household</a>
        <a href="#">Households</a>
        <a href="#">Residents</a>
        <a href="#">Officials</a>

        <div class="sidebar-label">Management Tasks</div>
        <a href="#">Clearances</a>
        <a href="#">Certificates</a>
        <a href="#">Blotter Reports</a>
        <a href="#">Announcements</a>
        <a href="#">Reports</a>
    </aside>

    <main class="main-content flex-grow-1 p-3 p-md-4">
        <?php if (isset($content)) { echo $content; } ?>
    </main>
</div>
</body>
</html>
