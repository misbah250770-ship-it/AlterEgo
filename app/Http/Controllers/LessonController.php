<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Services\CourseProgressService;
use App\Services\MarkdownService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(
        Request $request,
        Course $course,
        Lesson $lesson,
        CourseProgressService $progressService,
        MarkdownService $markdown
    ): View {
        abort_unless($lesson->module->course_id === $course->id, 404);

        $user = $request->user();
        $enrollment = $progressService->enroll($user, $course);
        $enrollment->update(['last_lesson_id' => $lesson->id]);

        $course->load(['modules.lessons', 'quizzes' => fn ($q) => $q->where('is_published', true)]);

        $flatLessons = $course->modules->flatMap->lessons->values();
        $currentIndex = $flatLessons->search(fn ($item) => $item->id === $lesson->id);
        $prevLesson = $currentIndex > 0 ? $flatLessons->get($currentIndex - 1) : null;
        $nextLesson = $currentIndex !== false && $currentIndex < $flatLessons->count() - 1
            ? $flatLessons->get($currentIndex + 1)
            : null;

        $completedLessonIds = $user->lessonProgress()
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->all();

        $isCompleted = in_array($lesson->id, $completedLessonIds, true);
        $renderedHtml = $markdown->toSafeHtml($lesson->localized('content'));

        $moduleQuiz = $course->quizzes->firstWhere('module_id', $lesson->module_id);
        $alterEgoQuiz = $course->quizzes->firstWhere('is_alter_ego', true);

        return view('lessons.show', compact(
            'course',
            'lesson',
            'enrollment',
            'prevLesson',
            'nextLesson',
            'completedLessonIds',
            'isCompleted',
            'renderedHtml',
            'moduleQuiz',
            'alterEgoQuiz'
        ));
    }

    public function complete(
        Request $request,
        Course $course,
        Lesson $lesson,
        CourseProgressService $progressService
    ): RedirectResponse {
        abort_unless($lesson->module->course_id === $course->id, 404);

        $progressService->markLessonComplete($request->user(), $lesson);

        return back()->with('toast', __('ui.lesson_completed_toast', ['xp' => $lesson->xp_reward]));
    }
}
