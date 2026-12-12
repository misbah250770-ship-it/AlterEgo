<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Flashcard;
use App\Models\FlashcardDeck;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $courses = Course::where('teacher_id', $user->id)
            ->with(['category'])
            ->withCount(['modules', 'lessons', 'enrollments', 'quizzes'])
            ->latest()
            ->get();

        $courseIds = $courses->pluck('id');

        $totalStudents = Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id');

        $quizIds = Quiz::whereIn('course_id', $courseIds)->pluck('id');
        $avgQuizScore = round((float) QuizAttempt::whereIn('quiz_id', $quizIds)->avg('percentage'), 1);

        $mostMissedQuestions = QuizAnswer::query()
            ->select('question_id', DB::raw('COUNT(*) as wrong_count'))
            ->where('is_correct', false)
            ->whereHas('question', fn ($q) => $q->whereIn('quiz_id', $quizIds))
            ->groupBy('question_id')
            ->orderByDesc('wrong_count')
            ->with('question.quiz.course')
            ->take(5)
            ->get();

        $categories = Category::orderBy('sort_order')->get();

        return view('teacher.dashboard', compact(
            'user',
            'courses',
            'totalStudents',
            'avgQuizScore',
            'mostMissedQuestions',
            'categories'
        ));
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        Gate::authorize('create', Course::class);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'subtitle_id' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'description_id' => ['required', 'string'],
            'description_en' => ['required', 'string'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'language' => ['required', Rule::in(['id', 'en', 'bilingual'])],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $slug = Str::slug($validated['title_id']) . '-' . Str::lower(Str::random(4));

        $course = Course::create([
            ...$validated,
            'teacher_id' => $request->user()->id,
            'slug' => $slug,
            'thumbnail' => 'terminal',
            'status' => $request->user()->isAdmin() ? 'published' : 'published',
        ]);

        return redirect()->route('teacher.courses.manage', $course)->with('toast', __('ui.course_created'));
    }

    public function manageCourse(Course $course): View
    {
        Gate::authorize('update', $course);

        $course->load([
            'category',
            'modules.lessons',
            'quizzes.questions.options',
            'flashcardDecks.flashcards',
        ]);

        $categories = Category::orderBy('sort_order')->get();

        return view('teacher.manage-course', compact('course', 'categories'));
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'description_id' => ['required', 'string'],
            'description_en' => ['required', 'string'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'status' => ['required', Rule::in(['draft', 'pending', 'published'])],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $course->update($validated);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        Gate::authorize('delete', $course);
        $course->delete();

        return redirect()->route('teacher.dashboard')->with('toast', __('ui.deleted_success'));
    }

    public function storeModule(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'description_id' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $nextOrder = ($course->modules()->max('sort_order') ?? 0) + 1;

        Module::create([
            ...$validated,
            'course_id' => $course->id,
            'sort_order' => $nextOrder,
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function storeLesson(Request $request, Module $module): RedirectResponse
    {
        Gate::authorize('update', $module->course);

        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'content_id' => ['required', 'string'],
            'content_en' => ['required', 'string'],
            'has_playground' => ['nullable', 'boolean'],
            'xp_reward' => ['required', 'integer', 'min:5', 'max:200'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
        ]);

        $nextOrder = ($module->lessons()->max('sort_order') ?? 0) + 1;

        Lesson::create([
            ...$validated,
            'module_id' => $module->id,
            'slug' => Str::slug($validated['title_id']) . '-' . Str::lower(Str::random(4)),
            'has_playground' => (bool) ($validated['has_playground'] ?? false),
            'sort_order' => $nextOrder,
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function destroyLesson(Lesson $lesson): RedirectResponse
    {
        Gate::authorize('update', $lesson->module->course);
        $lesson->delete();

        return back()->with('toast', __('ui.deleted_success'));
    }

    public function storeQuiz(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'module_id' => ['nullable', 'exists:modules,id'],
            'is_alter_ego' => ['nullable', 'boolean'],
            'passing_score' => ['required', 'integer', 'min:40', 'max:100'],
            'xp_reward' => ['required', 'integer', 'min:10', 'max:500'],
        ]);

        Quiz::create([
            ...$validated,
            'course_id' => $course->id,
            'is_alter_ego' => (bool) ($validated['is_alter_ego'] ?? false),
            'is_published' => true,
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        Gate::authorize('manage', $quiz);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['mcq', 'true_false', 'short_answer'])],
            'prompt_id' => ['required', 'string'],
            'prompt_en' => ['required', 'string'],
            'explanation_id' => ['nullable', 'string'],
            'explanation_en' => ['nullable', 'string'],
            'correct_text' => ['nullable', 'string', 'max:255'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_option' => ['nullable', 'in:a,b,c,d,true,false'],
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'type' => $validated['type'],
            'prompt_id' => $validated['prompt_id'],
            'prompt_en' => $validated['prompt_en'],
            'explanation_id' => $validated['explanation_id'] ?? null,
            'explanation_en' => $validated['explanation_en'] ?? null,
            'correct_text' => $validated['correct_text'] ?? null,
            'points' => $quiz->is_alter_ego ? 20 : 10,
            'sort_order' => ($quiz->questions()->max('sort_order') ?? 0) + 1,
        ]);

        if ($validated['type'] === 'true_false') {
            $isTrue = ($validated['correct_option'] ?? 'true') === 'true';
            QuestionOption::create(['question_id' => $question->id, 'label_id' => 'Benar', 'label_en' => 'True', 'is_correct' => $isTrue, 'sort_order' => 1]);
            QuestionOption::create(['question_id' => $question->id, 'label_id' => 'Salah', 'label_en' => 'False', 'is_correct' => ! $isTrue, 'sort_order' => 2]);
        } elseif ($validated['type'] === 'mcq') {
            $opts = [
                'a' => $validated['option_a'] ?? 'Opsi A',
                'b' => $validated['option_b'] ?? 'Opsi B',
                'c' => $validated['option_c'] ?? 'Opsi C',
                'd' => $validated['option_d'] ?? 'Opsi D',
            ];
            $idx = 1;
            foreach ($opts as $key => $label) {
                if (trim((string) $label) === '') {
                    continue;
                }
                QuestionOption::create([
                    'question_id' => $question->id,
                    'label_id' => $label,
                    'label_en' => $label,
                    'is_correct' => ($validated['correct_option'] ?? 'a') === $key,
                    'sort_order' => $idx++,
                ]);
            }
        }

        return back()->with('toast', __('ui.saved_success'));
    }

    public function storeFlashcard(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'front_id' => ['required', 'string'],
            'front_en' => ['required', 'string'],
            'back_id' => ['required', 'string'],
            'back_en' => ['required', 'string'],
            'code_snippet' => ['nullable', 'string'],
        ]);

        $deck = $course->flashcardDecks()->firstOrCreate(
            ['course_id' => $course->id],
            [
                'title_id' => "Flashcard {$course->title_id}",
                'title_en' => "Flashcards {$course->title_en}",
            ]
        );

        Flashcard::create([
            ...$validated,
            'flashcard_deck_id' => $deck->id,
            'sort_order' => ($deck->flashcards()->max('sort_order') ?? 0) + 1,
        ]);

        return back()->with('toast', __('ui.saved_success'));
    }
}
