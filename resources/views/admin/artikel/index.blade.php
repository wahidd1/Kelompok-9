@extends('layouts.app')

@section('title', 'Kelola Artikel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="dppl-admin-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark mb-0">Daftar Artikel</h4>
                <a href="{{ route('admin.artikel.create') }}" class="btn btn-dppl-soft rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i>Tambah
                </a>
            </div>

            <div class="dppl-admin-inner">
                @forelse ($artikel as $item)
                    <div class="dppl-admin-item">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ $item->judul }}</h6>
                            <p class="text-muted small mb-1">{{ Str::limit($item->konten, 110) }}</p>
                            <span class="dppl-artikel-date">{{ $item->tanggalPublish->format('d M Y') }}</span>
                        </div>

                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="{{ route('admin.artikel.edit', $item->id_artikel) }}" class="btn btn-sm btn-dppl-primary rounded-pill px-3">Edit</a>
                            <form action="{{ route('admin.artikel.destroy', $item->id_artikel) }}" method="POST" data-confirm="Yakin mau hapus artikel ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">Belum ada artikel.</div>
                @endforelse
            </div>

            @if ($artikel->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $artikel->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection