@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="card dppl-card p-4 p-md-5 mb-4">
            <div class="mb-2">
                <span class="dppl-page-badge">Artikel Edukasi</span>
            </div>

            <h2 class="fw-bold text-dark mt-2 mb-3">{{ $artikel->judul }}</h2>

            <div class="d-flex flex-wrap align-items-center gap-3 small mb-4">
                <span class="dppl-artikel-date">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $artikel->tanggalPublish->format('d M Y') }}
                </span>

                @if ($artikel->sumber)
                    @php
                        $isUrl = filter_var($artikel->sumber, FILTER_VALIDATE_URL);
                        $domain = $isUrl ? parse_url($artikel->sumber, PHP_URL_HOST) : $artikel->sumber;
                    @endphp

                    @if ($isUrl)
                        <a href="{{ $artikel->sumber }}" target="_blank" rel="noopener noreferrer"
                           class="badge bg-white text-primary text-decoration-none rounded-pill px-3 py-2 border">
                            <i class="bi bi-link-45deg me-1"></i>{{ $domain }}
                            <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    @else
                        <span class="text-muted">
                            <i class="bi bi-bookmark me-1"></i>Sumber: {{ $artikel->sumber }}
                        </span>
                    @endif
                @endif
            </div>

            <div class="bg-white rounded-4 p-4 dppl-artikel-konten">
                {!! nl2br(e($artikel->konten)) !!}
            </div>
        </div>

        <div class="mb-4">
            <a href="{{ route('artikel.index') }}" class="btn btn-dppl-soft px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
            </a>
        </div>

        <div>
            @include('partials.feedback')
        </div>
    </div>
</div>
@endsection