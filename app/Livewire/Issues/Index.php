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
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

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
    public array $photos = [];
    public array $photoReplacements = [];
    public array $removedPhotoIds = [];
    public string $archiveFilter = 'active';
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
    public function updatedArchiveFilter(): void { $this->resetPage(); }

    public function removePendingPhoto(int $index): void
    {
        if (array_key_exists($index, $this->photos)) {
            unset($this->photos[$index]);
            $this->photos = array_values($this->photos);
        }
    }

    public function togglePhotoRemoval(int $photoId): void
    {
        $issue = Issue::query()->findOrFail($this->editingId);
        $this->authorize('update', $issue);
        abort_unless($issue->photos()->whereKey($photoId)->exists(), 404);

        if (in_array($photoId, $this->removedPhotoIds)) {
            $this->removedPhotoIds = array_values(array_diff($this->removedPhotoIds, [$photoId]));
        } else {
            $this->removedPhotoIds[] = $photoId;
        }
    }

    public function clearPhotoReplacement(int $photoId): void
    {
        unset($this->photoReplacements[$photoId]);
    }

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
        $this->photos = [];
        $this->photoReplacements = [];
        $this->removedPhotoIds = [];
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
            'photos' => ['sometimes', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photoReplacements' => ['sometimes', 'array'],
            'photoReplacements.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'removedPhotoIds' => ['sometimes', 'array'],
            'removedPhotoIds.*' => ['integer', 'distinct', Rule::exists('issue_photos', 'id')->where('issue_id', $issue?->id ?? 0)],
        ]);

        $remainingExistingPhotos = $issue
            ? $issue->photos()->count() - count($validated['removedPhotoIds'] ?? [])
            : 0;
        if ($remainingExistingPhotos + count($validated['photos'] ?? []) > 5) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'photos' => 'Jumlah foto kendala maksimal lima. Hapus foto lama atau batalkan sebagian foto baru.',
            ]);
        }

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
        $oldPhotoPaths = [];
        DB::transaction(function () use ($issue, $isNew, $validated, &$oldPhotoPaths): void {
            $issue->save();
            foreach ($validated['photos'] ?? [] as $photo) {
                $path = $photo->store('issues/'.$issue->id, 'local');
                $issue->photos()->create(['path' => $path]);
            }
            foreach ($validated['photoReplacements'] ?? [] as $photoId => $replacement) {
                if (! $replacement || in_array((int) $photoId, $validated['removedPhotoIds'] ?? [])) {
                    continue;
                }
                $photoRecord = $issue->photos()->whereKey($photoId)->firstOrFail();
                $oldPhotoPaths[] = $photoRecord->path;
                $photoRecord->update(['path' => $replacement->store('issues/'.$issue->id, 'local')]);
            }
            foreach ($validated['removedPhotoIds'] ?? [] as $photoId) {
                $photoRecord = $issue->photos()->whereKey($photoId)->firstOrFail();
                $oldPhotoPaths[] = $photoRecord->path;
                $photoRecord->delete();
            }
            if ($isNew) {
                $issue->updates()->create([
                    'user_id' => auth()->id(),
                    'status' => IssueStatus::Open,
                    'note' => 'Kendala dibuat.',
                ]);
            }
        });
        foreach ($oldPhotoPaths as $path) {
            Storage::disk('local')->delete($path);
        }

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

    public function restore(int $issueId): void
    {
        $issue = Issue::query()->withTrashed()->findOrFail($issueId);
        $this->authorize('restore', $issue);
        $issue->restore();
        session()->flash('status', 'Kendala berhasil dipulihkan dari arsip.');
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
        $issueQuery = Issue::query()->when($this->archiveFilter === 'archived', fn (Builder $query) => $query->withTrashed()->whereNotNull('deleted_at'));
        $issues = $issueQuery->with(['category', 'shift', 'reporter', 'assignee', 'updates.user', 'photos'])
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
            'editingIssue' => $this->editingId ? Issue::query()->with('photos')->find($this->editingId) : null,
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'description', 'categoryId', 'shiftId', 'photos', 'photoReplacements', 'removedPhotoIds']);
        $this->priority = IssuePriority::Medium->value;
        $this->occurredAt = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }
}
