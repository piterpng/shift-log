<?php

namespace App\Livewire\Handovers;

use App\Enums\IssueStatus;
use App\Models\Handover;
use App\Models\Issue;
use App\Models\Shift;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public bool $showForm = false;
    public string $fromShiftId = '';
    public string $toShiftId = '';
    public string $performedWork = '';
    public string $unfinishedWork = '';
    public string $handedOverAt = '';
    public array $issueIds = [];
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $shiftFilter = '';

    public function updatedDateFrom(): void { $this->validateOnly('dateFrom', ['dateFrom' => ['nullable', 'date']]); $this->resetPage(); }
    public function updatedDateTo(): void { $this->validateOnly('dateTo', ['dateTo' => ['nullable', 'date']]); $this->resetPage(); }
    public function updatedShiftFilter(): void { $this->validateOnly('shiftFilter', ['shiftFilter' => ['nullable', 'exists:shifts,id']]); $this->resetPage(); }

    public function mount(): void { $this->handedOverAt = now()->format('Y-m-d\TH:i'); }

    public function create(): void
    {
        $this->authorize('create', Handover::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('create', Handover::class);
        $data = $this->validate([
            'fromShiftId' => ['required', 'integer', Rule::exists('shifts', 'id')->where('is_active', true)],
            'toShiftId' => ['required', 'integer', 'different:fromShiftId', Rule::exists('shifts', 'id')->where('is_active', true)],
            'performedWork' => ['required', 'string', 'max:10000'],
            'unfinishedWork' => ['required', 'string', 'max:10000'],
            'handedOverAt' => ['required', 'date'],
            'issueIds' => ['array'],
            'issueIds.*' => ['integer', 'exists:issues,id'],
        ], ['toShiftId.different' => 'Shift asal dan tujuan harus berbeda.']);

        $selectedIds = $data['issueIds'] ?? [];
        $eligibleCount = Issue::query()->whereIn('id', $selectedIds)
            ->where('status', '!=', IssueStatus::Resolved->value)->count();
        if ($eligibleCount !== count($selectedIds)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'issueIds' => 'Pilih hanya kendala yang masih belum selesai.',
            ]);
        }

        DB::transaction(function () use ($data, $selectedIds): void {
            $handover = Handover::query()->create([
                'from_shift_id' => $data['fromShiftId'],
                'to_shift_id' => $data['toShiftId'],
                'performed_work' => $data['performedWork'],
                'unfinished_work' => $data['unfinishedWork'],
                'handed_over_at' => $data['handedOverAt'],
                'created_by' => auth()->id(),
            ]);
            $handover->issues()->sync($selectedIds);
        });
        $this->showForm = false;
        $this->resetForm();
        session()->flash('status', 'Catatan handover berhasil dibuat.');
    }

    public function cancel(): void { $this->showForm = false; $this->resetForm(); }

    public function render(): mixed
    {
        $this->authorize('viewAny', Handover::class);
        return view('livewire.handovers.index', [
            'handovers' => Handover::query()->with(['fromShift', 'toShift', 'creator', 'issues'])
                ->when($this->dateFrom !== '', fn ($q) => $q->whereDate('handed_over_at', '>=', $this->dateFrom))
                ->when($this->dateTo !== '', fn ($q) => $q->whereDate('handed_over_at', '<=', $this->dateTo))
                ->when($this->shiftFilter !== '', fn ($q) => $q->where(fn ($q) => $q
                    ->where('from_shift_id', $this->shiftFilter)->orWhere('to_shift_id', $this->shiftFilter)))
                ->latest('handed_over_at')->paginate(10),
            'shifts' => Shift::query()->where('is_active', true)->orderBy('starts_at')->get(),
            'issues' => Issue::query()->where('status', '!=', IssueStatus::Resolved->value)->orderBy('title')->get(),
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['fromShiftId', 'toShiftId', 'performedWork', 'unfinishedWork', 'issueIds']);
        $this->handedOverAt = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }
}
