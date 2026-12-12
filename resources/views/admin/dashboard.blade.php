<x-app-layout :title="__('ui.admin_dashboard_title')">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="font-mono text-xs font-bold uppercase text-crimson-500">{{ __('ui.nav_admin') }}</span>
            <h1 class="text-3xl font-extrabold">{{ __('ui.admin_dashboard_title') }}</h1>
        </div>

        <!-- Global KPIs -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="glass-card p-5"><div class="text-xs opacity-65">Total Users</div><div class="text-3xl font-extrabold text-crimson-500 mt-1">{{ $stats['users'] }}</div></div>
            <div class="glass-card p-5"><div class="text-xs opacity-65">Courses</div><div class="text-3xl font-extrabold mt-1">{{ $stats['courses'] }}</div></div>
            <div class="glass-card p-5"><div class="text-xs opacity-65">Enrollments</div><div class="text-3xl font-extrabold mt-1">{{ $stats['enrollments'] }}</div></div>
            <div class="glass-card p-5"><div class="text-xs opacity-65">Open Reports</div><div class="text-3xl font-extrabold text-crimson-500 mt-1">{{ $stats['open_reports'] }}</div></div>
        </div>

        <!-- Global 7-Day Chart -->
        <div class="glass-panel p-6">
            <h2 class="text-lg font-extrabold mb-4">{{ __('ui.weekly_activity') }}</h2>
            @php($max = max(10, collect($chartSeries)->max('xp')))
            <div class="grid grid-cols-7 gap-3 items-end h-36">
                @foreach($chartSeries as $pt)
                    @php($h = max(8, (int) round(($pt['xp'] / $max) * 100)))
                    <div class="flex flex-col items-center justify-end h-full gap-1.5">
                        <span class="text-[10px] font-mono opacity-70">{{ $pt['xp'] }}</span>
                        <div class="w-full max-w-[40px] rounded-t-xl bg-crimson-500" style="height: {{ $h }}%"></div>
                        <span class="text-[11px] font-semibold">{{ $pt['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pending Teacher Approvals -->
        @if($pendingTeachers->isNotEmpty())
            <div class="glass-panel border-crimson-500/40 p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-crimson-500">{{ __('ui.admin_pending_teachers') }}</h2>
                @foreach($pendingTeachers as $pt)
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-black/10 dark:border-white/10 p-4">
                        <div>
                            <div class="font-bold">{{ $pt->name }}</div>
                            <div class="text-xs opacity-65">{{ $pt->email }}</div>
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.teachers.approve', $pt) }}">@csrf <button class="btn-crimson py-1.5 px-4 text-xs">{{ __('ui.admin_approve') }}</button></form>
                            <form method="POST" action="{{ route('admin.teachers.reject', $pt) }}">@csrf <button class="btn-ghost-pill py-1.5 px-4 text-xs">{{ __('ui.admin_reject') }}</button></form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Users & Roles + Course Moderation -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.admin_users_mgmt') }}</h2>
                <div class="max-h-80 overflow-y-auto space-y-2">
                    @foreach($users as $u)
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center justify-between gap-2 rounded-xl border border-black/10 dark:border-white/10 p-2.5 text-xs">
                            @csrf @method('PATCH')
                            <div class="min-w-0">
                                <div class="font-bold truncate">{{ $u->name }}</div>
                                <div class="opacity-60 truncate">{{ $u->email }}</div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <select name="role" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                                    <option value="student" @selected($u->role==='student')>student</option>
                                    <option value="teacher" @selected($u->role==='teacher')>teacher</option>
                                    <option value="admin" @selected($u->role==='admin')>admin</option>
                                </select>
                                <button type="submit" class="btn-crimson py-1 px-3 text-[11px]">{{ __('ui.save') }}</button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>

            <div class="glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.admin_courses_mgmt') }}</h2>
                <div class="max-h-80 overflow-y-auto space-y-2">
                    @foreach($courses as $c)
                        <form method="POST" action="{{ route('admin.courses.status', $c) }}" class="flex items-center justify-between gap-2 rounded-xl border border-black/10 dark:border-white/10 p-2.5 text-xs">
                            @csrf @method('PATCH')
                            <div class="min-w-0">
                                <div class="font-bold truncate">{{ $c->localized('title') }}</div>
                                <div class="opacity-60">{{ $c->teacher->name }}</div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <select name="status" class="rounded-lg text-xs bg-white/80 dark:bg-obsidian-900">
                                    <option value="published" @selected($c->status==='published')>published</option>
                                    <option value="pending" @selected($c->status==='pending')>pending</option>
                                    <option value="draft" @selected($c->status==='draft')>draft</option>
                                </select>
                                <button type="submit" class="btn-crimson py-1 px-3 text-[11px]">{{ __('ui.save') }}</button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Categories, Badges, Reports, Settings -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.admin_categories_mgmt') }}</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="grid grid-cols-3 gap-2">
                    @csrf
                    <input type="text" name="name_id" required placeholder="Nama (ID)" class="rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                    <input type="text" name="name_en" required placeholder="Name (EN)" class="rounded-xl text-xs bg-white/80 dark:bg-obsidian-900">
                    <input type="hidden" name="icon" value="code">
                    <button type="submit" class="btn-crimson py-1.5 text-xs">+ Kategori</button>
                </form>
                <div class="space-y-1.5 text-xs">
                    @foreach($categories as $cat)
                        <div class="flex items-center justify-between rounded-xl border border-black/10 dark:border-white/10 px-3 py-2">
                            <span>{{ $cat->localized('name') }} ({{ $cat->courses_count }})</span>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}">@csrf @method('DELETE')<button class="text-crimson-500 font-bold">{{ __('ui.delete') }}</button></form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass-panel p-6 space-y-4">
                <h2 class="text-lg font-extrabold">{{ __('ui.admin_settings_mgmt') }}</h2>
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="site_tagline_id" value="{{ $settings['site_tagline_id'] }}" class="w-full rounded-xl bg-white/80 dark:bg-obsidian-900 text-xs">
                    <input type="text" name="site_tagline_en" value="{{ $settings['site_tagline_en'] }}" class="w-full rounded-xl bg-white/80 dark:bg-obsidian-900 text-xs">
                    <div class="flex items-center gap-3">
                        <input type="number" name="active_learners_offset" value="{{ $settings['active_learners_offset'] }}" class="w-28 rounded-xl bg-white/80 dark:bg-obsidian-900 text-xs">
                        <label class="flex items-center gap-1.5">
                            <input type="checkbox" name="allow_teacher_registration" value="1" @checked($settings['allow_teacher_registration'] === '1')>
                            Allow Teacher Registration
                        </label>
                    </div>
                    <button type="submit" class="btn-crimson py-2 text-xs">{{ __('ui.save') }}</button>
                </form>
            </div>
        </div>

        <!-- Forum Reports -->
        <div class="glass-panel p-6 space-y-4">
            <h2 class="text-lg font-extrabold">{{ __('ui.admin_reports_mgmt') }}</h2>
            @forelse($reports as $rep)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-black/10 dark:border-white/10 p-3 text-xs">
                    <div>
                        <span class="font-bold uppercase text-crimson-500">[{{ $rep->status }}]</span>
                        <span>{{ $rep->reason }}</span>
                        <span class="opacity-60">&bull; {{ $rep->reporter->name }}</span>
                    </div>
                    @if($rep->status === 'open')
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}">@csrf <input type="hidden" name="action" value="resolve"><button class="btn-ghost-pill py-1 px-3 text-[11px]">Resolve</button></form>
                            <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}">@csrf <input type="hidden" name="action" value="delete_content"><button class="btn-crimson py-1 px-3 text-[11px]">Delete Content</button></form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs opacity-65">-</p>
            @endforelse
        </div>
    </section>
</x-app-layout>
