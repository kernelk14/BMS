<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape(isset($title) ? $title : 'Login'); ?> | Barangay Management System</title>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-400-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-600-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo escape(url('assets/fonts/inter/inter-700-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?php echo escape(url('assets/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo escape(url('assets/css/app.css')); ?>">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 450px;">
        <div class="card-body">
            <h1 class="h3 mb-3 fw-normal text-center">Barangay Tabora City</h1>
            <p class="lead text-center">Login to your account</p>

            <?php if (!empty($login_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($login_error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo escape(route('login.attempt')); ?>">
                <?php echo isset($csrf_field) ? $csrf_field : csrf_field(); ?>
                <div class="mb-3">
                    <label for="uname" class="form-label">Username</label>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($login_success)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Login Successful',
                text: <?php echo json_encode($login_success); ?>,
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false,
            }).then(function() {
                window.location.href = <?php echo json_encode(route('home')); ?>
            })
        })
    </script>
    <?php endif; ?>
</body>
</html>
