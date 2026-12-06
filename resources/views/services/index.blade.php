@extends('layouts.app')
@section('title', 'Services | HRI')
@section('content')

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

            @foreach($services as $service)

                @if($service->external_url)

                    <a class="service-card service-card-link"
                       data-category="{{ $service->category }}"
                       href="{{ $service->external_url }}"
                       target="_blank"
                       rel="noopener">

                @else

                    <article class="service-card"
                             data-category="{{ $service->category }}">

                @endif


                    {{-- GAMBAR PRODUK / LAYANAN --}}
                    <img
                        src="{{ filter_var($service->image, FILTER_VALIDATE_URL)
                            ? $service->image
                            : asset('storage/' . $service->image) }}"
                        alt="{{ $service->name }}"
                        loading="lazy"
                    >


                    <div class="service-body">

                        <span class="service-category">
                            {{ $service->category }}
                        </span>

                        <h3>
                            {{ $service->name }}
                        </h3>

                        <p>
                            {{ $service->description }}
                        </p>

                        <span class="card-arrow">
                            Lihat layanan
                        </span>

                    </div>


                @if($service->external_url)

                    </a>

                @else

                    </article>

                @endif

            @endforeach

        </div>

    </div>
</section>

@endsection