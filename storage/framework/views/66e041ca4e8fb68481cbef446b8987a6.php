<?php $__env->startSection('title','HRI | Human Reliability Intelligence'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero hero-home">
    <div class="container hero-inner">
        <div class="hero-copy">
            <div class="eyebrow">HUMAN RELIABILITY INTELLIGENCE</div>
            <h1>Membangun Kepercayaan<br>Melalui Informasi</h1>
            <p>Kami menyediakan solusi informasi dan verifikasi yang membantu individu dan perusahaan 
                mengambil keputusan dengan lebih yakin.</p>
            <a href="<?php echo e(route('services.index')); ?>" class="btn btn-light rounded-pill px-4">Lihat Layanan
                 <span class="ms-2"></span></a>
        </div>
    </div>
</section>

<section class="section home-intro">
    <div class="container narrow-content text-center">
        <div class="eyebrow text-primary">SOLUSI YANG TERPERCAYA</div>
        <h2 class="section-title">Informasi yang Mendukung Keputusan</h2>
        <p class="section-copy mx-auto">HRI membantu menghadirkan informasi yang akurat, terstruktur, 
            dan dapat diverifikasi untuk mendukung kebutuhan rekrutmen maupun bisnis. Melalui pemanfaatan 
            teknologi dan layanan verifikasi yang terpercaya, HRI membantu individu dan perusahaan
             memperoleh informasi yang lebih baik sebagai dasar dalam membangun kepercayaan dan mengambil k
             eputusan.</p>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading-row">
            <div>
                <h2 class="section-title">Layanan Unggulan HRI</h2>
            </div>
            <a href="<?php echo e(route('services.index')); ?>" class="text-link">Lihat semua layanan</a>
        </div>

        <div class="service-grid service-grid-home">
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="service-card service-card-link" href="<?php echo e($service->external_url); ?>" target="_blank" rel="noopener">
                    <img src="<?php echo e($service->image); ?>" alt="<?php echo e($service->name); ?>">
                    <div class="service-body">
                        <span class="service-category"><?php echo e($service->category); ?></span>
                        <h3><?php echo e($service->name); ?></h3>
                        <p><?php echo e($service->description); ?></p>
                        <span class="card-arrow">Lihat layanan</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="why-heading">
            <span class="eyebrow">MENGAPA HRI?</span>
            <h2>Prinsip yang Kami Utamakan</h2>
            <p>Komitmen kami dalam mendukung keputusan yang lebih baik.</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 20 6v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6z"/>
                        <path d="m8.5 12 2.3 2.3 4.7-4.8"/>
                    </svg>
                </div>
                <h3>Terpercaya</h3>
                <p>Informasi diverifikasi untuk membantu membangun keyakinan dalam pengambilan keputusan.</p>
            </div>

            <div class="why-card">
                <div class="why-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="m9.5 14 2.5 2 2.5-2"/>
                    </svg>
                </div>
                <h3>Profesional</h3>
                <p>Proses kerja yang terstruktur dengan fokus pada kualitas dan kebutuhan klien.</p>
            </div>

            <div class="why-card">
                <div class="why-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="13" rx="2"/>
                        <path d="M8 21h8M12 17v4M7 9h4M7 12h2M15 9h2M15 12h2"/>
                    </svg>
                </div>
                <h3>Berbasis Teknologi</h3>
                <p>Pemanfaatan teknologi untuk mendukung proses informasi yang lebih efisien.</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/home/index.blade.php ENDPATH**/ ?>