@extends('layouts.app')

@section('content')
    <div class="min-h-screen w-full flex flex-col items-center relative overflow-x-hidden overflow-y-auto p-0 m-0 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/assets/static/bg3.gif');">

        <!-- Mobile-first container -->
        <div id="level-journey"
            class="relative w-[100vw] max-w-[460px] h-[92vh] max-h-[980px] mx-auto mt-8 mb-2 overflow-visible"
            aria-label="Level Journey" role="region">

            <!-- SVG path -->
            <svg id="level-path-svg" viewBox="0 0 370 950" preserveAspectRatio="xMidYMid meet"
                class="absolute inset-0 w-full h-full z-0 pointer-events-none overflow-visible" aria-hidden="true">
                <defs>
                    <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                        <feDropShadow dx="0" dy="0" stdDeviation="8" flood-color="#9fe9ff" flood-opacity="0.9" />
                    </filter>
                    <linearGradient id="seaStroke" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#79cfff" />
                        <stop offset="100%" stop-color="#60b7ff" />
                    </linearGradient>
                    <radialGradient id="bubbleFill" cx="50%" cy="40%" r="60%">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.98" />
                        <stop offset="100%" stop-color="#aef0ff" stop-opacity="0.85" />
                    </radialGradient>

                    <!-- Pearl Glow effects -->
                    <filter id="pearl-glow">
                        <feGaussianBlur stdDeviation="6" result="blur" />
                        <feFlood flood-color="#ffffff" flood-opacity="0.8" />
                        <feComposite in2="blur" operator="in" />
                        <feMerge>
                            <feMergeNode />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>

                    <!-- Shining effect for pearls -->
                    <radialGradient id="pearl-shine" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="white" stop-opacity="0.9" />
                        <stop offset="50%" stop-color="white" stop-opacity="0.4" />
                        <stop offset="100%" stop-color="white" stop-opacity="0" />
                    </radialGradient>

                    <!-- Outer glow for pearls -->
                    <radialGradient id="pearl-outer-glow" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.8" />
                        <stop offset="100%" stop-color="#aef0ff" stop-opacity="0" />
                    </radialGradient>
                </defs>

                @php
                    $bubblePos = [
                        ['cx' => 260, 'cy' => 80],
                        ['cx' => 90, 'cy' => 220],
                        ['cx' => 270, 'cy' => 360],
                        ['cx' => 95, 'cy' => 520],
                        ['cx' => 250, 'cy' => 680],
                        ['cx' => 200, 'cy' => 760],
                    ];
                    $segments = [];
                    for ($i = 0; $i < count($bubblePos) - 1; $i++) {
                        $a = $bubblePos[$i];
                        $b = $bubblePos[$i + 1];
                        $mx = ($a['cx'] + $b['cx']) / 2;
                        $my = ($a['cy'] + $b['cy']) / 2;
                        $baseOffset = ($i === count($bubblePos) - 2) ? 18 : 50;
                        $sign = ($i % 2 === 0) ? 1 : -1;
                        $dist = abs($a['cy'] - $b['cy']);
                        $offset = min(70, $baseOffset + ($dist / 10)) * $sign * 0.85;
                        if (abs($a['cx'] - $b['cx']) < 40) {
                            $offset *= 0.6;
                        }
                        $ctrlX = $mx;
                        $ctrlY = $my - $offset;
                        $segments[] = [
                            'id' => "seg-{$i}",
                            'd' => "M{$a['cx']} {$a['cy']} Q {$ctrlX} {$ctrlY}, {$b['cx']} {$b['cy']}",
                        ];
                    }
                @endphp

                @foreach($segments as $seg)
                    <path id="{{ $seg['id'] }}" d="{{ $seg['d'] }}" stroke="url(#seaStroke)" stroke-width="12"
                        stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="18 14" fill="none" filter="url(#glow)"
                        opacity="0.98" />
                    <g aria-hidden="true">
                        <circle r="5.2" fill="url(#bubbleFill)" opacity="0.96">
                            <animateMotion dur="{{ 3 + (rand(0, 2)) }}s" repeatCount="indefinite" rotate="auto">
                                <mpath xlink:href="#{{ $seg['id'] }}" />
                            </animateMotion>
                        </circle>
                    </g>
                @endforeach

                @foreach($bubblePos as $idx => $bb)
                    <circle cx="{{ $bb['cx'] }}" cy="{{ $bb['cy'] }}" r="{{ 36 + ($idx % 2) * 6 }}" fill="url(#bubbleFill)"
                        opacity="{{ $idx === count($bubblePos) - 1 ? 0 : 0.08 }}" filter="url(#glow)" />
                @endforeach
            </svg>

            {{-- Pearl Level Icons --}}
            @php
                $positions = array_slice($bubblePos, 0, -1);
            @endphp

            @foreach($levels as $i => $level)
                @php
                    $pos = $positions[$i % count($positions)];
                    $isUnlocked = true;
                    $pearlAsset = asset('assets/static/level.png');
                    $leftPct = max(5, min(95, round($pos['cx'] / 370 * 100, 4)));
                    $topPct = max(5, min(95, round($pos['cy'] / 950 * 100, 4)));
                @endphp



                <a href="{{ $isUnlocked ? url('/training/' . $level->id . '/0') : 'javascript:void(0)' }}"
                    class="absolute z-40 flex flex-col items-center justify-center transform -translate-x-1/2 -translate-y-1/2 transition-all duration-500 group pearl-container"
                    style="left:{{ $leftPct }}%; top:{{ $topPct }}%;"
                    aria-label="Level {{ $level->name }} {{ $isUnlocked ? 'unlocked' : 'locked' }}" @if(!$isUnlocked)
                    aria-disabled="true" @endif>

                    <!-- Bright Outer Glow -->
                    <div
                        class="absolute inset-0 rounded-full bg-gradient-to-r from-white/60 via-blue-100/40 to-cyan-100/60 blur-2xl animate-pulse-slow">
                    </div>

                    <!-- Second Glow Layer -->
                    <div
                        class="absolute -inset-4 rounded-full bg-gradient-to-r from-white/30 to-cyan-100/30 blur-xl opacity-60">
                    </div>

                    <!-- Main Pearl Container -->
                    <div class="relative flex items-center justify-center rounded-full pearl-frame"
                        style="width: clamp(100px, 28vw, 170px); height: clamp(100px, 28vw, 170px);">

                        <!-- Pearl Shine Effect -->
                        <div class="absolute inset-0 rounded-full overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-white/60 via-transparent to-white/40 opacity-70">
                            </div>
                            <!-- Moving shine -->
                            <div
                                class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-white/80 to-transparent rounded-t-full">
                            </div>
                            <div
                                class="absolute w-1/2 h-1/2 top-1/4 left-1/4 rounded-full bg-gradient-to-br from-white/90 via-white/50 to-transparent shine-move">
                            </div>
                        </div>

                        <!-- Pearl Image -->
                        <div class="relative z-10 w-full h-full flex items-center justify-center">
                            <img src="{{ $pearlAsset }}" alt="Pearl Level {{ $level->name }}"
                                class="relative z-50 w-full h-full object-contain drop-shadow-2xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-12"
                                style="filter: brightness(1.1) contrast(1.1);" />
                        </div>

                        <!-- Level Number (on pearl) -->
                        <div
                            class="absolute -bottom-2 -right-2 w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center shadow-lg border-2 border-white z-20">
                            <span class="text-white font-bold text-sm">{{ $i + 1 }}</span>
                        </div>

                        <!-- Floating Light Particles -->
                        <div class="absolute -top-3 -right-3 w-6 h-6 rounded-full bg-white/50 animate-particle-float"></div>
                        <div class="absolute -bottom-2 -left-3 w-5 h-5 rounded-full bg-cyan-200/50 animate-particle-float"
                            style="animation-delay: 0.7s;"></div>
                        <div class="absolute top-1/4 -right-4 w-4 h-4 rounded-full bg-blue-200/50 animate-particle-float"
                            style="animation-delay: 1.4s;"></div>
                    </div>

                    <!-- Level Name with Pearl Theme -->
                    <div class="mt-4 px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 shadow-lg">
                        <span
                            class="text-sm font-bold bg-gradient-to-r from-white to-blue-50 bg-clip-text text-transparent drop-shadow-md">
                            {{ $level->name }}
                        </span>
                    </div>

                    <!-- Interactive Hover Effect -->
                    <div
                        class="absolute -inset-4 rounded-full bg-white/0 group-hover:bg-white/10 transition-all duration-500 blur-md">
                    </div>
                </a>
            @endforeach

            {{-- Sand Section FIXED POSITION --}}
            @php
                $sandAsset = asset('assets/static/pasir.png');
                $sandStartPosition = round(($bubblePos[4]['cy'] + 120) / 950 * 100, 2);
            @endphp

            <div class="absolute left-0 right-0 z-20 overflow-hidden sand-container"
                style="top: {{ $sandStartPosition }}%; bottom: 0;">

                <!-- SAND BACKGROUND -->
                <div class="absolute inset-0 w-full h-full sand-bg" style="background-image: url('{{ $sandAsset }}');">

                    <!-- MASCOT SECTION -->
                    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 mascot-on-sand">

                        <!-- BUBBLE with proper text -->
                        <div class="absolute -top-32 left-1/2 -translate-x-1/2 speech-bubble" role="status"
                            aria-live="polite">
                            <div
                                class="relative bg-white/95 backdrop-blur-sm rounded-2xl px-4 py-3 shadow-xl border border-white/70 min-w-[180px] max-w-[200px]">
                                <p class="text-sm font-medium text-blue-900 text-center leading-tight whitespace-normal">
                                    Great job! Ready for the next pearl?
                                </p>

                                <!-- Bubble tail -->
                                <div
                                    class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white/95 backdrop-blur-sm 
                                                                                                        transform rotate-45 border-r border-b border-white/70">
                                </div>
                            </div>
                        </div>

                        <!-- MASCOT IMAGE -->
                        <div class="relative">
                            <img src="/assets/mascot/ikan.gif" alt="Mascot character"
                                class="w-36 h-36 object-contain drop-shadow-2xl transition-transform duration-300 hover:scale-105 cursor-pointer" />

                            <!-- SHADOW -->
                            <div
                                class="mascot-shadow absolute -bottom-3 left-1/2 -translate-x-1/2 
                                                                                                    w-32 h-6 bg-black/25 blur-xl rounded-full">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Spacer -->
        <div class="h-2"></div>
    </div>

    <style>
        /* Pearl Level Icons */
        .pearl-container {
            perspective: 1000px;
        }

        .pearl-frame {
            transform-style: preserve-3d;
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.7));
        }

        .pearl-container:hover .pearl-frame {
            transform: translateY(-10px) scale(1.05) rotateX(5deg);
            filter: drop-shadow(0 0 30px rgba(255, 255, 255, 0.9));
        }

        /* Shine animation */
        .shine-move {
            animation: pearl-shine 4s ease-in-out infinite;
        }

        @keyframes pearl-shine {

            0%,
            100% {
                transform: translateX(-100%) translateY(-50%);
                opacity: 0.3;
            }

            50% {
                transform: translateX(100%) translateY(50%);
                opacity: 0.7;
            }
        }

        @keyframes pulse-slow {

            0%,
            100% {
                opacity: 0.6;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 3s ease-in-out infinite;
        }

        @keyframes particle-float {

            0%,
            100% {
                transform: translateY(0) translateX(0) scale(1);
                opacity: 0.5;
            }

            25% {
                transform: translateY(-15px) translateX(5px) scale(1.1);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-25px) translateX(-5px) scale(1.2);
                opacity: 0.9;
            }

            75% {
                transform: translateY(-15px) translateX(5px) scale(1.1);
                opacity: 0.7;
            }
        }

        .animate-particle-float {
            animation: particle-float 4s ease-in-out infinite;
        }

        .mascot-on-sand {
            position: absolute;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            pointer-events: auto;
        }

        .mascot-on-sand img {
            width: 140px;
            height: 140px;
        }

        .mascot-shadow {
            width: 40px;
            height: 10px;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 50%;
            margin: 0 auto;
            transition: width .3s, height .3s;
        }

        /* Speech bubble floating */
        .speech-bubble {
            animation: bubble-float 5s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes bubble-float {

            0%,
            100% {
                transform: translateX(-50%) translateY(0) rotate(0deg);
            }

            25% {
                transform: translateX(-50%) translateY(-8px) rotate(1deg);
            }

            75% {
                transform: translateX(-50%) translateY(5px) rotate(-1deg);
            }
        }

        /* Sand container styling */
        .sand-container {
            position: absolute;
            left: 0;
            right: 0;
            width: 100%;
            pointer-events: none;
            z-index: 20;
        }

        .sand-bg {
            background-size: cover !important;
            background-position: top center !important;
            background-repeat: no-repeat !important;
            filter: brightness(1.05);
            width: 100%;
            height: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .sand-container {
                top: 85% !important;
                height: 15% !important;
                min-height: 100px !important;
            }

            .mascot-on-sand img {
                width: 100px !important;
                height: 100px !important;
            }

            .mascot-on-sand {
                bottom: 10px !important;
            }

            .speech-bubble {
                top: -85px !important;
                min-width: 140px !important;
                max-width: 160px !important;
            }

            .speech-bubble .relative {
                padding: 10px 12px !important;
            }

            .speech-bubble p {
                font-size: 12px !important;
                line-height: 1.3 !important;
            }

            .mascot-shadow {
                width: 24px !important;
                height: 5px !important;
            }

            /* Adjust pearl sizes for mobile */
            .pearl-frame {
                width: clamp(80px, 24vw, 140px) !important;
                height: clamp(80px, 24vw, 140px) !important;
            }

            /* Level number badge for mobile */
            .pearl-container .absolute.-bottom-2 {
                width: 30px !important;
                height: 30px !important;
                bottom: -5px !important;
                right: -5px !important;
            }

            .pearl-container .absolute.-bottom-2 span {
                font-size: 11px !important;
            }
        }

        @media (max-height: 700px) {
            .sand-container {
                top: 90% !important;
                height: 10% !important;
                min-height: 90px !important;
            }

            .pearl-frame {
                width: clamp(70px, 20vw, 120px) !important;
                height: clamp(70px, 20vw, 120px) !important;
            }

            .mascot-on-sand {
                bottom: 6px !important;
            }

            .mascot-on-sand img {
                width: 90px !important;
                height: 90px !important;
            }

            .speech-bubble {
                top: -75px !important;
                min-width: 130px !important;
                max-width: 140px !important;
            }

            .speech-bubble p {
                font-size: 11px !important;
                padding: 6px 8px !important;
            }
        }

        /* For very short screens */
        @media (max-height: 600px) {
            .sand-container {
                top: 92% !important;
                height: 8% !important;
                min-height: 70px !important;
            }

            .mascot-on-sand img {
                width: 70px !important;
                height: 70px !important;
            }

            .mascot-on-sand {
                bottom: 4px !important;
            }

            .speech-bubble {
                top: -60px !important;
                min-width: 110px !important;
                max-width: 120px !important;
            }

            .speech-bubble p {
                font-size: 10px !important;
                padding: 4px 6px !important;
            }

            .mascot-shadow {
                width: 20px !important;
                height: 4px !important;
            }
        }

        /* Ensure text wraps properly in bubble */
        .whitespace-normal {
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mascot = document.querySelector('.mascot-on-sand img');
            const speechBubble = document.querySelector('.speech-bubble');

            if (mascot) {
                // Click interaction
                mascot.addEventListener('click', function () {
                    speechBubble.classList.toggle('opacity-0');

                    // Click animation
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);

                    // Auto-hide bubble
                    if (!speechBubble.classList.contains('opacity-0')) {
                        setTimeout(() => {
                            speechBubble.classList.add('opacity-0');
                        }, 4000);
                    }
                });

                // Hover interaction
                mascot.addEventListener('mouseenter', function () {
                    speechBubble.classList.remove('opacity-0');
                });

                mascot.addEventListener('mouseleave', function () {
                    setTimeout(() => {
                        if (!speechBubble.matches(':hover')) {
                            speechBubble.classList.add('opacity-0');
                        }
                    }, 1000);
                });
            }

            // Pearl level interactions
            const pearls = document.querySelectorAll('.pearl-container');
            pearls.forEach(pearl => {
                pearl.addEventListener('mouseenter', function () {
                    this.style.zIndex = '50';
                    const glow = this.querySelector('.animate-pulse-slow');
                    if (glow) {
                        glow.style.animationDuration = '1.5s';
                    }
                });

                pearl.addEventListener('mouseleave', function () {
                    this.style.zIndex = '40';
                    const glow = this.querySelector('.animate-pulse-slow');
                    if (glow) {
                        glow.style.animationDuration = '3s';
                    }
                });
            });

            // Adjust sand position on load and resize
            function adjustSandPosition() {
                const sandContainer = document.querySelector('.sand-container');
                if (!sandContainer) return;

                const viewportHeight = window.innerHeight;
                const container = document.getElementById('level-journey');
                if (!container) return;

                // For mobile screens
                if (viewportHeight < 700) {
                    sandContainer.style.top = '85%';
                    sandContainer.style.height = '15%';
                } else {
                    // Use the PHP calculated position for larger screens
                    sandContainer.style.top = '{{ $sandStartPosition }}%';
                    sandContainer.style.bottom = '0';
                }
            }

            // Adjust on load and resize
            adjustSandPosition();
            window.addEventListener('resize', adjustSandPosition);
            window.addEventListener('orientationchange', adjustSandPosition);
        });
    </script>

    <script src="{{ asset('js/level-path.js') }}" defer></script>
@endsection