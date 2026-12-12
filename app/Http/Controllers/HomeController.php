<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = Cache::remember('home.stats.v2', 300, function () {
            $totalUsers = User::count();
            $offset = (int) Setting::getValue('active_learners_offset', 323);
            $passedAttempts = QuizAttempt::where('passed', true)->count();
            $totalAttempts = max(1, QuizAttempt::count());
            $masteryRate = QuizAttempt::count() > 0
                ? (int) round(($passedAttempts / $totalAttempts) * 100)
                : 42;

            return [
                'active_users_label' => '+' . ($offset + $totalUsers),
                'total_courses' => Course::published()->count(),
                'mastery_rate' => max(42, $masteryRate),
            ];
        });

        $categories = Category::withCount(['courses' => fn ($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        $featuredCourses = Course::published()
            ->with(['category', 'teacher'])
            ->withCount(['modules', 'lessons'])
            ->orderByDesc('is_featured')
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        $topLearners = User::where('role', 'student')
            ->orderByDesc('xp')
            ->take(5)
            ->get(['id', 'name', 'avatar', 'xp', 'level']);

        return view('pages.home', compact('stats', 'categories', 'featuredCourses', 'topLearners'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sitemap(): Response
    {
        $courses = Course::published()->select(['slug', 'updated_at'])->get();

        return response()
            ->view('pages.sitemap', compact('courses'))
            ->header('Content-Type', 'application/xml');
    }
}
