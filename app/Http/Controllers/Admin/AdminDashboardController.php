<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\PointLog;
use App\Models\QuizAttempt;
use App\Models\Report;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\AlterEgoNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'students' => User::where('role', 'student')->count(),
            'teachers' => User::where('role', 'teacher')->where('teacher_status', 'approved')->count(),
            'pending_teachers' => User::where('role', 'teacher')->where('teacher_status', 'pending')->count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'attempts' => QuizAttempt::count(),
            'open_reports' => Report::where('status', 'open')->count(),
        ];

        $pendingTeachers = User::where('role', 'teacher')
            ->where('teacher_status', 'pending')
            ->latest()
            ->get();

        $users = User::latest()->take(25)->get();
        $courses = Course::with(['category', 'teacher'])->latest()->get();
        $categories = Category::withCount('courses')->orderBy('sort_order')->get();
        $badges = Badge::withCount('users')->get();
        $reports = Report::with(['reporter', 'reportable'])->latest()->take(20)->get();

        $rawDaily = PointLog::query()
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(points) as total'))
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $chartSeries[] = [
                'label' => $d->translatedFormat('D'),
                'xp' => (int) ($rawDaily[$d->toDateString()] ?? 0),
            ];
        }

        $settings = [
            'site_tagline_id' => Setting::getValue('site_tagline_id', 'Kuasai Dualitas Skill IT Anda'),
            'site_tagline_en' => Setting::getValue('site_tagline_en', 'Master Both Sides of Your IT Potential'),
            'active_learners_offset' => Setting::getValue('active_learners_offset', '323'),
            'allow_teacher_registration' => Setting::getValue('allow_teacher_registration', '1'),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'pendingTeachers',
            'users',
            'courses',
            'categories',
            'badges',
            'reports',
            'chartSeries',
            'settings'
        ));
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['student', 'teacher', 'admin'])],
            'teacher_status' => ['nullable', Rule::in(['none', 'pending', 'approved', 'rejected'])],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()->with('toast', __('ui.cannot_demote_self'));
        }

        $user->update([
            'role' => $validated['role'],
            'teacher_status' => $validated['role'] === 'teacher'
                ? ($validated['teacher_status'] ?? 'approved')
                : ($validated['role'] === 'admin' ? 'approved' : 'none'),
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function approveTeacher(User $user): RedirectResponse
    {
        $user->update([
            'role' => 'teacher',
            'teacher_status' => 'approved',
        ]);

        $user->notify(new AlterEgoNotification(
            kind: 'course',
            titleId: 'Akun Guru Disetujui!',
            titleEn: 'Teacher Account Approved!',
            messageId: 'Selamat! Pengajuan pengajar Anda disetujui. Sekarang Anda dapat membuat kursus di AlterEgo.',
            messageEn: 'Congratulations! Your teacher application is approved. You can now author courses on AlterEgo.',
            url: route('teacher.dashboard'),
        ));

        return back()->with('toast', __('ui.teacher_approved_toast'));
    }

    public function rejectTeacher(User $user): RedirectResponse
    {
        $user->update([
            'role' => 'student',
            'teacher_status' => 'rejected',
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function updateCourseStatus(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'pending', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $course->update([
            'status' => $validated['status'],
            'is_featured' => (bool) ($validated['is_featured'] ?? $course->is_featured),
        ]);

        Cache::forget('home.stats');
        Cache::forget('home.categories');

        return back()->with('toast', __('ui.saved_success'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'description_id' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:50'],
        ]);

        Category::create([
            ...$validated,
            'slug' => Str::slug($validated['name_id']) . '-' . Str::lower(Str::random(3)),
            'color_accent' => '#E10600',
            'sort_order' => (Category::max('sort_order') ?? 0) + 1,
        ]);

        Cache::forget('home.categories');

        return back()->with('toast', __('ui.saved_success'));
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();
        Cache::forget('home.categories');

        return back()->with('toast', __('ui.deleted_success'));
    }

    public function storeBadge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'description_id' => ['required', 'string'],
            'description_en' => ['required', 'string'],
            'criteria_type' => ['required', 'string', 'max:60'],
            'criteria_value' => ['required', 'integer', 'min:1'],
            'xp_bonus' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        Badge::create([
            ...$validated,
            'slug' => Str::slug($validated['name_en']) . '-' . Str::lower(Str::random(3)),
            'icon' => 'award',
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function resolveReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['resolve', 'dismiss', 'delete_content'])],
        ]);

        if ($validated['action'] === 'delete_content' && $report->reportable) {
            $report->reportable->delete();
            $report->status = 'resolved';
        } elseif ($validated['action'] === 'resolve') {
            $report->status = 'resolved';
        } else {
            $report->status = 'dismissed';
        }

        $report->resolved_by = $request->user()->id;
        $report->save();

        return back()->with('toast', __('ui.saved_success'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_tagline_id' => ['required', 'string', 'max:200'],
            'site_tagline_en' => ['required', 'string', 'max:200'],
            'active_learners_offset' => ['required', 'integer', 'min:0', 'max:100000'],
            'allow_teacher_registration' => ['nullable', 'boolean'],
        ]);

        Setting::setValue('site_tagline_id', $validated['site_tagline_id']);
        Setting::setValue('site_tagline_en', $validated['site_tagline_en']);
        Setting::setValue('active_learners_offset', $validated['active_learners_offset'], 'integer');
        Setting::setValue('allow_teacher_registration', ! empty($validated['allow_teacher_registration']) ? '1' : '0', 'boolean');

        Cache::forget('home.stats');

        return back()->with('toast', __('ui.saved_success'));
    }
}
