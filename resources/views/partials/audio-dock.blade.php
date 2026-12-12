@if($audioAvailable)
    <!-- One-time Cinematic Intro / Splash Screen -->
    <div id="alterego-splash" data-turbo-permanent class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-obsidian-950 text-white px-6 hidden">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -top-24 left-1/2 -translate-x-1/2 h-96 w-96 rounded-full bg-crimson-500/25 blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 h-72 w-72 rounded-full bg-crimson-glow/20 blur-[110px]"></div>
        </div>

        <div class="relative z-10 flex flex-col items-center text-center max-w-lg space-y-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-crimson-500/40 bg-crimson-500/10 px-4 py-1.5 text-[11px] font-bold tracking-[0.25em] text-crimson-400">
                {{ __('ui.splash_kicker') }}
            </div>

            <div class="scale-125 py-2">
                <x-alterego-logo size="lg" />
            </div>

            <h1 class="ghost-serif text-5xl sm:text-6xl font-light tracking-[0.18em] text-white/90">
                ALTEREGO
            </h1>

            <p class="text-sm sm:text-base text-white/70 leading-relaxed">
                {{ __('ui.splash_subtitle') }}
            </p>

            <div class="flex flex-col items-center gap-3 pt-2">
                <button id="splash-enter-music" type="button" class="btn-crimson px-8 py-3.5 text-base shadow-crimson">
                    <span>{{ __('ui.enter_alterego') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
                <button id="splash-enter-silent" type="button" class="text-xs text-white/55 hover:text-white underline underline-offset-4 transition">
                    {{ __('ui.enter_without_music') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Persistent Bottom-Left Audio Player Dock -->
    <div id="alterego-audio-dock" data-turbo-permanent class="fixed bottom-4 left-4 z-40 glass-panel rounded-full px-3.5 py-2 flex items-center gap-3 shadow-crimson-sm">
        <audio id="alterego-bgm" src="{{ asset('audio/what-if-i-call.mp3') }}" loop preload="auto" crossorigin="anonymous"></audio>

        <!-- Play / Pause -->
        <button id="audio-toggle-play" type="button" aria-label="{{ __('ui.audio_play') }}" class="flex h-8 w-8 items-center justify-center rounded-full bg-crimson-500 text-white hover:bg-crimson-600 transition shrink-0">
            <svg id="audio-icon-play" class="w-3.5 h-3.5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <svg id="audio-icon-pause" class="w-3.5 h-3.5 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
        </button>

        <!-- Mini Equalizer Visualizer -->
        <div id="audio-eq-bars" class="flex items-end gap-0.5 h-5 w-6 shrink-0" aria-hidden="true">
            <span class="eq-bar w-1 rounded-full bg-crimson-500 transition-all duration-75" style="height: 25%"></span>
            <span class="eq-bar w-1 rounded-full bg-crimson-400 transition-all duration-75" style="height: 55%"></span>
            <span class="eq-bar w-1 rounded-full bg-crimson-glow transition-all duration-75" style="height: 35%"></span>
            <span class="eq-bar w-1 rounded-full bg-crimson-500 transition-all duration-75" style="height: 70%"></span>
            <span class="eq-bar w-1 rounded-full bg-crimson-400 transition-all duration-75" style="height: 40%"></span>
        </div>

        <div class="hidden sm:flex flex-col leading-tight pr-1">
            <span class="text-[11px] font-bold text-obsidian-950 dark:text-white">{{ __('ui.audio_track') }}</span>
            <span id="audio-status-label" data-playing="{{ __('ui.audio_now_playing') }}" data-paused="{{ __('ui.audio_paused') }}" class="text-[10px] text-crimson-500 font-medium">
                {{ __('ui.audio_paused') }}
            </span>
        </div>

        <!-- Mute Button -->
        <button id="audio-toggle-mute" type="button" aria-label="{{ __('ui.audio_mute') }}" class="text-obsidian-950/75 dark:text-white/75 hover:text-crimson-500 transition">
            <svg id="audio-icon-unmuted" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
            <svg id="audio-icon-muted" class="w-4 h-4 hidden text-crimson-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15zM17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
        </button>

        <!-- Volume Slider -->
        <input id="audio-volume-slider" type="range" min="0" max="1" step="0.05" value="0.5" aria-label="Volume" class="w-16 sm:w-20 accent-crimson-500 cursor-pointer">
    </div>
@endif
