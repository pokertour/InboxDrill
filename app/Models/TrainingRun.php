<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['training_module_id', 'name', 'title', 'locale', 'lesson'])]
class TrainingRun extends Model
{
    protected function casts(): array
    {
        return ['lesson' => 'array'];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(TrainingEnrollment::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(AudienceGroup::class, 'training_run_group');
    }
}
