@extends('layouts.app')

@section('title', 'Edit Kuis')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        @include('admin._sidebar')
    </div>

    <div class="col-lg-9">
        <div class="dppl-admin-panel">
            <h4 class="fw-bold text-dark mb-4">Edit Kuis</h4>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kuis.update', $kuis->id_kuis) }}" method="POST" class="dppl-form">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Kuis</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $kuis->judul) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kuis->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $kuis->tanggal->format('Y-m-d')) }}" required>
                </div>

                <div class="alert alert-info small rounded-3">
                    <i class="bi bi-info-circle me-1"></i> Soal dan pilihan jawaban tidak bisa diubah di sini. Kalau soalnya perlu diganti, hapus kuis ini lalu buat yang baru.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kuis.index') }}" class="btn btn-danger rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-dppl-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection