<x-app-layout :title="__('ui.nav_home')">
    <!-- Reference A: Framed Glassmorphic Hero with Giant Ghost Text & 3D Centerpiece -->
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8" x-data="{ alterMode: false }" x-effect="window.dispatchEvent(new CustomEvent('alterego:mode-change', { detail: { alter: alterMode } }))">
        <div class="relative overflow-hidden rounded-[2rem] border border-crimson-500/20 dark:border-white/10 bg-gradient-to-br from-white/80 via-blush-50/75 to-slate-200/60 dark:from-[#12121A] dark:via-[#0A0A0F] dark:to-[#18080B] p-6 sm:p-10 lg:p-12 shadow-glass">
            <!-- Top inner pill bar: Hero Badge + Alter Mode Switch -->
            <div class="relative z-20 flex flex-wrap items-center justify-between gap-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-crimson-500/30 bg-crimson-500/10 px-4 py-1.5 text-[11px] font-bold tracking-[0.2em] text-crimson-600 dark:text-crimson-400">
                    <span class="h-2 w-2 rounded-full bg-crimson-500 animate-pulse"></span>
                    {{ __('ui.hero_badge') }}
                </span>

                <button type="button" @click="alterMode = !alterMode" :aria-pressed="alterMode.toString()" class="inline-flex items-center gap-3 rounded-full border border-black/10 dark:border-white/15 bg-white/80 dark:bg-white/5 px-4 py-1.5 text-xs font-semibold backdrop-blur-md transition hover:border-crimson-500">
                    <span class="text-obsidian-950/65 dark:text-white/60">{{ __('ui.alter_mode_label') }}:</span>
                    <span :class="!alterMode ? 'text-crimson-500 font-bold' : 'opacity-50'">{{ __('ui.alter_state_learner') }}</span>
                    <span class="relative inline-flex h-5 w-10 items-center rounded-full transition" :class="alterMode ? 'bg-crimson-500' : 'bg-obsidian-950/20 dark:bg-white/20'">
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition" :class="alterMode ? 'translate-x-5' : 'translate-x-1'"></span>
                    </span>
                    <span :class="alterMode ? 'text-crimson-500 font-bold' : 'opacity-50'">{{ __('ui.alter_state_master') }}</span>
                </button>
            </div>

            <!-- Giant Ghost Text behind 3D Object -->
            <div class="relative my-4 sm:my-6 flex min-h-[340px] sm:min-h-[410px] items-center justify-center">
                <div aria-hidden="true" class="ghost-serif pointer-events-none absolute inset-0 flex items-center justify-center text-center text-[18vw] sm:text-[13vw] lg:text-[10.5rem] font-light italic leading-none text-obsidian-950/[0.06] dark:text-white/[0.06]">
                    ALTEREGO
                </div>

                <!-- Three.js Canvas -->
                <div id="hero-3d-canvas" class="relative z-10 h-[320px] sm:h-[390px] w-full max-w-[520px]"></div>

                <!-- Static Accessible SVG Fallback (when WebGL is unavailable or prefers-reduced-motion) -->
                <div id="hero-3d-fallback" class="hidden relative z-10 flex items-center justify-center h-[320px]">
                    <svg class="h-64 w-64 drop-shadow-[0_0_35px_rgba(225,6,0,0.45)]" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                        <circle cx="100" cy="100" r="82" stroke="#E10600" stroke-width="2" stroke-dasharray="6 6"/>
                        <circle cx="100" cy="100" r="64" stroke="#FF3B30" stroke-width="1.5" opacity="0.6"/>
                        <path d="M100 24L46 58V108C46 142 71 168 100 178V24Z" fill="#E10600" fill-opacity="0.88"/>
                        <path d="M100 24L154 58V108C154 142 129 168 100 178" stroke="#F5F5F7" stroke-width="3"/>
                    </svg>
                </div>
            </div>

            <!-- Left-Bottom Headline & Dual CTAs + Right Stacked Active Learners -->
            <div class="relative z-20 grid gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7 space-y-5">
                    <h1 class="alter-glitch text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.06]">
                        <span x-show="!alterMode">{{ __('ui.hero_title_line1') }}<br><span class="text-crimson-500">{{ __('ui.hero_title_line2') }}</span></span>
                        <span x-show="alterMode" style="display:none">{{ __('ui.hero_alter_title_line1') }}<br><span class="text-crimson-glow">{{ __('ui.hero_alter_title_line2') }}</span></span>
                    </h1>
                    <p class="max-w-xl text-sm sm:text-base text-obsidian-950/75 dark:text-white/75 leading-relaxed">
                        <span x-show="!alterMode">{{ __('ui.hero_subtitle') }}</span>
                        <span x-show="alterMode" style="display:none">{{ __('ui.hero_alter_subtitle') }}</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('courses.index') }}" class="btn-crimson">
                            <span>{{ __('ui.hero_cta_primary') }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('register') }}" class="btn-ghost-pill">
                            {{ __('ui.hero_cta_secondary') }}
                        </a>
                    </div>
                </div>

                <!-- Stacked Avatars + Active Users Counter -->
                <div class="lg:col-span-5 flex lg:justify-end">
                    <div class="glass-card inline-flex items-center gap-4 rounded-2xl px-4 py-3">
                        <div class="flex -space-x-2.5">
                            @foreach($topLearners as $learner)
                                <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white dark:border-obsidian-900 bg-gradient-to-br from-crimson-500 to-crimson-600 text-[11px] font-bold text-white shadow-sm" title="{{ $learner->name }}">
                                    {{ $learner->initials() }}
                                </div>
                            @endforeach
                        </div>
                        <div>
                            <div class="text-sm font-extrabold text-obsidian-950 dark:text-white">
                                {{ __('ui.active_learners') }} <span class="text-crimson-500">{{ $stats['active_users_label'] }}</span>
                            </div>
                            <div class="text-[11px] text-obsidian-950/60 dark:text-white/60">
                                {{ __('ui.total_courses') ?? $stats['total_courses'] . ' IT Courses' }} &bull; ID / EN
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row of Glass Cards (Reference A) -->
            <div class="relative z-20 mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Card 1 -->
                <a href="{{ route('courses.show', 'arsitektur-web-modern') }}" class="glass-card p-5 flex flex-col justify-between group">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-crimson-500/15 text-crimson-500">
                            <x-category-icon icon="terminal" class="w-6 h-6" />
                        </div>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-black/10 dark:border-white/15 group-hover:bg-crimson-500 group-hover:text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </span>
                    </div>
                    <div class="mt-5">
                        <h2 class="text-base font-bold">{{ __('ui.card_playground_title') }}</h2>
                        <p class="text-xs text-obsidian-950/65 dark:text-white/65 mt-1">{{ __('ui.card_playground_desc') }}</p>
                    </div>
                </a>

                <!-- Card 2: Standout Crisp White Card -->
                <a href="{{ route('courses.index') }}" class="rounded-3xl bg-white text-obsidian-950 p-5 flex flex-col justify-between shadow-crimson transition hover:-translate-y-1 border border-crimson-500/20 group">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-crimson-500 text-white shadow-crimson-sm">
                            <x-category-icon icon="shield" class="w-6 h-6" />
                        </div>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-obsidian-950 text-white group-hover:bg-crimson-500 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </span>
                    </div>
                    <div class="mt-5">
                        <h2 class="text-base font-bold">{{ __('ui.card_security_title') }}</h2>
                        <p class="text-xs text-obsidian-950/70 mt-1">{{ __('ui.card_security_desc') }}</p>
                    </div>
                </a>

                <!-- Card 3 -->
                <a href="{{ route('courses.show', 'algoritma-python-modern') }}" class="glass-card p-5 flex flex-col justify-between group">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-crimson-500/15 text-crimson-500">
                            <x-category-icon icon="cpu" class="w-6 h-6" />
                        </div>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-black/10 dark:border-white/15 group-hover:bg-crimson-500 group-hover:text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </span>
                    </div>
                    <div class="mt-5">
                        <h2 class="text-base font-bold">{{ __('ui.card_flashcard_title') }}</h2>
                        <p class="text-xs text-obsidian-950/65 dark:text-white/65 mt-1">{{ __('ui.card_flashcard_desc') }}</p>
                    </div>
                </a>

                <!-- Card 4: Big Stat Card -->
                <div class="glass-card p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-crimson-500">KPI</span>
                        <span class="h-2.5 w-2.5 rounded-full bg-crimson-500"></span>
                    </div>
                    <div class="mt-3">
                        <div class="text-4xl font-extrabold tracking-tight text-obsidian-950 dark:text-white">
                            {{ $stats['mastery_rate'] }}<span class="text-crimson-500">%</span>
                        </div>
                        <p class="text-xs text-obsidian-950/65 dark:text-white/65 mt-1">{{ __('ui.stat_mastery_label') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reference B: Dark Cinematic Scroll Section -->
    <section id="cinematic-scroll-section" class="relative mt-20 overflow-hidden bg-obsidian-950 py-24 text-white">
        <!-- Ambient Neon Ring that rotates with ScrollTrigger -->
        <div class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-40">
            <svg id="cinematic-neon-ring" class="h-[540px] w-[540px] sm:h-[680px] sm:w-[680px]" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                <circle cx="200" cy="200" r="170" stroke="url(#neonRed)" stroke-width="2.5" stroke-dasharray="18 10"/>
                <circle cx="200" cy="200" r="125" stroke="#FF1744" stroke-width="1.2" opacity="0.6"/>
                <path d="M40 200H360M200 40V360" stroke="#E10600" stroke-width="0.7" opacity="0.35"/>
                <defs>
                    <linearGradient id="neonRed" x1="0" y1="0" x2="400" y2="400" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FF3B30"/>
                        <stop offset="0.5" stop-color="#E10600" stop-opacity="0.2"/>
                        <stop offset="1" stop-color="#FF1744"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-20">
            <!-- Panel 1 -->
            <div class="gsap-slide-left max-w-xl glass-panel border-white/10 bg-white/5 p-8">
                <span class="font-mono text-xs font-bold tracking-widest text-crimson-400">{{ __('ui.scroll_kicker_1') }}</span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight">{{ __('ui.scroll_title_1') }}</h2>
                <p class="mt-3 text-sm text-white/70 leading-relaxed">{{ __('ui.scroll_body_1') }}</p>
                <a href="{{ route('courses.index') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-crimson-400 hover:text-white transition">
                    <span>{{ __('ui.learn_more') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            <!-- Panel 2 -->
            <div class="gsap-slide-right ml-auto max-w-xl glass-panel border-crimson-500/35 bg-crimson-500/10 p-8">
                <span class="font-mono text-xs font-bold tracking-widest text-crimson-400">{{ __('ui.scroll_kicker_2') }}</span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight">{{ __('ui.scroll_title_2') }}</h2>
                <p class="mt-3 text-sm text-white/75 leading-relaxed">{{ __('ui.scroll_body_2') }}</p>
                <a href="{{ route('leaderboard') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-white hover:text-crimson-400 transition">
                    <span>{{ __('ui.learn_more') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            <!-- Panel 3 -->
            <div class="gsap-slide-left max-w-xl glass-panel border-white/10 bg-white/5 p-8">
                <span class="font-mono text-xs font-bold tracking-widest text-crimson-400">{{ __('ui.scroll_kicker_3') }}</span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight">{{ __('ui.scroll_title_3') }}</h2>
                <p class="mt-3 text-sm text-white/70 leading-relaxed">{{ __('ui.scroll_body_3') }}</p>
                <a href="{{ route('forum.index') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-crimson-400 hover:text-white transition">
                    <span>{{ __('ui.learn_more') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- 6 IT Categories -->
    <section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold">{{ __('ui.categories_title') }}</h2>
                <p class="mt-1 text-sm text-obsidian-950/70 dark:text-white/65">{{ __('ui.categories_subtitle') }}</p>
            </div>
            <a href="{{ route('courses.index') }}" class="text-xs font-bold text-crimson-500 hover:underline">{{ __('ui.view_all_courses') }} &rarr;</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="glass-card p-6 flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-crimson-500/15 text-crimson-500">
                        <x-category-icon :icon="$category->icon" class="w-6 h-6" />
                    </div>
                    <div>
                        <h3 class="font-bold text-base">{{ $category->localized('name') }}</h3>
                        <p class="mt-1 text-xs text-obsidian-950/65 dark:text-white/65 line-clamp-2">{{ $category->localized('description') }}</p>
                        <span class="mt-3 inline-block text-[11px] font-bold text-crimson-500">{{ $category->courses_count }} {{ __('ui.nav_courses') }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured Courses -->
    <section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold">{{ __('ui.featured_courses_title') }}</h2>
            <p class="mt-1 text-sm text-obsidian-950/70 dark:text-white/65">{{ __('ui.featured_courses_subtitle') }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredCourses as $course)
                @include('partials.course-card', ['course' => $course])
            @endforeach
        </div>
    </section>

    <!-- Final CTA Banner -->
    <section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-obsidian-950 via-[#1C060B] to-crimson-600 p-8 sm:p-12 text-white shadow-crimson">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <h2 class="text-2xl sm:text-4xl font-extrabold">{{ __('ui.cta_banner_title') }}</h2>
                    <p class="mt-2 text-sm sm:text-base text-white/80">{{ __('ui.cta_banner_subtitle') }}</p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-extrabold text-obsidian-950 shadow-lg hover:scale-[1.03] transition shrink-0">
                    <span>{{ __('ui.cta_banner_button') }}</span>
                    <svg class="w-4 h-4 text-crimson-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
