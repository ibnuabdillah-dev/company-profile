
<?php $__env->startSection('title', 'Galeri'); ?>
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Galeri Perusahaan</h4>
            <p class="text-muted mb-0">
                Kelola dokumentasi foto kegiatan dan perusahaan.
            </p>
        </div>

        <a href="<?php echo e(route('admin.galleries.create')); ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Foto
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Foto Galeri</h6>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <div class="col-md-6 col-lg-4 col-xl-3">

                        <div class="card h-100 border shadow-sm">

                            
                            <img
                                src="<?php echo e(asset('storage/' . $gallery->image)); ?>"
                                class="card-img-top"
                                alt="<?php echo e($gallery->title); ?>"
                                style="height: 190px; object-fit: cover;"
                            >

                            
                            <div class="card-body">

                                <span class="badge bg-primary mb-2">
                                    <?php echo e($gallery->category); ?>

                                </span>

                                <h6 class="fw-bold mb-2">
                                    <?php echo e($gallery->title); ?>

                                </h6>

                                <p class="text-muted small mb-0">
                                    <?php echo e($gallery->description ?: 'Tidak ada keterangan.'); ?>

                                </p>

                            </div>

                            
                            <div class="card-footer bg-white d-flex gap-2">

                                
                                <a href="<?php echo e(route('admin.galleries.show', $gallery->id)); ?>"
                                   class="btn btn-sm btn-info text-white flex-fill">Detail</a>

                                
                                <a href="<?php echo e(route('admin.galleries.edit', $gallery->id)); ?>"
                                   class="btn btn-sm btn-warning flex-fill">Edit</a>

                                
                                <form
                                    action="<?php echo e(route('admin.galleries.destroy', $gallery->id)); ?>"
                                    method="POST"
                                    class="flex-fill"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit"
                                            class="btn btn-sm btn-danger w-100">Hapus</button>
                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    
                    <div class="col-12 text-center py-5">

                        <i class="bi bi-images fs-1 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Belum Ada Foto Galeri
                        </h6>

                        <p class="text-muted mb-3">
                            Silakan tambahkan foto pertama perusahaan.
                        </p>

                        <a href="<?php echo e(route('admin.galleries.create')); ?>"
                           class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>
                            Tambah Foto
                        </a>

                    </div>

                <?php endif; ?>

            </div>

            
            <div class="mt-4">
                <?php echo e($galleries->links()); ?>

            </div>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/galleries/index.blade.php ENDPATH**/ ?>