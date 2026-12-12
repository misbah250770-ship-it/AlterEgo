<x-app-layout :title="$course->localized('title')">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-10">
        <!-- Course Header Card -->
        <div class="glass-panel p-6 sm:p-10">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-crimson-500/15 px-3 py-1 text-xs font-bold text-crimson-500">
                            <x-category-icon :icon="$course->category->icon ?? 'code'" class="w-4 h-4" />
                            {{ $course->category->localized('name') }}
                        </span>
                        <span class="rounded-full border border-black/10 dark:border-white/15 px-3 py-1 text-xs font-semibold">
                            {{ __('ui.level_' . $course->level) }}
                        </span>
                        <span class="rounded-full border border-black/10 dark:border-white/15 px-3 py-1 text-xs font-semibold">
                            {{ __('ui.lang_' . $course->language) }}
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $course->localized('title') }}</h1>
                    <p class="text-base text-obsidian-950/75 dark:text-white/75 leading-relaxed">
                        {{ $course->localized('description') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-5 pt-2 text-xs text-obsidian-950/70 dark:text-white/70">
                        <span><strong>{{ __('ui.instructor') }}:</strong> {{ $course->teacher->name }}</span>
                        <span>&bull;</span>
                        <span>{{ __('ui.hours_count', ['count' => $course->estimated_hours]) }}</span>
                        <span>&bull;</span>
                        <span>{{ __('ui.students_count', ['count' => $course->students_count]) }}</span>
                        <span>&bull;</span>
                        <span class="font-bold text-crimson-500">&#9733; {{ number_format((float) $course->rating_avg, 1) }}</span>
                    </div>
                </div>

                <div class="lg:col-span-4 glass-card p-6 space-y-4">
                    @if($enrollment)
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span>{{ __('ui.course_progress') }}</span>
                                <span class="text-crimson-500">{{ $enrollment->progress_percent }}%</span>
                            </div>
                            <div class="h-2.5 w-full rounded-full bg-black/10 dark:bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full bg-crimson-500 transition-all" style="width: {{ $enrollment->progress_percent }}%"></div>
                            </div>
                        </div>

                        @php($targetLesson = $enrollment->lastLesson ?? $course->modules->first()?->lessons->first())
                        @if($targetLesson)
                            <a href="{{ route('lessons.show', [$course, $targetLesson]) }}" class="btn-crimson w-full">
                                {{ __('ui.continue_learning') }}
                            </a>
                        @endif

                        @if($certificate)
                            <a href="{{ route('certificates.download', $certificate) }}" data-turbo="false" class="btn-ghost-pill w-full text-xs">
                                {{ __('ui.download_certificate') }}
                            </a>
                        @endif
                    @else
                        @auth
                            <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                @csrf
                                <button type="submit" class="btn-crimson w-full">
                                    {{ __('ui.enroll_now') }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-crimson w-full">
                                {{ __('ui.enroll_now') }}
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>

        <!-- Syllabus + Quizzes + Flashcards -->
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-6">
                <h2 class="text-2xl font-extrabold">{{ __('ui.syllabus_title') }}</h2>

                @foreach($course->modules as $module)
                    <div class="glass-panel p-6 space-y-4">
                        <div>
                            <span class="font-mono text-xs font-bold text-crimson-500">MODUL {{ $loop->iteration }}</span>
                            <h3 class="text-lg font-bold">{{ $module->localized('title') }}</h3>
                            @if($module->localized('description'))
                                <p class="text-xs text-obsidian-950/65 dark:text-white/65 mt-1">{{ $module->localized('description') }}</p>
                            @endif
                        </div>

                        <div class="divide-y divide-black/5 dark:divide-white/10">
                            @foreach($module->lessons as $lesson)
                                @php($done = in_array($lesson->id, $completedLessonIds, true))
                                <div class="py-3 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-crimson-500 text-white' : 'bg-black/5 dark:bg-white/10' }}">
                                            {!! $done ? '&#10003;' : $loop->iteration !!}
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ auth()->check() ? route('lessons.show', [$course, $lesson]) : route('login') }}" class="font-semibold text-sm hover:text-crimson-500 truncate block">
                                                {{ $lesson->localized('title') }}
                                            </a>
                                            <span class="text-[11px] text-obsidian-950/60 dark:text-white/55">
                                                {{ $lesson->duration_minutes }} min &bull; +{{ $lesson->xp_reward }} XP
                                                @if($lesson->has_playground) &bull; Playground @endif
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ auth()->check() ? route('lessons.show', [$course, $lesson]) : route('login') }}" class="text-xs font-bold text-crimson-500 shrink-0">&rarr;</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Sidebar: Quizzes, Alter Ego Mode & Flashcards -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-panel p-6 space-y-4">
                    <h2 class="text-lg font-extrabold">{{ __('ui.quizzes_section_title') }}</h2>
                    @foreach($course->quizzes as $quiz)
                        <div class="rounded-2xl p-4 {{ $quiz->is_alter_ego ? 'border border-crimson-500 bg-crimson-500/10' : 'border border-black/10 dark:border-white/10 bg-white/50 dark:bg-white/5' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold tracking-wider uppercase {{ $quiz->is_alter_ego ? 'text-crimson-500' : 'text-obsidian-950/60 dark:text-white/60' }}">
                                    {{ $quiz->is_alter_ego ? __('ui.quiz_alter_badge') : __('ui.quiz_standard_badge') }}
                                </span>
                                <span class="text-[11px] font-mono font-bold">{{ $quiz->questions_count }} Q</span>
                            </div>
                            <h3 class="mt-1 font-bold text-sm">{{ $quiz->localized('title') }}</h3>
                            <p class="mt-1 text-xs text-obsidian-950/65 dark:text-white/65">
                                +{{ $quiz->is_alter_ego ? $quiz->xp_reward * 2 : $quiz->xp_reward }} XP
                            </p>
                            <a href="{{ auth()->check() ? route('quizzes.show', $quiz) : route('login') }}" class="mt-3 inline-flex w-full items-center justify-center rounded-full px-4 py-2 text-xs font-bold transition {{ $quiz->is_alter_ego ? 'bg-crimson-500 text-white hover:bg-crimson-600' : 'bg-obsidian-950 text-white dark:bg-white dark:text-obsidian-950' }}">
                                {{ $quiz->is_alter_ego ? __('ui.start_alter_ego') : __('ui.start_quiz') }}
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="glass-panel p-6 space-y-4">
                    <h2 class="text-lg font-extrabold">{{ __('ui.flashcards_section_title') }}</h2>
                    @foreach($course->flashcardDecks as $deck)
                        <div class="rounded-2xl border border-black/10 dark:border-white/10 p-4 space-y-2">
                            <h3 class="font-bold text-sm">{{ $deck->localized('title') }}</h3>
                            <p class="text-xs text-obsidian-950/65 dark:text-white/65">{{ $deck->localized('description') }}</p>
                            <a href="{{ auth()->check() ? route('flashcards.show', $deck) : route('login') }}" class="btn-ghost-pill w-full py-2 text-xs">
                                {{ __('ui.open_flashcards', ['count' => $deck->flashcards_count]) }}
                            </a>
                        </div>
                    @endforeach
                </div>

                @if($enrollment)
                    <form method="POST" action="{{ route('courses.review', $course) }}" class="glass-panel p-6 space-y-3">
                        @csrf
                        <h3 class="font-bold text-sm">{{ __('ui.leave_review') }}</h3>
                        <select name="rating" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" @selected(($enrollment->rating ?? 5) == $r)>{{ $r }} &#9733;</option>
                            @endfor
                        </select>
                        <textarea name="review" rows="2" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm" placeholder="...">{{ $enrollment->review }}</textarea>
                        <button type="submit" class="btn-crimson w-full py-2 text-xs">{{ __('ui.submit_review') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
