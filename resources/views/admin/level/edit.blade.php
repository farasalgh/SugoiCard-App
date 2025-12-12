@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>Edit Level: {{ $level->name }}</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    {{-- ========================================= --}}
    {{-- FORM UPDATE BASIC LEVEL --}}
    {{-- ========================================= --}}
    <form action="{{ route('admin.level.update', $level->id) }}" method="POST" enctype="multipart/form-data" class="mb-5">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Level</label>
            <input type="text" name="name" class="form-control" value="{{ $level->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Order</label>
            <input type="number" name="order" class="form-control" value="{{ $level->order }}" required>
        </div>

        <h4 class="mt-5">Huruf dalam Level Ini</h4>
        <hr>

        {{-- ========================================= --}}
        {{-- LOOP SEMUA HURUF EXISTING --}}
        {{-- ========================================= --}}
        @foreach ($level->lessons as $lesson)
            @php
                $letter = $lesson->letters->first();
            @endphp

            <div class="border rounded p-3 mb-4 bg-light">
                <h5>Huruf: {{ $letter->romaji }} (ID: {{ $letter->id }})</h5>

                <input type="hidden" name="letters[{{ $letter->id }}][romaji]" value="{{ $letter->romaji }}">

                <div class="mb-2">
                    <label>Kana</label>
                    <input type="text" class="form-control" 
                        name="letters[{{ $letter->id }}][kana]" 
                        value="{{ $letter->kana }}" required>
                </div>

                <div class="mb-2">
                    <label>Gambar Lama</label><br>
                    <img src="{{ asset($letter->image_path) }}" width="80">
                </div>

                <div class="mb-2">
                    <label>Ganti Gambar (opsional)</label>
                    <input type="file" class="form-control" 
                           name="letters[{{ $letter->id }}][image]">
                </div>

                <div class="mb-2">
                    <label>Audio Lama</label><br>
                    <audio controls src="{{ asset($letter->audio_path) }}"></audio>
                </div>

                <div class="mb-2">
                    <label>Ganti Audio (opsional)</label>
                    <input type="file" class="form-control"
                           name="letters[{{ $letter->id }}][audio]">
                </div>

                <h6 class="mt-3">Daftar Kata:</h6>

                {{-- ========================= --}}
                {{-- LOOP WORDS IN THIS LETTER --}}
                {{-- ========================= --}}
                @foreach ($lesson->words as $word)
                    <div class="border p-2 mb-3">
                        <strong>Kata ID: {{ $word->id }}</strong>

                        <div class="mb-1">
                            <label>Romaji</label>
                            <input type="text" class="form-control"
                                name="letters[{{ $letter->id }}][words][{{ $word->id }}][romaji]"
                                value="{{ $word->word_romaji }}">
                        </div>

                        <div class="mb-1">
                            <label>Kana</label>
                            <input type="text" class="form-control"
                                name="letters[{{ $letter->id }}][words][{{ $word->id }}][kana]"
                                value="{{ $word->word_kana }}">
                        </div>

                        <div class="mb-1">
                            <label>Meaning</label>
                            <input type="text" class="form-control"
                                name="letters[{{ $letter->id }}][words][{{ $word->id }}][meaning]"
                                value="{{ $word->meaning }}">
                        </div>

                        <label>Gambar Lama</label><br>
                        <img src="{{ asset($word->image) }}" width="80">

                        <div class="mb-2">
                            <label>Ganti Gambar</label>
                            <input type="file" class="form-control"
                                name="letters[{{ $letter->id }}][words][{{ $word->id }}][image]">
                        </div>

                        <label>Audio Lama</label><br>
                        <audio controls src="{{ asset($word->audio) }}"></audio>

                        <div class="mb-2">
                            <label>Ganti Audio</label>
                            <input type="file" class="form-control"
                                name="letters[{{ $letter->id }}][words][{{ $word->id }}][audio]">
                        </div>
                    </div>
                @endforeach

                {{-- ========================================= --}}
                {{-- TAMBAH WORD BARU UNTUK LETTER INI --}}
                {{-- ========================================= --}}
                <div class="mt-3">
                    <h6>Tambah Kata Baru</h6>

                    <div class="mb-1">
                        <label>Romaji</label>
                        <input type="text" class="form-control"
                            name="letters[{{ $letter->id }}][words][new][romaji]">
                    </div>

                    <div class="mb-1">
                        <label>Kana</label>
                        <input type="text" class="form-control"
                            name="letters[{{ $letter->id }}][words][new][kana]">
                    </div>

                    <div class="mb-1">
                        <label>Meaning</label>
                        <input type="text" class="form-control"
                            name="letters[{{ $letter->id }}][words][new][meaning]">
                    </div>

                    <div class="mb-1">
                        <label>Gambar</label>
                        <input type="file" class="form-control"
                            name="letters[{{ $letter->id }}][words][new][image]">
                    </div>

                    <div class="mb-1">
                        <label>Audio</label>
                        <input type="file" class="form-control"
                            name="letters[{{ $letter->id }}][words][new][audio]">
                    </div>
                </div>

            </div>
        @endforeach

        <hr>

        {{-- ===================================================== --}}
        {{--              TAMBAH LETTER BARU                       --}}
        {{-- ===================================================== --}}
        <h4 class="mt-4">Tambah Huruf Baru</h4>

        <div class="border rounded p-3 bg-white">

            <div class="mb-2">
                <label>Romaji</label>
                <input type="text" class="form-control" name="letters[new][romaji]">
            </div>

            <div class="mb-2">
                <label>Kana</label>
                <input type="text" class="form-control" name="letters[new][kana]">
            </div>

            <div class="mb-2">
                <label>Gambar</label>
                <input type="file" class="form-control" name="letters[new][image]">
            </div>

            <div class="mb-2">
                <label>Audio</label>
                <input type="file" class="form-control" name="letters[new][audio]">
            </div>

        </div>

        <button class="btn btn-success mt-4">Update Level</button>
    </form>

@endsection
