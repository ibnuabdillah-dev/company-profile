@extends('layouts.admin')
@section('title', 'Tambah Foto Galeri')
@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Foto Galeri</h4>
        <p class="text-muted mb-0">
            Tambahkan dokumentasi foto perusahaan.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Form Tambah Foto</h6>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.galleries.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Judul Foto
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title') }}"
                        placeholder="Masukkan judul foto"
                        required
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori Foto
                    </label>

                    <select
                        name="category"
                        class="form-select @error('category') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih Kategori</option>

                        @foreach ([
                            'Lingkungan Kantor',
                            'Kegiatan Tim',
                            'Kegiatan Perusahaan',
                            'Aktivitas Operasional',
                            'Dokumentasi Acara',
                            'Identitas Perusahaan'
                        ] as $category)

                            <option value="{{ $category }}"
                                {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>

                        @endforeach

                    </select>

                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi Foto
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Masukkan keterangan foto (opsional)"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- UPLOAD FOTO --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Upload Foto
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">Simpan Foto</button>

                    <a href="{{ route('admin.galleries.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection