@extends('layouts.app')

@section('title', $kuis->judul)

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-9">
        <div class="dppl-quiz-outer">
            <div class="d-flex justify-content-between align-items-center mb-3 text-white">
                <h4 class="fw-bold mb-0">{{ $kuis->judul }}</h4>
                <span class="badge bg-white text-primary rounded-pill px-3 py-2">
                    {{ $kuis->pertanyaan->count() }} Pertanyaan
                </span>
            </div>

            <div class="dppl-quiz-inner">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
                @endif

                @if ($kuis->pertanyaan->isEmpty())
                    <p class="text-center text-muted my-4">Kuis ini belum punya soal.</p>
                @else
                    <form action="{{ route('kuis.submit', $kuis->id_kuis) }}" method="POST" id="formKuis">
                        @csrf

                        @foreach ($kuis->pertanyaan as $i => $soal)
                            <div class="soal" @if ($i > 0) hidden @endif>
                                <p class="text-muted small mb-1">
                                    Soal {{ $i + 1 }} dari {{ $kuis->pertanyaan->count() }}
                                </p>
                                <h5 class="fw-semibold text-dark mb-4">
                                    {{ $i + 1 }}. {{ $soal->pertanyaan }}
                                </h5>

                                <div class="row g-3 mb-4">
                                    @foreach ($soal->pilihan as $j => $opsi)
                                        <div class="col-md-6">
                                            <input class="dppl-option-input" type="radio"
                                                   name="jawaban[{{ $soal->id_pertanyaan }}]"
                                                   id="pilihan{{ $opsi->id_pilihan }}"
                                                   value="{{ $opsi->id_pilihan }}">
                                            <label class="dppl-option-card" for="pilihan{{ $opsi->id_pilihan }}">
                                                <span class="dppl-option-letter">{{ chr(65 + $j) }}</span>
                                                <div class="small">{{ $opsi->opsi }}</div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <button type="button" id="btnSelanjutnya" class="btn btn-dppl-primary px-4">Selanjutnya</button>
                            <button type="submit" id="btnSubmit" class="btn btn-dppl-primary px-4" hidden>Submit</button>
                        </div>
                    </form>

                    <script src="{{ asset('js/kuis.js') }}" integrity="sha384-NwozRiwFhajUDCcf3ljKHLrbLkCooztXBpL0Ak31TpGvUD3QJWsyV6CHb1U9QkIR" crossorigin="anonymous"></script>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection