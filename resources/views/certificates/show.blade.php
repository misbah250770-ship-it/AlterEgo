<x-app-layout :title="__('ui.certificate_title')">
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 space-y-6">
        <div class="glass-panel border-crimson-500/40 p-10 text-center space-y-6 shadow-crimson">
            <div class="flex justify-center">
                <x-alterego-logo size="lg" />
            </div>

            <div class="font-mono text-xs font-bold uppercase tracking-[0.25em] text-crimson-500">
                {{ __('ui.certificate_title') }}
            </div>

            <p class="text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.certificate_certifies') }}</p>
            <h1 class="ghost-serif text-4xl sm:text-5xl font-bold">{{ $certificate->user->name }}</h1>
            <p class="text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.certificate_completed_text') }}</p>
            <h2 class="text-2xl font-extrabold text-crimson-500">{{ $certificate->course->localized('title') }}</h2>

            <div class="pt-6 border-t border-black/10 dark:border-white/10 flex flex-wrap justify-center gap-8 text-xs">
                <div>
                    <span class="opacity-60 block">{{ __('ui.certificate_issued_on') }}</span>
                    <strong>{{ $certificate->issued_at->format('d M Y') }}</strong>
                </div>
                <div>
                    <span class="opacity-60 block">{{ __('ui.instructor') }}</span>
                    <strong>{{ $certificate->course->teacher->name }}</strong>
                </div>
                <div>
                    <span class="opacity-60 block">{{ __('ui.certificate_code') }}</span>
                    <strong class="font-mono text-crimson-500">{{ $certificate->certificate_code }}</strong>
                </div>
            </div>

            <div class="pt-4">
                <a href="{{ route('certificates.download', $certificate) }}" data-turbo="false" class="btn-crimson">
                    {{ __('ui.download_certificate') }}
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
