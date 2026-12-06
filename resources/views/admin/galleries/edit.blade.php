@extends('layouts.admin')
@section('title', 'Edit Foto Galeri')
@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Foto Galeri</h4>
        <p class="text-muted mb-0">
            Perbarui informasi dan dokumentasi foto perusahaan.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Form Edit Foto</h6>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.galleries.update', $gallery->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Foto</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $gallery->title) }}"
                        required
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori Foto</label>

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
                                {{ old('category', $gallery->category) == $category ? 'selected' : '' }}>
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
                    <label class="form-label fw-semibold">Deskripsi Foto</label>

                    <textarea
                        name="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Masukkan keterangan foto (opsional)"
                    >{{ old('description', $gallery->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- FOTO SAAT INI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Saat Ini</label>

                    <div>
                        <img
                            src="{{ asset('storage/' . $gallery->image) }}"
                            alt="{{ $gallery->title }}"
                            style="width: 220px; height: 150px; object-fit: cover;"
                            class="rounded border"
                        >
                    </div>
                </div>

                {{-- GANTI FOTO --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Foto</label>

                    <input
                        type="file"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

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