<x-app-layout :title="$deck->localized('title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8 space-y-6"
             x-data="{
                 cards: @js($cardsPayload),
                 index: 0,
                 flipped: false,
                 finished: false,
                 feedbackMsg: '',
                 current() { return this.cards[this.index] || null; },
                 flip() { this.flipped = !this.flipped; },
                 async rate(difficulty) {
                     const card = this.current();
                     if (!card) return;
                     try {
                         const res = await fetch('/flashcards/cards/' + card.id + '/review', {
                             method: 'POST',
                             headers: {
                                 'Content-Type': 'application/json',
                                 'Accept': 'application/json',
                                 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                             },
                             body: JSON.stringify({ difficulty })
                         });
                         const data = await res.json();
                         this.feedbackMsg = data.next_review_at ? ('Next: ' + data.next_review_at) : '';
                     } catch {}
                     this.flipped = false;
                     if (this.index + 1 < this.cards.length) {
                         this.index++;
                     } else {
                         this.finished = true;
                     }
                 },
                 restart() {
                     this.index = 0;
                     this.flipped = false;
                     this.finished = false;
                 }
             }"
             @keydown.window.space.prevent="if(!finished) flip()">

        <div class="flex items-center justify-between gap-4">
            <div>
                <a href="{{ route('courses.show', $deck->course) }}" class="text-xs font-bold text-crimson-500 hover:underline">&larr; {{ __('ui.back_to_course') }}</a>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold">{{ $deck->localized('title') }}</h1>
            </div>
            <div class="font-mono text-xs font-bold text-crimson-500" x-show="!finished">
                <span x-text="index + 1"></span> / <span x-text="cards.length"></span>
            </div>
        </div>

        <template x-if="!finished && current()">
            <div class="space-y-6">
                <div class="flashcard-scene cursor-pointer" @click="flip()">
                    <div class="flashcard-card relative h-80 w-full" :class="{ 'is-flipped': flipped }">
                        <!-- Front -->
                        <div class="flashcard-face glass-panel absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-crimson-500">{{ __('ui.flashcards_front') }}</span>
                            <h2 class="mt-4 text-xl sm:text-2xl font-extrabold" x-text="current().front"></h2>
                            <span class="mt-6 text-xs text-obsidian-950/55 dark:text-white/55">{{ __('ui.flashcards_flip_hint') }}</span>
                        </div>

                        <!-- Back -->
                        <div class="flashcard-face flashcard-face-back glass-panel border-crimson-500/40 bg-obsidian-950 text-white absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-crimson-400">{{ __('ui.flashcards_back') }}</span>
                            <p class="mt-4 text-base sm:text-lg font-medium leading-relaxed" x-text="current().back"></p>
                            <template x-if="current().code">
                                <pre class="mt-4 rounded-xl bg-black/50 border border-crimson-500/30 px-4 py-2 font-mono text-xs text-crimson-400" x-text="current().code"></pre>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Spaced Repetition Buttons -->
                <div class="grid grid-cols-3 gap-3">
                    <button type="button" @click="rate('hard')" class="rounded-2xl border border-crimson-500/40 bg-crimson-500/15 py-3 text-xs font-bold text-crimson-500 hover:bg-crimson-500 hover:text-white transition">
                        {{ __('ui.flashcards_hard') }}
                    </button>
                    <button type="button" @click="rate('medium')" class="rounded-2xl border border-amber-500/40 bg-amber-500/15 py-3 text-xs font-bold text-amber-500 hover:bg-amber-500 hover:text-white transition">
                        {{ __('ui.flashcards_medium') }}
                    </button>
                    <button type="button" @click="rate('easy')" class="rounded-2xl border border-emerald-500/40 bg-emerald-500/15 py-3 text-xs font-bold text-emerald-500 hover:bg-emerald-500 hover:text-white transition">
                        {{ __('ui.flashcards_easy') }}
                    </button>
                </div>
            </div>
        </template>

        <template x-if="finished">
            <div class="glass-panel p-10 text-center space-y-4">
                <h2 class="text-2xl font-extrabold text-crimson-500">{{ __('ui.flashcards_done') }}</h2>
                <button type="button" @click="restart()" class="btn-crimson">{{ __('ui.flashcards_restart') }}</button>
            </div>
        </template>
    </section>
</x-app-layout>
