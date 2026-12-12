<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\PointLog;
use App\Models\Post;
use App\Models\QuizAttempt;
use App\Models\Setting;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->orderBy('id')->get();
        $courses = Course::with('modules.lessons', 'quizzes')->get();
        $badges = Badge::all()->keyBy('slug');

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        // Seed realistic enrollments, lesson progress, quiz attempts & point logs
        foreach ($students as $sIdx => $student) {
            $enrolledCourses = $courses->slice(0, max(2, 5 - ($sIdx % 3)));
            foreach ($enrolledCourses as $cIdx => $course) {
                $lessons = $course->lessons()->orderBy('lessons.id')->get();
                $completedCount = $sIdx === 0 && $cIdx === 0
                    ? $lessons->count()
                    : min($lessons->count(), max(1, ($sIdx + $cIdx) % ($lessons->count() + 1)));

                foreach ($lessons->take($completedCount) as $lesson) {
                    LessonProgress::updateOrCreate(
                        ['user_id' => $student->id, 'lesson_id' => $lesson->id],
                        ['completed_at' => now()->subDays($sIdx % 5), 'xp_awarded' => true]
                    );
                }

                $percent = $lessons->count() > 0 ? (int) round(($completedCount / $lessons->count()) * 100) : 0;

                Enrollment::updateOrCreate(
                    ['user_id' => $student->id, 'course_id' => $course->id],
                    [
                        'progress_percent' => $percent,
                        'last_lesson_id' => $lessons->first()?->id,
                        'rating' => 5,
                        'review' => 'Materi terstruktur rapi dan Mode Alter Ego membuat belajar terasa menantang!',
                        'completed_at' => $percent >= 100 ? now()->subDays(1) : null,
                    ]
                );

                $quiz = $course->quizzes->first();
                if ($quiz && $sIdx < 6) {
                    QuizAttempt::firstOrCreate(
                        ['quiz_id' => $quiz->id, 'user_id' => $student->id],
                        [
                            'score' => 80,
                            'max_score' => 100,
                            'percentage' => 80,
                            'passed' => true,
                            'xp_earned' => $quiz->xp_reward,
                            'time_spent_seconds' => 240 + ($sIdx * 15),
                            'started_at' => now()->subDays(2),
                            'completed_at' => now()->subDays(2),
                        ]
                    );
                }
            }

            // Weekly point logs for activity chart & weekly leaderboard
            if (! PointLog::where('user_id', $student->id)->exists()) {
                for ($d = 0; $d < 5; $d++) {
                    PointLog::create([
                        'user_id' => $student->id,
                        'points' => 45 + (($sIdx + $d) * 15),
                        'source_type' => 'lesson',
                        'source_id' => $courses->first()->id,
                        'description_id' => 'Progres belajar harian di AlterEgo',
                        'description_en' => 'Daily learning progress on AlterEgo',
                        'created_at' => now()->subDays($d),
                        'updated_at' => now()->subDays($d),
                    ]);
                }
            }

            // Assign badges to top learners
            if ($badges->has('first-step')) {
                $student->badges()->syncWithoutDetaching([
                    $badges['first-step']->id => ['awarded_at' => now()->subDays(5)],
                ]);
            }
            if ($student->streak >= 7 && $badges->has('7-day-streak')) {
                $student->badges()->syncWithoutDetaching([
                    $badges['7-day-streak']->id => ['awarded_at' => now()->subDays(2)],
                ]);
            }
            if ($student->xp >= 1000 && $badges->has('xp-1000')) {
                $student->badges()->syncWithoutDetaching([
                    $badges['xp-1000']->id => ['awarded_at' => now()->subDay()],
                ]);
            }
        }

        // Seed Forum Threads & Replies
        $teacher1 = User::where('email', 'guru1@alterego.test')->first();
        $teacher2 = User::where('email', 'guru2@alterego.test')->first();
        $webCourse = $courses->firstWhere('slug', 'arsitektur-web-modern') ?? $courses->first();
        $secCourse = $courses->firstWhere('slug', 'keamanan-siber-aplikasi-web') ?? $courses->first();

        $threadsData = [
            [
                'user_id' => $students[0]->id,
                'course_id' => null,
                'title' => 'Tips menaklukkan Mode Alter Ego tanpa kehabisan waktu?',
                'body' => "Halo teman-teman! Saya baru mencoba tantangan Mode Alter Ego di akhir modul. Ada saran strategi membaca soal dengan cepat supaya tetap dapat skor >= 80% dan XP ganda?",
                'is_pinned' => true,
                'reply_user' => $teacher1?->id ?? $students[1]->id,
                'reply_body' => 'Gunakan Flashcard deck terlebih dahulu dengan mode Spaced Repetition untuk istilah kunci, lalu perhatikan kata kunci kompleksitas atau header keamanan sebelum memilih jawaban.',
            ],
            [
                'user_id' => $students[1]->id,
                'course_id' => $webCourse->id,
                'title' => 'Perbedaan `backdrop-filter` di Safari vs Chrome untuk kartu kaca',
                'body' => 'Saat mencoba latihan glassmorphism di Code Playground, apakah perlu prefix tambahan atau fallback warna solid untuk browser lama?',
                'is_pinned' => false,
                'reply_user' => $teacher1?->id ?? $students[0]->id,
                'reply_body' => 'Tailwind v3 sudah menambahkan vendor prefix `-webkit-backdrop-filter` lewat Autoprefixer, tetapi selalu beri background rgba yang cukup kontras agar teks tetap terbaca jika blur tidak aktif.',
            ],
            [
                'user_id' => $students[2]->id,
                'course_id' => $secCourse->id,
                'title' => 'Kenapa `htmlspecialchars` saja kadang tidak cukup di atribut HTML?',
                'body' => 'Jika kita menyisipkan data ke dalam `href` atau event inline JS, bukankah URL `javascript:alert(1)` tetap lolos escaping tanda kutip?',
                'is_pinned' => false,
                'reply_user' => $teacher2?->id ?? $students[0]->id,
                'reply_body' => 'Benar sekali! Untuk URL dari pengguna, wajib validasi skema URL hanya `http://` atau `https://` serta gunakan `allow_unsafe_links => false` saat parsing Markdown.',
            ],
        ];

        foreach ($threadsData as $tData) {
            $thread = Thread::firstOrCreate(
                ['title' => $tData['title']],
                [
                    'user_id' => $tData['user_id'],
                    'course_id' => $tData['course_id'],
                    'body' => $tData['body'],
                    'is_pinned' => $tData['is_pinned'],
                    'views_count' => 42,
                ]
            );

            if ($thread->posts()->count() === 0) {
                $post = Post::create([
                    'thread_id' => $thread->id,
                    'user_id' => $tData['reply_user'],
                    'body' => $tData['reply_body'],
                    'upvotes_count' => 7,
                    'is_best_answer' => true,
                ]);
                $thread->update(['best_post_id' => $post->id]);
            }
        }

        // Default Site Settings
        Setting::setValue('site_tagline_id', 'Kuasai Dualitas Skill IT Anda', 'string');
        Setting::setValue('site_tagline_en', 'Master Both Sides of Your IT Potential', 'string');
        Setting::setValue('active_learners_offset', '323', 'integer');
        Setting::setValue('allow_teacher_registration', '1', 'boolean');
    }
}
