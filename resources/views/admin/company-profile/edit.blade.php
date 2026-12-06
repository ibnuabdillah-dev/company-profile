@extends('layouts.admin')
@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profil Perusahaan</h4>
            <p class="text-muted mb-0">
                Kelola informasi dan identitas perusahaan.
            </p>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terdapat kesalahan pada pengisian form:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.company-profile.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- IDENTITAS PERUSAHAAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Identitas Perusahaan</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Perusahaan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="company_name"
                           class="form-control"
                           value="{{ old('company_name', $profile->company_name ?? '') }}"
                           placeholder="Masukkan nama perusahaan"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tagline Perusahaan
                    </label>

                    <input type="text"
                           name="tagline"
                           class="form-control"
                           value="{{ old('tagline', $profile->tagline ?? '') }}"
                           placeholder="Masukkan tagline perusahaan">
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Deskripsi Perusahaan
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan deskripsi perusahaan">{{ old('description', $profile->description ?? '') }}</textarea>
                </div>

            </div>
        </div>

        {{-- SEJARAH PERUSAHAAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Sejarah Perusahaan</h6>
            </div>

            <div class="card-body">
                <textarea name="history"
                          class="form-control"
                          rows="5"
                          placeholder="Tuliskan sejarah perusahaan">{{ old('history', $profile->history ?? '') }}</textarea>
            </div>
        </div>

        {{-- VISI DAN MISI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Visi dan Misi</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Visi Perusahaan
                    </label>

                    <textarea name="vision"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan visi perusahaan">{{ old('vision', $profile->vision ?? '') }}</textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Misi Perusahaan
                    </label>

                    <textarea name="mission"
                              class="form-control"
                              rows="5"
                              placeholder="Tuliskan misi perusahaan">{{ old('mission', $profile->mission ?? '') }}</textarea>
                </div>

            </div>
        </div>

        {{-- KONTAK PERUSAHAAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Kontak Perusahaan</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Alamat Perusahaan
                    </label>

                    <textarea name="address"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat perusahaan">{{ old('address', $profile->address ?? '') }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $profile->phone ?? '') }}"
                               placeholder="Masukkan nomor telepon">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email Perusahaan
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $profile->email ?? '') }}"
                               placeholder="Masukkan email perusahaan">
                    </div>

                </div>

            </div>
        </div>

        {{-- LOGO PERUSAHAAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Logo Perusahaan</h6>
            </div>

            <div class="card-body">

                @if ($profile && $profile->logo)
                    <div class="mb-3">
                        <p class="fw-semibold mb-2">Logo Saat Ini:</p>

                        <img src="{{ asset('storage/' . $profile->logo) }}"
                             alt="Logo Perusahaan"
                             style="max-width: 180px; max-height: 120px; object-fit: contain;"
                             class="border rounded p-2">
                    </div>
                @endif

                <label class="form-label fw-semibold">
                    Upload Logo Baru
                </label>

                <input type="file"
                       name="logo"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

            </div>
        </div>

        {{-- ACTION BUTTON --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <button type="reset" class="btn btn-light border">
                Reset
            </button>

            <button type="submit" class="btn btn-primary">
                Simpan Profil Perusahaan
            </button>

        </div>

    </form>

</div>

@endsection