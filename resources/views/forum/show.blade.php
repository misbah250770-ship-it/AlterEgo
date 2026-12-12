<x-app-layout :title="$thread->title">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('forum.index') }}" class="text-xs font-bold text-crimson-500 hover:underline">&larr; {{ __('ui.forum_title') }}</a>

        <!-- Original Thread -->
        <article class="glass-panel p-6 sm:p-8 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-full bg-crimson-500/15 px-3 py-1 text-xs font-bold text-crimson-500">
                    {{ $thread->course?->localized('title') ?? __('ui.forum_general') }}
                </span>
                @can('delete', $thread)
                    <form method="POST" action="{{ route('forum.threads.destroy', $thread) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-crimson-500 hover:underline">{{ __('ui.delete') }}</button>
                    </form>
                @endcan
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $thread->title }}</h1>
            <div class="text-xs opacity-65">{{ $thread->user->name }} &bull; {{ $thread->created_at->diffForHumans() }}</div>

            <div class="prose-alter text-sm sm:text-base pt-2">
                {!! $markdown->toSafeHtml($thread->body) !!}
            </div>
        </article>

        <!-- Replies -->
        <div class="space-y-4">
            @foreach($thread->posts as $post)
                <div class="glass-panel p-6 {{ $post->is_best_answer ? 'border-emerald-500/60 bg-emerald-500/5' : '' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-crimson-500/15 font-bold text-crimson-500">{{ $post->user->initials() }}</span>
                            <strong>{{ $post->user->name }}</strong>
                            <span class="opacity-60">{{ $post->created_at->diffForHumans() }}</span>
                            @if($post->is_best_answer)
                                <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold text-emerald-500">&#10003; {{ __('ui.forum_best_answer') }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-3 text-xs">
                            @auth
                                <form method="POST" action="{{ route('forum.posts.vote', $post) }}">
                                    @csrf
                                    @php($voted = in_array($post->id, $votedPostIds, true))
                                    <button type="submit" class="rounded-full border px-3 py-1 font-bold transition {{ $voted ? 'border-crimson-500 bg-crimson-500 text-white' : 'border-black/15 dark:border-white/15 hover:border-crimson-500' }}">
                                        &uarr; {{ $post->upvotes_count }}
                                    </button>
                                </form>

                                @can('markBest', $thread)
                                    @if(!$post->is_best_answer)
                                        <form method="POST" action="{{ route('forum.posts.best', [$thread, $post]) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold text-emerald-500 hover:underline">{{ __('ui.forum_mark_best') }}</button>
                                        </form>
                                    @endif
                                @endcan

                                <form method="POST" action="{{ route('forum.report') }}">
                                    @csrf
                                    <input type="hidden" name="reportable_type" value="post">
                                    <input type="hidden" name="reportable_id" value="{{ $post->id }}">
                                    <input type="hidden" name="reason" value="Inappropriate content">
                                    <button type="submit" class="text-[11px] opacity-60 hover:text-crimson-500">{{ __('ui.forum_report') }}</button>
                                </form>

                                @can('delete', $post)
                                    <form method="POST" action="{{ route('forum.posts.destroy', $post) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] text-crimson-500">{{ __('ui.delete') }}</button>
                                    </form>
                                @endcan
                            @endauth
                        </div>
                    </div>

                    <div class="prose-alter text-sm">
                        {!! $markdown->toSafeHtml($post->body) !!}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        @auth
            @if(!$thread->is_locked)
                <form method="POST" action="{{ route('forum.posts.store', $thread) }}" class="glass-panel p-6 space-y-3">
                    @csrf
                    <textarea name="body" rows="4" required placeholder="{{ __('ui.forum_reply_placeholder') }}" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="btn-crimson">{{ __('ui.forum_post_reply') }}</button>
                    </div>
                </form>
            @endif
        @endauth
    </section>
</x-app-layout>
