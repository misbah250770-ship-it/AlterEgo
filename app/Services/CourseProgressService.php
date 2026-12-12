<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use App\Notifications\AlterEgoNotification;
use Illuminate\Support\Str;

class CourseProgressService
{
    public function __construct(
        private GamificationService $gamification,
    ) {}

    public function enroll(User $user, Course $course): Enrollment
    {
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress_percent' => 0]
        );

        if ($enrollment->wasRecentlyCreated) {
            $course->increment('students_count');
        }

        return $enrollment;
    }

    public function markLessonComplete(User $user, Lesson $lesson): Enrollment
    {
        $course = $lesson->module->course;
        $enrollment = $this->enroll($user, $course);

        $progress = LessonProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now(), 'xp_awarded' => false]
        );

        if (! $progress->completed_at) {
            $progress->completed_at = now();
        }

        if (! $progress->xp_awarded) {
            $progress->xp_awarded = true;
            $progress->save();

            $this->gamification->awardXp(
                $user,
                $lesson->xp_reward,
                'lesson',
                $lesson->id,
                "Menyelesaikan pelajaran: {$lesson->title_id}",
                "Completed lesson: {$lesson->title_en}"
            );
        } else {
            $progress->save();
        }

        return $this->recalculateEnrollment($user, $course, $lesson);
    }

    public function recalculateEnrollment(User $user, Course $course, ?Lesson $currentLesson = null): Enrollment
    {
        $enrollment = $this->enroll($user, $course);
        $lessonIds = $course->lessons()->pluck('lessons.id');
        $totalLessons = $lessonIds->count();

        $completedCount = $totalLessons > 0
            ? LessonProgress::query()
                ->where('user_id', $user->id)
                ->whereIn('lesson_id', $lessonIds)
                ->whereNotNull('completed_at')
                ->count()
            : 0;

        $percent = $totalLessons > 0 ? (int) min(100, round(($completedCount / $totalLessons) * 100)) : 0;

        $enrollment->progress_percent = $percent;
        if ($currentLesson) {
            $enrollment->last_lesson_id = $currentLesson->id;
        }

        $justCompleted = false;
        if ($percent >= 100 && ! $enrollment->completed_at) {
            $enrollment->completed_at = now();
            $justCompleted = true;
        }

        $enrollment->save();

        if ($justCompleted) {
            $cert = Certificate::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'certificate_code' => 'AE-' . strtoupper(Str::random(8)),
                    'issued_at' => now(),
                ]
            );

            $this->gamification->awardXp(
                $user,
                150,
                'course_completed',
                $course->id,
                "Menyelesaikan kursus: {$course->title_id}",
                "Completed course: {$course->title_en}"
            );

            $user->notify(new AlterEgoNotification(
                kind: 'certificate',
                titleId: "Sertifikat Terbit: {$course->title_id}",
                titleEn: "Certificate Issued: {$course->title_en}",
                messageId: 'Selamat! Kamu telah menyelesaikan seluruh pelajaran dan mendapatkan sertifikat resmi AlterEgo.',
                messageEn: 'Congratulations! You completed all lessons and earned an official AlterEgo certificate.',
                url: route('certificates.show', $cert),
            ));
        }

        return $enrollment;
    }
}
