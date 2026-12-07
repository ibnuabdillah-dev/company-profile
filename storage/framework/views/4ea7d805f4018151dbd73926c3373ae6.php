<?php $__env->startSection('title','Contact Us | HRI'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero hero-contact">
    <div class="container hero-inner"><div class="hero-copy">
        <div class="eyebrow">HUBUNGI KAMI</div>
        <h1>Mari Terhubung<br>dengan HRI</h1>
        <p>Sampaikan kebutuhan Anda dan tim kami siap membantu memberikan informasi yang sesuai.</p>
    </div></div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2 class="section-title">Kami Siap Membantu</h2>
                <p class="section-copy">Hubungi HRI melalui informasi berikut atau kirimkan pesan melalui formulir di samping.</p>
                <div class="contact-list">
                    <div><small>Email</small><a href="mailto:info@hri-check.com">info@hri-check.com</a></div>
                    <div><small>Telepon</small><a href="tel:+6285285887186">+62-852-8588-7186</a></div>
                    <div><small>Alamat</small><p>Ruko Golden Boulevard Blok S-18, Lengkong Karya, Serpong, Kota Tangerang Selatan, Banten 15310</p><a href="https://maps.app.goo.gl/DNZAXfCmqamdeC5K7" target="_blank" rel="noopener">Lihat di Google Maps</a></div>
                </div>
            </div>

            <div class="contact-form-card">
                <h2 class="section-title">Sampaikan Kebutuhan Anda</h2>
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">Periksa kembali data yang Anda masukkan.</div>
                <?php endif; ?>
                <form action="<?php echo e(route('contact.send')); ?>" method="POST" class="contact-form">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label for="name">Nama</label><input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required></div>
                        <div class="col-md-6"><label for="email">Email</label><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required></div>
                        <div class="col-12"><label for="phone">Nomor Telepon</label><input id="phone" name="phone" type="text" value="<?php echo e(old('phone')); ?>"></div>
                        <div class="col-12"><label for="message">Pesan</label><textarea id="message" name="message" rows="5" required><?php echo e(old('message')); ?></textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary rounded-pill px-4">Kirim Pesan</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\company_profile\resources\views/contact/index.blade.php ENDPATH**/ ?>