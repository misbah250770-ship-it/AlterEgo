<section class="space-y-4">
    <header>
        <h2 class="text-lg font-bold text-crimson-500">{{ __('ui.delete_account') }}</h2>
        <p class="mt-1 text-xs opacity-70">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="flex flex-wrap items-center gap-3">
        @csrf
        @method('delete')
        <input id="delete_password" name="password" type="password" placeholder="{{ __('ui.password') }}" required class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
        <button type="submit" class="rounded-full bg-crimson-500 px-5 py-2.5 text-xs font-bold text-white hover:bg-crimson-600 transition">{{ __('ui.delete_account') }}</button>
    </form>
    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
</section>
