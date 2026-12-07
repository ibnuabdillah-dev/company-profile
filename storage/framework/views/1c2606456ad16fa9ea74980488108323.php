<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'HRI | Human Reliability Intelligence'); ?></title>
    <meta name="description" content="HRI — solusi informasi dan verifikasi untuk membantu pengambilan keputusan yang lebih terpercaya.">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>

<nav class="navbar navbar-expand-lg site-navbar">
    <div class="container">

        <a class="navbar-brand brand" href="<?php echo e(route('home')); ?>" aria-label="HRI Home">
            <?php if(file_exists(public_path('images/logo.png'))): ?>
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Human Reliability Intelligence" class="brand-logo">
            <?php else: ?>
                <span class="brand-text">HRI</span>
            <?php endif; ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"
                       href="<?php echo e(route('home')); ?>">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>"
                       href="<?php echo e(route('about')); ?>">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('services.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('services.index')); ?>">
                        Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('contact*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('contact')); ?>">
                        Contact Us
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo e(route('admin.login')); ?>"
                       class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Login
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="site-footer">
    <div class="container text-center">
        <p class="footer-copy mb-0">
            &copy; <?php echo e(date('Y')); ?> Human Reliability Intelligence
        </p>
    </div>
</footer>

</body>
</html><?php /**PATH C:\laragon\www\company_profile\resources\views/layouts/app.blade.php ENDPATH**/ ?>