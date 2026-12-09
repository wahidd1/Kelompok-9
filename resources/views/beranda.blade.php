@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="dppl-beranda-hero">
    <h1 class="dppl-hero-title-box mb-4">
        Pahami Apa Itu<br>Kesetaraan Gender
    </h1>

    <p class="dppl-beranda-subtitle mb-4">
        Temukan artikel edukatif, tingkatkan pemahaman, dan uji pengetahuanmu melalui kuis interaktif.
    </p>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-2">
        @if (session('login_role'))
            <a href="{{ route('artikel.index') }}" class="btn btn-dppl-soft px-4 py-2">
                Baca Artikel
            </a>
            @if (session('login_role') === 'user')
                <a href="{{ route('kuis.index') }}" class="btn btn-dppl-soft px-4 py-2">
                    Kerjakan Kuis
                </a>
            @endif
        @else
            <a href="{{ route('register') }}" class="btn btn-dppl-soft px-4 py-2">
                Registrasi
            </a>
            <a href="{{ route('login') }}" class="btn btn-dppl-soft px-4 py-2">
                Login
            </a>
        @endif
    </div>
</div>
@endsection