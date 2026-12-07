<?php $__env->startSection('title', 'About | HRI'); ?>
<?php $__env->startSection('content'); ?>

<section class="hero hero-about">
    <div class="container hero-inner">
        <div class="hero-copy">

            <div class="eyebrow">TENTANG KAMI</div>

            <h1>
                Informasi yang<br>
                Membangun Kepercayaan
            </h1>

            <p>
                <?php echo e($profile->tagline ?? 'HRI hadir sebagai partner dalam menyediakan informasi dan layanan verifikasi yang dapat diandalkan.'); ?>

            </p>

        </div>
    </div>
</section>



<section class="section">
    <div class="container">

        <div class="story-grid">

            <div>
                <?php if($profile && $profile->logo): ?>
                    <img
                        src="<?php echo e(asset('storage/' . $profile->logo)); ?>"
                        class="story-image"
                        alt="Logo <?php echo e($profile->company_name); ?>"
                        style="object-fit: contain;"
                    >
                <?php else: ?>
                    <img
                        src="<?php echo e(asset('images/company.png')); ?>"
                        class="story-image"
                        alt="Kantor HRI"
                    >
                <?php endif; ?>
            </div>

            <div>

                <div class="eyebrow text-primary">
                    TENTANG
                    <?php echo e($profile->company_name ?? 'HRI'); ?>

                </div>

                <h2 class="section-title">
                    Mendukung Keputusan dengan Informasi yang Lebih Baik
                </h2>

                <p class="section-copy">
                    <?php echo e($profile->description ?? 'Human Reliability Intelligence (HRI) merupakan perusahaan di bawah naungan PT NIKI KINDAICHI THREE INDONESIA yang bergerak dalam pengembangan platform manajemen data karier, rekrutmen, dan verifikasi informasi tenaga kerja. HRI hadir untuk membantu individu maupun perusahaan mengelola informasi karier secara lebih terstruktur, efisien, dan terpercaya.'); ?>

                </p>

                <?php if($profile && $profile->history): ?>
                    <h3 class="mt-4 mb-3">Sejarah Perusahaan</h3>

                    <p class="section-copy" style="white-space: pre-line;">
                        <?php echo e($profile->history); ?>

                    </p>
                <?php else: ?>
                    <p class="section-copy">
                        Melalui layanan seperti HRI-CV untuk verifikasi riwayat kerja,
                        HRI-JOB untuk informasi lowongan kerja, serta HRI-AI sebagai
                        asisten berbasis kecerdasan buatan, HRI berkomitmen menghadirkan
                        solusi yang relevan dengan kebutuhan dunia kerja. Dengan
                        mengutamakan keakuratan informasi, profesionalisme, dan inovasi
                        teknologi, HRI terus mengembangkan layanan untuk mendukung
                        proses rekrutmen yang lebih efektif.
                    </p>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>



<section class="mission-section">
    <div class="container">

        <div class="section-heading-center">
            <h2 class="section-title">
                Prinsip yang Menjadi Dasar Layanan Kami
            </h2>
        </div>

        <div class="mission-box">

            
            <div class="mission-item">

                <div class="mission-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 20 6v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6z"/>
                        <path d="m8.5 12 2.3 2.3 4.7-4.8"/>
                    </svg>
                </div>

                <h3>Visi</h3>

                <p style="white-space: pre-line;">
                    <?php echo e($profile->vision ?? 'Menjadi partner informasi dan verifikasi yang paling dipercaya di Asia.'); ?>

                </p>

            </div>


            
            <div class="mission-item">

                <div class="mission-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 21h16M6 21V7l6-3 6 3v14"/>
                        <path d="M9 10h6M9 14h6M9 18h6"/>
                    </svg>
                </div>

                <h3>Misi</h3>

                <p style="white-space: pre-line;">
                    <?php echo e($profile->mission ?? 'Menyediakan layanan yang akurat, inovatif, dan berbasis teknologi untuk mendukung individu, perusahaan, dan masyarakat.'); ?>

                </p>

            </div>

        </div>

    </div>
</section>



<section class="section">
    <div class="container">

        <div class="section-heading-center">

            <h2 class="section-title">
                Tiga Pilar Utama HRI
            </h2>

            <p class="section-description">
                Dalam menjalankan setiap layanan, HRI berpegang pada tiga pilar utama
                yang menjadi landasan dalam membangun kepercayaan, menjaga kualitas
                informasi, dan menghadirkan solusi yang relevan bagi kebutuhan
                individu maupun perusahaan.
            </p>

        </div>


        <div class="values-grid">

            
            <div class="value-item">

                <div class="simple-icon small" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3l7 4v5c0 4-3 7-7 9-4-2-7-5-7-9V7l7-4z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>

                <h4>Integrity</h4>

                <p>
                    Kami menjunjung kejujuran, ketelitian, dan profesionalisme
                    dalam setiap proses.
                </p>

            </div>


            
            <div class="value-item">

                <div class="simple-icon small" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="5" width="16" height="14" rx="2"/>
                        <path d="M8 9h8M8 13h5"/>
                    </svg>
                </div>

                <h4>Technology</h4>

                <p>
                    Kami memanfaatkan teknologi untuk menciptakan proses
                    dan solusi yang lebih efektif.
                </p>

            </div>


            
            <div class="value-item">

                <div class="simple-icon small" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3l8 4v5c0 4.5-3.2 7.7-8 9-4.8-1.3-8-4.5-8-9V7l8-4z"/>
                        <path d="M8 12h8"/>
                    </svg>
                </div>

                <h4>Trust</h4>

                <p>
                    Kami membangun hubungan jangka panjang melalui informasi
                    yang dapat dipercaya.
                </p>

            </div>

        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/about/index.blade.php ENDPATH**/ ?>