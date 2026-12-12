<x-app-layout :title="__('ui.quiz_result_title')">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="glass-panel p-8 text-center space-y-4">
            <span class="inline-block rounded-full px-4 py-1 text-xs font-extrabold {{ $attempt->passed ? 'bg-emerald-500/20 text-emerald-500' : 'bg-crimson-500/20 text-crimson-500' }}">
                {{ $attempt->passed ? __('ui.quiz_passed') : __('ui.quiz_failed') }}
            </span>

            <h1 class="text-3xl font-extrabold">{{ $quiz->localized('title') }}</h1>
            <div class="text-4xl font-mono font-extrabold text-crimson-500">
                {{ $attempt->percentage }}%
            </div>
            <p class="text-sm text-obsidian-950/75 dark:text-white/75">
                {{ __('ui.quiz_score_summary', ['score' => $attempt->score, 'max' => $attempt->max_score, 'percent' => $attempt->percentage]) }}
            </p>

            @if($attempt->xp_earned > 0)
                <div class="inline-block rounded-full bg-crimson-500 px-4 py-1.5 text-xs font-bold text-white">
                    {{ __('ui.quiz_xp_earned', ['xp' => $attempt->xp_earned]) }}
                </div>
            @endif

            <div class="flex flex-wrap justify-center gap-3 pt-4">
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn-ghost-pill">{{ __('ui.quiz_retry') }}</a>
                <a href="{{ route('courses.show', $quiz->course) }}" class="btn-crimson">{{ __('ui.back_to_course') }}</a>
            </div>
        </div>

        <div class="space-y-4">
            @foreach($attempt->answers as $idx => $ans)
                <div class="glass-panel p-6 border-l-4 {{ $ans->is_correct ? 'border-l-emerald-500' : 'border-l-crimson-500' }}">
                    <div class="flex items-start justify-between gap-4">
                        <h2 class="font-bold text-sm">{{ $idx + 1 }}. {{ $ans->question->localized('prompt') }}</h2>
                        <span class="text-xs font-bold {{ $ans->is_correct ? 'text-emerald-500' : 'text-crimson-500' }}">
                            {{ $ans->is_correct ? '&#10003;' : '&#10007;' }}
                        </span>
                    </div>

                    <div class="mt-3 text-xs space-y-1">
                        <div>
                            <span class="opacity-65">{{ __('ui.quiz_your_answer') }}:</span>
                            <span class="font-semibold">
                                {{ $ans->question->type === 'short_answer' ? ($ans->answer_text ?: '-') : ($ans->option?->localized('label') ?? '-') }}
                            </span>
                        </div>
                        @if(!$ans->is_correct)
                            @php($correctOpt = $ans->question->options->firstWhere('is_correct', true))
                            <div>
                                <span class="opacity-65">{{ __('ui.quiz_correct_answer') }}:</span>
                                <span class="font-bold text-emerald-500">
                                    {{ $ans->question->type === 'short_answer' ? $ans->question->correct_text : ($correctOpt?->localized('label') ?? '-') }}
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($ans->question->localized('explanation'))
                        <div class="mt-3 rounded-xl bg-black/5 dark:bg-white/5 p-3 text-xs text-obsidian-950/80 dark:text-white/80">
                            <strong>{{ __('ui.quiz_explanation') }}:</strong> {{ $ans->question->localized('explanation') }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
