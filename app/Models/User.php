<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'teacher_status',
        'avatar',
        'bio',
        'xp',
        'level',
        'streak',
        'last_activity_date',
        'locale',
        'theme',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'xp' => 'integer',
            'level' => 'integer',
            'streak' => 'integer',
            'last_activity_date' => 'date',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isApprovedTeacher(): bool
    {
        return $this->role === 'admin' || ($this->role === 'teacher' && $this->teacher_status === 'approved');
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }

        return Storage::disk(config('filesystems.avatar_disk', 'public'))->url($this->avatar);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $first = mb_strtoupper(mb_substr($parts[0] ?? 'A', 0, 1));
        $second = mb_strtoupper(mb_substr($parts[1] ?? '', 0, 1));

        return $first . $second;
    }

    public function xpForNextLevel(): int
    {
        return ($this->level * $this->level) * 100;
    }

    public function xpForCurrentLevel(): int
    {
        $prev = max(0, $this->level - 1);

        return ($prev * $prev) * 100;
    }

    public function levelProgressPercent(): int
    {
        $currentBase = $this->xpForCurrentLevel();
        $nextTarget = $this->xpForNextLevel();
        $span = max(1, $nextTarget - $currentBase);

        return (int) min(100, max(0, round((($this->xp - $currentBase) / $span) * 100)));
    }

    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot(['progress_percent', 'last_lesson_id', 'rating', 'review', 'completed_at'])
            ->withTimestamps();
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function flashcardReviews(): HasMany
    {
        return $this->hasMany(FlashcardReview::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'badge_user')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }

    public function pointLogs(): HasMany
    {
        return $this->hasMany(PointLog::class);
    }

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
