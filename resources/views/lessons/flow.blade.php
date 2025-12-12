@extends('layouts.app')

@section('content')


    <div class="w-full max-w-md mx-auto pt-0">


        @php
            $totalLessons = \App\Models\Lesson::where('level_id', $level_id)->count();
            $progress = (($index + 1) / $totalLessons) * 100;
        @endphp


        <div id="slide-1" class="w-full max-w-md mx-auto">

            <div class="w-full h-[260px] relative overflow-hidden bg-transparent"
                style="background-image: url('/assets/static/bg3.gif');
                                                                                                                                                                                                                                        background-size: cover;
                                                                                                                                                                                                                                        background-position: center;">


                <div class="absolute z-999999 top-6 left-4 right-4">
                    <div class="w-full h-3 rounded-full  backdrop-blur-sm p-[2px]">
                        <div class="h-full rounded-full"
                            style="width:{{ $progress }}%;  background: linear-gradient(90deg, #03045E, #0077B6, #00B4D8);">
                        </div>

                    </div>
                </div>


                <div class="absolute inset-0 bg-white/10"></div>

                <div class="flex items-center gap-4 px-6 pt-16">

                    @php $letter = $lesson->letters->first(); @endphp

                    <img src="/assets/mascot/ikan.gif" onclick="playAudio('letters', '{{ $letter->audio_path }}')"
                        class="w-[130px] -ml-24 relative bottom-16 h-auto drop-shadow-md active:scale-95 transition">




                    <div class="flex absolute top-10 left-[178px] gap-4 px-6 pt-6">
                        <div class="bubble-ocean px-5 py-3">

                            @php $letter = $lesson->letters->first(); @endphp

                            <h2 class="text-4xl font-bold text-gray-200 drop-shadow-sm leading-none cursor-pointer"
                                onclick="playAudio('letters', '{{ $letter->audio }}')">
                                {{ $letter->kana }}
                            </h2>


                            <p class="text-base text-gray-200/80 font-medium mt-1">
                                {{ $letter->romaji }}
                            </p>


                        </div>
                    </div>


                </div>

                <div class="absolute bottom-0 left-0 right-0 h-10 rounded-t-3xl bg-[#03045E]/80 backdrop-blur-md"></div>

            </div>

            <div class="bg-ocean-gradient rounded-t-[32px] mt-[-35px] pt-8 px-5 pb-32 shadow-inner">


                {{-- CONTOH KATA --}}
                <div class="grid grid-cols-2 gap-4">

                    @foreach($lesson->words as $w)
                        <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl shadow-sm border border-white/10">

                            <div class="w-full rounded-lg overflow-hidden">
                                <img src="/assets/images/words/{{ $w->image }}" class="w-full object-cover"
                                    style="aspect-ratio: 1/1; max-height: 130px;">
                            </div>

                            <div class="flex items-center justify-between mt-3">
                                <h3 class="font-bold text-white text-lg leading-tight">
                                    {{ $w->word_kana }} ({{ $w->word_romaji }})
                                </h3>

                                @if($w->audio)
                                    <button onclick="playAudio('words', '{{ $w->audio }}')"
                                        class="p-2 rounded-full bg-white/20 backdrop-blur-md active:scale-95 transition">

                                        <svg class="w-6 h-6 text-gray-100" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 9V15H7L12 20V4L7 9H3Z" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M16 9C16.5304 9.46957 16.8232 10.1937 16.8232 10.96C16.8232 11.7263 16.5304 12.4504 16 12.92"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M19 6C20.6569 7.65685 21.5909 10.0521 21.5909 12.55C21.5909 15.0479 20.6569 17.4431 19 19"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>

                                    </button>
                                @endif
                            </div>

                            <p class="text-gray-100 text-sm mt-1">{{ $w->meaning }}</p>
                        </div>
                    @endforeach

                </div>

                <div
                    class="fixed bottom-0 left-0 right-0 px-6 py-4 bg-[#03045e]/40 backdrop-blur-xl border-t border-white/20 shadow-lg z-40">

                    <button onclick="goToPractice()"
                        class="w-full bg-[#0077B6] hover:bg-[#00B4D8] active:scale-95 
                                                                                                                                                                                                                        text-white px-6 py-3 rounded-2xl text-xl font-bold shadow-md">
                        Mulai Latihan
                    </button>

                </div>

            </div>

        </div>

        <div id="slide-2" class="bg-ocean-gradient hidden min-h-screen w-full max-w-md mx-auto relative">

            <!-- ====== TOP AREA (Maskot + Progress) ====== -->
            <div class="w-full h-[260px] relative overflow-hidden"
                style="background-image: url('/assets/static/bg3.gif');
                                                                                        background-size: cover;
                                                                                                                                    background-position: center;">

                <!-- PROGRESS -->
                <div class="absolute z-50 top-6 left-4 right-4">
                    <div class="w-full h-3 rounded-full backdrop-blur-sm p-[2px] bg-black/20">
                        <div class="h-full rounded-full"
                            style="width:{{ $progress }}%; background: linear-gradient(90deg, #03045E, #0077B6, #00B4D8);">
                        </div>
                    </div>
                </div>

                <!-- OVERLAY TIPIS -->
                <div class="absolute inset-0 bg-white/10"></div>

                <!-- MASKOT & BUBBLE -->
                <div class="relative mt-12 flex items-center gap-3 px-4">

                    @php $wordAudio = $lesson->words->first()->audio ?? null; @endphp

                    <img src="/assets/mascot/ikan.gif" onclick="playAudio('words', '{{ $wordAudio }}')"
                        class="w-[130px] -ml-24 relative bottom-16 h-auto drop-shadow-md active:scale-95 transition cursor-pointer">


                    <div class="flex absolute bottom-60 left-[178px] gap-4 px-6 pt-6">
                        <div class="bubble-ocean px-5 py-3">
                            <img src="{{ asset('assets/images/words/' . ($lesson->image ?? 'default.png')) }}"
                                class="w-22 h-22 object-contain drop-shadow-sm">
                        </div>
                    </div>

                </div>

                <div class="absolute bottom-0 left-0 right-0 h-10 rounded-t-3xl bg-[#03045E]/80 backdrop-blur-md"></div>
            </div>

            <div class="bg-ocean-gradient rounded-t-[32px] mt-[-35px] pt-8 px-5 pb-40 shadow-inner">

                @php
                    if (!isset($letters) || empty($letters)) {
                        $targetWord = $lesson->words->first();
                        $kana = $targetWord->word_kana ?? ($targetWord->word ?? '');
                        $letters = preg_split('//u', $kana, -1, PREG_SPLIT_NO_EMPTY);
                    }
                    $targetWord = $lesson->words->first();
                @endphp

                <h2 class="text-lg text-gray-100 font-semibold mb-2 text-center">Susunlah kata yang ikan itu bayangkan:</h2>

                <div id="dropzone"
                    class="w-full min-h-[72px] mb-4
                                                                                                                       bg-white/20 backdrop-blur-md 
                                                                                                                       border border-white/20 rounded-xl 
                                                                                                                       flex items-center flex-wrap gap-3 px-3 py-2">
                </div>


                <div class="grid grid-cols-4 gap-3 mt-6">
                    @foreach($choices as $char)
                        <div class="letter bg-white/20 backdrop-blur-md border border-white/20
                                                                                                                                                                    text-white font-bold rounded-xl shadow p-3 text-center text-xl
                                                                                                                                                                    cursor-pointer select-none active:scale-95 transition"
                            data-kana="{{ $char }}"
                            onclick="playAudio('letters', '{{ $romajiMap[$char] ?? '' }}'); selectLetter(this)">
                            {{ $char }}
                        </div>
                    @endforeach
                </div>


            </div>

            <!-- ====== FIXED BOTTOM BUTTON (NO MORE WHITE GAP) ====== -->
            <div
                class="fixed bottom-0 left-0 right-0 px-6 py-4 
                                                                                                                                    bg-[#03045E]/90 backdrop-blur-xl
                                                                                                                                    border-t border-blue-900/40 shadow-lg z-50">

                <button onclick="checkAnswer()"
                    class="w-full bg-[#0077B6] hover:bg-[#00B4D8] active:scale-95 
                                                                                                                                           text-white px-6 py-3 rounded-2xl text-xl font-bold shadow-md">
                    Simpan Jawaban
                </button>
            </div>

        </div>


        <div id="bottom-popup" class="fixed bottom-0 left-0 w-full 
                                                shadow-[0_-4px_20px_rgba(0,0,0,0.25)]
                                                px-6 py-5 rounded-t-3xl z-50 hidden text-white"
            style="background: linear-gradient(180deg, #0077b6 75%, #00b4d8 100%);">

            <div class="flex items-center gap-4">

                <!-- SVG SUCCESS ICON -->
                <svg class="w-14 h-14 text-white drop-shadow-md" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                    <circle cx="12" cy="12" r="10" stroke="currentColor" fill="rgba(255,255,255,0.2)" />

                    <path d="M9 12l2 2l4 -4" stroke="white" stroke-width="3" />
                </svg>

                <h2 class="text-2xl font-bold">Benar!</h2>
            </div>

            <form method="POST" action="/training/next" class="mt-5">
                @csrf
                <input type="hidden" name="level_id" value="{{ $level_id }}">
                <input type="hidden" name="index" value="{{ $index }}">

                <button class="w-full text-white px-6 py-3 rounded-2xl 
                                                               text-xl font-bold shadow-lg active:scale-95 transition"
                    style="background: rgba(255,255,255,0.15);
                                                               backdrop-filter: blur(10px);">
                    Lanjutkan →
                </button>
            </form>

        </div>



        <script>
            const correctWord = @json($targetWord->word_kana);

            const correctLetters = @json(array_values($letters)); // safe-encode ke JS

            let selected = [];

            function playAudio(type, fileName) {
                if (!fileName) return;

                // Hapus .mp3 atau .aac jika ada
                fileName = fileName.replace(/\.(aac|mp3)$/i, '');

                const audio = new Audio(`/assets/audio/${type}/${fileName}.aac`);
                audio.play();
            }




            function selectLetter(el) {
                const dropzone = document.getElementById("dropzone");

                // Buat elemen baru
                const item = document.createElement("div");
                item.innerText = el.dataset.kana;
                item.dataset.kana = el.dataset.kana;

                // Style card dropzone
                item.className = `
                                                                                                    drop-letter
                                                                                                    bg-white text-blue-900 font-bold
                                                                                                    border border-blue-200 shadow-md rounded-xl
                                                                                                    px-3 py-2 text-xl
                                                                                                    cursor-pointer select-none
                                                                                                    active:scale-95 transition
                                                                                                `;

                dropzone.appendChild(item);

                // Sembunyikan huruf tombol (pakai hidden saja)
                el.classList.add("hidden");
            }


            function checkAnswer() {
                const dropzone = document.getElementById("dropzone");
                const answer = [...dropzone.children].map(el => el.dataset.kana).join("");

                console.log("Jawaban user: ", answer);
                console.log("Jawaban benar: ", correctWord);

                if (answer === correctWord) {
                    showSuccess();
                    return;
                }

                // Jika salah → reset
                resetLetters();
            }

            function resetLetters() {
                const dropzone = document.getElementById("dropzone");

                // Bersihkan dropzone
                dropzone.innerHTML = "";

                // Tampilkan kembali semua tombol huruf
                document.querySelectorAll(".letter").forEach(el => {
                    el.classList.remove("hidden");
                    el.classList.remove("opacity-30");
                    el.classList.remove("pointer-events-none");
                });
            }


            function updateDropzone() {
                const dz = document.getElementById('dropzone');
                dz.innerHTML = "";

                selected.forEach(k => {
                    let span = document.createElement("span");
                    span.className = "px-3 py-2 bg-white rounded-lg shadow text-2xl";
                    span.dataset.kana = k;
                    span.innerText = k;
                    dz.appendChild(span);
                });
            }



            function showSuccess() {
                document.getElementById("bottom-popup").classList.remove("hidden");

                // Disable huruf
                document.querySelectorAll(".letter").forEach(el => {
                    el.classList.add("opacity-30", "pointer-events-none");
                });
            }



            function goToPractice() {
                document.getElementById("slide-1").classList.add("hidden");
                document.getElementById("slide-2").classList.remove("hidden");

                // Reset pilihan huruf setiap kali masuk slide-2
                selected = [];
                updateDropzone();

                // reset state huruf
                document.querySelectorAll(".letter").forEach(el => {
                    el.classList.remove('opacity-30');
                    el.classList.remove('pointer-events-none');
                });
            }

        </script>

@endsection