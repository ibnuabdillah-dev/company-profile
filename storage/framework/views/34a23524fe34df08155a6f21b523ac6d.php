<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - HRI</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    135deg,
                    rgba(3, 15, 35, 0.45),
                    rgba(4, 24, 52, 0.55)
                ),
                url('<?php echo e(asset('images/login-bg.png')); ?>') center center / cover no-repeat fixed;

            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            background: transparent;
        }

        .login-card {
            width: 100%;
            padding: 10px 38px 38px;

            background: rgba(7, 24, 48, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 20px;

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .login-logo {
            width: 50px;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            background: transparent;
        }

        .login-logo img {
            width: 300px;
            height: 300px;
            object-fit: contain;
        }

        .login-title {
            color: white;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: rgba(255, 255, 255, 0.75);
            font-size: 14px;
            line-height: 1.6;
        }

        .form-label {
            color: #e5edf8;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .form-control {
            min-height: 49px;
            color: #ffffff !important;

            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 9px;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.85) !important;
            opacity: 1;
        }

        .form-control:focus,
        .form-control:not(:placeholder-shown) {
            color: #172b45 !important;
            background: #eaf1ff !important;
            background-color: #eaf1ff !important;

            border-color: #69a9ff;
            outline: none;

            box-shadow: 0 0 0 3px rgba(75, 145, 230, 0.15);
        }

        .form-control:focus::placeholder {
            color: #8895a7 !important;
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #172b45 !important;
            -webkit-box-shadow: 0 0 0 1000px #eaf1ff inset !important;
            box-shadow: 0 0 0 1000px #eaf1ff inset !important;
            transition: background-color 9999s ease-in-out 0s;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);

            color: #ffffff;
            cursor: pointer;

            border: none;
            background: none;
            padding: 0;

            font-size: 18px;
            z-index: 5;

            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
        }

        .password-wrapper:focus-within .toggle-password,
        .password-wrapper .form-control:not(:placeholder-shown) ~ .toggle-password {
            color: #334b68;
            text-shadow: none;
        }

        .toggle-password:hover {
            color: #69a9ff;
        }

        .password-wrapper:focus-within .toggle-password:hover {
            color: #20539b;
        }

        .btn-login {
            min-height: 49px;

            background: linear-gradient(135deg, #367bd0, #20539b);
            color: white;

            border: none;
            border-radius: 9px;

            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #4c91e8, #2865b5);
            color: white;
            transform: translateY(-2px);

            box-shadow: 0 8px 20px rgba(35, 105, 190, 0.3);
        }

        .btn-login:focus-visible {
            outline: 3px solid rgba(105, 169, 255, 0.6);
            outline-offset: 3px;
        }

        .login-footer {
            color: rgba(255, 255, 255, 0.65);
            font-size: 12px;
        }

        .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        @media (max-width: 576px) {
            body {
                padding: 18px;
                background-attachment: scroll;
            }

            .login-card {
                padding: 32px 24px;
            }

            .login-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-card">

            <div class="text-center mb-4">

                <div class="login-logo">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo HRI">
                </div>

                <h3 class="login-title">
                    Welcome Back
                </h3>

                <p class="login-subtitle">
                    Login untuk mengakses dashboard admin HRI.
                </p>

            </div>

            <?php if(session('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.login.process')); ?>" method="POST">

                <?php echo csrf_field(); ?>

                <div class="mb-3">

                    <label class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="Masukkan email"
                        value="<?php echo e(old('email')); ?>"
                        required
                        autofocus
                    >

                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>

                    </div>

                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger small mt-1">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>

            </form>

            <div class="text-center mt-4">

                <small class="login-footer">
                    &copy; <?php echo e(date('Y')); ?> HRI Company Profile
                </small>

            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';

                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');

                button.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                password.type = 'password';

                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');

                button.setAttribute('aria-label', 'Tampilkan password');
            }
        }
    </script>

</body>
</html><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>