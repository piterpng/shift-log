<?php

namespace App\Livewire\Dashboard;

use App\Enums\IssueStatus;
use App\Models\Handover;
use App\Models\Issue;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function render(): mixed
    {
        $todayStart = now()->startOfDay();
        $tomorrowStart = $todayStart->addDay();
        $statusCounts = Issue::query()->select('status', DB::raw('count(*) as aggregate'))
            ->groupBy('status')->pluck('aggregate', 'status');

        return view('livewire.dashboard.index', [
            'todayCount' => Issue::query()->where('occurred_at', '>=', $todayStart)
                ->where('occurred_at', '<', $tomorrowStart)->count(),
            'statusCounts' => collect(IssueStatus::cases())->mapWithKeys(
                fn (IssueStatus $status) => [$status->value => (int) ($statusCounts[$status->value] ?? 0)],
            ),
            'recentHandovers' => Handover::query()->with(['fromShift', 'toShift', 'creator'])
                ->latest('handed_over_at')->limit(5)->get(),
            'followUps' => Issue::query()->with(['shift', 'assignee'])
                ->whereIn('status', [IssueStatus::Open->value, IssueStatus::InProgress->value])
                ->orderByRaw("CASE priority WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                ->latest('occurred_at')->limit(8)->get(),
        ]);
    }
}
