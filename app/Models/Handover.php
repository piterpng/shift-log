<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['from_shift_id', 'to_shift_id', 'performed_work', 'unfinished_work', 'created_by', 'handed_over_at'])]
class Handover extends Model
{
    protected function casts(): array
    {
        return ['handed_over_at' => 'datetime'];
    }

    public function fromShift(): BelongsTo { return $this->belongsTo(Shift::class, 'from_shift_id'); }
    public function toShift(): BelongsTo { return $this->belongsTo(Shift::class, 'to_shift_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function issues(): BelongsToMany { return $this->belongsToMany(Issue::class, 'handover_issue'); }
}
