<x-app-layout :title="$title ?? __('ui.brand')">
    <div class="mx-auto flex min-h-[78vh] max-w-md flex-col justify-center px-4 py-12">
        <div class="glass-panel p-6 sm:p-8 shadow-crimson">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
