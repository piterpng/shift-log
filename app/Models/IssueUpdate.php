<?php

namespace App\Models;

use App\Enums\IssueStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['issue_id', 'user_id', 'status', 'note'])]
class IssueUpdate extends Model
{
    protected function casts(): array { return ['status' => IssueStatus::class]; }
    public function issue(): BelongsTo { return $this->belongsTo(Issue::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
