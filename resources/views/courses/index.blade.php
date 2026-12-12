<x-app-layout :title="__('ui.catalog_title')">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold">{{ __('ui.catalog_title') }}</h1>
            <p class="mt-2 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.catalog_subtitle') }}</p>
        </div>

        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('courses.index') }}" class="glass-panel p-4 sm:p-6 mb-10">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_placeholder') }}" class="w-full rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900/70 text-sm focus:border-crimson-500 focus:ring-crimson-500">
                </div>

                <select name="category" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900/70 text-sm focus:border-crimson-500 focus:ring-crimson-500">
                    <option value="">{{ __('ui.filter_all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->localized('name') }}</option>
                    @endforeach
                </select>

                <select name="level" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900/70 text-sm focus:border-crimson-500 focus:ring-crimson-500">
                    <option value="">{{ __('ui.filter_all_levels') }}</option>
                    <option value="beginner" @selected(request('level') === 'beginner')>{{ __('ui.level_beginner') }}</option>
                    <option value="intermediate" @selected(request('level') === 'intermediate')>{{ __('ui.level_intermediate') }}</option>
                    <option value="advanced" @selected(request('level') === 'advanced')>{{ __('ui.level_advanced') }}</option>
                </select>

                <select name="sort" class="rounded-2xl border-black/10 dark:border-white/15 bg-white/80 dark:bg-obsidian-900/70 text-sm focus:border-crimson-500 focus:ring-crimson-500">
                    <option value="popular" @selected(request('sort', 'popular') === 'popular')>{{ __('ui.sort_popular') }}</option>
                    <option value="newest" @selected(request('sort') === 'newest')>{{ __('ui.sort_newest') }}</option>
                    <option value="rating" @selected(request('sort') === 'rating')>{{ __('ui.sort_rating') }}</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="btn-crimson flex-1 py-2.5 text-xs">{{ __('ui.apply_filter') }}</button>
                    <a href="{{ route('courses.index') }}" class="btn-ghost-pill py-2.5 px-4 text-xs">{{ __('ui.reset_filter') }}</a>
                </div>
            </div>
        </form>

        @if($courses->isEmpty())
            <div class="glass-panel p-12 text-center text-sm text-obsidian-950/65 dark:text-white/65">
                {{ __('ui.no_courses_found') }}
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($courses as $course)
                    @include('partials.course-card', ['course' => $course])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
