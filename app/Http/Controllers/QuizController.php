<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, Quiz $quiz): View
    {
        $quiz->load(['course', 'questions.options']);

        $questions = $quiz->randomize_questions
            ? $quiz->questions->shuffle()
            : $quiz->questions;

        $recentAttempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get();

        return view('quizzes.show', compact('quiz', 'questions', 'recentAttempts'));
    }

    public function submit(Request $request, Quiz $quiz, GamificationService $gamification): RedirectResponse
    {
        $quiz->load(['course', 'questions.options']);

        $answersInput = $request->input('answers', []);
        $timeSpent = max(0, (int) $request->input('time_spent_seconds', 0));

        $attempt = DB::transaction(function () use ($request, $quiz, $answersInput, $timeSpent) {
            $score = 0;
            $maxScore = 0;

            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $request->user()->id,
                'score' => 0,
                'max_score' => 0,
                'percentage' => 0,
                'passed' => false,
                'xp_earned' => 0,
                'time_spent_seconds' => $timeSpent,
                'started_at' => now()->subSeconds($timeSpent),
                'completed_at' => now(),
            ]);

            foreach ($quiz->questions as $question) {
                $maxScore += $question->points;
                $userResponse = $answersInput[$question->id] ?? null;
                $isCorrect = false;
                $selectedOptionId = null;
                $answerText = null;

                if ($question->type === 'short_answer') {
                    $answerText = trim((string) $userResponse);
                    $expected = mb_strtolower(trim((string) $question->correct_text));
                    $isCorrect = $expected !== '' && mb_strtolower($answerText) === $expected;
                } else {
                    $selectedOptionId = is_numeric($userResponse) ? (int) $userResponse : null;
                    if ($selectedOptionId) {
                        $correctOption = $question->options->firstWhere('is_correct', true);
                        $isCorrect = $correctOption && $correctOption->id === $selectedOptionId;
                    }
                }

                if ($isCorrect) {
                    $score += $question->points;
                }

                QuizAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'question_option_id' => $selectedOptionId,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                ]);
            }

            $percentage = $maxScore > 0 ? (int) round(($score / $maxScore) * 100) : 0;
            $passed = $percentage >= $quiz->passing_score;

            $alreadyPassedBefore = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $attempt->id)
                ->where('passed', true)
                ->exists();

            $xpEarned = 0;
            if ($passed && ! $alreadyPassedBefore) {
                $xpEarned = $quiz->is_alter_ego ? $quiz->xp_reward * 2 : $quiz->xp_reward;
            } elseif ($passed) {
                $xpEarned = 15;
            }

            $attempt->update([
                'score' => $score,
                'max_score' => $maxScore,
                'percentage' => $percentage,
                'passed' => $passed,
                'xp_earned' => $xpEarned,
            ]);

            return $attempt;
        });

        if ($attempt->xp_earned > 0) {
            $gamification->awardXp(
                $request->user(),
                $attempt->xp_earned,
                $quiz->is_alter_ego ? 'alter_ego_quiz' : 'quiz',
                $quiz->id,
                "Lulus kuis: {$quiz->title_id} ({$attempt->percentage}%)",
                "Passed quiz: {$quiz->title_en} ({$attempt->percentage}%)"
            );
        } else {
            $gamification->evaluateBadges($request->user()->fresh());
        }

        return redirect()->route('quizzes.result', [$quiz, $attempt]);
    }

    public function result(Request $request, Quiz $quiz, QuizAttempt $attempt): View
    {
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless(
            $attempt->user_id === $request->user()->id || $request->user()->isAdmin() || $quiz->course->teacher_id === $request->user()->id,
            403
        );

        $quiz->load('course');
        $attempt->load(['answers.question.options', 'answers.option']);

        return view('quizzes.result', compact('quiz', 'attempt'));
    }
}
