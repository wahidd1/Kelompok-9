@extends('layouts.app')

@section('title', 'Kelola Kuis')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="dppl-admin-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark mb-0">Daftar Kuis</h4>
                <button type="button" class="btn btn-dppl-soft rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalKuis">
                    <i class="bi bi-plus-lg me-1"></i>Tambah
                </button>
            </div>

            <div class="dppl-admin-inner">
                @forelse ($kuis as $item)
                    <div class="dppl-admin-item">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ $item->judul }}</h6>
                            <div class="text-muted small mb-1">{{ $item->pertanyaan_count }} SOAL</div>
                            <span class="dppl-artikel-date">{{ $item->tanggal->format('d M Y') }}</span>
                        </div>

                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="{{ route('admin.kuis.edit', $item->id_kuis) }}" class="btn btn-sm btn-dppl-primary rounded-pill px-3">Edit</a>
                            <form action="{{ route('admin.kuis.destroy', $item->id_kuis) }}" method="POST" data-confirm="Hapus kuis ini? Semua soal dan hasil pengguna untuk kuis ini ikut terhapus.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">Belum ada kuis.</div>
                @endforelse
            </div>

            @if ($kuis->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $kuis->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Popup Form Tambah Kuis --}}
<div class="modal fade" id="modalKuis" data-reopen="{{ $errors->any() ? 1 : 0 }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content dppl-modal">
            <form action="{{ route('admin.kuis.store') }}" method="POST" class="dppl-form">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Form Kuis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body kuis-modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->unique() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Kuis</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>

                    <hr>

                    <div id="daftarSoal">
                        @include('admin.kuis._soal', ['i' => 0])
                    </div>

                    <button type="button" id="btnTambahSoal" class="btn btn-outline-primary btn-sm rounded-pill px-3">+ Tambah Soal</button>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dppl-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Cetakan 1 blok soal --}}
<template id="tplSoal">
    @include('admin.kuis._soal', ['i' => '__I__'])
</template>

<script src="{{ asset('js/admin-kuis.js') }}" integrity="sha384-p9nHVk0/tUvQaS3Stj9bKp3n2aQxNWMkezHVpfH/9wf9l1joZVxcYziM1gBd/Lqb" crossorigin="anonymous"></script>
@endsection