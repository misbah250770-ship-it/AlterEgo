<x-app-layout :title="$lesson->localized('title')">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('courses.show', $course) }}" class="text-xs font-bold text-crimson-500 hover:underline">
                &larr; {{ __('ui.back_to_course') }}: {{ $course->localized('title') }}
            </a>
            <span class="font-mono text-xs text-obsidian-950/60 dark:text-white/60">
                {{ __('ui.course_progress') }}: <strong class="text-crimson-500">{{ $enrollment->progress_percent }}%</strong>
            </span>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Lesson Content + Sandbox Playground -->
            <div class="lg:col-span-8 space-y-6">
                <article class="glass-panel p-6 sm:p-10">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/10 dark:border-white/10 pb-5">
                        <div>
                            <span class="font-mono text-xs font-bold text-crimson-500">{{ $lesson->module->localized('title') }}</span>
                            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold">{{ $lesson->localized('title') }}</h1>
                        </div>
                        @if($isCompleted)
                            <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-500">&#10003; {{ __('ui.completed_badge') }}</span>
                        @endif
                    </div>

                    @if($lesson->video_url)
                        <div class="mt-6 aspect-video overflow-hidden rounded-2xl border border-black/10 dark:border-white/10">
                            <iframe src="{{ $lesson->video_url }}" class="h-full w-full" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif

                    <div class="prose-alter mt-6 text-sm sm:text-base">
                        {!! $renderedHtml !!}
                    </div>

                    <div class="mt-8 pt-6 border-t border-black/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                        <form method="POST" action="{{ route('lessons.complete', [$course, $lesson]) }}">
                            @csrf
                            <button type="submit" class="btn-crimson">
                                {{ $isCompleted ? '&#10003; ' . __('ui.completed_badge') : __('ui.mark_complete', ['xp' => $lesson->xp_reward]) }}
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            @if($prevLesson)
                                <a href="{{ route('lessons.show', [$course, $prevLesson]) }}" class="btn-ghost-pill py-2 px-4 text-xs">{{ __('ui.prev_lesson') }}</a>
                            @endif
                            @if($nextLesson)
                                <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="btn-ghost-pill py-2 px-4 text-xs">{{ __('ui.next_lesson') }} &rarr;</a>
                            @endif
                        </div>
                    </div>
                </article>

                <!-- Interactive Code Playground (HTML/CSS/JS inside sandboxed iframe) -->
                @if($lesson->has_playground || $course->category?->slug === 'web-development')
                    <div class="glass-panel p-6 space-y-4" x-data="{
                        tab: 'html',
                        html: @js($lesson->playground_html ?? '<h1>Hello AlterEgo</h1>'),
                        css: @js($lesson->playground_css ?? 'body{background:#0a0a0f;color:#fff;font-family:sans-serif;padding:20px}'),
                        js: @js($lesson->playground_js ?? 'console.log(\'Ready\');'),
                        srcdoc: '',
                        run() {
                            const safeHtml = this.html;
                            const safeCss = this.css;
                            const safeJs = this.js.replace(/<\/script>/gi, '<\\/script>');
                            this.srcdoc = '<!doctype html><html><head><style>' + safeCss + '</style></head><body>' + safeHtml + '<script>' + safeJs + '<\/script></body></html>';
                        },
                        resetCode() {
                            this.html = @js($lesson->playground_html ?? '<h1>Hello AlterEgo</h1>');
                            this.css = @js($lesson->playground_css ?? 'body{background:#0a0a0f;color:#fff;font-family:sans-serif;padding:20px}');
                            this.js = @js($lesson->playground_js ?? 'console.log(\'Ready\');');
                            this.run();
                        }
                    }" x-init="run()">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-extrabold">{{ __('ui.playground_title') }}</h2>
                                <p class="text-[11px] text-obsidian-950/60 dark:text-white/60">{{ __('ui.playground_sandbox_note') }}</p>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" @click="resetCode()" class="btn-ghost-pill py-1.5 px-3 text-xs">{{ __('ui.playground_reset') }}</button>
                                <button type="button" @click="run()" class="btn-crimson py-1.5 px-4 text-xs">{{ __('ui.playground_run') }}</button>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="button" @click="tab='html'" :class="tab==='html' ? 'bg-crimson-500 text-white' : 'bg-black/5 dark:bg-white/10'" class="rounded-full px-3.5 py-1 text-xs font-mono font-bold">HTML</button>
                            <button type="button" @click="tab='css'" :class="tab==='css' ? 'bg-crimson-500 text-white' : 'bg-black/5 dark:bg-white/10'" class="rounded-full px-3.5 py-1 text-xs font-mono font-bold">CSS</button>
                            <button type="button" @click="tab='js'" :class="tab==='js' ? 'bg-crimson-500 text-white' : 'bg-black/5 dark:bg-white/10'" class="rounded-full px-3.5 py-1 text-xs font-mono font-bold">JS</button>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <textarea x-show="tab==='html'" x-model="html" rows="10" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-obsidian-950 text-white font-mono text-xs p-3"></textarea>
                                <textarea x-show="tab==='css'" style="display:none" x-model="css" rows="10" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-obsidian-950 text-white font-mono text-xs p-3"></textarea>
                                <textarea x-show="tab==='js'" style="display:none" x-model="js" rows="10" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-obsidian-950 text-white font-mono text-xs p-3"></textarea>
                            </div>
                            <div class="rounded-2xl border border-crimson-500/30 overflow-hidden bg-obsidian-950">
                                <div class="px-3 py-1.5 text-[10px] font-mono uppercase tracking-wider bg-white/5 text-white/60">{{ __('ui.playground_preview') }}</div>
                                <iframe title="{{ __('ui.playground_preview') }}" sandbox="allow-scripts" :srcdoc="srcdoc" class="h-56 w-full bg-obsidian-950"></iframe>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Syllabus Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="glass-panel p-5 space-y-4">
                    <h2 class="font-bold text-sm uppercase tracking-wider text-crimson-500">{{ __('ui.syllabus_title') }}</h2>
                    @foreach($course->modules as $mod)
                        <div class="space-y-1.5">
                            <div class="text-xs font-bold opacity-75">{{ $mod->localized('title') }}</div>
                            @foreach($mod->lessons as $item)
                                @php($isCurrent = $item->id === $lesson->id)
                                @php($isDone = in_array($item->id, $completedLessonIds, true))
                                <a href="{{ route('lessons.show', [$course, $item]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium transition {{ $isCurrent ? 'bg-crimson-500 text-white' : 'hover:bg-crimson-500/10' }}">
                                    <span class="truncate">{{ $item->localized('title') }}</span>
                                    @if($isDone)<span>&#10003;</span>@endif
                                </a>
                            @endforeach
                        </div>
                    @endforeach

                    @if($alterEgoQuiz)
                        <div class="pt-3 border-t border-black/10 dark:border-white/10">
                            <a href="{{ route('quizzes.show', $alterEgoQuiz) }}" class="btn-crimson w-full py-2.5 text-xs">
                                {{ __('ui.start_alter_ego') }}
                            </a>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </section>
</x-app-layout>
