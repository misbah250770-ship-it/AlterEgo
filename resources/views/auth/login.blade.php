<x-guest-layout :title="__('ui.login_title')">
    <div class="mb-6 text-center space-y-2">
        <div class="flex justify-center"><x-alterego-logo /></div>
        <h1 class="text-2xl font-extrabold">{{ __('ui.login_title') }}</h1>
        <p class="text-xs opacity-70">{{ __('ui.login_subtitle') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold mb-1">{{ __('ui.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold mb-1">{{ __('ui.password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-black/20 text-crimson-500 focus:ring-crimson-500">
                <span>{{ __('ui.remember_me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-crimson-500 hover:underline">{{ __('ui.forgot_password') }}</a>
            @endif
        </div>

        <button type="submit" class="btn-crimson w-full py-3">{{ __('ui.nav_login') }}</button>

        <p class="text-center text-xs opacity-75 pt-2">
            {{ __('ui.no_account') }}
            <a href="{{ route('register') }}" class="font-bold text-crimson-500 hover:underline">{{ __('ui.nav_register') }}</a>
        </p>
    </form>
</x-guest-layout>
