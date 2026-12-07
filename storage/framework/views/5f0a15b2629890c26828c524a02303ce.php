
<?php $__env->startSection('title', 'Laporan Produk & Layanan'); ?>
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Produk & Layanan</h4>
            <p class="text-muted mb-0">
                Rekapitulasi seluruh data produk dan layanan perusahaan.
            </p>
        </div>

        <a href="<?php echo e(route('admin.reports.export')); ?>"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-2"></i>
            Export PDF
        </a>
    </div>

    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Produk / Layanan</p>
                    <h3 class="fw-bold mb-0"><?php echo e($services->count()); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Status Available</p>
                    <h3 class="fw-bold mb-0">
                        <?php echo e($services->where('status', 'Available')->count()); ?>

                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Status Lainnya</p>
                    <h3 class="fw-bold mb-0">
                        <?php echo e($services->where('status', '!=', 'Available')->count()); ?>

                    </h3>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Data Produk dan Layanan</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Target</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($service->name); ?></td>
                                <td><?php echo e($service->category); ?></td>
                                <td><?php echo e($service->target); ?></td>
                    
                                <td>
                                    <span class="badge <?php echo e($service->status === 'Available' ? 'bg-success' : 'bg-secondary'); ?>">
                                        <?php echo e($service->status); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data produk atau layanan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>