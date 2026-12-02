@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
    <div class="mb-4 mt-3">
        <h2 class="fw-bold mb-1">Belajar Melalui Artikel Edukatif</h2>
        <p class="text-muted mb-0">Temukan wawasan seputar kesetaraan gender dan ruang aman.</p>
    </div>

    @php
        $themes = [
            ['bg' => 'artikel-bg-1', 'icon' => 'bi-gender-ambiguous'],
            ['bg' => 'artikel-bg-2', 'icon' => 'bi-gender-female'],
            ['bg' => 'artikel-bg-3', 'icon' => 'bi-mortarboard-fill'],
            ['bg' => 'artikel-bg-4', 'icon' => 'bi-shield-check'],
            ['bg' => 'artikel-bg-5', 'icon' => 'bi-people-fill'],
            ['bg' => 'artikel-bg-6', 'icon' => 'bi-person-hearts'],
        ];
    @endphp

    <div class="row g-4">
        @forelse ($artikel as $item)
            @php $theme = $themes[$loop->index % count($themes)]; @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card card-hover h-100 overflow-hidden">
                    <div class="artikel-header {{ $theme['bg'] }}">
                        <i class="bi {{ $theme['icon'] }} artikel-icon"></i>
                        <span class="badge bg-white text-dark artikel-badge position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2 shadow-sm">
                            Artikel
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold mb-2">{{ $item->judul }}</h5>
                        <p class="card-text text-muted flex-grow-1 small">{{ Str::limit($item->konten, 100) }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggalPublish->format('d M Y') }}
                            </span>
                            <a href="{{ route('artikel.show', $item->id_artikel) }}" class="btn btn-sm btn-primary">
                                Baca <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light text-center py-5 border rounded-4">
                    <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                    Belum ada artikel yang tersedia.
                </div>
            </div>
        @endforelse
    </div>
@endsection