<x-app-layout :title="__('ui.leaderboard_title')">
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ tab: 'weekly' }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold">{{ __('ui.leaderboard_title') }}</h1>
                <p class="mt-1 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.leaderboard_subtitle') }}</p>
            </div>

            @if($myRank)
                <div class="glass-card rounded-full px-5 py-2 text-xs font-bold text-crimson-500">
                    {{ __('ui.leaderboard_your_rank', ['rank' => $myRank]) }}
                </div>
            @endif
        </div>

        <div class="inline-flex rounded-full glass-panel p-1 mb-6">
            <button type="button" @click="tab = 'weekly'" :class="tab === 'weekly' ? 'bg-crimson-500 text-white' : 'text-obsidian-950/70 dark:text-white/70'" class="rounded-full px-5 py-2 text-xs font-bold transition">
                {{ __('ui.leaderboard_weekly') }}
            </button>
            <button type="button" @click="tab = 'alltime'" :class="tab === 'alltime' ? 'bg-crimson-500 text-white' : 'text-obsidian-950/70 dark:text-white/70'" class="rounded-full px-5 py-2 text-xs font-bold transition">
                {{ __('ui.leaderboard_alltime') }}
            </button>
        </div>

        <!-- Weekly Tab -->
        <div x-show="tab === 'weekly'" class="glass-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/10 dark:border-white/10 text-xs uppercase text-obsidian-950/60 dark:text-white/50">
                        <tr>
                            <th class="px-6 py-4">{{ __('ui.rank') }}</th>
                            <th class="px-6 py-4">{{ __('ui.learner') }}</th>
                            <th class="px-6 py-4">{{ __('ui.level') }}</th>
                            <th class="px-6 py-4">{{ __('ui.streak') }}</th>
                            <th class="px-6 py-4 text-right">{{ __('ui.xp_label') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 dark:divide-white/5">
                        @foreach($weekly as $idx => $entry)
                            <tr class="hover:bg-crimson-500/5">
                                <td class="px-6 py-4 font-mono font-bold {{ $idx < 3 ? 'text-crimson-500' : '' }}">#{{ $idx + 1 }}</td>
                                <td class="px-6 py-4 font-semibold flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-crimson-500/15 text-xs font-bold text-crimson-500">{{ $entry->user->initials() }}</span>
                                    {{ $entry->user->name }}
                                </td>
                                <td class="px-6 py-4">Lv. {{ $entry->user->level }}</td>
                                <td class="px-6 py-4">{{ __('ui.days', ['count' => $entry->user->streak]) }}</td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-crimson-500">+{{ number_format((int) $entry->weekly_xp) }} XP</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- All-time Tab -->
        <div x-show="tab === 'alltime'" style="display:none" class="glass-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/10 dark:border-white/10 text-xs uppercase text-obsidian-950/60 dark:text-white/50">
                        <tr>
                            <th class="px-6 py-4">{{ __('ui.rank') }}</th>
                            <th class="px-6 py-4">{{ __('ui.learner') }}</th>
                            <th class="px-6 py-4">{{ __('ui.level') }}</th>
                            <th class="px-6 py-4">{{ __('ui.badges_count') }}</th>
                            <th class="px-6 py-4">{{ __('ui.streak') }}</th>
                            <th class="px-6 py-4 text-right">{{ __('ui.xp_label') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 dark:divide-white/5">
                        @foreach($allTime as $idx => $learner)
                            <tr class="hover:bg-crimson-500/5">
                                <td class="px-6 py-4 font-mono font-bold {{ $idx < 3 ? 'text-crimson-500' : '' }}">#{{ $idx + 1 }}</td>
                                <td class="px-6 py-4 font-semibold flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-crimson-500/15 text-xs font-bold text-crimson-500">{{ $learner->initials() }}</span>
                                    {{ $learner->name }}
                                </td>
                                <td class="px-6 py-4">Lv. {{ $learner->level }}</td>
                                <td class="px-6 py-4">{{ $learner->badges_count }}</td>
                                <td class="px-6 py-4">{{ __('ui.days', ['count' => $learner->streak]) }}</td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-crimson-500">{{ number_format($learner->xp) }} XP</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>
