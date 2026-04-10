@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-6">

    <h2 class="text-2xl font-bold mb-4">Edit Level: {{ $level->name }}</h2>

    {{-- SUCCESS & ERROR --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-500 text-white rounded">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="p-3 mb-4 bg-red-500 text-white rounded">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.level.update', $level->id) }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- ===================================== --}}
        {{--        BASIC LEVEL INFO --}}
        {{-- ===================================== --}}
        <div class="bg-white p-4 rounded shadow">
            <label class="font-semibold">Nama Level</label>
            <input type="text" name="name" 
                   class="w-full mt-1 p-2 border rounded" 
                   value="{{ $level->name }}" required>

            <label class="font-semibold mt-3 block">Order</label>
            <input type="number" name="order" 
                   class="w-full mt-1 p-2 border rounded" 
                   value="{{ $level->order }}" required>
        </div>


        {{-- ===================================== --}}
        {{--     LOOP HURUF EXISTING --}}
        {{-- ===================================== --}}
        <h3 class="text-xl font-semibold mt-6">Huruf di Level Ini</h3>

        @foreach ($level->lessons as $lesson)
            @php
                $letter = $lesson->letters->first();
            @endphp

            <div class="bg-gray-50 border rounded p-4 shadow">

                <h4 class="font-bold text-lg mb-2">{{ strtoupper($letter->romaji) }}</h4>
                <input type="hidden" name="letters[{{ $letter->id }}][romaji]" value="{{ $letter->romaji }}">

                {{-- KANA --}}
                <label class="font-medium">Kana</label>
                <input type="text" 
                       name="letters[{{ $letter->id }}][kana]"
                       class="w-full mt-1 p-2 border rounded"
                       value="{{ $letter->kana }}" required>

                {{-- IMAGE --}}
                <p class="mt-3 font-medium">Gambar Lama:</p>
                <img src="{{ asset($letter->image_path) }}" class="w-20 rounded">

                <label class="font-medium mt-2 block">Ganti Gambar</label>
                <input type="file" name="letters[{{ $letter->id }}][image]" 
                       class="block w-full p-2 border rounded">

                {{-- AUDIO --}}
                <p class="mt-3 font-medium">Audio Lama:</p>
                <audio controls src="{{ asset($letter->audio_path) }}" class="mt-1"></audio>

                <label class="font-medium mt-2 block">Ganti Audio</label>
                <input type="file" name="letters[{{ $letter->id }}][audio]" 
                       class="block w-full p-2 border rounded">


                {{-- ================================================= --}}
                {{--       WORDS LIST FOR THIS LETTER --}}
                {{-- ================================================= --}}
                <h5 class="font-semibold mt-4">Daftar Kata</h5>

                @foreach ($lesson->words as $word)
                    <div class="border p-3 rounded bg-white mt-3">

                        <p class="font-medium">Kata ID: {{ $word->id }}</p>

                        <label>Romaji</label>
                        <input type="text"
                               name="letters[{{ $letter->id }}][words][{{ $word->id }}][romaji]"
                               class="w-full mt-1 p-2 border rounded"
                               value="{{ $word->word_romaji }}">

                        <label class="mt-2 block">Kana</label>
                        <input type="text"
                               name="letters[{{ $letter->id }}][words][{{ $word->id }}][kana]"
                               class="w-full mt-1 p-2 border rounded"
                               value="{{ $word->word_kana }}">

                        <label class="mt-2 block">Meaning</label>
                        <input type="text"
                               name="letters[{{ $letter->id }}][words][{{ $word->id }}][meaning]"
                               class="w-full mt-1 p-2 border rounded"
                               value="{{ $word->meaning }}">

                        {{-- OLD IMAGE --}}
                        <p class="mt-3 font-medium">Gambar Lama</p>
                        <img src="{{ asset($word->image) }}" class="w-20">

                        <input type="file" 
                               name="letters[{{ $letter->id }}][words][{{ $word->id }}][image]"
                               class="mt-2 w-full p-2 border rounded">

                        {{-- OLD AUDIO --}}
                        <p class="mt-3 font-medium">Audio Lama</p>
                        <audio controls src="{{ asset($word->audio) }}"></audio>

                        <input type="file"
                               name="letters[{{ $letter->id }}][words][{{ $word->id }}][audio]"
                               class="mt-2 w-full p-2 border rounded">
                    </div>
                @endforeach


                {{-- ================================================= --}}
                {{--     ADD NEW WORD FOR THIS LETTER --}}
                {{-- ================================================= --}}
                <div class="mt-5 bg-white p-3 rounded border">
                    <h6 class="font-semibold mb-2">Tambah Kata Baru</h6>

                    <label>Romaji</label>
                    <input type="text" 
                           name="letters[{{ $letter->id }}][words][new][romaji]"
                           class="w-full mt-1 p-2 border rounded">

                    <label class="mt-2 block">Kana</label>
                    <input type="text" 
                           name="letters[{{ $letter->id }}][words][new][kana]"
                           class="w-full mt-1 p-2 border rounded">

                    <label class="mt-2 block">Meaning</label>
                    <input type="text" 
                           name="letters[{{ $letter->id }}][words][new][meaning]"
                           class="w-full mt-1 p-2 border rounded">

                    <label class="mt-2 block">Gambar</label>
                    <input type="file" 
                           name="letters[{{ $letter->id }}][words][new][image]"
                           class="w-full p-2 border rounded">

                    <label class="mt-2 block">Audio</label>
                    <input type="file" 
                           name="letters[{{ $letter->id }}][words][new][audio]"
                           class="w-full p-2 border rounded">
                </div>

            </div>
        @endforeach



        {{-- ========================================================= --}}
        {{--                ADD NEW LETTER --}}
        {{-- ========================================================= --}}
        <h3 class="text-xl font-semibold mt-8">Tambah Huruf Baru</h3>

        <div class="bg-white border p-4 rounded shadow">

            <label>Romaji</label>
            <input type="text" 
                   name="letters[new][romaji]"
                   class="w-full mt-1 p-2 border rounded">

            <label class="mt-2 block">Kana</label>
            <input type="text" 
                   name="letters[new][kana]"
                   class="w-full mt-1 p-2 border rounded">

            <label class="mt-2 block">Gambar</label>
            <input type="file" 
                   name="letters[new][image]"
                   class="w-full mt-1 p-2 border rounded">

            <label class="mt-2 block">Audio</label>
            <input type="file" 
                   name="letters[new][audio]"
                   class="w-full mt-1 p-2 border rounded">
        </div>


        {{-- SUBMIT --}}
        <button class="mt-6 px-6 py-3 bg-green-600 text-white rounded shadow hover:bg-green-700">
            Update Level
        </button>
    </form>

</div>
@endsection
