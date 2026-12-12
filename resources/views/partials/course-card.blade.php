<article class="glass-card overflow-hidden flex flex-col justify-between p-6">
    <div>
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-crimson-500/12 px-3 py-1 text-[11px] font-bold text-crimson-600 dark:text-crimson-400">
                <x-category-icon :icon="$course->category->icon ?? 'code'" class="w-3.5 h-3.5" />
                {{ $course->category?->localized('name') }}
            </span>
            <span class="rounded-full border border-black/10 dark:border-white/15 px-2.5 py-0.5 text-[10px] font-semibold uppercase">
                {{ __('ui.level_' . $course->level) }}
            </span>
        </div>

        <h3 class="mt-4 text-lg font-extrabold leading-snug">
            <a href="{{ route('courses.show', $course) }}" class="hover:text-crimson-500 transition">
                {{ $course->localized('title') }}
            </a>
        </h3>
        <p class="mt-2 text-xs text-obsidian-950/70 dark:text-white/65 line-clamp-2">
            {{ $course->localized('subtitle') ?? $course->localized('description') }}
        </p>
    </div>

    <div class="mt-6 pt-4 border-t border-black/10 dark:border-white/10 flex items-center justify-between text-xs text-obsidian-950/65 dark:text-white/60">
        <div class="flex items-center gap-3">
            <span>{{ __('ui.lessons_count', ['count' => $course->lessons_count ?? $course->lessons()->count()]) }}</span>
            <span>&bull;</span>
            <span>{{ __('ui.hours_count', ['count' => $course->estimated_hours]) }}</span>
        </div>
        <span class="font-bold text-crimson-500">&#9733; {{ number_format((float) $course->rating_avg, 1) }}</span>
    </div>
</article>
