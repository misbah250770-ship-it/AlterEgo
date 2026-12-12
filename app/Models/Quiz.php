<?php

namespace App\Models;

use App\Models\Traits\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'course_id',
        'module_id',
        'title_id',
        'title_en',
        'description_id',
        'description_en',
        'is_alter_ego',
        'time_limit_minutes',
        'passing_score',
        'xp_reward',
        'randomize_questions',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_alter_ego' => 'boolean',
            'time_limit_minutes' => 'integer',
            'passing_score' => 'integer',
            'xp_reward' => 'integer',
            'randomize_questions' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
