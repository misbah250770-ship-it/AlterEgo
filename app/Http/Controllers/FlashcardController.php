<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use App\Models\FlashcardDeck;
use App\Models\FlashcardReview;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlashcardController extends Controller
{
    public function show(Request $request, FlashcardDeck $deck): View
    {
        $deck->load(['course', 'flashcards']);

        $reviews = FlashcardReview::where('user_id', $request->user()->id)
            ->whereIn('flashcard_id', $deck->flashcards->pluck('id'))
            ->get()
            ->keyBy('flashcard_id');

        $cardsPayload = $deck->flashcards->map(function (Flashcard $card) use ($reviews) {
            $rev = $reviews->get($card->id);

            return [
                'id' => $card->id,
                'front' => $card->localized('front'),
                'back' => $card->localized('back'),
                'code' => $card->code_snippet,
                'difficulty' => $rev?->difficulty,
                'next_review_at' => $rev?->next_review_at?->toIso8601String(),
                'is_due' => ! $rev || ! $rev->next_review_at || $rev->next_review_at->isPast(),
            ];
        })->values();

        return view('flashcards.show', compact('deck', 'cardsPayload'));
    }

    public function review(Request $request, Flashcard $flashcard, GamificationService $gamification): JsonResponse
    {
        $validated = $request->validate([
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
        ]);

        $user = $request->user();
        $review = FlashcardReview::firstOrNew([
            'user_id' => $user->id,
            'flashcard_id' => $flashcard->id,
        ]);

        $ease = (float) ($review->ease_factor ?? 2.50);
        $reps = (int) ($review->repetitions ?? 0);

        [$interval, $ease, $reps] = match ($validated['difficulty']) {
            'hard' => [1, max(1.30, $ease - 0.20), 0],
            'medium' => [$reps === 0 ? 2 : (int) round(($review->interval_days ?: 2) * 1.4), $ease, $reps + 1],
            'easy' => [$reps === 0 ? 4 : (int) round(($review->interval_days ?: 3) * $ease), min(3.00, $ease + 0.15), $reps + 1],
        };

        $review->difficulty = $validated['difficulty'];
        $review->interval_days = $interval;
        $review->ease_factor = round($ease, 2);
        $review->repetitions = $reps;
        $review->last_reviewed_at = now();
        $review->next_review_at = now()->addDays($interval);
        $review->save();

        $gamification->awardXp(
            $user,
            5,
            'flashcard',
            $flashcard->id,
            'Mengulas kartu flashcard',
            'Reviewed a flashcard'
        );

        return response()->json([
            'ok' => true,
            'interval_days' => $interval,
            'next_review_at' => $review->next_review_at->diffForHumans(),
        ]);
    }
}
