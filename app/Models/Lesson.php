<?php

namespace App\Models;

use App\Models\Traits\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'module_id',
        'slug',
        'title_id',
        'title_en',
        'content_id',
        'content_en',
        'video_url',
        'image_url',
        'has_playground',
        'playground_html',
        'playground_css',
        'playground_js',
        'xp_reward',
        'duration_minutes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'has_playground' => 'boolean',
            'xp_reward' => 'integer',
            'duration_minutes' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }
}
