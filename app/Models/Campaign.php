<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'subject', 'body', 'transport', 'created_by'])]
class Campaign extends Model
{
    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    protected function casts(): array
    {
        return ['launched_at' => 'datetime'];
    }
}
