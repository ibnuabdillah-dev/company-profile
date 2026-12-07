
<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profil Perusahaan</h4>
            <p class="text-muted mb-0">
                Kelola informasi dan identitas perusahaan.
            </p>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Terdapat kesalahan pada pengisian form:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.company-profile.update')); ?>"
          method="POST"
          enctype="multipart/form-data">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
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
                           value="<?php echo e(old('company_name', $profile->company_name ?? '')); ?>"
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
                           value="<?php echo e(old('tagline', $profile->tagline ?? '')); ?>"
                           placeholder="Masukkan tagline perusahaan">
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Deskripsi Perusahaan
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan deskripsi perusahaan"><?php echo e(old('description', $profile->description ?? '')); ?></textarea>
                </div>

            </div>
        </div>

        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Sejarah Perusahaan</h6>
            </div>

            <div class="card-body">
                <textarea name="history"
                          class="form-control"
                          rows="5"
                          placeholder="Tuliskan sejarah perusahaan"><?php echo e(old('history', $profile->history ?? '')); ?></textarea>
            </div>
        </div>

        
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
                              placeholder="Tuliskan visi perusahaan"><?php echo e(old('vision', $profile->vision ?? '')); ?></textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Misi Perusahaan
                    </label>

                    <textarea name="mission"
                              class="form-control"
                              rows="5"
                              placeholder="Tuliskan misi perusahaan"><?php echo e(old('mission', $profile->mission ?? '')); ?></textarea>
                </div>

            </div>
        </div>

        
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
                              placeholder="Masukkan alamat perusahaan"><?php echo e(old('address', $profile->address ?? '')); ?></textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="<?php echo e(old('phone', $profile->phone ?? '')); ?>"
                               placeholder="Masukkan nomor telepon">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email Perusahaan
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?php echo e(old('email', $profile->email ?? '')); ?>"
                               placeholder="Masukkan email perusahaan">
                    </div>

                </div>

            </div>
        </div>

        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Logo Perusahaan</h6>
            </div>

            <div class="card-body">

                <?php if($profile && $profile->logo): ?>
                    <div class="mb-3">
                        <p class="fw-semibold mb-2">Logo Saat Ini:</p>

                        <img src="<?php echo e(asset('storage/' . $profile->logo)); ?>"
                             alt="Logo Perusahaan"
                             style="max-width: 180px; max-height: 120px; object-fit: contain;"
                             class="border rounded p-2">
                    </div>
                <?php endif; ?>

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/company-profile/edit.blade.php ENDPATH**/ ?>