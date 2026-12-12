<x-app-layout :title="__('ui.forum_title')">
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 space-y-8" x-data="{ showNew: false }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold">{{ __('ui.forum_title') }}</h1>
                <p class="mt-1 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.forum_subtitle') }}</p>
            </div>
            @auth
                <button type="button" @click="showNew = !showNew" class="btn-crimson">
                    + {{ __('ui.forum_new_thread') }}
                </button>
            @endauth
        </div>

        <!-- New Thread Modal / Panel -->
        @auth
            <form x-show="showNew" x-transition style="display:none" method="POST" action="{{ route('forum.threads.store') }}" class="glass-panel p-6 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold mb-1">{{ __('ui.forum_thread_title') }}</label>
                        <input type="text" name="title" required class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">{{ __('ui.forum_course_scope') }}</label>
                        <select name="course_id" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                            <option value="">{{ __('ui.forum_general') }}</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->localized('title') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">{{ __('ui.forum_thread_body') }}</label>
                    <textarea name="body" rows="4" required class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="showNew = false" class="btn-ghost-pill py-2 text-xs">{{ __('ui.cancel') }}</button>
                    <button type="submit" class="btn-crimson py-2 text-xs">{{ __('ui.forum_post_thread') }}</button>
                </div>
            </form>
        @endauth

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('forum.index') }}" class="glass-panel p-4 flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_placeholder') }}" class="flex-1 min-w-[200px] rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
            <select name="course" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                <option value="">{{ __('ui.filter_all_categories') }}</option>
                <option value="general" @selected(request('course') === 'general')>{{ __('ui.forum_general') }}</option>
                @foreach($courses as $c)
                    <option value="{{ $c->slug }}" @selected(request('course') === $c->slug)>{{ $c->localized('title') }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-crimson py-2 text-xs">{{ __('ui.apply_filter') }}</button>
        </form>

        <!-- Threads List -->
        <div class="space-y-4">
            @foreach($threads as $thread)
                <article class="glass-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                            @if($thread->is_pinned)
                                <span class="rounded-full bg-crimson-500 px-2.5 py-0.5 font-bold text-white">{{ __('ui.forum_pinned') }}</span>
                            @endif
                            <span class="rounded-full bg-crimson-500/12 px-2.5 py-0.5 font-bold text-crimson-500">
                                {{ $thread->course?->localized('title') ?? __('ui.forum_general') }}
                            </span>
                            <span class="opacity-65">{{ $thread->user->name }} &bull; {{ $thread->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="text-lg font-bold">
                            <a href="{{ route('forum.show', $thread) }}" class="hover:text-crimson-500 transition">{{ $thread->title }}</a>
                        </h2>
                        <p class="text-xs text-obsidian-950/70 dark:text-white/65 line-clamp-2">{{ $thread->body }}</p>
                    </div>
                    <div class="flex items-center gap-4 shrink-0 text-xs font-mono">
                        <span class="rounded-full border border-black/10 dark:border-white/15 px-3 py-1">
                            {{ __('ui.forum_replies_count', ['count' => $thread->posts_count]) }}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $threads->links() }}
    </section>
</x-app-layout>
