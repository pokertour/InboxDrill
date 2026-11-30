<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['title', 'locale', 'lesson'])]
class TrainingModule extends Model
{
    protected function casts(): array
    {
        return ['lesson' => 'array'];
    }

    public function enrollments(): HasManyThrough
    {
        return $this->hasManyThrough(TrainingEnrollment::class, TrainingRun::class);
    }
}
