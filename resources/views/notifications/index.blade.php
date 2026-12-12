<x-app-layout :title="__('ui.notifications_title')">
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-3xl font-extrabold">{{ __('ui.notifications_title') }}</h1>
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="btn-ghost-pill py-2 px-4 text-xs">{{ __('ui.notifications_mark_all') }}</button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse($notifications as $notif)
                @php($data = $notif->data)
                @php($isId = app()->getLocale() === 'id')
                <div class="glass-panel p-5 flex items-center justify-between gap-4 {{ $notif->read_at ? 'opacity-70' : 'border-crimson-500/45' }}">
                    <div>
                        <div class="font-bold text-sm">
                            {{ $isId ? ($data['title_id'] ?? '') : ($data['title_en'] ?? '') }}
                        </div>
                        <p class="text-xs opacity-75 mt-1">
                            {{ $isId ? ($data['message_id'] ?? '') : ($data['message_en'] ?? '') }}
                        </p>
                        <span class="text-[10px] font-mono opacity-55">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                        @csrf
                        <button type="submit" class="btn-crimson py-1.5 px-4 text-xs">&rarr;</button>
                    </form>
                </div>
            @empty
                <div class="glass-panel p-10 text-center text-sm opacity-70">{{ __('ui.notifications_empty') }}</div>
            @endforelse
        </div>

        {{ $notifications->links() }}
    </section>
</x-app-layout>
