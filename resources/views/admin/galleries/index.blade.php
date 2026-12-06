@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Galeri Perusahaan</h4>
            <p class="text-muted mb-0">
                Kelola dokumentasi foto kegiatan dan perusahaan.
            </p>
        </div>

        <a href="{{ route('admin.galleries.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Foto
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- DAFTAR FOTO --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Foto Galeri</h6>
        </div>

        <div class="card-body">

            <div class="row g-4">

                @forelse ($galleries as $gallery)

                    <div class="col-md-6 col-lg-4 col-xl-3">

                        <div class="card h-100 border shadow-sm">

                            {{-- GAMBAR --}}
                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                class="card-img-top"
                                alt="{{ $gallery->title }}"
                                style="height: 190px; object-fit: cover;"
                            >

                            {{-- INFORMASI FOTO --}}
                            <div class="card-body">

                                <span class="badge bg-primary mb-2">
                                    {{ $gallery->category }}
                                </span>

                                <h6 class="fw-bold mb-2">
                                    {{ $gallery->title }}
                                </h6>

                                <p class="text-muted small mb-0">
                                    {{ $gallery->description ?: 'Tidak ada keterangan.' }}
                                </p>

                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="card-footer bg-white d-flex gap-2">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.galleries.show', $gallery->id) }}"
                                   class="btn btn-sm btn-info text-white flex-fill">Detail</a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                                   class="btn btn-sm btn-warning flex-fill">Edit</a>

                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                    method="POST"
                                    class="flex-fill"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger w-100">Hapus</button>
                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- JIKA BELUM ADA FOTO --}}
                    <div class="col-12 text-center py-5">

                        <i class="bi bi-images fs-1 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Belum Ada Foto Galeri
                        </h6>

                        <p class="text-muted mb-3">
                            Silakan tambahkan foto pertama perusahaan.
                        </p>

                        <a href="{{ route('admin.galleries.create') }}"
                           class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>
                            Tambah Foto
                        </a>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="mt-4">
                {{ $galleries->links() }}
            </div>

        </div>
    </div>

</div>

@endsection