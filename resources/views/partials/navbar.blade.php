<header x-data="{ mobileOpen: false }" class="sticky top-3 z-40 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <nav aria-label="Main navigation" class="glass-panel flex items-center justify-between gap-3 rounded-full px-4 py-2.5 sm:px-6">
        <a href="{{ route('home') }}" class="shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson-500 rounded-full">
            <x-alterego-logo />
        </a>

        <!-- Center pill navigation links -->
        <div class="hidden lg:flex items-center gap-1 rounded-full bg-obsidian-950/5 dark:bg-white/5 px-2 py-1 border border-black/5 dark:border-white/10">
            <a href="{{ route('home') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('home') ? 'bg-crimson-500 text-white shadow-crimson-sm' : 'text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500' }}">
                {{ __('ui.nav_home') }}
            </a>
            <a href="{{ route('courses.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('courses.*') || request()->routeIs('lessons.*') ? 'bg-crimson-500 text-white shadow-crimson-sm' : 'text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500' }}">
                {{ __('ui.nav_courses') }}
            </a>
            <a href="{{ route('leaderboard') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('leaderboard') ? 'bg-crimson-500 text-white shadow-crimson-sm' : 'text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500' }}">
                {{ __('ui.nav_leaderboard') }}
            </a>
            <a href="{{ route('forum.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('forum.*') ? 'bg-crimson-500 text-white shadow-crimson-sm' : 'text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500' }}">
                {{ __('ui.nav_forum') }}
            </a>
            <a href="{{ route('about') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('about') ? 'bg-crimson-500 text-white shadow-crimson-sm' : 'text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500' }}">
                {{ __('ui.nav_about') }}
            </a>
        </div>

        <!-- Right controls: ID/EN, Dark/Light, Auth/Resources pill -->
        <div class="flex items-center gap-2">
            <!-- Locale Switcher -->
            <div class="inline-flex items-center rounded-full border border-black/10 dark:border-white/15 bg-white/60 dark:bg-white/5 p-0.5 text-[11px] font-bold" role="group" aria-label="{{ __('ui.switch_language') }}">
                <a href="{{ route('locale.switch', 'id') }}" data-turbo="false" class="px-2.5 py-1 rounded-full transition {{ app()->getLocale() === 'id' ? 'bg-crimson-500 text-white' : 'text-obsidian-950/70 dark:text-white/70 hover:text-crimson-500' }}">ID</a>
                <a href="{{ route('locale.switch', 'en') }}" data-turbo="false" class="px-2.5 py-1 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-crimson-500 text-white' : 'text-obsidian-950/70 dark:text-white/70 hover:text-crimson-500' }}">EN</a>
            </div>

            <!-- Theme Toggle -->
            <button type="button" onclick="window.toggleAlterEgoTheme()" aria-label="{{ __('ui.toggle_theme') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-black/10 dark:border-white/15 bg-white/70 dark:bg-white/5 text-obsidian-950 dark:text-white hover:border-crimson-500 transition">
                <svg class="h-4 w-4 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                <svg class="h-4 w-4 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>

            @auth
                @php($unreadCount = auth()->user()->unreadNotifications()->count())
                <a href="{{ route('notifications.index') }}" aria-label="{{ __('ui.nav_notifications') }}" class="relative hidden sm:inline-flex h-8 w-8 items-center justify-center rounded-full border border-black/10 dark:border-white/15 bg-white/70 dark:bg-white/5 text-obsidian-950 dark:text-white hover:border-crimson-500 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-crimson-500 px-1 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                    @endif
                </a>

                <div class="hidden sm:flex items-center gap-1.5" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                    <button type="button" @click="menuOpen = !menuOpen" class="inline-flex items-center gap-2 rounded-full bg-white text-obsidian-950 px-4 py-1.5 text-xs font-bold shadow-sm border border-black/10 hover:border-crimson-500 transition">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-crimson-500 text-[10px] font-bold text-white">{{ auth()->user()->initials() }}</span>
                        <span class="max-w-[90px] truncate">{{ auth()->user()->name }}</span>
                        <span class="text-crimson-500 font-mono">{{ auth()->user()->xp }} XP</span>
                    </button>

                    <div x-show="menuOpen" x-transition style="display:none" class="absolute right-4 top-14 w-56 glass-panel rounded-2xl p-2 shadow-xl">
                        <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_dashboard') }}</a>
                        @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                            <a href="{{ route('teacher.dashboard') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_teacher') }}</a>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold text-crimson-500 hover:bg-crimson-500/10">{{ __('ui.nav_admin') }}</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_profile') }}</a>
                        <a href="{{ route('notifications.index') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_notifications') }} ({{ $unreadCount }})</a>
                        <div class="my-1 border-t border-black/10 dark:border-white/10"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left rounded-xl px-3 py-2 text-xs font-semibold text-crimson-500 hover:bg-crimson-500/10">{{ __('ui.nav_logout') }}</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex text-xs font-semibold px-3 py-1.5 text-obsidian-950/80 dark:text-white/80 hover:text-crimson-500 transition">{{ __('ui.nav_login') }}</a>
                <a href="{{ route('courses.index') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-white text-obsidian-950 px-4 py-1.5 text-xs font-bold shadow-sm border border-black/10 hover:border-crimson-500 transition">
                    {{ __('ui.nav_resources') }}
                    <svg class="w-3.5 h-3.5 text-crimson-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            @endauth

            <!-- Mobile menu button -->
            <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Menu" class="lg:hidden inline-flex h-8 w-8 items-center justify-center rounded-full border border-black/10 dark:border-white/15 bg-white/70 dark:bg-white/5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Drawer -->
    <div x-show="mobileOpen" x-transition style="display:none" class="lg:hidden mt-2 glass-panel rounded-3xl p-4 space-y-2">
        <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_home') }}</a>
        <a href="{{ route('courses.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_courses') }}</a>
        <a href="{{ route('leaderboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_leaderboard') }}</a>
        <a href="{{ route('forum.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_forum') }}</a>
        <a href="{{ route('about') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_about') }}</a>
        <a href="{{ route('contact') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold hover:bg-crimson-500/10">{{ __('ui.nav_contact') }}</a>
        <div class="border-t border-black/10 dark:border-white/10 pt-2">
            @auth
                <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-crimson-500">{{ __('ui.nav_dashboard') }}</a>
                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                    <a href="{{ route('teacher.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold">{{ __('ui.nav_teacher') }}</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold">{{ __('ui.nav_admin') }}</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold">{{ __('ui.nav_profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left rounded-xl px-3 py-2 text-sm font-semibold text-crimson-500">{{ __('ui.nav_logout') }}</button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="btn-ghost-pill flex-1 py-2 text-xs">{{ __('ui.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="btn-crimson flex-1 py-2 text-xs">{{ __('ui.nav_register') }}</a>
                </div>
            @endauth
        </div>
    </div>
</header>
