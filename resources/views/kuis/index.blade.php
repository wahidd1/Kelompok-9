@extends('layouts.app')

@section('title', 'Kuis')

@section('content')
<div class="text-center py-4 mb-4">
    <h2 class="dppl-hero-title-box mb-3">Siap Menguji Pengetahuanmu?</h2>
    <p class="fw-semibold text-dark mx-auto mb-4 col-lg-7">
        Kerjakan kuis yang tersedia dan lihat seberapa baik kamu memahami materi yang telah dipelajari.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="#daftar-kuis" class="btn btn-dppl-soft px-4">Ambil Kuis</a>
        <a href="{{ route('artikel.index') }}" class="btn btn-dppl-soft px-4">Baca Artikel</a>
    </div>
</div>

<div id="daftar-kuis" class="row g-3 justify-content-center">
    @forelse ($kuis as $item)
        <div class="col-lg-8">
            <div class="card dppl-card p-4 d-flex flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $item->judul }}</h5>
                    <span class="badge bg-white text-primary mb-2">{{ $item->pertanyaan_count }} Soal</span>
                    @if ($item->deskripsi)
                        <p class="text-muted small mb-0">{{ $item->deskripsi }}</p>
                    @endif
                </div>
                @if ($item->pertanyaan_count > 0)
                    <a href="{{ route('kuis.show', $item->id_kuis) }}" class="btn btn-dppl-primary px-4 flex-shrink-0">
                        Mulai Kuis
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="col-lg-8">
            <div class="card dppl-card p-4 text-center text-muted">
                Belum ada kuis yang tersedia.
            </div>
        </div>
    @endforelse
</div>
@endsection