@extends('layouts.admin')
@section('title', 'Dashboard Admin - HRI')
@section('content')

<div class="mb-4">
    <h2 class="page-heading mb-1">Dashboard</h2>

    <p class="page-description">
        Selamat datang kembali, {{ session('admin_name') }}.
        Berikut ringkasan pengelolaan website HRI.
    </p>
</div>


{{-- STATISTIK --}}

<div class="row g-3 mb-4">

    {{-- ARTIKEL --}}

    <div class="col-md-6 col-xl-3">
        <div class="stat-card" style="--accent:#3978d5">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label">Total Artikel</div>
                    <div class="stat-number">{{ $totalArticles }}</div>
                </div>

                <div class="stat-icon"
                     style="background:#eaf1ff;color:#3978d5">
                    <i class="bi bi-newspaper"></i>
                </div>

            </div>

            <small class="text-muted">Artikel / Berita</small>

        </div>
    </div>


    {{-- LAYANAN --}}

    <div class="col-md-6 col-xl-3">
        <div class="stat-card" style="--accent:#16a879">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label">Total Layanan</div>
                    <div class="stat-number">{{ $totalServices }}</div>
                </div>

                <div class="stat-icon"
                     style="background:#e5f8f0;color:#16a879">
                    <i class="bi bi-briefcase-fill"></i>
                </div>

            </div>

            <small class="text-muted">Produk / Layanan HRI</small>

        </div>
    </div>


    {{-- GALERI --}}

    <div class="col-md-6 col-xl-3">
        <div class="stat-card" style="--accent:#8b61d8">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label">Total Galeri</div>
                    <div class="stat-number">{{ $totalGalleries }}</div>
                </div>

                <div class="stat-icon"
                     style="background:#f0eaff;color:#8b61d8">
                    <i class="bi bi-images"></i>
                </div>

            </div>

            <small class="text-muted">Foto / Dokumentasi</small>

        </div>
    </div>


    {{-- PROFIL --}}

    <div class="col-md-6 col-xl-3">
        <div class="stat-card" style="--accent:#e49a35">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label">Profil Perusahaan</div>
                    <div class="stat-number">{{ $totalProfiles }}</div>
                </div>

                <div class="stat-icon"
                     style="background:#fff3df;color:#e49a35">
                    <i class="bi bi-building"></i>
                </div>

            </div>

            <small class="text-muted">Data perusahaan</small>

        </div>
    </div>

</div>


{{-- WELCOME BANNER DAN INFORMASI ADMIN --}}

<div class="row g-3 mb-4">

    <div class="col-lg-8">

        <div class="welcome-banner">

            <span class="badge bg-primary mb-3"
                  style="width:fit-content">
                HRI MANAGEMENT SYSTEM
            </span>

            <h2>
                Welcome to HRI Admin Dashboard
            </h2>

            <p>
                Kelola informasi perusahaan, artikel, layanan,
                dan dokumentasi HRI melalui satu sistem
                administrasi yang terintegrasi.
            </p>

            <div class="welcome-security">

                <div class="welcome-security-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <div class="fw-bold">
                        Secure Administration
                    </div>

                    <small>
                        Sistem administrasi dilindungi
                        oleh autentikasi dan middleware.
                    </small>
                </div>

            </div>

        </div>

    </div>


    {{-- INFORMASI ADMIN --}}

    <div class="col-lg-4">

        <div class="content-card h-100">

            <h5 class="fw-bold mb-4">
                Informasi Administrator
            </h5>

            <div class="text-center mb-4">

                <div class="info-avatar mx-auto mb-3">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h6 class="fw-bold mb-1">
                    {{ session('admin_name') }}
                </h6>

                <span class="badge bg-success">
                    Administrator Aktif
                </span>

            </div>

            <div class="info-row">
                <span class="text-muted">Nama</span>

                <strong>
                    {{ session('admin_name') }}
                </strong>
            </div>

            <div class="info-row">
                <span class="text-muted">Email</span>

                <strong class="text-break">
                    {{ session('admin_email') }}
                </strong>
            </div>

            <div class="info-row">
                <span class="text-muted">Hak Akses</span>

                <strong>Administrator</strong>
            </div>

        </div>

    </div>

</div>


{{-- AKTIVITAS TERBARU --}}

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="fw-bold mb-1">
                Aktivitas Terbaru
            </h5>

            <p class="text-muted small mb-0">
                Ringkasan aktivitas pengelolaan website.
            </p>
        </div>

        <i class="bi bi-clock-history fs-4 text-primary"></i>

    </div>


    {{-- DAFTAR AKTIVITAS --}}

    @forelse ($activities as $activity)

        <div class="d-flex align-items-start gap-3 py-3 border-bottom">

            {{-- ICON AKTIVITAS --}}

            <div class="stat-icon flex-shrink-0"
                 style="
                    width:42px;
                    height:42px;
                    background:{{ $activity->action === 'create' ? '#e5f8f0' : ($activity->action === 'update' ? '#eaf1ff' : '#fff0f0') }};
                    color:{{ $activity->action === 'create' ? '#16a879' : ($activity->action === 'update' ? '#3978d5' : '#dc3545') }};
                 ">

                @if ($activity->action === 'create')
                    <i class="bi bi-plus-circle"></i>

                @elseif ($activity->action === 'update')
                    <i class="bi bi-pencil-square"></i>

                @elseif ($activity->action === 'delete')
                    <i class="bi bi-trash"></i>

                @else
                    <i class="bi bi-clock-history"></i>
                @endif

            </div>


            {{-- DETAIL AKTIVITAS --}}

            <div class="flex-grow-1">

                <div class="fw-semibold">
                    {{ $activity->description }}
                </div>

                <div class="small text-muted mt-1">

                    <i class="bi bi-person me-1"></i>
                    {{ $activity->admin_name }}

                    <span class="mx-2">•</span>

                    <i class="bi bi-clock me-1"></i>
                    {{ $activity->created_at->format('d M Y, H:i') }}

                </div>

            </div>


            {{-- LABEL AKTIVITAS --}}

            <div class="flex-shrink-0">

                @if ($activity->action === 'create')
                    <span class="badge bg-success">
                        Tambah
                    </span>

                @elseif ($activity->action === 'update')
                    <span class="badge bg-primary">
                        Edit
                    </span>

                @elseif ($activity->action === 'delete')
                    <span class="badge bg-danger">
                        Hapus
                    </span>
                @endif

            </div>

        </div>

    @empty

        {{-- JIKA BELUM ADA AKTIVITAS --}}

        <div class="activity-empty">

            <i class="bi bi-inbox fs-1"></i>

            <h6 class="mt-3 fw-bold">
                Belum Ada Aktivitas
            </h6>

            <p class="small mb-0">
                Aktivitas pengelolaan website akan ditampilkan
                di bagian ini setelah admin melakukan perubahan data.
            </p>

        </div>

    @endforelse

</div>

@endsection