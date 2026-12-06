<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HRI | Human Reliability Intelligence')</title>
    <meta name="description" content="HRI — solusi informasi dan verifikasi untuk membantu pengambilan keputusan yang lebih terpercaya.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg site-navbar">
    <div class="container">

        <a class="navbar-brand brand" href="{{ route('home') }}" aria-label="HRI Home">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Human Reliability Intelligence" class="brand-logo">
            @else
                <span class="brand-text">HRI</span>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                       href="{{ route('services.index') }}">
                        Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}"
                       href="{{ route('contact') }}">
                        Contact Us
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.login') }}"
                       class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Login
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container text-center">
        <p class="footer-copy mb-0">
            &copy; {{ date('Y') }} Human Reliability Intelligence
        </p>
    </div>
</footer>

</body>
</html>