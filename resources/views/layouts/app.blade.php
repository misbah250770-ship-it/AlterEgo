<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' . __('ui.brand') : __('ui.brand') . ' — ' . __('ui.tagline') }}</title>
    <meta name="description" content="{{ __('ui.meta_description') }}">
    <meta property="og:title" content="{{ __('ui.brand') }}">
    <meta property="og:description" content="{{ __('ui.meta_description') }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Prevent theme FOUC before paint -->
    <script>
        (function () {
            const saved = localStorage.getItem('alterego_theme') || 'system';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (saved !== 'light' && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-blush-50 text-obsidian-950 dark:bg-obsidian-950 dark:text-[#F5F5F7] selection:bg-crimson-500 selection:text-white">
    <!-- Ambient Crimson Glow Background -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -left-32 h-[30rem] w-[30rem] rounded-full bg-crimson-500/10 dark:bg-crimson-500/15 blur-[140px]"></div>
        <div class="absolute top-1/3 -right-32 h-[28rem] w-[28rem] rounded-full bg-crimson-400/10 dark:bg-crimson-glow/10 blur-[140px]"></div>
    </div>

    @include('partials.navbar')

    @if(session('toast') || session('status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" class="mx-auto max-w-3xl px-4 mt-4">
            <div class="glass-panel flex items-center justify-between gap-4 rounded-2xl border-crimson-500/40 bg-crimson-500/10 px-4 py-3 text-sm font-medium">
                <span>{{ session('toast') ?? session('status') }}</span>
                <button type="button" @click="show = false" class="text-xs font-bold text-crimson-500">&times;</button>
            </div>
        </div>
    @endif

    <main class="min-h-[75vh]">
        {{ $slot }}
    </main>

    @include('partials.footer')
    @include('partials.audio-dock')
</body>
</html>
