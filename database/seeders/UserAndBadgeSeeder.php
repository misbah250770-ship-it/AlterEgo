<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndBadgeSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@alterego.test'],
            [
                'name' => 'Raka Pratama (Admin)',
                'password' => Hash::make('AlterEgo!Admin2026'),
                'role' => 'admin',
                'teacher_status' => 'approved',
                'bio' => 'Lead Architect & Administrator of AlterEgo.',
                'xp' => 4200,
                'level' => 7,
                'streak' => 21,
                'last_activity_date' => now()->toDateString(),
                'locale' => 'id',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru1@alterego.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('AlterEgo!2026'),
                'role' => 'teacher',
                'teacher_status' => 'approved',
                'bio' => 'Full-Stack Web & Algorithms Instructor.',
                'xp' => 2850,
                'level' => 6,
                'streak' => 14,
                'last_activity_date' => now()->toDateString(),
                'locale' => 'id',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru2@alterego.test'],
            [
                'name' => 'Dimas Wijaya',
                'password' => Hash::make('AlterEgo!2026'),
                'role' => 'teacher',
                'teacher_status' => 'approved',
                'bio' => 'Cybersecurity, Networking & AI Specialist.',
                'xp' => 3100,
                'level' => 6,
                'streak' => 11,
                'last_activity_date' => now()->toDateString(),
                'locale' => 'en',
                'email_verified_at' => now(),
            ]
        );

        $students = [
            ['Alya Ramadhani', 1850, 5, 12],
            ['Bima Putra', 1520, 4, 9],
            ['Citra Lestari', 1240, 4, 7],
            ['Daffa Nugraha', 980, 4, 6],
            ['Elena Sari', 840, 3, 5],
            ['Fajar Hidayat', 710, 3, 4],
            ['Gita Permata', 590, 3, 3],
            ['Hendra Mahendra', 430, 2, 2],
            ['Intan Nuraini', 290, 2, 2],
            ['Jovan Santoso', 140, 2, 1],
        ];

        foreach ($students as $idx => [$name, $xp, $level, $streak]) {
            $num = $idx + 1;
            User::updateOrCreate(
                ['email' => "siswa{$num}@alterego.test"],
                [
                    'name' => $name,
                    'password' => Hash::make('AlterEgo!2026'),
                    'role' => 'student',
                    'teacher_status' => 'none',
                    'bio' => 'Pembelajar IT aktif di AlterEgo.',
                    'xp' => $xp,
                    'level' => $level,
                    'streak' => $streak,
                    'last_activity_date' => now()->toDateString(),
                    'locale' => $num % 2 === 0 ? 'en' : 'id',
                    'email_verified_at' => now(),
                ]
            );
        }

        $badges = [
            [
                'slug' => 'first-step',
                'name_id' => 'Langkah Pertama',
                'name_en' => 'First Step',
                'description_id' => 'Menyelesaikan pelajaran pertama di AlterEgo.',
                'description_en' => 'Completed your first lesson on AlterEgo.',
                'icon' => 'sparkles',
                'criteria_type' => 'lessons_completed',
                'criteria_value' => 1,
                'xp_bonus' => 50,
            ],
            [
                'slug' => 'quiz-master',
                'name_id' => 'Master Kuis',
                'name_en' => 'Quiz Master',
                'description_id' => 'Lulus minimal 3 kuis dengan nilai di atas standar.',
                'description_en' => 'Passed at least 3 quizzes above the passing score.',
                'icon' => 'target',
                'criteria_type' => 'quizzes_passed',
                'criteria_value' => 3,
                'xp_bonus' => 100,
            ],
            [
                'slug' => 'alter-ego-awakened',
                'name_id' => 'Alter Ego Bangkit',
                'name_en' => 'Alter Ego Awakened',
                'description_id' => 'Menaklukkan tantangan Mode Alter Ego di akhir modul.',
                'description_en' => 'Conquered an end-of-module Alter Ego Challenge.',
                'icon' => 'mask',
                'criteria_type' => 'alter_ego_passed',
                'criteria_value' => 1,
                'xp_bonus' => 150,
            ],
            [
                'slug' => '7-day-streak',
                'name_id' => 'Streak 7 Hari',
                'name_en' => '7-Day Streak',
                'description_id' => 'Belajar konsisten selama 7 hari berturut-turut.',
                'description_en' => 'Maintained a 7-day learning streak.',
                'icon' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 7,
                'xp_bonus' => 120,
            ],
            [
                'slug' => 'flash-genius',
                'name_id' => 'Jenius Flashcard',
                'name_en' => 'Flashcard Genius',
                'description_id' => 'Mengulas minimal 15 flashcard dengan spaced repetition.',
                'description_en' => 'Reviewed at least 15 flashcards using spaced repetition.',
                'icon' => 'layers',
                'criteria_type' => 'flashcards_reviewed',
                'criteria_value' => 15,
                'xp_bonus' => 80,
            ],
            [
                'slug' => 'forum-helper',
                'name_id' => 'Kontributor Forum',
                'name_en' => 'Forum Helper',
                'description_id' => 'Berbagi solusi di forum diskusi AlterEgo.',
                'description_en' => 'Shared solutions in the AlterEgo discussion forum.',
                'icon' => 'message',
                'criteria_type' => 'forum_posts',
                'criteria_value' => 2,
                'xp_bonus' => 60,
            ],
            [
                'slug' => 'course-finisher',
                'name_id' => 'Penakluk Kursus',
                'name_en' => 'Course Finisher',
                'description_id' => 'Menyelesaikan 100% pelajaran dalam satu kursus.',
                'description_en' => 'Completed 100% of lessons in a course.',
                'icon' => 'trophy',
                'criteria_type' => 'courses_completed',
                'criteria_value' => 1,
                'xp_bonus' => 200,
            ],
            [
                'slug' => 'xp-1000',
                'name_id' => 'Legenda 1.000 XP',
                'name_en' => '1,000 XP Legend',
                'description_id' => 'Mengumpulkan minimal 1.000 XP di AlterEgo.',
                'description_en' => 'Accumulated at least 1,000 XP on AlterEgo.',
                'icon' => 'zap',
                'criteria_type' => 'xp_total',
                'criteria_value' => 1000,
                'xp_bonus' => 150,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
