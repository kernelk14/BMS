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
    <link rel="stylesheet" href="<?php echo escape(url('assets/js/swal2/sweetalert2.min.css'))?>" />
    <style>
        .bg-img {
            background-image: url("<?php echo escape(url('assets/images/bg.jpg'))?>");
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
        }
        .card-blur {
            max-width: 450px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transform: translateZ(0);
        }
        .card-blur .f {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
        }
        .card-blur .f:focus {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 0 .2rem rgba(128, 0, 32, 0.15);
        }
        body.swal2-height-auto { height: 100vh !important; }
    </style>
</head>
<body class="bg-img d-flex justify-content-center align-items-center vh-100">
    <div class="card card-blur shadow p-3 w-100" style="max-width: 450px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <img src="<?php echo escape(url('assets/images/logo.jpg'))?>" alt="Bailen Logo" height="150" class="img" />
            </div>
            <h1 class="h3 mb-3 fw-normal text-center">Barangay Tabora City</h1>
            <p class="lead text-center">Login to your account</p>

            <?php if (!empty($login_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($login_error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo escape(route('login.attempt')); ?>" id="loginForm">
                <?php echo isset($csrf_field) ? $csrf_field : csrf_field(); ?>
                <div class="mb-3">
                    <label for="uname" class="form-label">Username</label>
                    <input type="text" name="uname" class="form-control card-blur f" id="uname" required autofocus value="<?php echo escape(isset($old_uname) ? $old_uname : ''); ?>" autocomplete="off">
                    <?php if (!empty($errors['uname'])): ?><div class="text-danger small mt-1"><?php echo escape($errors['uname']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="passwd" class="form-label">Password</label>
                    <input type="password" name="passwd" class="form-control card-blur f" id="passwd" required autocomplete="off">
                    <?php if (!empty($errors['passwd'])): ?><div class="text-danger small mt-1"><?php echo escape($errors['passwd']); ?></div><?php endif; ?>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

    <script src="<?php echo escape(url('assets/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo escape(url('assets/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo escape(url('assets/js/swal2/sweetalert2.min.js'))?>"></script>
    <script>
        $(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]').prop('disabled', true);

                $.ajax({
                    url: this.action,
                    method: 'POST',
                    dataType: 'json',
                    data: $form.serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).done(function(res) {
                    if (res && res.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Successful',
                            text: res.message || '',
                            timer: 1500,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            heightAuto: false
                        }).then(function() {
                            window.location.href = res.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            text: (res && res.message) || 'Login failed.'
                        });
                        $btn.prop('disabled', false);
                    }
                }).fail(function(xhr) {
                    var res = xhr.responseJSON || {};
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: res.message || 'Login failed. Please try again.'
                    });
                    $btn.prop('disabled', false);
                });
            });
        });
    </script>
    <?php if (!empty($login_success)): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Login Successful',
            text: <?php echo json_encode($login_success); ?>,
            timer: 1500,
            timerProgressBar: true,
            showConfirmButton: false,
            heightAuto: false
        }).then(function() {
            window.location.href = <?php echo json_encode(route('home')); ?>;
        });
    </script>
    <?php endif; ?>
</body>
</html>
