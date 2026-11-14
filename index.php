<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/config.php";

// If already logged in, skip login page and go straight to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Barangay Management System</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 450px;">
        <div class="card-body">
            <h1 class="h3 mb-3 fw-normal text-center">Barangay Management System</h1>
            
            <!-- Display Login Error if any -->
            <?php if (isset($_SESSION["login_error"])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION["login_error"], ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION["login_error"]); // Clear error after showing ?>
            <?php endif; ?>

            <form method="POST" action="checklogin.php">
                <div class="mb-3">
                    <label for="uname" class="form-label">Username / Email</label>
                    <input type="text" name="uname" class="form-control" id="uname" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="passwd" class="form-label">Password</label>
                    <input type="password" name="passwd" class="form-control" id="passwd" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>