@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
<h2 class="text-center fw-bold text-dark mb-4">Hasil Kuis Yang Sudah Kamu Kerjakan</h2>

<div class="row g-3 justify-content-center">
    @forelse ($hasil as $item)
        <div class="col-lg-8">
            <div class="card dppl-card p-4 d-flex flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $item->kuis->judul }}</h5>
                    <div class="text-muted small">
                        <span class="badge bg-primary rounded-pill me-2">Skor {{ $item->skor }}</span>
                        {{ $item->skor_benar }} benar · {{ $item->skor_salah }} salah
                        · {{ $item->tanggal->format('d M Y H:i') }}
                    </div>
                </div>
                <a href="{{ route('hasil.show', $item->id_hasil) }}" class="btn btn-dppl-primary btn-sm px-3 flex-shrink-0">
                    Lihat Pembahasan
                </a>
            </div>
        </div>
    @empty
        <div class="col-lg-8">
            <div class="card dppl-card p-4 text-center">
                <p class="mb-2 text-muted">Belum ada hasil kuis.</p>
                <div>
                    <a href="{{ route('kuis.index') }}" class="btn btn-dppl-primary btn-sm px-4">Kerjakan Kuis Dulu</a>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection