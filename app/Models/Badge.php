<?php

namespace App\Models;

use App\Models\Traits\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'slug',
        'name_id',
        'name_en',
        'description_id',
        'description_en',
        'icon',
        'criteria_type',
        'criteria_value',
        'xp_bonus',
    ];

    protected function casts(): array
    {
        return [
            'criteria_value' => 'integer',
            'xp_bonus' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'badge_user')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }
}
