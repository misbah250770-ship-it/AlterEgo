<x-app-layout :title="__('ui.student_dashboard_title')">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <!-- Welcome & Gamification Stats -->
        <div class="glass-panel p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    @if($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover border-2 border-crimson-500">
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-crimson-500 text-xl font-extrabold text-white shadow-crimson-sm">
                            {{ $user->initials() }}
                        </div>
                    @endif
                    <div>
                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-crimson-500">{{ __('ui.student_dashboard_title') }}</span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold">{{ __('ui.welcome_back', ['name' => $user->name]) }}</h1>
                        <div class="mt-2 flex items-center gap-3 text-xs">
                            <span class="rounded-full bg-crimson-500/15 px-3 py-0.5 font-bold text-crimson-500">{{ __('ui.level') }} {{ $user->level }}</span>
                            <span class="font-mono font-bold">{{ number_format($user->xp) }} XP</span>
                            <span>&bull;</span>
                            <span>{{ __('ui.streak') }}: <strong>{{ __('ui.days', ['count' => $user->streak]) }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-72 space-y-2">
                    <div class="flex justify-between text-xs font-bold">
                        <span>Lv. {{ $user->level }} &rarr; Lv. {{ $user->level + 1 }}</span>
                        <span class="text-crimson-500">{{ $user->levelProgressPercent() }}%</span>
                    </div>
                    <div class="h-3 w-full rounded-full bg-black/10 dark:bg-white/10 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-crimson-500 to-crimson-glow" style="width: {{ $user->levelProgressPercent() }}%"></div>
                    </div>
                    <div class="text-[11px] opacity-65 text-right">{{ $user->xpForNextLevel() }} XP target</div>
                </div>
            </div>
        </div>

        <!-- Weekly Activity Chart + Badges -->
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-7 glass-panel p-6">
                <h2 class="text-lg font-extrabold mb-6">{{ __('ui.weekly_activity') }}</h2>
                @php($maxXp = max(10, collect($weeklyActivity)->max('xp')))
                <div class="grid grid-cols-7 gap-3 items-end h-44 pt-4">
                    @foreach($weeklyActivity as $day)
                        @php($h = max(8, (int) round(($day['xp'] / $maxXp) * 100)))
                        <div class="flex flex-col items-center justify-end h-full gap-2">
                            <span class="text-[10px] font-mono opacity-75">{{ $day['xp'] }}</span>
                            <div class="w-full max-w-[36px] rounded-t-xl bg-gradient-to-t from-crimson-600 to-crimson-400 transition-all" style="height: {{ $h }}%"></div>
                            <span class="text-[11px] font-semibold opacity-75">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.my_badges') }} ({{ $badges->count() }})</h2>
                @if($badges->isEmpty())
                    <p class="text-xs opacity-70">-</p>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($badges as $badge)
                            <div class="rounded-2xl border border-crimson-500/25 bg-crimson-500/10 p-3">
                                <div class="text-xs font-bold text-crimson-500">{{ $badge->localized('name') }}</div>
                                <div class="text-[11px] opacity-75 mt-0.5 line-clamp-2">{{ $badge->localized('description') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Active Courses -->
        <div class="space-y-4">
            <h2 class="text-2xl font-extrabold">{{ __('ui.active_courses') }}</h2>
            @if($enrollments->isEmpty())
                <div class="glass-panel p-8 text-center space-y-4">
                    <p class="text-sm opacity-75">{{ __('ui.no_enrollments') }}</p>
                    <a href="{{ route('courses.index') }}" class="btn-crimson">{{ __('ui.nav_courses') }}</a>
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($enrollments as $enr)
                        <div class="glass-card p-6 flex flex-col justify-between space-y-4">
                            <div>
                                <span class="text-[11px] font-bold text-crimson-500">{{ $enr->course->category?->localized('name') }}</span>
                                <h3 class="mt-1 text-lg font-bold">{{ $enr->course->localized('title') }}</h3>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between text-xs font-bold">
                                    <span>{{ __('ui.course_progress') }}</span>
                                    <span class="text-crimson-500">{{ $enr->progress_percent }}%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-black/10 dark:bg-white/10 overflow-hidden">
                                    <div class="h-full rounded-full bg-crimson-500" style="width: {{ $enr->progress_percent }}%"></div>
                                </div>
                                <a href="{{ $enr->lastLesson ? route('lessons.show', [$enr->course, $enr->lastLesson]) : route('courses.show', $enr->course) }}" class="btn-crimson w-full py-2 text-xs">
                                    {{ __('ui.continue_learning') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Certificates -->
        @if($certificates->isNotEmpty())
            <div class="glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.my_certificates') }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach($certificates as $cert)
                        <div class="flex items-center justify-between rounded-2xl border border-crimson-500/30 p-4">
                            <div>
                                <div class="font-bold text-sm">{{ $cert->course->localized('title') }}</div>
                                <div class="font-mono text-xs text-crimson-500">{{ $cert->certificate_code }}</div>
                            </div>
                            <a href="{{ route('certificates.download', $cert) }}" data-turbo="false" class="btn-crimson py-1.5 px-4 text-xs">PDF</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Recommendations -->
        @if($recommendations->isNotEmpty())
            <div class="space-y-4">
                <h2 class="text-2xl font-extrabold">{{ __('ui.recommended_courses') }}</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach($recommendations as $course)
                        @include('partials.course-card', ['course' => $course])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-app-layout>
