@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<div class="row justify-content-center mt-4 mb-5">
    <div class="col-lg-8">
        <div class="card overflow-hidden">
            <div class="artikel-accent-bar"></div>

            <div class="card-body p-4 p-md-5">
                <span class="badge badge-ungu-soft rounded-pill px-3 py-2 mb-3 fw-normal">
                    <i class="bi bi-gender-ambiguous me-1"></i> Artikel Edukasi
                </span>

                <h2 class="fw-bold mb-3 artikel-judul">{{ $artikel->judul }}</h2>

                <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-4">
                    <span>
                        <i class="bi bi-calendar3 me-1 text-ungu"></i>
                        {{ $artikel->tanggalPublish->format('d M Y') }}
                    </span>

                    @if ($artikel->sumber)
                        @php
                            $isUrl = filter_var($artikel->sumber, FILTER_VALIDATE_URL);
                            $domain = $isUrl ? parse_url($artikel->sumber, PHP_URL_HOST) : $artikel->sumber;
                        @endphp

                        @if ($isUrl)
                            <a href="{{ $artikel->sumber }}" target="_blank" rel="noopener noreferrer"
                               class="text-decoration-none badge artikel-sumber-badge rounded-pill px-3 py-2 fw-normal border">
                                <i class="bi bi-link-45deg me-1"></i>{{ $domain }}
                                <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        @else
                            <span>
                                <i class="bi bi-bookmark me-1 text-ungu"></i>
                                Sumber: {{ $artikel->sumber }}
                            </span>
                        @endif
                    @endif
                </div>

                <hr class="my-4 opacity-25">

                <div class="artikel-konten">
                    {!! nl2br(e($artikel->konten)) !!}
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Artikel
            </a>
        </div>

        <div class="mt-4">
            @include('partials.feedback')
        </div>
    </div>
</div>
@endsection