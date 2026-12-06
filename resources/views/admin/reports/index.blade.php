@extends('layouts.admin')
@section('title', 'Laporan Produk & Layanan')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Produk & Layanan</h4>
            <p class="text-muted mb-0">
                Rekapitulasi seluruh data produk dan layanan perusahaan.
            </p>
        </div>

        <a href="{{ route('admin.reports.export') }}"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-2"></i>
            Export PDF
        </a>
    </div>

    {{-- RINGKASAN DATA --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Produk / Layanan</p>
                    <h3 class="fw-bold mb-0">{{ $services->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Status Available</p>
                    <h3 class="fw-bold mb-0">
                        {{ $services->where('status', 'Available')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Status Lainnya</p>
                    <h3 class="fw-bold mb-0">
                        {{ $services->where('status', '!=', 'Available')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Data Produk dan Layanan</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Target</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $service->name }}</td>
                                <td>{{ $service->category }}</td>
                                <td>{{ $service->target }}</td>
                    
                                <td>
                                    <span class="badge {{ $service->status === 'Available' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $service->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data produk atau layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection