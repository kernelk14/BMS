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
    <style>
        .bg-img {
            background-image: url("<?php echo escape(url('assets/images/bg.jpg'))?>");
            background-size: cover;
        }
        .card-blur {
            max-width: 450px; 
            background: rgba(255, 255, 255, 0.08); 
            backdrop-filter: blur(50px); 
            -webkit-backdrop-filter: blur(50px); 
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .card-blur .f {
            max-width: 450px; 
            background: rgba(255, 255, 255, 0.08); 
            backdrop-filter: blur(30px); 
            -webkit-backdrop-filter: blur(30px); 
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .card-blur .f:focus-within {
            max-width: 450px; 
            background: rgba(255, 255, 255, 0.20); 
            backdrop-filter: blur(50px); 
            -webkit-backdrop-filter: blu(50px); 
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
</head>
<body class="bg-img d-flex justify-content-center align-items-center vh-100">
    <div class="card card-blur shadow p-4 w-100" style="max-width: 450px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <img src="<?php echo escape(url('assets/images/logo.jpg'))?>" alt="Bailen Logo" height="256" class="img" />
            </div>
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
                    <input type="text" name="uname" class="form-control card-blur f" id="uname" required autofocus value="<?php echo escape(isset($old_uname) ? $old_uname : ''); ?>">
                    <?php if (!empty($errors['uname'])): ?><div class="text-danger small mt-1"><?php echo escape($errors['uname']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="passwd" class="form-label">Password</label>
                    <input type="password" name="passwd" class="form-control card-blur f" id="passwd" required>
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
