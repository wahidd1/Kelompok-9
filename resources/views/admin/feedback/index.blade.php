@extends('layouts.app')

@section('title', 'Kelola Feedback')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        @include('admin._sidebar')
    </div>

    <div class="col-lg-9">
        <div class="dppl-admin-panel">
            <h4 class="fw-bold text-dark mb-4">Daftar Feedback</h4>

            <div class="dppl-admin-inner">
                @forelse ($feedback as $item)
                    <div class="dppl-admin-item">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                <span class="text-muted small">&middot; {{ $item->pengguna->username ?? 'Anonim' }}</span>
                                @if ($item->id_admin)
                                    <span class="badge bg-success rounded-pill">Disetujui</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0">{{ $item->isi_feedback }}</p>
                        </div>

                        <div class="d-flex gap-2 flex-shrink-0">
                            @unless ($item->id_admin)
                                <form action="{{ route('admin.feedback.approve', $item->id_feedback) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-dppl-primary rounded-pill px-3" data-confirm="Setujui feedback ini?">Setujui</button>
                                </form>
                            @endunless

                            <form action="{{ route('admin.feedback.destroy', $item->id_feedback) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger rounded-pill px-3" data-confirm="Hapus feedback ini?">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">Belum ada feedback yang masuk.</div>
                @endforelse
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $feedback->links() }}
            </div>
        </div>
    </div>
</div>
@endsection