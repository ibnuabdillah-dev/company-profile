@extends('layouts.admin')
@section('title', 'Detail Artikel - HRI Admin')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Artikel</h4>
            <p class="text-muted mb-0">Informasi lengkap artikel.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.articles.edit', $article->id) }}"
               class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($article->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $article->image) }}"
                         alt="{{ $article->title }}"
                         class="img-fluid rounded"
                         style="max-height:350px; width:100%; object-fit:cover;">
                </div>
            @endif

            <h3 class="fw-bold">{{ $article->title }}</h3>

            <div class="mb-3 text-muted small">
                Dibuat: {{ $article->created_at->format('d/m/Y H:i') }}

                <span class="mx-2">|</span>

                Status:
                @if($article->status === 'published')
                    <span class="badge bg-success">Published</span>
                @else
                    <span class="badge bg-secondary">Draft</span>
                @endif
            </div>

            @if($article->excerpt)
                <div class="p-3 bg-light rounded mb-4">
                    {{ $article->excerpt }}
                </div>
            @endif

            <div style="white-space: pre-line; line-height: 1.8;">
                {{ $article->content }}
            </div>

        </div>
    </div>

</div>
@endsection