<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\PointLog;
use App\Models\User;
use App\Notifications\AlterEgoNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function awardXp(
        User $user,
        int $points,
        string $sourceType,
        ?int $sourceId,
        string $descId,
        string $descEn
    ): void {
        if ($points <= 0) {
            return;
        }

        DB::transaction(function () use ($user, $points, $sourceType, $sourceId, $descId, $descEn) {
            $user->refresh();
            $today = Carbon::today();
            $lastDate = $user->last_activity_date;

            if (! $lastDate) {
                $user->streak = 1;
            } elseif ($lastDate->isYesterday()) {
                $user->streak += 1;
            } elseif (! $lastDate->isToday()) {
                $user->streak = 1;
            }

            $user->last_activity_date = $today;
            $user->xp += $points;
            $user->level = $this->calculateLevel($user->xp);
            $user->save();

            PointLog::create([
                'user_id' => $user->id,
                'points' => $points,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'description_id' => $descId,
                'description_en' => $descEn,
            ]);
        });

        $this->evaluateBadges($user->fresh());
    }

    public function calculateLevel(int $xp): int
    {
        if ($xp < 100) {
            return 1;
        }

        return (int) floor(sqrt($xp / 100)) + 1;
    }

    public function evaluateBadges(User $user): void
    {
        $earnedIds = $user->badges()->pluck('badges.id')->all();
        $badges = Badge::all();

        foreach ($badges as $badge) {
            if (in_array($badge->id, $earnedIds, true)) {
                continue;
            }

            $qualified = match ($badge->criteria_type) {
                'lessons_completed' => $user->lessonProgress()->whereNotNull('completed_at')->count() >= $badge->criteria_value,
                'quizzes_passed' => $user->quizAttempts()->where('passed', true)->count() >= $badge->criteria_value,
                'alter_ego_passed' => $user->quizAttempts()
                    ->where('passed', true)
                    ->whereHas('quiz', fn ($q) => $q->where('is_alter_ego', true))
                    ->count() >= $badge->criteria_value,
                'streak_days' => $user->streak >= $badge->criteria_value,
                'flashcards_reviewed' => $user->flashcardReviews()->count() >= $badge->criteria_value,
                'forum_posts' => $user->posts()->count() >= $badge->criteria_value,
                'courses_completed' => $user->enrollments()->whereNotNull('completed_at')->count() >= $badge->criteria_value,
                'xp_total' => $user->xp >= $badge->criteria_value,
                default => false,
            };

            if ($qualified) {
                $this->grantBadge($user, $badge);
            }
        }
    }

    public function grantBadge(User $user, Badge $badge): void
    {
        $attached = DB::table('badge_user')
            ->where('badge_id', $badge->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($attached) {
            return;
        }

        $user->badges()->attach($badge->id, ['awarded_at' => now()]);

        if ($badge->xp_bonus > 0) {
            $user->xp += $badge->xp_bonus;
            $user->level = $this->calculateLevel($user->xp);
            $user->save();

            PointLog::create([
                'user_id' => $user->id,
                'points' => $badge->xp_bonus,
                'source_type' => 'badge',
                'source_id' => $badge->id,
                'description_id' => "Bonus badge: {$badge->name_id}",
                'description_en' => "Badge bonus: {$badge->name_en}",
            ]);
        }

        $user->notify(new AlterEgoNotification(
            kind: 'badge',
            titleId: "Badge Baru: {$badge->name_id}",
            titleEn: "New Badge: {$badge->name_en}",
            messageId: $badge->description_id,
            messageEn: $badge->description_en,
            url: route('dashboard'),
        ));
    }
}
