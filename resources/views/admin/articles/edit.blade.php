@extends('layouts.admin')
@section('title', 'Edit Artikel - HRI Admin')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Artikel</h4>
            <p class="text-muted mb-0">Perbarui informasi artikel.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.update', $article->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $article->title) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ringkasan Artikel</label>
                    <textarea name="excerpt"
                              class="form-control"
                              rows="3"
                              maxlength="500">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>
                    <textarea name="content"
                              class="form-control"
                              rows="10"
                              required>{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>

                    @if($article->image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="Gambar artikel"
                                 class="rounded"
                                 style="max-width:250px; max-height:160px; object-fit:cover;">
                        </div>
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Artikel</label>

                    <select name="status" class="form-select" required>
                        <option value="draft"
                            {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published"
                            {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>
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
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection