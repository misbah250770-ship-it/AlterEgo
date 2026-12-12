// Persistent background music ("What If I Call") & Splash Screen controller

const STORAGE_VOL = 'alterego_audio_volume';
const STORAGE_MUTED = 'alterego_audio_muted';
const STORAGE_TIME = 'alterego_audio_time';
const SESSION_ENTERED = 'alterego_entered';

class AlterEgoAudioController {
    constructor() {
        this.initialized = false;
        this.audio = null;
        this.audioCtx = null;
        this.analyser = null;
        this.dataArray = null;
        this.rafId = null;
        this.fadeTimer = null;
    }

    init() {
        this.audio = document.getElementById('alterego-bgm');
        const splash = document.getElementById('alterego-splash');

        if (!this.audio) {
            // Audio file absent: ensure splash is never stuck
            if (splash) splash.remove();
            return;
        }

        if (!this.initialized) {
            this.initialized = true;
            this.restorePreferences();
            this.bindPlayerControls();
            this.setupLifecycleHooks();
        }

        this.setupSplash(splash);
        this.syncUI();
    }

    restorePreferences() {
        const savedVol = parseFloat(localStorage.getItem(STORAGE_VOL) ?? '0.5');
        const savedMuted = localStorage.getItem(STORAGE_MUTED) === 'true';
        const savedTime = parseFloat(localStorage.getItem(STORAGE_TIME) ?? '0');

        this.targetVolume = Number.isFinite(savedVol) ? Math.min(1, Math.max(0, savedVol)) : 0.5;
        this.audio.volume = this.targetVolume;
        this.audio.muted = savedMuted;

        if (Number.isFinite(savedTime) && savedTime > 0) {
            this.audio.addEventListener('loadedmetadata', () => {
                if (savedTime < this.audio.duration) {
                    this.audio.currentTime = savedTime;
                }
            }, { once: true });
        }
    }

    setupSplash(splash) {
        if (!splash) return;

        if (sessionStorage.getItem(SESSION_ENTERED) === '1') {
            splash.classList.add('hidden');
            return;
        }

        splash.classList.remove('hidden');

        const enterBtn = document.getElementById('splash-enter-music');
        const skipBtn = document.getElementById('splash-enter-silent');

        if (enterBtn && !enterBtn.dataset.bound) {
            enterBtn.dataset.bound = '1';
            enterBtn.addEventListener('click', () => {
                sessionStorage.setItem(SESSION_ENTERED, '1');
                this.audio.muted = false;
                localStorage.setItem(STORAGE_MUTED, 'false');
                this.startWithFadeIn();
                this.dismissSplash(splash);
            });
        }

        if (skipBtn && !skipBtn.dataset.bound) {
            skipBtn.dataset.bound = '1';
            skipBtn.addEventListener('click', () => {
                sessionStorage.setItem(SESSION_ENTERED, '1');
                this.audio.pause();
                this.audio.muted = true;
                localStorage.setItem(STORAGE_MUTED, 'true');
                this.syncUI();
                this.dismissSplash(splash);
            });
        }
    }

    dismissSplash(splash) {
        splash.style.transition = 'transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.6s ease';
        splash.style.transform = 'translateY(-100%)';
        splash.style.opacity = '0';
        setTimeout(() => {
            splash.classList.add('hidden');
        }, 760);
    }

    ensureAnalyser() {
        if (this.analyser) return;
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) return;

        try {
            this.audioCtx = new AudioContext();
            const source = this.audioCtx.createMediaElementSource(this.audio);
            this.analyser = this.audioCtx.createAnalyser();
            this.analyser.fftSize = 32;
            source.connect(this.analyser);
            this.analyser.connect(this.audioCtx.destination);
            this.dataArray = new Uint8Array(this.analyser.frequencyBinCount);
        } catch {
            // Fallback animated bars when Web Audio API is unavailable
        }
    }

    startWithFadeIn() {
        this.ensureAnalyser();
        if (this.audioCtx && this.audioCtx.state === 'suspended') {
            this.audioCtx.resume().catch(() => {});
        }

        const desired = this.targetVolume || 0.5;
        this.audio.volume = 0;

        this.audio.play().then(() => {
            if (this.fadeTimer) clearInterval(this.fadeTimer);
            const steps = 25;
            const stepTime = 2000 / steps;
            let step = 0;
            this.fadeTimer = setInterval(() => {
                step += 1;
                this.audio.volume = Math.min(desired, (desired * step) / steps);
                if (step >= steps) {
                    clearInterval(this.fadeTimer);
                    this.audio.volume = desired;
                }
            }, stepTime);
            this.syncUI();
            this.startVisualizer();
        }).catch(() => {
            this.syncUI();
        });
    }

    bindPlayerControls() {
        const playBtn = document.getElementById('audio-toggle-play');
        const muteBtn = document.getElementById('audio-toggle-mute');
        const slider = document.getElementById('audio-volume-slider');

        if (playBtn) {
            playBtn.addEventListener('click', () => {
                this.ensureAnalyser();
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume().catch(() => {});
                }
                if (this.audio.paused) {
                    this.audio.play().then(() => {
                        this.syncUI();
                        this.startVisualizer();
                    }).catch(() => {});
                } else {
                    this.audio.pause();
                    this.syncUI();
                }
            });
        }

        if (muteBtn) {
            muteBtn.addEventListener('click', () => {
                this.audio.muted = !this.audio.muted;
                localStorage.setItem(STORAGE_MUTED, String(this.audio.muted));
                this.syncUI();
            });
        }

        if (slider) {
            slider.value = String(this.targetVolume);
            slider.addEventListener('input', (e) => {
                const v = parseFloat(e.target.value);
                this.targetVolume = v;
                this.audio.volume = v;
                if (v > 0 && this.audio.muted) {
                    this.audio.muted = false;
                    localStorage.setItem(STORAGE_MUTED, 'false');
                }
                localStorage.setItem(STORAGE_VOL, String(v));
                this.syncUI();
            });
        }
    }

    setupLifecycleHooks() {
        // Persist playback position every 2s
        setInterval(() => {
            if (this.audio && !this.audio.paused) {
                localStorage.setItem(STORAGE_TIME, String(this.audio.currentTime));
            }
        }, 2000);

        // Pause cleanly when browser tab becomes hidden (optional requirement)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && this.audio && !this.audio.paused) {
                this.wasPlayingBeforeHide = true;
                this.audio.pause();
                this.syncUI();
            } else if (!document.hidden && this.wasPlayingBeforeHide) {
                this.wasPlayingBeforeHide = false;
                this.audio.play().then(() => this.syncUI()).catch(() => {});
            }
        });
    }

    syncUI() {
        const playIcon = document.getElementById('audio-icon-play');
        const pauseIcon = document.getElementById('audio-icon-pause');
        const muteIcon = document.getElementById('audio-icon-muted');
        const unmuteIcon = document.getElementById('audio-icon-unmuted');
        const statusLabel = document.getElementById('audio-status-label');
        const slider = document.getElementById('audio-volume-slider');

        if (!this.audio) return;

        const isPlaying = !this.audio.paused;
        if (playIcon && pauseIcon) {
            playIcon.classList.toggle('hidden', isPlaying);
            pauseIcon.classList.toggle('hidden', !isPlaying);
        }
        if (muteIcon && unmuteIcon) {
            muteIcon.classList.toggle('hidden', !this.audio.muted);
            unmuteIcon.classList.toggle('hidden', this.audio.muted);
        }
        if (slider) {
            slider.value = String(this.audio.muted ? 0 : this.audio.volume);
        }
        if (statusLabel) {
            statusLabel.textContent = isPlaying
                ? statusLabel.dataset.playing
                : statusLabel.dataset.paused;
        }
    }

    startVisualizer() {
        if (this.rafId) cancelAnimationFrame(this.rafId);
        const bars = document.querySelectorAll('#audio-eq-bars .eq-bar');
        if (!bars.length) return;

        const tick = () => {
            if (!this.audio || this.audio.paused) {
                bars.forEach((b) => { b.style.height = '22%'; });
                return;
            }

            if (this.analyser && this.dataArray) {
                this.analyser.getByteFrequencyData(this.dataArray);
                bars.forEach((bar, i) => {
                    const val = this.dataArray[i * 2] || 40;
                    const pct = Math.max(20, Math.min(100, Math.round((val / 255) * 100)));
                    bar.style.height = `${pct}%`;
                });
            } else {
                const t = performance.now() / 180;
                bars.forEach((bar, i) => {
                    const pct = Math.round(35 + 55 * Math.abs(Math.sin(t + i * 0.9)));
                    bar.style.height = `${pct}%`;
                });
            }

            this.rafId = requestAnimationFrame(tick);
        };

        this.rafId = requestAnimationFrame(tick);
    }
}

const audioController = new AlterEgoAudioController();

export function initAudioController() {
    audioController.init();
}
