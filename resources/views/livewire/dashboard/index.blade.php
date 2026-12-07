<div class="mx-auto w-full max-w-7xl space-y-6 p-6">
    <div><flux:heading size="xl">Dashboard Operasional</flux:heading><flux:text class="mt-1">Ringkasan kendala dan serah terima tim.</flux:text></div>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><flux:text>Kendala hari ini</flux:text><div class="mt-2 text-3xl font-semibold">{{ $todayCount }}</div><flux:text class="mt-1">{{ now()->translatedFormat('l, d F Y') }}</flux:text></article>
        @foreach ($statusCounts as $status => $count)<article wire:key="status-{{ $status }}" class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><flux:text>{{ \App\Enums\IssueStatus::from($status)->label() }}</flux:text><div class="mt-2 text-3xl font-semibold">{{ $count }}</div></article>@endforeach
    </section>
    <section class="grid gap-6 xl:grid-cols-2">
        <article class="space-y-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><div class="flex items-center justify-between"><flux:heading size="lg">Kendala perlu tindak lanjut</flux:heading><a class="text-sm underline" href="{{ route('issues.index') }}">Semua kendala</a></div>
            @forelse ($followUps as $issue)<a wire:key="follow-{{ $issue->id }}" href="{{ route('issues.index') }}" class="flex items-start justify-between gap-3 border-t border-zinc-100 pt-3 dark:border-zinc-800"><span><span class="block font-medium">{{ $issue->title }}</span><span class="text-sm text-zinc-500">{{ $issue->shift->name }} · {{ $issue->assignee?->name ?? 'Belum ada penanggung jawab' }}</span></span><flux:badge>{{ $issue->status->label() }} · {{ $issue->priority->label() }}</flux:badge></a>@empty<p class="border-t border-zinc-100 pt-3 text-sm text-zinc-500 dark:border-zinc-800">Tidak ada kendala yang menunggu tindak lanjut.</p>@endforelse
        </article>
        <article class="space-y-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><div class="flex items-center justify-between"><flux:heading size="lg">Handover terbaru</flux:heading><a class="text-sm underline" href="{{ route('handovers.index') }}">Riwayat handover</a></div>
            @forelse ($recentHandovers as $handover)<a wire:key="recent-handover-{{ $handover->id }}" href="{{ route('handovers.index') }}" class="block border-t border-zinc-100 pt-3 dark:border-zinc-800"><span class="block font-medium">{{ $handover->fromShift->name }} → {{ $handover->toShift->name }}</span><span class="text-sm text-zinc-500">{{ $handover->handed_over_at->format('d/m/Y H:i') }} · {{ $handover->creator->name }}</span></a>@empty<p class="border-t border-zinc-100 pt-3 text-sm text-zinc-500 dark:border-zinc-800">Belum ada catatan handover.</p>@endforelse
        </article>
    </section>
</div>
