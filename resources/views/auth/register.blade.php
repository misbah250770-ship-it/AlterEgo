<x-guest-layout :title="__('ui.register_title')">
    <div class="mb-6 text-center space-y-2">
        <div class="flex justify-center"><x-alterego-logo /></div>
        <h1 class="text-2xl font-extrabold">{{ __('ui.register_title') }}</h1>
        <p class="text-xs opacity-70">{{ __('ui.register_subtitle') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold mb-1">{{ __('ui.name') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold mb-1">{{ __('ui.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <span class="block text-xs font-bold mb-1.5">{{ __('ui.role_choice_label') }}</span>
            <div class="space-y-2">
                <label class="flex items-start gap-2.5 rounded-2xl border border-black/10 dark:border-white/15 bg-white/60 dark:bg-white/5 p-3 text-xs cursor-pointer hover:border-crimson-500">
                    <input type="radio" name="account_type" value="student" checked class="mt-0.5 text-crimson-500 focus:ring-crimson-500">
                    <span>{{ __('ui.role_student') }}</span>
                </label>
                @if($allowTeacherReg ?? true)
                    <label class="flex items-start gap-2.5 rounded-2xl border border-black/10 dark:border-white/15 bg-white/60 dark:bg-white/5 p-3 text-xs cursor-pointer hover:border-crimson-500">
                        <input type="radio" name="account_type" value="teacher" @checked(old('account_type') === 'teacher') class="mt-0.5 text-crimson-500 focus:ring-crimson-500">
                        <span>{{ __('ui.role_teacher') }}</span>
                    </label>
                @endif
            </div>
        </div>

        <div>
            <label for="password" class="block text-xs font-bold mb-1">{{ __('ui.password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold mb-1">{{ __('ui.password_confirmation') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm focus:border-crimson-500 focus:ring-crimson-500">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit" class="btn-crimson w-full py-3">{{ __('ui.nav_register') }}</button>

        <p class="text-center text-xs opacity-75 pt-2">
            {{ __('ui.already_registered') }}
            <a href="{{ route('login') }}" class="font-bold text-crimson-500 hover:underline">{{ __('ui.nav_login') }}</a>
        </p>
    </form>
</x-guest-layout>
