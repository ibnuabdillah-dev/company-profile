@extends('layouts.admin')
@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Produk / Layanan</h4>
        <p class="text-muted mb-0">
            Perbarui informasi produk atau layanan perusahaan.
        </p>
    </div>


    {{-- FORM EDIT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.products.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- NAMA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Produk / Layanan
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- KATEGORI --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kategori
                        </label>

                        <input type="text"
                               name="category"
                               class="form-control @error('category') is-invalid @enderror"
                               value="{{ old('category', $product->category) }}"
                               required>

                        @error('category')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- TARGET --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Target Pengguna
                        </label>

                        <input type="text"
                               name="target"
                               class="form-control @error('target') is-invalid @enderror"
                               value="{{ old('target', $product->target) }}"
                               required>

                        @error('target')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="Available"
                                {{ old('status', $product->status) == 'Available' ? 'selected' : '' }}>
                                Available
                            </option>

                            <option value="Unavailable"
                                {{ old('status', $product->status) == 'Unavailable' ? 'selected' : '' }}>
                                Unavailable
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- HARGA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Harga (Opsional)
                        </label>

                        <input type="number"
                               name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $product->price) }}"
                               min="0"
                               step="0.01">

                        @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- LINK WEBSITE --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Link Website (Opsional)
                        </label>

                        <input type="url"
                               name="external_url"
                               class="form-control @error('external_url') is-invalid @enderror"
                               value="{{ old('external_url', $product->external_url) }}"
                               placeholder="https://example.com">

                        @error('external_url')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- DESKRIPSI --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  required>{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    {{-- GAMBAR SAAT INI --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Gambar Saat Ini
                        </label>

                        @if ($product->image)

                            <div class="mb-3">
                                <img
                                    src="{{ filter_var($product->image, FILTER_VALIDATE_URL)
                                        ? $product->image
                                        : asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    width="180"
                                    height="120"
                                    class="rounded border"
                                    style="object-fit: cover;"
                                >
                            </div>

                        @else

                            <p class="text-muted">
                                Belum ada gambar.
                            </p>

                        @endif

                    </div>


                    {{-- UPLOAD GAMBAR BARU --}}
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Ganti Gambar (Opsional)
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>

                    </div>

                </div>


                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="reset" class="btn btn-light border">Reset</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection