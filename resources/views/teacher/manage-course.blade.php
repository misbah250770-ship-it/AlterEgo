<x-app-layout :title="$course->localized('title')">
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <a href="{{ route('teacher.dashboard') }}" class="text-xs font-bold text-crimson-500 hover:underline">&larr; {{ __('ui.teacher_dashboard_title') }}</a>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold">{{ $course->localized('title') }}</h1>
            </div>
            <form method="POST" action="{{ route('teacher.courses.destroy', $course) }}" onsubmit="return confirm('Delete?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-ghost-pill py-2 px-4 text-xs text-crimson-500">{{ __('ui.delete') }}</button>
            </form>
        </div>

        <!-- Add Module & Update Course -->
        <div class="grid gap-6 lg:grid-cols-2">
            <form method="POST" action="{{ route('teacher.courses.update', $course) }}" class="glass-panel p-6 space-y-3">
                @csrf
                @method('PUT')
                <h2 class="font-bold text-base">Info Kursus</h2>
                <input type="text" name="title_id" value="{{ $course->title_id }}" required class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                <input type="text" name="title_en" value="{{ $course->title_en }}" required class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                <textarea name="description_id" rows="2" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">{{ $course->description_id }}</textarea>
                <textarea name="description_en" rows="2" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">{{ $course->description_en }}</textarea>
                <div class="grid grid-cols-4 gap-2">
                    <select name="category_id" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected($course->category_id === $c->id)>{{ $c->localized('name') }}</option>
                        @endforeach
                    </select>
                    <select name="level" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                        <option value="beginner" @selected($course->level==='beginner')>Beginner</option>
                        <option value="intermediate" @selected($course->level==='intermediate')>Intermediate</option>
                        <option value="advanced" @selected($course->level==='advanced')>Advanced</option>
                    </select>
                    <select name="status" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                        <option value="published" @selected($course->status==='published')>Published</option>
                        <option value="draft" @selected($course->status==='draft')>Draft</option>
                    </select>
                    <input type="number" name="estimated_hours" value="{{ $course->estimated_hours }}" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                </div>
                <button type="submit" class="btn-crimson py-2 text-xs">{{ __('ui.save') }}</button>
            </form>

            <form method="POST" action="{{ route('teacher.modules.store', $course) }}" class="glass-panel p-6 space-y-3">
                @csrf
                <h2 class="font-bold text-base">+ Modul Baru</h2>
                <input type="text" name="title_id" required placeholder="Judul Modul (ID)" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                <input type="text" name="title_en" required placeholder="Module Title (EN)" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                <textarea name="description_id" rows="2" placeholder="Deskripsi singkat" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm"></textarea>
                <button type="submit" class="btn-crimson py-2 text-xs">+ Modul</button>
            </form>
        </div>

        <!-- Modules & Add Lesson -->
        <div class="space-y-6">
            @foreach($course->modules as $module)
                <div class="glass-panel p-6 space-y-4">
                    <h3 class="text-lg font-extrabold">{{ $loop->iteration }}. {{ $module->localized('title') }}</h3>

                    <div class="space-y-2">
                        @foreach($module->lessons as $lesson)
                            <div class="flex items-center justify-between rounded-xl border border-black/10 dark:border-white/10 px-4 py-2 text-xs">
                                <span>{{ $lesson->localized('title') }} (+{{ $lesson->xp_reward }} XP)</span>
                                <form method="POST" action="{{ route('teacher.lessons.destroy', $lesson) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-crimson-500 font-bold">{{ __('ui.delete') }}</button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('teacher.lessons.store', $module) }}" class="grid gap-2 sm:grid-cols-2 pt-3 border-t border-black/10 dark:border-white/10">
                        @csrf
                        <input type="text" name="title_id" required placeholder="Judul Pelajaran (ID)" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                        <input type="text" name="title_en" required placeholder="Lesson Title (EN)" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                        <textarea name="content_id" rows="2" required placeholder="Konten Markdown (ID)" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs"></textarea>
                        <textarea name="content_en" rows="2" required placeholder="Content Markdown (EN)" class="rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs"></textarea>
                        <div class="flex items-center gap-3 text-xs">
                            <input type="number" name="xp_reward" value="25" class="w-20 rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                            <input type="number" name="duration_minutes" value="10" class="w-20 rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                            <label class="flex items-center gap-1"><input type="checkbox" name="has_playground" value="1"> Playground</label>
                        </div>
                        <button type="submit" class="btn-crimson py-2 text-xs">+ Pelajaran</button>
                    </form>
                </div>
            @endforeach
        </div>

        <!-- Quizzes & Flashcards Quick Builder -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel p-6 space-y-4">
                <h2 class="font-bold text-base">+ Kuis / Alter Ego</h2>
                <form method="POST" action="{{ route('teacher.quizzes.store', $course) }}" class="space-y-2">
                    @csrf
                    <input type="text" name="title_id" required placeholder="Judul Kuis (ID)" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                    <input type="text" name="title_en" required placeholder="Quiz Title (EN)" class="w-full rounded-xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-xs">
                    <div class="flex items-center gap-3 text-xs">
                        <input type="number" name="passing_score" value="70" class="w-20 rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                        <input type="number" name="xp_reward" value="60" class="w-20 rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                        <label class="flex items-center gap-1"><input type="checkbox" name="is_alter_ego" value="1"> Mode Alter Ego (2x XP)</label>
                    </div>
                    <button type="submit" class="btn-crimson py-2 text-xs">+ Kuis</button>
                </form>

                @foreach($course->quizzes as $quiz)
                    <div class="rounded-xl border border-black/10 dark:border-white/10 p-3 text-xs space-y-2">
                        <div class="font-bold">{{ $quiz->localized('title') }} ({{ $quiz->questions->count() }} Q)</div>
                        <form method="POST" action="{{ route('teacher.questions.store', $quiz) }}" class="grid gap-1.5">
                            @csrf
                            <input type="hidden" name="type" value="mcq">
                            <input type="text" name="prompt_id" required placeholder="Soal (ID)" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                            <input type="text" name="prompt_en" required placeholder="Question (EN)" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                            <div class="grid grid-cols-2 gap-1">
                                <input type="text" name="option_a" placeholder="A" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                                <input type="text" name="option_b" placeholder="B" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                            </div>
                            <select name="correct_option" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                                <option value="a">Benar: A</option>
                                <option value="b">Benar: B</option>
                            </select>
                            <button type="submit" class="btn-ghost-pill py-1 text-[11px]">+ Tambah Soal</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="glass-panel p-6 space-y-4">
                <h2 class="font-bold text-base">+ Flashcard</h2>
                <form method="POST" action="{{ route('teacher.flashcards.store', $course) }}" class="space-y-2">
                    @csrf
                    <input type="text" name="front_id" required placeholder="Depan (ID)" class="w-full rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                    <input type="text" name="front_en" required placeholder="Front (EN)" class="w-full rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                    <textarea name="back_id" rows="2" required placeholder="Belakang (ID)" class="w-full rounded-xl text-xs bg-white/80 dark:bg-obsidian-900"></textarea>
                    <textarea name="back_en" rows="2" required placeholder="Back (EN)" class="w-full rounded-xl text-xs bg-white/80 dark:bg-obsidian-900"></textarea>
                    <button type="submit" class="btn-crimson py-2 text-xs">+ Kartu</button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
