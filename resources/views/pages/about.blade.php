<x-app-layout :title="__('ui.about_title')">
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8 space-y-10">
        <div class="glass-panel p-8 sm:p-12">
            <span class="font-mono text-xs font-bold tracking-widest text-crimson-500">01 / {{ __('ui.brand') }}</span>
            <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold">{{ __('ui.about_title') }}</h1>
            <p class="mt-4 text-base sm:text-lg text-obsidian-950/75 dark:text-white/75 leading-relaxed">
                {{ __('ui.about_lead') }}
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="glass-card p-6">
                <h2 class="text-lg font-bold text-crimson-500">01 &bull; Dual Identity</h2>
                <p class="mt-2 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.scroll_body_1') }}</p>
            </div>
            <div class="glass-card p-6">
                <h2 class="text-lg font-bold text-crimson-500">02 &bull; Alter Ego Mode</h2>
                <p class="mt-2 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.scroll_body_2') }}</p>
            </div>
            <div class="glass-card p-6">
                <h2 class="text-lg font-bold text-crimson-500">03 &bull; Open Community</h2>
                <p class="mt-2 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.scroll_body_3') }}</p>
            </div>
        </div>
    </section>
</x-app-layout>
