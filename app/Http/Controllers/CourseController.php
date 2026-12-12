<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\CourseProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::published()
            ->with(['category', 'teacher'])
            ->withCount(['modules', 'lessons']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title_id', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('description_id', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($level = $request->input('level')) {
            if (in_array($level, ['beginner', 'intermediate', 'advanced'], true)) {
                $query->where('level', $level);
            }
        }

        if ($lang = $request->input('language')) {
            if (in_array($lang, ['id', 'en', 'bilingual'], true)) {
                $query->where('language', $lang);
            }
        }

        $sort = $request->input('sort', 'popular');
        match ($sort) {
            'newest' => $query->latest(),
            'rating' => $query->orderByDesc('rating_avg'),
            default => $query->orderByDesc('students_count'),
        };

        $courses = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(Request $request, Course $course): View
    {
        if ($course->status !== 'published' && (! $request->user() || (! $request->user()->isAdmin() && $request->user()->id !== $course->teacher_id))) {
            abort(404);
        }

        $course->load([
            'category',
            'teacher',
            'modules.lessons',
            'quizzes' => fn ($q) => $q->where('is_published', true)->withCount('questions'),
            'flashcardDecks' => fn ($q) => $q->withCount('flashcards'),
        ]);

        $enrollment = null;
        $completedLessonIds = [];
        $certificate = null;

        if ($user = $request->user()) {
            $enrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            $completedLessonIds = $user->lessonProgress()
                ->whereNotNull('completed_at')
                ->pluck('lesson_id')
                ->all();

            $certificate = $user->certificates()
                ->where('course_id', $course->id)
                ->first();
        }

        $reviews = $course->enrollments()
            ->with('user')
            ->whereNotNull('rating')
            ->latest()
            ->take(6)
            ->get();

        return view('courses.show', compact('course', 'enrollment', 'completedLessonIds', 'certificate', 'reviews'));
    }

    public function enroll(Request $request, Course $course, CourseProgressService $progressService): RedirectResponse
    {
        if ($course->status !== 'published') {
            abort(404);
        }

        $progressService->enroll($request->user(), $course);

        $firstLesson = $course->modules()->with('lessons')->first()?->lessons->first();

        if ($firstLesson) {
            return redirect()->route('lessons.show', [$course, $firstLesson])
                ->with('toast', __('ui.enrolled_success'));
        }

        return back()->with('toast', __('ui.enrolled_success'));
    }

    public function review(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:600'],
        ]);

        $enrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->firstOrFail();

        $enrollment->update($validated);

        $avg = $course->enrollments()->whereNotNull('rating')->avg('rating');
        if ($avg) {
            $course->update(['rating_avg' => round((float) $avg, 2)]);
        }

        return back()->with('toast', __('ui.review_saved'));
    }
}
