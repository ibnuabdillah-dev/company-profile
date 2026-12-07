
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Produk / Layanan</h4>
            <p class="text-muted mb-0">
                Kelola seluruh produk dan layanan perusahaan.
            </p>
        </div>

        <a href="<?php echo e(route('admin.products.create')); ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Produk / Layanan
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>


            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>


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

                        <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr>
                                <td>
                                    <?php echo e($services->firstItem() + $loop->index); ?>

                                </td>

                                <td>
                                    <?php if($service->image): ?>

                                        <img
                                            src="<?php echo e(filter_var($service->image, FILTER_VALIDATE_URL)
                                                ? $service->image
                                                : asset('storage/' . $service->image)); ?>"
                                            alt="<?php echo e($service->name); ?>"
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

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Tidak ada gambar
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        <?php echo e($service->name); ?>

                                    </span>
                                </td>

                                <td>
                                    <?php echo e($service->category); ?>

                                </td>

                                <td>
                                    <?php echo e($service->target); ?>

                                </td>

                                <td>
                                    <?php if(strtolower($service->status) === 'available'): ?>
                                        <span class="badge bg-success">
                                            <?php echo e($service->status); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <?php echo e($service->status); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="<?php echo e(route('admin.products.edit', $service->id)); ?>" class="btn btn-sm btn-warning" 
                                        title="Edit">Edit</a>

                                        <form
                                            action="<?php echo e(route('admin.products.destroy', $service->id)); ?>"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk / layanan ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    title="Hapus">Hapus</button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="7" class="text-center py-4">

                                    <i class="bi bi-inbox fs-2 text-muted"></i>

                                    <p class="text-muted mb-0 mt-2">
                                        Belum ada data produk / layanan.
                                    </p>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            
            <div class="mt-3">
                <?php echo e($services->links()); ?>

            </div>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/products/index.blade.php ENDPATH**/ ?>