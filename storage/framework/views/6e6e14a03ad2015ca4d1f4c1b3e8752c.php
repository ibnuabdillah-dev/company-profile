<?php $__env->startSection('title', 'Services | HRI'); ?>
<?php $__env->startSection('content'); ?>

<section class="hero hero-services">
    <div class="container hero-inner">
        <div class="hero-copy">

            <div class="eyebrow">LAYANAN HRI</div>

            <h1>
                Solusi untuk Kebutuhan <br>
                Verifikasi dan Informasi
            </h1>

            <p>
                Beragam layanan untuk membantu individu dan perusahaan mendapatkan informasi yang lebih akurat dan dapat dipercaya.
            </p>

        </div>
    </div>
</section>


<section class="section">
    <div class="container">

        <div class="section-heading-row services-heading">

            <div>
                <h2 class="section-title">
                    Layanan yang Kami Sediakan
                </h2>

                <p class="section-copy">
                    Pilih layanan sesuai kebutuhan Anda.
                </p>
            </div>

            <div class="filter-row">

                <button class="filter-btn active" data-filter="all">
                    Semua
                </button>

                <button class="filter-btn" data-filter="Individual">
                    Individu
                </button>

                <button class="filter-btn" data-filter="Company">
                    Perusahaan
                </button>

            </div>

        </div>


        <div class="service-grid" id="serviceGrid">

            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php if($service->external_url): ?>

                    <a class="service-card service-card-link"
                       data-category="<?php echo e($service->category); ?>"
                       href="<?php echo e($service->external_url); ?>"
                       target="_blank"
                       rel="noopener">

                <?php else: ?>

                    <article class="service-card"
                             data-category="<?php echo e($service->category); ?>">

                <?php endif; ?>


                    
                    <img
                        src="<?php echo e(filter_var($service->image, FILTER_VALIDATE_URL)
                            ? $service->image
                            : asset('storage/' . $service->image)); ?>"
                        alt="<?php echo e($service->name); ?>"
                        loading="lazy"
                    >


                    <div class="service-body">

                        <span class="service-category">
                            <?php echo e($service->category); ?>

                        </span>

                        <h3>
                            <?php echo e($service->name); ?>

                        </h3>

                        <p>
                            <?php echo e($service->description); ?>

                        </p>

                        <span class="card-arrow">
                            Lihat layanan
                        </span>

                    </div>


                <?php if($service->external_url): ?>

                    </a>

                <?php else: ?>

                    </article>

                <?php endif; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/services/index.blade.php ENDPATH**/ ?>