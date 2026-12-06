@extends('layouts.admin')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Produk / Layanan</h4>
            <p class="text-muted mb-0">
                Kelola seluruh produk dan layanan perusahaan.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Produk / Layanan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th width="100">Gambar</th>
                            <th>Nama Produk / Layanan</th>
                            <th>Kategori</th>
                            <th>Target</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($services as $service)

                            <tr>
                                <td>
                                    {{ $services->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($service->image)

                                        <img
                                            src="{{ filter_var($service->image, FILTER_VALIDATE_URL)
                                                ? $service->image
                                                : asset('storage/' . $service->image) }}"
                                            alt="{{ $service->name }}"
                                            width="70"
                                            height="55"
                                            class="rounded"
                                            style="object-fit: cover;"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                                        >

                                        <span class="text-muted"
                                              style="display: none;">
                                            Gambar gagal dimuat
                                        </span>

                                    @else

                                        <span class="text-muted">
                                            Tidak ada gambar
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $service->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $service->category }}
                                </td>

                                <td>
                                    {{ $service->target }}
                                </td>

                                <td>
                                    @if (strtolower($service->status) === 'available')
                                        <span class="badge bg-success">
                                            {{ $service->status }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $service->status }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.products.edit', $service->id) }}" class="btn btn-sm btn-warning" 
                                        title="Edit">Edit</a>

                                        <form
                                            action="{{ route('admin.products.destroy', $service->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk / layanan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    title="Hapus">Hapus</button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">

                                    <i class="bi bi-inbox fs-2 text-muted"></i>

                                    <p class="text-muted mb-0 mt-2">
                                        Belum ada data produk / layanan.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $services->links() }}
            </div>

        </div>
    </div>

</div>

@endsection