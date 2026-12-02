@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<div class="hero-modern text-white mt-4 mb-5 p-4 p-md-5 shadow-sm">
    <div class="hero-blob-1"></div>
    <div class="hero-blob-2"></div>

    <div class="row align-items-center position-relative z-1">
        <div class="col-lg-7 text-center text-lg-start">
            <span class="badge badge-glass rounded-pill px-3 py-2 mb-3 fw-normal">
                <i class="bi bi-stars me-1"></i> Platform Edukasi Interaktif
            </span>

            <h1 class="display-6 fw-bold mb-3 text-white">Pahami Apa Itu Kesetaraan Gender</h1>
            <p class="lead mb-4 text-white-50 fs-6">
                Temukan artikel edukatif, tingkatkan pemahaman, dan uji pengetahuanmu melalui kuis interaktif demi menciptakan ruang yang setara untuk semua.
            </p>

            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                @if (session('login_role'))
                    <a href="{{ route('artikel.index') }}" class="btn btn-light btn-lg fw-semibold text-ungu shadow-sm">
                        <i class="bi bi-book-half me-1"></i> Baca Artikel
                    </a>
                    @if (session('login_role') === 'user')
                        <a href="{{ route('kuis.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-patch-question me-1"></i> Kerjakan Kuis
                        </a>
                    @endif
                @else
                    <a href="{{ route('artikel.index') }}" class="btn btn-light btn-lg fw-semibold text-ungu shadow-sm">
                        Mulai Belajar <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Registrasi</a>
                @endif
            </div>
        </div>

        <div class="col-lg-5 d-none d-lg-flex justify-content-center mt-4 mt-lg-0">
            <div class="hero-visual-box p-4 text-center rounded-4">
                <div class="hero-visual-icon d-inline-flex align-items-center justify-content-center rounded-circle mb-3 text-white">
                    <i class="bi bi-gender-ambiguous"></i>
                </div>
                <h5 class="fw-bold text-white mb-1">Setara &amp; Berdaya</h5>
                <p class="small text-white-50 mb-0">Belajar bersama untuk masa depan yang inklusif.</p>
            </div>
        </div>
    </div>
</div>

{{-- Section Fitur Utama --}}
<div class="text-center mb-4">
    <h3 class="fw-bold mb-1">Fitur Utama</h3>
    <p class="text-muted">Mulai eksplorasi materi dan uji pemahamanmu secara bertahap.</p>
</div>

<div class="row g-4 text-center mb-5">
    <div class="col-md-4">
        <div class="card card-hover h-100 p-4">
            <div class="mb-3"><span class="ikon-bulat"><i class="bi bi-journal-richtext"></i></span></div>
            <h5 class="fw-bold">Baca Artikel</h5>
            <p class="text-muted small flex-grow-1">Pelajari konsep kesetaraan gender melalui artikel edukatif yang ringkas dan mudah dipahami.</p>
            <a href="{{ route('artikel.index') }}" class="text-decoration-none fw-semibold small text-ungu mt-2">
                Jelajahi Artikel <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-hover h-100 p-4">
            <div class="mb-3"><span class="ikon-bulat"><i class="bi bi-patch-question"></i></span></div>
            <h5 class="fw-bold">Uji Lewat Kuis</h5>
            <p class="text-muted small flex-grow-1">Kerjakan kuis pilihan ganda untuk mengukur pemahamanmu sekaligus melihat pembahasan jawabannya.</p>
            <a href="{{ session('login_role') === 'user' ? route('kuis.index') : route('login') }}" class="text-decoration-none fw-semibold small text-ungu mt-2">
                {{ session('login_role') === 'user' ? 'Mulai Kuis' : 'Login untuk Kuis' }} <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-hover h-100 p-4">
            <div class="mb-3"><span class="ikon-bulat"><i class="bi bi-chat-heart"></i></span></div>
            <h5 class="fw-bold">Beri Masukan</h5>
            <p class="text-muted small flex-grow-1">Sampaikan saran, kritik, dan aspirasimu supaya platform edukasi ini terus berkembang lebih baik.</p>
            <span class="text-muted small mt-2"><i class="bi bi-heart-fill text-danger me-1"></i> Suaramu berarti</span>
        </div>
    </div>
</div>

{{-- Section Nilai Utama --}}
<div class="section-nilai p-4 p-md-5 mb-4 rounded-4 border">
    <div class="row align-items-center g-4">
        <div class="col-lg-5">
            <span class="badge badge-ungu-soft rounded-pill mb-2 px-3 py-2">Mengapa Ini Penting?</span>
            <h4 class="fw-bold mb-2">Kesetaraan Dimulai dari Pemahaman yang Benar</h4>
            <p class="text-muted small mb-0">Edukasi yang tepat membantu menghapus stereotip dan membuka peluang yang adil bagi setiap individu.</p>
        </div>
        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm h-100">
                        <i class="bi bi-shield-check fs-4 mb-2 d-block text-ungu"></i>
                        <h6 class="fw-bold mb-1">Ruang Aman</h6>
                        <p class="text-muted small mb-0">Lingkungan saling menghargai tanpa diskriminasi.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm h-100">
                        <i class="bi bi-people-fill fs-4 mb-2 d-block text-ungu"></i>
                        <h6 class="fw-bold mb-1">Hak Setara</h6>
                        <p class="text-muted small mb-0">Kesempatan belajar dan berkarya yang adil.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm h-100">
                        <i class="bi bi-mortarboard-fill fs-4 mb-2 d-block text-ungu"></i>
                        <h6 class="fw-bold mb-1">Edukasi Nyata</h6>
                        <p class="text-muted small mb-0">Materi berbasis fakta dan mudah diterapkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection