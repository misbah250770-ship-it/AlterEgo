<x-app-layout :title="$quiz->localized('title')">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6"
             x-data="{
                 seconds: {{ ($quiz->time_limit_minutes ?? 15) * 60 }},
                 elapsed: 0,
                 init() {
                     setInterval(() => {
                         this.elapsed++;
                         if (this.seconds > 0) {
                             this.seconds--;
                             if (this.seconds === 0) {
                                 document.getElementById('quiz-form').submit();
                             }
                         }
                     }, 1000);
                 },
                 formatTime() {
                     const m = Math.floor(this.seconds / 60);
                     const s = this.seconds % 60;
                     return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                 }
             }">

        <!-- Quiz Header -->
        <div class="glass-panel p-6 sm:p-8 {{ $quiz->is_alter_ego ? 'border-crimson-500 bg-gradient-to-br from-crimson-500/15 to-obsidian-950/90 text-white' : '' }}">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold tracking-wider uppercase {{ $quiz->is_alter_ego ? 'bg-crimson-500 text-white' : 'bg-crimson-500/15 text-crimson-500' }}">
                        {{ $quiz->is_alter_ego ? __('ui.quiz_alter_badge') : __('ui.quiz_standard_badge') }}
                    </span>
                    <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold">{{ $quiz->localized('title') }}</h1>
                    <p class="mt-1 text-xs opacity-75">{{ $quiz->localized('description') }}</p>
                </div>

                <div class="rounded-2xl bg-black/20 px-4 py-3 text-center">
                    <div class="text-[10px] uppercase tracking-wider opacity-70">{{ __('ui.quiz_time_remaining') }}</div>
                    <div class="font-mono text-2xl font-extrabold text-crimson-400" x-text="formatTime()"></div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-4 text-xs opacity-80">
                <span>{{ __('ui.quiz_passing_score', ['score' => $quiz->passing_score]) }}</span>
                <span>&bull;</span>
                <span>+{{ $quiz->is_alter_ego ? $quiz->xp_reward * 2 : $quiz->xp_reward }} XP</span>
                <span>&bull;</span>
                <span>{{ $questions->count() }} Q</span>
            </div>
        </div>

        <!-- Quiz Form -->
        <form id="quiz-form" method="POST" action="{{ route('quizzes.submit', $quiz) }}" class="space-y-5">
            @csrf
            <input type="hidden" name="time_spent_seconds" :value="elapsed">

            @foreach($questions as $qIndex => $question)
                <div class="glass-panel p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-base font-bold">
                            <span class="text-crimson-500 font-mono mr-2">{{ $qIndex + 1 }}.</span>
                            {{ $question->localized('prompt') }}
                        </h2>
                        <span class="shrink-0 font-mono text-xs text-crimson-500">{{ $question->points }} pts</span>
                    </div>

                    @if($question->type === 'short_answer')
                        <input type="text" name="answers[{{ $question->id }}]" placeholder="{{ __('ui.quiz_short_placeholder') }}" class="w-full rounded-2xl border-black/15 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
                    @else
                        <div class="grid gap-2.5">
                            @foreach($question->options as $option)
                                <label class="flex items-center gap-3 rounded-2xl border border-black/10 dark:border-white/10 bg-white/50 dark:bg-white/5 px-4 py-3 text-sm cursor-pointer hover:border-crimson-500 transition">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="text-crimson-500 focus:ring-crimson-500">
                                    <span>{{ $option->localized('label') }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('courses.show', $quiz->course) }}" class="btn-ghost-pill">{{ __('ui.back_to_course') }}</a>
                <button type="submit" class="btn-crimson px-8 py-3.5 text-sm">
                    {{ __('ui.quiz_submit') }}
                </button>
            </div>
        </form>

        @if($recentAttempts->isNotEmpty())
            <div class="glass-panel p-6">
                <h3 class="text-sm font-bold mb-3">{{ __('ui.quiz_recent_attempts') }}</h3>
                <div class="space-y-2 text-xs">
                    @foreach($recentAttempts as $att)
                        <a href="{{ route('quizzes.result', [$quiz, $att]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 hover:bg-crimson-500/10">
                            <span>{{ $att->created_at->diffForHumans() }}</span>
                            <span class="font-mono font-bold {{ $att->passed ? 'text-emerald-500' : 'text-crimson-500' }}">{{ $att->percentage }}%</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-app-layout>
