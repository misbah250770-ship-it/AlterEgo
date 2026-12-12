<footer class="mt-20 border-t border-black/10 dark:border-white/10 bg-white/50 dark:bg-obsidian-950/80 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-4">
            <div class="md:col-span-2 space-y-3">
                <x-alterego-logo />
                <p class="max-w-md text-sm text-obsidian-950/70 dark:text-white/65">
                    {{ __('ui.meta_description') }}
                </p>
                <p class="text-xs font-mono text-crimson-500">hello@alterego.test</p>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-obsidian-950/60 dark:text-white/50 mb-3">{{ __('ui.nav_resources') }}</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-crimson-500 transition">{{ __('ui.nav_courses') }}</a></li>
                    <li><a href="{{ route('leaderboard') }}" class="hover:text-crimson-500 transition">{{ __('ui.nav_leaderboard') }}</a></li>
                    <li><a href="{{ route('forum.index') }}" class="hover:text-crimson-500 transition">{{ __('ui.nav_forum') }}</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-obsidian-950/60 dark:text-white/50 mb-3">{{ __('ui.brand') }}</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-crimson-500 transition">{{ __('ui.nav_about') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-crimson-500 transition">{{ __('ui.nav_contact') }}</a></li>
                    <li><a href="{{ route('sitemap') }}" data-turbo="false" class="hover:text-crimson-500 transition">Sitemap XML</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-black/10 dark:border-white/10 pt-6 text-xs text-obsidian-950/60 dark:text-white/50">
            <span>&copy; {{ date('Y') }} {{ __('ui.brand') }}. {{ __('ui.footer_rights') }}</span>
            <span>ID / EN &bull; Dark &amp; Light Mode</span>
        </div>
    </div>
</footer>
