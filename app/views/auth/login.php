<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape(isset($title) ? $title : 'Login'); ?> | Barangay Management System</title>
    <link rel="stylesheet" href="<?php echo escape(url('assets/bootstrap/css/bootstrap.min.css')); ?>">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 450px;">
        <div class="card-body">
            <h1 class="h3 mb-3 fw-normal text-center">Barangay Management System</h1>

            <?php if (!empty($login_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($login_error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo escape(route('login.attempt')); ?>">
                <?php echo isset($csrf_field) ? $csrf_field : csrf_field(); ?>
                <div class="mb-3">
                    <label for="uname" class="form-label">Username / Email</label>
                    <input type="text" name="uname" class="form-control" id="uname" required autofocus value="<?php echo escape(isset($old_uname) ? $old_uname : ''); ?>">
                    <?php if (!empty($errors['uname'])): ?><div class="text-danger small mt-1"><?php echo escape($errors['uname']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="passwd" class="form-label">Password</label>
                    <input type="password" name="passwd" class="form-control" id="passwd" required>
                    <?php if (!empty($errors['passwd'])): ?><div class="text-danger small mt-1"><?php echo escape($errors['passwd']); ?></div><?php endif; ?>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

    <script src="<?php echo escape(url('assets/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
</body>
</html>
