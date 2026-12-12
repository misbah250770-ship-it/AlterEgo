@props(['size' => 'md'])

@php
$dim = $size === 'lg' ? 'h-12 w-12' : ($size === 'sm' ? 'h-7 w-7' : 'h-9 w-9');
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg class="{{ $dim }} shrink-0" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <linearGradient id="ae-red-grad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                <stop stop-color="#FF3B30"/>
                <stop offset="1" stop-color="#B80000"/>
            </linearGradient>
        </defs>
        <rect x="2" y="2" width="44" height="44" rx="14" class="fill-obsidian-950 dark:fill-white/10 stroke-crimson-500/50" stroke-width="1.5"/>
        <!-- Left half: solid crimson geometric mask -->
        <path d="M24 9L12 16V27C12 33.5 17.5 38.2 24 40V9Z" fill="url(#ae-red-grad)"/>
        <path d="M16 22L21 20V23.5L16 24.5V22Z" fill="#0A0A0F"/>
        <!-- Right half: wireframe shadow alter mask -->
        <path d="M24 9L36 16V27C36 33.5 30.5 38.2 24 40" stroke="#F5F5F7" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M32 22L27 20V23.5L32 24.5V22Z" fill="#FF3B30"/>
    </svg>
    <span class="font-bold tracking-tight text-lg text-obsidian-950 dark:text-white">
        {{ __('ui.brand') }}
    </span>
</span>
