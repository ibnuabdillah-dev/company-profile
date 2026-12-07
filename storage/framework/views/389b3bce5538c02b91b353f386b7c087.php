
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Artikel</h4>
            <p class="text-muted mb-0">
                Kelola artikel dan berita perusahaan.
            </p>
        </div>

        <a href="<?php echo e(route('admin.articles.create')); ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Artikel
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
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul Artikel</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <?php echo e($articles->firstItem() + $loop->index); ?>

                                </td>

                                <td>
                                    <?php if($article->image): ?>
                                        <img
                                            src="<?php echo e(asset('storage/' . $article->image)); ?>"
                                            width="65"
                                            height="45"
                                            class="rounded object-fit-cover"
                                            alt="Gambar artikel">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex
                                            align-items-center justify-content-center"
                                            style="width:65px;height:45px">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <?php echo e($article->title); ?>

                                    </div>
                                </td>

                                <td>
                                    <?php if($article->status === 'published'): ?>
                                        <span class="badge bg-success">
                                            Published
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php echo e($article->created_at->format('d/m/Y')); ?>

                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="<?php echo e(route('admin.articles.show', $article->id)); ?>"
                                           class="btn btn-sm btn-info text-white"
                                           title="Detail">
                                           <h9>Detail</h9>
                                        </a>

                                        <a href="<?php echo e(route('admin.articles.edit', $article->id)); ?>"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                           <h9>Edit</h9>
                                        </a>

                                        <form action="<?php echo e(route('admin.articles.destroy', $article->id)); ?>"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <h9>Hapus</h9>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada artikel.
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($articles->links()); ?>

            </div>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/articles/index.blade.php ENDPATH**/ ?>