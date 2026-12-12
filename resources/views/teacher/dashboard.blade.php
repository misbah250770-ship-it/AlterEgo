<x-app-layout :title="__('ui.teacher_dashboard_title')">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8" x-data="{ showCreate: false }">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-mono text-xs font-bold uppercase text-crimson-500">{{ __('ui.nav_teacher') }}</span>
                <h1 class="text-3xl font-extrabold">{{ __('ui.teacher_dashboard_title') }}</h1>
            </div>
            @if($user->isApprovedTeacher())
                <button type="button" @click="showCreate = !showCreate" class="btn-crimson">+ {{ __('ui.teacher_create_course') }}</button>
            @endif
        </div>

        @if(!$user->isApprovedTeacher())
            <div class="glass-panel border-amber-500/50 bg-amber-500/10 p-5 text-sm font-semibold">
                {{ __('ui.teacher_pending_banner') }}
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="glass-card p-6">
                <span class="text-xs opacity-65">{{ __('ui.nav_courses') }}</span>
                <div class="mt-2 text-3xl font-extrabold text-crimson-500">{{ $courses->count() }}</div>
            </div>
            <div class="glass-card p-6">
                <span class="text-xs opacity-65">{{ __('ui.teacher_total_students') }}</span>
                <div class="mt-2 text-3xl font-extrabold">{{ $totalStudents }}</div>
            </div>
            <div class="glass-card p-6">
                <span class="text-xs opacity-65">{{ __('ui.teacher_avg_score') }}</span>
                <div class="mt-2 text-3xl font-extrabold text-crimson-500">{{ $avgQuizScore }}%</div>
            </div>
        </div>

        <!-- Create Course Form -->
        @if($user->isApprovedTeacher())
            <form x-show="showCreate" x-transition style="display:none" method="POST" action="{{ route('teacher.courses.store') }}" class="glass-panel p-6 space-y-4">
                @csrf
                <h2 class="text-lg font-extrabold">{{ __('ui.teacher_create_course') }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <input type="text" name="title_id" required placeholder="Judul Kursus (ID)" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                    <input type="text" name="title_en" required placeholder="Course Title (EN)" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                    <select name="category_id" required class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-3 gap-2">
                        <select name="level" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                            <option value="beginner">{{ __('ui.level_beginner') }}</option>
                            <option value="intermediate">{{ __('ui.level_intermediate') }}</option>
                            <option value="advanced">{{ __('ui.level_advanced') }}</option>
                        </select>
                        <select name="language" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                            <option value="bilingual">Bilingual</option>
                            <option value="id">ID</option>
                            <option value="en">EN</option>
                        </select>
                        <input type="number" name="estimated_hours" value="4" min="1" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <textarea name="description_id" rows="3" required placeholder="Deskripsi (ID)" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm"></textarea>
                    <textarea name="description_en" rows="3" required placeholder="Description (EN)" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm"></textarea>
                </div>
                <button type="submit" class="btn-crimson">{{ __('ui.save') }}</button>
            </form>
        @endif

        <!-- Teacher's Courses -->
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($courses as $course)
                <div class="glass-card p-6 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-[11px] font-bold text-crimson-500 uppercase">{{ $course->status }}</span>
                        <h3 class="mt-1 text-lg font-bold">{{ $course->localized('title') }}</h3>
                        <p class="mt-1 text-xs opacity-65">{{ $course->modules_count }} Modul &bull; {{ $course->lessons_count }} Pelajaran &bull; {{ $course->enrollments_count }} Siswa</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('teacher.courses.manage', $course) }}" class="btn-crimson flex-1 py-2 text-xs">{{ __('ui.teacher_manage_course') }}</a>
                        <a href="{{ route('courses.show', $course) }}" class="btn-ghost-pill py-2 px-3 text-xs">&rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Most Missed Questions Analytics -->
        <div class="glass-panel p-6 space-y-4">
            <h2 class="text-lg font-extrabold">{{ __('ui.teacher_missed_questions') }}</h2>
            <div class="space-y-2 text-sm">
                @forelse($mostMissedQuestions as $missed)
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-black/10 dark:border-white/10 p-3">
                        <span class="truncate">{{ $missed->question?->localized('prompt') }}</span>
                        <span class="shrink-0 font-mono text-xs font-bold text-crimson-500">{{ __('ui.teacher_wrong_count', ['count' => $missed->wrong_count]) }}</span>
                    </div>
                @empty
                    <p class="text-xs opacity-65">-</p>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>
