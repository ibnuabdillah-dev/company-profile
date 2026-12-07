<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'HRI Admin Panel'); ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        :root {
            --navy: #10264b;
            --blue: #1e5baa;
            --background: #f3f6fb;
            --text: #25344d;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* SIDEBAR */

        .sidebar-logo {
            width: 150px;
            height: 55px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .admin-sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            top: 0;
            left: 0;
            background: var(--navy);
            color: white;
            padding: 25px 14px;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .admin-brand {
            padding: 0 14px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .admin-brand h2 {
            font-size: 38px;
            font-weight: 800;
            font-style: italic;
            margin: 0;
        }

        .admin-brand p {
            font-size: 11px;
            color: #b7c6dd;
            margin: 2px 0 0;
            line-height: 1.5;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 700;
            color: #9aacc8;
            letter-spacing: 1px;
            margin: 27px 12px 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #dce5f2;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #20549b;
            color: white;
        }

        .sidebar-logout {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        /* MAIN CONTENT */

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
            min-width: 0;
            width: calc(100% - 250px);
        }

        /* NAVBAR */

        .admin-navbar {
            height: 68px;
            background: white;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e9edf3;
        }

        .navbar-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 24px;
            color: var(--navy);
            cursor: pointer;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5edf9;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .admin-profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .admin-profile-role {
            font-size: 11px;
            color: #7b8799;
        }

        /* CONTENT */

        .admin-content {
            padding: 30px;
            min-height: calc(100vh - 125px);
            min-width: 0;
            overflow-wrap: break-word;
        }

        .admin-content img {
            max-width: 100%;
        }

        .admin-content .table-responsive {
            overflow-x: auto;
        }

        .page-heading {
            font-size: 27px;
            font-weight: 750;
            color: #172b4d;
        }

        .page-description {
            color: #6e7d91;
            font-size: 13px;
        }

        /* STATISTIK */

        .stat-card {
            position: relative;
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 10px;
            padding: 20px;
            min-height: 125px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(20,40,70,.03);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 80px;
            border-radius: 50%;
            right: -35px;
            bottom: -40px;
            background: var(--accent);
            opacity: .13;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin-top: 8px;
        }

        .stat-label {
            font-size: 12px;
            color: #61718a;
        }

        /* CARD */

        .content-card {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 3px 10px rgba(20,40,70,.03);
        }

        /* WELCOME BANNER */

        .welcome-banner {
            position: relative;
            min-height: 320px;
            padding: 32px;
            border-radius: 10px;
            overflow: hidden;
            color: white;
            background:
                linear-gradient(100deg,
                rgba(13,43,86,.98),
                rgba(20,77,145,.85)),
                url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200')
                center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-banner h2 {
            font-size: 30px;
            font-weight: 800;
            max-width: 420px;
        }

        .welcome-banner p {
            font-size: 14px;
            line-height: 1.7;
            max-width: 450px;
            color: #e5edf8;
        }

        .welcome-security {
            border-top: 1px solid rgba(255,255,255,.25);
            margin-top: 15px;
            padding-top: 17px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome-security-icon {
            width: 48px;
            height: 48px;
            background: #2876e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        /* INFORMASI ADMIN */

        .info-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e7eef9;
            color: #4772b2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-top: 1px solid #edf0f5;
            font-size: 13px;
        }

        .activity-empty {
            text-align: center;
            padding: 28px 10px;
            color: #8292aa;
        }

        /* FOOTER */

        .admin-footer {
            padding: 18px 30px;
            border-top: 1px solid #e8edf4;
            background: white;
            text-align: right;
            font-size: 11px;
            color: #78879d;
        }

        /* RESPONSIVE TABLET DAN HP */

        @media (max-width: 991.98px) {

            .admin-sidebar {
                transform: translateX(-100%);
                width: 250px;
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .navbar-toggle {
                display: block;
            }

            .admin-content {
                padding: 20px;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* RESPONSIVE HP */

        @media (max-width: 576px) {

            .admin-navbar {
                padding: 0 15px;
            }

            .admin-content {
                padding: 15px;
            }

            .welcome-banner {
                padding: 22px;
                min-height: auto;
            }

            .welcome-banner h2 {
                font-size: 24px;
            }

            .content-card {
                padding: 17px;
            }

            .page-heading {
                font-size: 23px;
            }

            .admin-profile-name {
                font-size: 12px;
            }

            .admin-profile-role {
                font-size: 10px;
            }

            .admin-avatar {
                width: 35px;
                height: 35px;
                font-size: 20px;
            }

            .admin-footer {
                padding: 15px;
                text-align: center;
            }

            .info-row {
                flex-wrap: wrap;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    

    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-brand">
            <img src="<?php echo e(asset('images/logo.png')); ?>"
                 alt="Logo HRI"
                 class="sidebar-logo">
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <a href="<?php echo e(route('admin.dashboard')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-house-door-fill"></i>
            Dashboard
        </a>

        <div class="sidebar-label">PENGELOLAAN WEBSITE</div>

        <a href="<?php echo e(route('admin.articles.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.articles.*') ? 'active' : ''); ?>">
            <i class="bi bi-newspaper"></i>
            Artikel / Berita
        </a>

        <a href="<?php echo e(route('admin.company-profile.edit')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.company-profile.*') ? 'active' : ''); ?>">
            <i class="bi bi-building"></i>
            Profil Perusahaan
        </a>

        <a href="<?php echo e(route('admin.products.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
            <i class="bi bi-briefcase-fill"></i>
            Produk / Layanan
        </a>

        <a href="<?php echo e(route('admin.galleries.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.galleries.*') ? 'active' : ''); ?>">
            <i class="bi bi-image"></i>
            Galeri
        </a>

        <a href="<?php echo e(route('admin.reports.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>">
            <i class="bi bi-file-earmark-pdf"></i>
            Laporan PDF
        </a>

        <div class="sidebar-label">LAINNYA</div>

        <a href="<?php echo e(route('home')); ?>"
           target="_blank"
           class="sidebar-link">
            <i class="bi bi-globe"></i>
            Lihat Website
        </a>

        <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <button type="submit" class="sidebar-link sidebar-logout">
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </button>
        </form>

    </aside>

    

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    

    <main class="admin-main">

        

        <nav class="admin-navbar">

            

            <button class="navbar-toggle"
                    id="sidebarToggle"
                    type="button"
                    aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            

            <div class="admin-profile ms-auto">

                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div class="admin-profile-name">
                        <?php echo e(session('admin_name')); ?>

                    </div>

                    <div class="admin-profile-role">
                        Administrator
                    </div>
                </div>

            </div>

        </nav>

        

        <section class="admin-content">
            <?php echo $__env->yieldContent('content'); ?>
        </section>

        

        <footer class="admin-footer">
            &copy; <?php echo e(date('Y')); ?>

            Human Reliability Intelligence.
            All rights reserved.
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function () {
            if (window.innerWidth > 991) {
                closeSidebar();
            }
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH C:\laragon\www\company_profile\resources\views/layouts/admin.blade.php ENDPATH**/ ?>