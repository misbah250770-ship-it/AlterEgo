<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PointLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $enrollments = $user->enrollments()
            ->with(['course.category', 'lastLesson'])
            ->latest('updated_at')
            ->get();

        $enrolledIds = $enrollments->pluck('course_id')->all();

        $recommendations = Course::published()
            ->whereNotIn('id', $enrolledIds)
            ->with('category')
            ->orderByDesc('students_count')
            ->take(3)
            ->get();

        $badges = $user->badges()->get();
        $certificates = $user->certificates()->with('course')->get();
        $recentAttempts = $user->quizAttempts()->with('quiz.course')->latest()->take(5)->get();

        // Weekly activity chart (last 7 days)
        $rawLogs = PointLog::query()
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(points) as total'))
            ->where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('day')
            ->pluck('total', 'day');

        $weeklyActivity = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $weeklyActivity[] = [
                'label' => $date->translatedFormat('D'),
                'xp' => (int) ($rawLogs[$key] ?? 0),
            ];
        }

        return view('dashboard', compact(
            'user',
            'enrollments',
            'recommendations',
            'badges',
            'certificates',
            'recentAttempts',
            'weeklyActivity'
        ));
    }
}
