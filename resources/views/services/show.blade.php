@extends('layouts.app')
@section('title',$service->name.' | HRI')
@section('content')
<section class="detail-section">
    <div class="container">
        <a href="{{ route('services.index') }}" class="back-link">← Kembali ke Layanan</a>
        <div class="detail-grid">
            <img src="{{ $service->image }}" alt="{{ $service->name }}">
            <div>
                <div class="eyebrow text-primary">{{ $service->category }}</div>
                <h1>{{ $service->name }}</h1>
                <p class="detail-copy">{{ $service->description }}</p>
                <div class="detail-meta">
                    <div><small>Target</small><strong>{{ $service->target }}</strong></div>
                    <div><small>Status</small><strong>{{ $service->status }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
