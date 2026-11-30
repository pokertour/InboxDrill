<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'entra_group_id'])]
class AudienceGroup extends Model
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->distinct();
    }

    public function enrollments(): BelongsToMany
    {
        return $this->belongsToMany(TrainingEnrollment::class, 'training_enrollment_group');
    }
}
