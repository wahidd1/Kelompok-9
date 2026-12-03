@extends('layouts.app')

@section('title', isset($artikel) ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        @include('admin._sidebar')
    </div>

    <div class="col-lg-9">
        <div class="dppl-admin-panel">
            <h4 class="fw-bold text-dark mb-4">{{ isset($artikel) ? 'Edit Artikel' : 'Form Artikel' }}</h4>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($artikel) ? route('admin.artikel.update', $artikel->id_artikel) : route('admin.artikel.store') }}" method="POST" class="dppl-form">
                @csrf
                @if (isset($artikel))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $artikel->judul ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi / Konten</label>
                    <textarea name="konten" rows="8" class="form-control" required>{{ old('konten', $artikel->konten ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Sumber</label>
                    <input type="text" name="sumber" class="form-control" value="{{ old('sumber', $artikel->sumber ?? '') }}">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-danger rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-dppl-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection