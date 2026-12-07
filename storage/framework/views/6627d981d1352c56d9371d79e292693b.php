
<?php $__env->startSection('title', 'Detail Foto Galeri'); ?>
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Foto Galeri</h4>
            <p class="text-muted mb-0">
                Informasi lengkap dokumentasi foto perusahaan.
            </p>
        </div>

        <a href="<?php echo e(route('admin.galleries.index')); ?>"
           class="btn btn-secondary">Kembali</a>
    </div>

    
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Informasi Foto</h6>
        </div>

        <div class="card-body">

            <div class="row g-4">

                
                <div class="col-lg-5">

                    <img
                        src="<?php echo e(asset('storage/' . $gallery->image)); ?>"
                        alt="<?php echo e($gallery->title); ?>"
                        class="img-fluid rounded border w-100"
                        style="max-height: 400px; object-fit: contain;"
                    >

                </div>

                
                <div class="col-lg-7">

                    <h4 class="fw-bold mb-3">
                        <?php echo e($gallery->title); ?>

                    </h4>

                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">
                            Kategori
                        </label>

                        <span class="badge bg-primary">
                            <?php echo e($gallery->category); ?>

                        </span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">
                            Deskripsi
                        </label>

                        <p class="mb-0">
                            <?php echo e($gallery->description ?: 'Tidak ada deskripsi.'); ?>

                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1">
                            Tanggal Ditambahkan
                        </label>

                        <p class="mb-0">
                            <?php echo e($gallery->created_at->format('d F Y, H:i')); ?>

                        </p>
                    </div>

                    <div class="d-flex gap-2">

                        <a href="<?php echo e(route('admin.galleries.edit', $gallery->id)); ?>"
                           class="btn btn-warning">Edit Foto</a>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/galleries/show.blade.php ENDPATH**/ ?>