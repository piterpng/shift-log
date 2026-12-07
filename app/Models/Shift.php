<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'starts_at', 'ends_at', 'is_active'])]
class Shift extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    public function outgoingHandovers(): HasMany
    {
        return $this->hasMany(Handover::class, 'from_shift_id');
    }

    public function incomingHandovers(): HasMany
    {
        return $this->hasMany(Handover::class, 'to_shift_id');
    }
}
