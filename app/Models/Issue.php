<?php

namespace App\Models;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['title', 'description', 'category_id', 'priority', 'status', 'occurred_at', 'reporter_id', 'assignee_id', 'shift_id'])]
class Issue extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'priority' => IssuePriority::class,
            'status' => IssueStatus::class,
            'occurred_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(IssueUpdate::class)->latest('created_at');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(IssuePhoto::class)->oldest();
    }

    public function handovers(): BelongsToMany
    {
        return $this->belongsToMany(Handover::class, 'handover_issue');
    }

    public function needsFollowUp(): bool
    {
        return $this->status !== IssueStatus::Resolved;
    }
}
