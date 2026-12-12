<x-app-layout :title="__('ui.profile_title')">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <h1 class="text-3xl font-extrabold">{{ __('ui.profile_title') }}</h1>

        <!-- Profile Information + Avatar -->
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="glass-panel p-6 sm:p-8 space-y-5">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-4">
                @if($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover border-2 border-crimson-500">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-crimson-500 text-xl font-extrabold text-white">
                        {{ $user->initials() }}
                    </div>
                @endif
                <div class="flex-1">
                    <label for="avatar" class="block text-xs font-bold mb-1">{{ __('ui.profile_avatar') }}</label>
                    <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="text-xs">
                    <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-xs font-bold mb-1">{{ __('ui.name') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <label for="email" class="block text-xs font-bold mb-1">{{ __('ui.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
            </div>

            <div>
                <label for="bio" class="block text-xs font-bold mb-1">{{ __('ui.profile_bio') }}</label>
                <textarea id="bio" name="bio" rows="3" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">{{ old('bio', $user->bio) }}</textarea>
                <x-input-error :messages="$errors->get('bio')" class="mt-1" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="locale" class="block text-xs font-bold mb-1">{{ __('ui.profile_locale') }}</label>
                    <select id="locale" name="locale" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                        <option value="id" @selected(old('locale', $user->locale) === 'id')>Indonesia (ID)</option>
                        <option value="en" @selected(old('locale', $user->locale) === 'en')>English (EN)</option>
                    </select>
                </div>
                <div>
                    <label for="theme" class="block text-xs font-bold mb-1">{{ __('ui.profile_theme') }}</label>
                    <select id="theme" name="theme" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900 text-sm">
                        <option value="system" @selected(old('theme', $user->theme) === 'system')>System</option>
                        <option value="dark" @selected(old('theme', $user->theme) === 'dark')>Dark</option>
                        <option value="light" @selected(old('theme', $user->theme) === 'light')>Light</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-crimson">{{ __('ui.save') }}</button>
        </form>

        <!-- Update Password -->
        <div class="glass-panel p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="glass-panel border-crimson-500/35 p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </section>
</x-app-layout>
