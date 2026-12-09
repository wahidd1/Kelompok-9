@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
<h2 class="text-center fw-bold text-dark mb-4">Hasil Kuis Yang Sudah Kamu Kerjakan</h2>

<div class="row g-4 align-items-stretch">
    {{-- Kolom Kiri: Kartu Skor (DPPL Gambar 7) --}}
    <div class="col-lg-4">
        <div class="card dppl-card p-4 text-center h-100 d-flex flex-column justify-content-center">
            <h3 class="fw-bold text-dark mb-1">Skor</h3>
            <p class="text-muted small mb-2">{{ $hasil->kuis->judul }}</p>

            <div class="dppl-score-circle">
                {{ $hasil->skor }}
            </div>

            <div class="d-flex justify-content-center gap-3 mt-2">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                    {{ $hasil->skor_benar }} Benar
                </span>
                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                    {{ $hasil->skor_salah }} Salah
                </span>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Kartu Hasil & Pembahasan --}}
    <div class="col-lg-8">
        <div class="card dppl-card p-4 h-100 d-flex flex-column">
            <h4 class="fw-bold text-dark mb-3">Hasil & Pembahasan</h4>

            <div class="dppl-pembahasan-box flex-grow-1 mb-3">
                @foreach ($hasil->jawaban as $no => $item)
                    <div class="dppl-pembahasan-item">
                        <p class="fw-semibold text-dark mb-1">
                            {{ $no + 1 }}. {{ $item->pertanyaan->pertanyaan }}
                        </p>
                        <p class="small mb-1">
                            Jawabanmu: <strong>{{ $item->pilihan->opsi }}</strong>
                            @if ($item->pilihan->is_benar)
                                <span class="badge bg-success ms-1">Benar</span>
                            @else
                                <span class="badge bg-danger ms-1">Salah</span>
                            @endif
                        </p>

                        @unless ($item->pilihan->is_benar)
                            <p class="small text-muted mb-0">
                                Jawaban yang benar:
                                <strong>{{ $item->pertanyaan->pilihan->firstWhere('is_benar', true)?->opsi }}</strong>
                            </p>
                        @endunless
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('kuis.show', $hasil->id_kuis) }}" class="btn btn-danger rounded-3 px-4">Ulangi</a>
                <a href="{{ route('hasil.index') }}" class="btn btn-dppl-primary px-4">Daftar Hasil</a>
            </div>
        </div>
    </div>
</div>
@endsection