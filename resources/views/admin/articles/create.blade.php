@extends('layouts.admin')
@section('title', 'Tambah Artikel - HRI Admin')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Artikel</h4>
            <p class="text-muted mb-0">
                Tambahkan artikel atau berita baru ke website HRI.
            </p>
        </div>

        <a href="{{ route('admin.articles.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Judul Artikel
                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Masukkan judul artikel"
                           value="{{ old('title') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Ringkasan Artikel
                    </label>

                    <textarea name="excerpt"
                              class="form-control"
                              rows="3"
                              maxlength="500"
                              placeholder="Masukkan ringkasan artikel">{{ old('excerpt') }}</textarea>

                    <small class="text-muted">
                        Maksimal 500 karakter.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Isi Artikel
                    </label>

                    <textarea name="content"
                              class="form-control"
                              rows="10"
                              placeholder="Tuliskan isi artikel di sini..."
                              required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Gambar Artikel
                    </label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP.
                        Maksimal ukuran 2 MB.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Artikel
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="">Pilih Status</option>

                        <option value="draft"
                            {{ old('status') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published"
                            {{ old('status') == 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.articles.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Artikel
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection