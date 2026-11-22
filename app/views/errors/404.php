<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Not Found</title>
    <link href="<?php echo function_exists('url') ? (function_exists('escape') ? escape(url('assets/bootstrap/css/bootstrap.min.css')) : htmlspecialchars(url('assets/bootstrap/css/bootstrap.min.css'), ENT_QUOTES)) : '/assets/bootstrap/css/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?php echo function_exists('url') ? (function_exists('escape') ? escape(url('assets/css/app.css')) : htmlspecialchars(url('assets/css/app.css'), ENT_QUOTES)) : '/assets/css/app.css'; ?>" rel="stylesheet">
</head>
<body class="bg-light min-vh-100 d-flex align-items-center justify-content-center">
    <div class="text-center p-4">
        <h1 class="display-6 fw-bold mb-2">404 Not Found</h1>
        <p class="text-muted mb-4"><?php echo isset($error_message) ? (function_exists('escape') ? escape($error_message) : htmlspecialchars($error_message, ENT_QUOTES)) : 'The requested page could not be found.'; ?></p>
        <a href="<?php echo function_exists('url') ? (function_exists('escape') ? escape(url('/')) : htmlspecialchars(url('/'), ENT_QUOTES)) : '/'; ?>" class="btn btn-danger">Home</a>
    </div>
</body>
</html>
