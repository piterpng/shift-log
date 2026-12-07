<?php

namespace App\Livewire\Issues;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Models\Category;
use App\Models\Issue;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $shiftFilter = '';
    public string $statusFilter = '';
    public string $priorityFilter = '';
    public bool $showForm = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $description = '';
    public string $categoryId = '';
    public string $priority = 'medium';
    public string $occurredAt = '';
    public string $shiftId = '';
    public bool $showProgress = false;
    public ?int $progressIssueId = null;
    public string $progressStatus = 'open';
    public string $progressNote = '';
    public string $assigneeId = '';

    public function mount(): void
    {
        $this->occurredAt = now()->format('Y-m-d\TH:i');
    }

    public function updatedSearch(): void { $this->resetPage(); }

    public function updatedDateFrom(): void { $this->validateOnly('dateFrom', ['dateFrom' => ['nullable', 'date']]); $this->resetPage(); }
    public function updatedDateTo(): void { $this->validateOnly('dateTo', ['dateTo' => ['nullable', 'date']]); $this->resetPage(); }
    public function updatedShiftFilter(): void { $this->validateOnly('shiftFilter', ['shiftFilter' => ['nullable', 'exists:shifts,id']]); $this->resetPage(); }
    public function updatedStatusFilter(): void { $this->validateOnly('statusFilter', ['statusFilter' => ['nullable', Rule::enum(IssueStatus::class)]]); $this->resetPage(); }
    public function updatedPriorityFilter(): void { $this->validateOnly('priorityFilter', ['priorityFilter' => ['nullable', Rule::enum(IssuePriority::class)]]); $this->resetPage(); }

    public function create(): void
    {
        $this->authorize('create', Issue::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $issueId): void
    {
        $issue = Issue::query()->findOrFail($issueId);
        $this->authorize('update', $issue);
        $this->editingId = $issue->id;
        $this->title = $issue->title;
        $this->description = $issue->description;
        $this->categoryId = (string) $issue->category_id;
        $this->priority = $issue->priority->value;
        $this->occurredAt = $issue->occurred_at->format('Y-m-d\TH:i');
        $this->shiftId = (string) $issue->shift_id;
        $this->showForm = true;
    }

    public function save(): void
    {
        $issue = $this->editingId ? Issue::query()->findOrFail($this->editingId) : null;
        $this->authorize($issue ? 'update' : 'create', $issue ?? Issue::class);

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:10000'],
            'categoryId' => ['required', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'priority' => ['required', Rule::enum(IssuePriority::class)],
            'occurredAt' => ['required', 'date'],
            'shiftId' => ['required', 'integer', Rule::exists('shifts', 'id')->where('is_active', true)],
        ]);

        $isNew = ! $issue;
        $issue ??= new Issue;
        $issue->fill([
            'title' => $validated['title'], 'description' => $validated['description'],
            'category_id' => $validated['categoryId'], 'priority' => $validated['priority'],
            'occurred_at' => $validated['occurredAt'], 'shift_id' => $validated['shiftId'],
        ]);
        if (! $issue->exists) {
            $issue->reporter_id = auth()->id();
            $issue->status = IssueStatus::Open;
        }
        DB::transaction(function () use ($issue, $isNew): void {
            $issue->save();
            if ($isNew) {
                $issue->updates()->create([
                    'user_id' => auth()->id(),
                    'status' => IssueStatus::Open,
                    'note' => 'Kendala dibuat.',
                ]);
            }
        });

        $this->showForm = false;
        $this->resetForm();
        session()->flash('status', 'Kendala berhasil disimpan.');
    }

    public function delete(int $issueId): void
    {
        $issue = Issue::query()->findOrFail($issueId);
        $this->authorize('delete', $issue);
        $issue->delete();
        session()->flash('status', 'Kendala dipindahkan ke arsip.');
    }

    public function openProgress(int $issueId): void
    {
        $issue = Issue::query()->with('updates.user')->findOrFail($issueId);
        $this->authorize('addProgress', $issue);
        $this->progressIssueId = $issue->id;
        $this->progressStatus = $issue->status->value;
        $this->assigneeId = (string) ($issue->assignee_id ?? '');
        $this->progressNote = '';
        $this->showProgress = true;
        $this->resetValidation();
    }

    public function saveProgress(): void
    {
        $issue = Issue::query()->findOrFail($this->progressIssueId);
        $this->authorize('addProgress', $issue);
        $data = $this->validate([
            'progressStatus' => ['required', Rule::enum(IssueStatus::class)],
            'progressNote' => ['required', 'string', 'max:10000'],
            'assigneeId' => ['nullable', 'integer'],
        ], ['progressNote.required' => 'Catatan tindak lanjut wajib diisi.']);
        $requestedAssigneeId = filled($data['assigneeId']) ? (int) $data['assigneeId'] : null;
        if ($requestedAssigneeId !== $issue->assignee_id) {
            $assignee = $requestedAssigneeId ? User::query()->findOrFail($requestedAssigneeId) : null;
            if ($assignee && ! $assignee->is_active) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'assigneeId' => 'Penanggung jawab harus merupakan pengguna aktif.',
                ]);
            }
            $this->authorize('assign', [$issue, $assignee]);
        }

        DB::transaction(function () use ($issue, $data, $requestedAssigneeId): void {
            $issue->status = IssueStatus::from($data['progressStatus']);
            $issue->assignee_id = $requestedAssigneeId;
            $issue->save();
            $issue->updates()->create([
                'user_id' => auth()->id(),
                'status' => $issue->status,
                'note' => $data['progressNote'],
            ]);
        });

        $this->showProgress = false;
        $this->progressIssueId = null;
        session()->flash('status', 'Progres kendala berhasil dicatat.');
    }

    public function closeProgress(): void { $this->showProgress = false; $this->progressIssueId = null; }

    public function cancel(): void { $this->showForm = false; $this->resetForm(); }

    public function render(): mixed
    {
        $this->authorize('viewAny', Issue::class);
        $issues = Issue::query()->with(['category', 'shift', 'reporter', 'assignee', 'updates.user'])
            ->when($this->search !== '', fn (Builder $q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->dateFrom !== '', fn (Builder $q) => $q->whereDate('occurred_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn (Builder $q) => $q->whereDate('occurred_at', '<=', $this->dateTo))
            ->when($this->shiftFilter !== '', fn (Builder $q) => $q->where('shift_id', $this->shiftFilter))
            ->when($this->statusFilter !== '', fn (Builder $q) => $q->where('status', $this->statusFilter))
            ->when($this->priorityFilter !== '', fn (Builder $q) => $q->where('priority', $this->priorityFilter))
            ->latest('occurred_at')->paginate(10);

        return view('livewire.issues.index', [
            'issues' => $issues,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'shifts' => Shift::query()->where('is_active', true)->orderBy('starts_at')->get(),
            'priorities' => IssuePriority::cases(),
            'canCreate' => auth()->user()->can('create', Issue::class),
            'canEdit' => auth()->user()->isAdmin(),
            'canDelete' => auth()->user()->isAdmin(),
            'statuses' => IssueStatus::cases(),
            'activeUsers' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'progressIssue' => $this->progressIssueId ? Issue::query()->with('updates.user')->find($this->progressIssueId) : null,
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'description', 'categoryId', 'shiftId']);
        $this->priority = IssuePriority::Medium->value;
        $this->occurredAt = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }
}
