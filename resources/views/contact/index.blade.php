@extends('layouts.app')
@section('title','Contact Us | HRI')
@section('content')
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
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">Periksa kembali data yang Anda masukkan.</div>
                @endif
                <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label for="name">Nama</label><input id="name" name="name" type="text" value="{{ old('name') }}" required></div>
                        <div class="col-md-6"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
                        <div class="col-12"><label for="phone">Nomor Telepon</label><input id="phone" name="phone" type="text" value="{{ old('phone') }}"></div>
                        <div class="col-12"><label for="message">Pesan</label><textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary rounded-pill px-4">Kirim Pesan</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
