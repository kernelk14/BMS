<?php
session_start();

$username = isset($_SESSION['uname'])
    ? htmlspecialchars($_SESSION['uname'], ENT_QUOTES, 'UTF-8')
    : 'USER';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barangay Management System</title>

    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f3f3f3;
        }

        .topbar {
            height: 58px;
            background: #870d0d;
            color: #fff;
        }

        .brand {
            width: 220px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.1;
        }

        .sidebar {
            width: 220px;
            min-height: calc(100vh - 58px);
            background: #292929;
            color: #fff;
        }

        .sidebar a {
            display: block;
            margin: 5px 10px;
            padding: 7px 10px;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #870d0d;
        }

        .sidebar-label {
            margin: 18px 10px 5px;
            color: #ccc;
            font-size: 11px;
        }

        .search-box {
            margin: 12px 10px;
        }

        .main-content {
            min-width: 0;
        }

        .stats-panel {
            min-height: 390px;
            background: #f5f5f5;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                width: 180px;
            }

            .brand {
                width: auto;
            }
        }
    </style>
</head>
<body>

<header class="topbar d-flex align-items-center justify-content-between px-3">
    <div class="brand">🏛 BARANGAY TABORA<br>&nbsp;&nbsp;&nbsp;&nbsp;CITY</div>
    <div class="d-flex align-items-center gap-3">
        <small>Hello, <?php echo $username; ?>!</small>
        <a href="logout.php" class="btn btn-dark btn-sm">Logout</a>
    </div>
</header>

<div class="d-flex">
    <aside class="sidebar flex-shrink-0 py-2">
        <div class="search-box">
            <input type="search" class="form-control form-control-sm"
                   placeholder="Search">
        </div>

        <a href="home.php" class="active">Dashboard</a>

        <div class="sidebar-label">Management Tools</div>
        <a href="add_household.php">Add Household</a>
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
        <h1 class="h2 fw-bold mb-3">Barangay Management System</h1>

        <section class="stats-panel d-flex align-items-center justify-content-center">
            <h2 class="h3 fw-bold">Statistic here</h2>
        </section>
    </main>
</div>

</body>
</html>
