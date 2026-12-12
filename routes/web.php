<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Courses & Leaderboard
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

// Forum (public read)
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/{thread}', [ForumController::class, 'show'])->name('forum.show');

// Authenticated learning routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/courses/{course:slug}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course:slug}/review', [CourseController::class, 'review'])->name('courses.review');

    Route::get('/courses/{course:slug}/lessons/{lesson:slug}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/courses/{course:slug}/lessons/{lesson:slug}/complete', [LessonController::class, 'complete'])->name('lessons.complete');

    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/results/{attempt}', [QuizController::class, 'result'])->name('quizzes.result');

    Route::get('/flashcards/{deck}', [FlashcardController::class, 'show'])->name('flashcards.show');
    Route::post('/flashcards/cards/{flashcard}/review', [FlashcardController::class, 'review'])->name('flashcards.review');

    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');

    // Forum interactions (rate limited)
    Route::middleware('throttle:forum')->group(function () {
        Route::post('/forum', [ForumController::class, 'storeThread'])->name('forum.threads.store');
        Route::post('/forum/{thread}/posts', [ForumController::class, 'storePost'])->name('forum.posts.store');
        Route::post('/forum/posts/{post}/vote', [ForumController::class, 'votePost'])->name('forum.posts.vote');
        Route::post('/forum/{thread}/posts/{post}/best', [ForumController::class, 'markBestAnswer'])->name('forum.posts.best');
        Route::post('/forum/report', [ForumController::class, 'report'])->name('forum.report');
        Route::delete('/forum/{thread}', [ForumController::class, 'destroyThread'])->name('forum.threads.destroy');
        Route::delete('/forum/posts/{post}', [ForumController::class, 'destroyPost'])->name('forum.posts.destroy');
    });

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Teacher workspace
Route::middleware(['auth', 'role:teacher,admin'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');

    Route::middleware('approved.teacher')->group(function () {
        Route::post('/courses', [TeacherDashboardController::class, 'storeCourse'])->name('courses.store');
        Route::get('/courses/{course:slug}/manage', [TeacherDashboardController::class, 'manageCourse'])->name('courses.manage');
        Route::put('/courses/{course:slug}', [TeacherDashboardController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{course:slug}', [TeacherDashboardController::class, 'destroyCourse'])->name('courses.destroy');

        Route::post('/courses/{course:slug}/modules', [TeacherDashboardController::class, 'storeModule'])->name('modules.store');
        Route::post('/modules/{module}/lessons', [TeacherDashboardController::class, 'storeLesson'])->name('lessons.store');
        Route::delete('/lessons/{lesson}', [TeacherDashboardController::class, 'destroyLesson'])->name('lessons.destroy');

        Route::post('/courses/{course:slug}/quizzes', [TeacherDashboardController::class, 'storeQuiz'])->name('quizzes.store');
        Route::post('/quizzes/{quiz}/questions', [TeacherDashboardController::class, 'storeQuestion'])->name('questions.store');
        Route::post('/courses/{course:slug}/flashcards', [TeacherDashboardController::class, 'storeFlashcard'])->name('flashcards.store');
    });
});

// Admin workspace
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/users/{user}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.role');
    Route::post('/teachers/{user}/approve', [AdminDashboardController::class, 'approveTeacher'])->name('teachers.approve');
    Route::post('/teachers/{user}/reject', [AdminDashboardController::class, 'rejectTeacher'])->name('teachers.reject');
    Route::patch('/courses/{course:slug}/status', [AdminDashboardController::class, 'updateCourseStatus'])->name('courses.status');
    Route::post('/categories', [AdminDashboardController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminDashboardController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/badges', [AdminDashboardController::class, 'storeBadge'])->name('badges.store');
    Route::post('/reports/{report}/resolve', [AdminDashboardController::class, 'resolveReport'])->name('reports.resolve');
    Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
});

require __DIR__.'/auth.php';
