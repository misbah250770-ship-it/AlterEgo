<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Course;
use App\Models\Flashcard;
use App\Models\FlashcardDeck;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Thread;
use App\Models\User;
use App\Services\MarkdownService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlterEgoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_public_pages_render_without_errors(): void
    {
        $this->get('/')->assertOk()->assertSee('AlterEgo');
        $this->get('/courses')->assertOk();
        $this->get('/leaderboard')->assertOk();
        $this->get('/forum')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_user_can_switch_locale_between_indonesian_and_english(): void
    {
        $response = $this->from('/')->get('/locale/en');
        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('alterego_locale', 'en');

        $this->withSession(['locale' => 'en'])
            ->get('/courses')
            ->assertOk()
            ->assertSee('IT Course Catalog');

        $this->withSession(['locale' => 'id'])
            ->get('/courses')
            ->assertOk()
            ->assertSee('Katalog Kursus IT');
    }

    public function test_registration_supports_student_and_pending_teacher_roles(): void
    {
        $this->post('/register', [
            'name' => 'Student Test',
            'email' => 'student@alterego.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'account_type' => 'student',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'student@alterego.test',
            'role' => 'student',
            'teacher_status' => 'none',
        ]);

        auth()->logout();

        $this->post('/register', [
            'name' => 'Applicant Teacher',
            'email' => 'applicant@alterego.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'account_type' => 'teacher',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'applicant@alterego.test',
            'role' => 'teacher',
            'teacher_status' => 'pending',
        ]);
    }

    public function test_role_authorization_for_student_teacher_and_admin(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $pendingTeacher = User::factory()->teacher(false)->create();
        $approvedTeacher = User::factory()->teacher(true)->create();
        $otherTeacher = User::factory()->teacher(true)->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        // Student cannot access teacher or admin panels
        $this->actingAs($student)->get('/teacher')->assertForbidden();
        $this->actingAs($student)->get('/admin')->assertForbidden();

        // Pending teacher can view teacher dashboard banner, but cannot create courses
        $this->actingAs($pendingTeacher)->get('/teacher')->assertOk();
        $this->actingAs($pendingTeacher)->post('/teacher/courses', [
            'category_id' => $category->id,
            'title_id' => 'Kursus Ditolak',
            'title_en' => 'Blocked Course',
            'description_id' => 'Desc',
            'description_en' => 'Desc',
            'level' => 'beginner',
            'language' => 'bilingual',
            'estimated_hours' => 3,
        ])->assertForbidden();

        // Approved teacher can create a course, other teacher cannot manage it
        $this->actingAs($approvedTeacher)->post('/teacher/courses', [
            'category_id' => $category->id,
            'title_id' => 'Kursus Resmi',
            'title_en' => 'Official Course',
            'description_id' => 'Desc',
            'description_en' => 'Desc',
            'level' => 'beginner',
            'language' => 'bilingual',
            'estimated_hours' => 3,
        ])->assertRedirect();

        $course = Course::firstOrFail();
        $this->actingAs($otherTeacher)->get("/teacher/courses/{$course->slug}/manage")->assertForbidden();

        // Admin can approve pending teacher and access admin panel
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->post("/admin/teachers/{$pendingTeacher->id}/approve")->assertRedirect();
        $this->assertSame('approved', $pendingTeacher->fresh()->teacher_status);
    }

    public function test_quiz_grading_awards_double_xp_and_badges_for_alter_ego_mode(): void
    {
        $student = User::factory()->create(['role' => 'student', 'xp' => 0, 'level' => 1]);
        $course = Course::factory()->create();
        $module = Module::factory()->create(['course_id' => $course->id]);

        Badge::create([
            'slug' => 'alter-ego-awakened',
            'name_id' => 'Alter Ego Bangkit',
            'name_en' => 'Alter Ego Awakened',
            'description_id' => 'Lulus Mode Alter Ego',
            'description_en' => 'Passed Alter Ego Mode',
            'icon' => 'mask',
            'criteria_type' => 'alter_ego_passed',
            'criteria_value' => 1,
            'xp_bonus' => 150,
        ]);

        $quiz = Quiz::factory()->create([
            'course_id' => $course->id,
            'module_id' => $module->id,
            'is_alter_ego' => true,
            'passing_score' => 70,
            'xp_reward' => 100,
        ]);

        $q1 = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'mcq',
            'prompt_id' => 'Pilih A',
            'prompt_en' => 'Pick A',
            'points' => 10,
            'sort_order' => 1,
        ]);
        $optCorrect = QuestionOption::create([
            'question_id' => $q1->id,
            'label_id' => 'A',
            'label_en' => 'A',
            'is_correct' => true,
            'sort_order' => 1,
        ]);
        QuestionOption::create([
            'question_id' => $q1->id,
            'label_id' => 'B',
            'label_en' => 'B',
            'is_correct' => false,
            'sort_order' => 2,
        ]);

        $q2 = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'short_answer',
            'prompt_id' => 'Ketik HTTP',
            'prompt_en' => 'Type HTTP',
            'correct_text' => 'HTTP',
            'points' => 10,
            'sort_order' => 2,
        ]);

        $this->actingAs($student)->post("/quizzes/{$quiz->id}/submit", [
            'answers' => [
                $q1->id => $optCorrect->id,
                $q2->id => 'http',
            ],
            'time_spent_seconds' => 45,
        ])->assertRedirect();

        $student->refresh();

        // 200 XP from 2x Alter Ego quiz + 150 XP bonus from badge = 350 XP -> Level 2
        $this->assertSame(350, $student->xp);
        $this->assertSame(2, $student->level);
        $this->assertTrue($student->badges()->where('slug', 'alter-ego-awakened')->exists());
    }

    public function test_completing_all_lessons_issues_certificate_and_pdf(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::factory()->create();
        $module = Module::factory()->create(['course_id' => $course->id]);
        $lesson = Lesson::factory()->create(['module_id' => $module->id, 'xp_reward' => 40]);

        Badge::create([
            'slug' => 'first-step',
            'name_id' => 'Langkah Pertama',
            'name_en' => 'First Step',
            'description_id' => 'Pelajaran pertama',
            'description_en' => 'First lesson',
            'icon' => 'sparkles',
            'criteria_type' => 'lessons_completed',
            'criteria_value' => 1,
            'xp_bonus' => 50,
        ]);

        $this->actingAs($student)
            ->post("/courses/{$course->slug}/lessons/{$lesson->slug}/complete")
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'progress_percent' => 100,
        ]);

        $cert = $student->certificates()->where('course_id', $course->id)->first();
        $this->assertNotNull($cert);

        $this->actingAs($student)->get("/certificates/{$cert->id}")->assertOk();
        $this->actingAs($student)->get("/certificates/{$cert->id}/download")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_flashcard_review_and_forum_sanitization(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::factory()->create();
        $deck = FlashcardDeck::create([
            'course_id' => $course->id,
            'title_id' => 'Deck',
            'title_en' => 'Deck',
        ]);
        $card = Flashcard::create([
            'flashcard_deck_id' => $deck->id,
            'front_id' => 'Q',
            'front_en' => 'Q',
            'back_id' => 'A',
            'back_en' => 'A',
            'sort_order' => 1,
        ]);

        $this->actingAs($student)
            ->postJson("/flashcards/cards/{$card->id}/review", ['difficulty' => 'easy'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('flashcard_reviews', [
            'user_id' => $student->id,
            'flashcard_id' => $card->id,
            'difficulty' => 'easy',
        ]);

        $html = app(MarkdownService::class)->toSafeHtml("<script>alert('xss')</script>\n\n[Click](javascript:alert(1))");
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('javascript:', $html);

        $this->actingAs($student)->post('/forum', [
            'title' => 'Tanya Struktur Data',
            'body' => 'Bagaimana cara memilih Hash Map vs Array?',
        ])->assertRedirect();

        $this->assertDatabaseHas('threads', ['title' => 'Tanya Struktur Data']);
    }
}
