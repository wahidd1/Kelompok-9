@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')
<div class="text-center py-3 mb-4">
    <span class="dppl-page-badge mb-3">Daftar Artikel</span>
    <h2 class="dppl-artikel-heading mb-2">
        Belajar Melalui<br>Artikel Edukatif
    </h2>
    <p class="text-muted small mx-auto col-lg-7 mb-0">
        Baca berbagai materi mengenai kesetaraan gender, mulai dari konsep dasar, tantangan yang dihadapi, hingga upaya mewujudkan kesempatan yang setara bagi semua.
    </p>
</div>

@php
    $icons = [
        'bi-gender-ambiguous',
        'bi-people-fill',
        'bi-mortarboard-fill',
        'bi-shield-check',
        'bi-person-hearts',
        'bi-book-half',
    ];
@endphp

<div class="row g-4 mb-4 justify-content-center">
    @forelse ($artikel as $item)
        @php $icon = $icons[$loop->index % count($icons)]; @endphp
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('artikel.show', $item->id_artikel) }}" class="dppl-artikel-card">
                <div class="dppl-artikel-thumb">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold text-dark mb-2">{{ $item->judul }}</h6>
                    <p class="text-muted small flex-grow-1 mb-3">
                        {{ Str::limit($item->konten, 95) }}
                    </p>
                    <div class="dppl-artikel-date">
                        {{ $item->tanggalPublish->format('d M Y') }}
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="card dppl-card p-5 text-center text-muted">
                Belum ada artikel yang tersedia.
            </div>
        </div>
    @endforelse
</div>
@endsection