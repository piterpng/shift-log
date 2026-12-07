<div class="mx-auto w-full max-w-[1500px] space-y-7 px-4 py-6 sm:px-6 lg:px-10 lg:py-9">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            <flux:heading size="xl" class="mt-1 tracking-tight">Dashboard operasional</flux:heading>
            <flux:text class="mt-1">Pantau kendala dan aktivitas pergantian shift hari ini.</flux:text>
        </div>
        <div class="flex gap-2">
            <flux:button href="{{ route('handovers.index') }}" wire:navigate icon="arrow-path-rounded-square" variant="ghost">Riwayat handover</flux:button>
            <flux:button href="{{ route('issues.index') }}" wire:navigate icon="plus" variant="primary">Catat kendala</flux:button>
        </div>
    </header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan kendala">
        <article class="relative overflow-hidden rounded-2xl border border-indigo-100 bg-white p-5 shadow-sm shadow-slate-200/50 dark:border-indigo-950 dark:bg-zinc-900 dark:shadow-none">
            <div class="flex items-start justify-between"><div><p class="text-sm font-medium text-slate-500 dark:text-zinc-400">Kendala hari ini</p><p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $todayCount }}</p></div><span class="flex size-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/70 dark:text-indigo-300"><flux:icon name="clipboard-document-list" class="size-5" /></span></div>
            <p class="mt-4 text-xs text-slate-500 dark:text-zinc-400">Berdasarkan waktu kejadian</p><div class="absolute inset-x-0 bottom-0 h-1 bg-indigo-500"></div>
        </article>
        @foreach ($statusCounts as $status => $count)
            @php($statusEnum = \App\Enums\IssueStatus::from($status))
            @php($tone = match ($status) { 'open' => ['bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300', 'bg-amber-400'], 'in_progress' => ['bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300', 'bg-sky-500'], default => ['bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300', 'bg-emerald-500'] })
            <article wire:key="status-{{ $status }}" class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/50 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-none">
                <div class="flex items-start justify-between"><div><p class="text-sm font-medium text-slate-500 dark:text-zinc-400">{{ $statusEnum->label() }}</p><p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $count }}</p></div><span class="flex size-11 items-center justify-center rounded-xl {{ $tone[0] }}"><span class="size-2.5 rounded-full {{ $tone[1] }}"></span></span></div>
                <p class="mt-4 text-xs text-slate-500 dark:text-zinc-400">Kendala tercatat</p><div class="absolute inset-x-0 bottom-0 h-1 {{ $tone[1] }}"></div>
            </article>
        @endforeach
    </section>

    <section class="grid gap-5 xl:grid-cols-[1.15fr_.85fr]">
        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/50 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-none">
            <header class="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-zinc-800 sm:px-6">
                <div><flux:heading size="lg">Perlu tindak lanjut</flux:heading><flux:text class="mt-0.5">Kendala yang masih terbuka</flux:text></div>
                <a class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400" href="{{ route('issues.index') }}" wire:navigate>Lihat semua <span aria-hidden="true">→</span></a>
            </header>
            <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                @forelse ($followUps as $issue)
                    @php($priorityTone = match ($issue->priority->value) { 'critical' => 'bg-rose-50 text-rose-700 ring-rose-600/15 dark:bg-rose-950/50 dark:text-rose-300', 'high' => 'bg-orange-50 text-orange-700 ring-orange-600/15 dark:bg-orange-950/50 dark:text-orange-300', default => 'bg-slate-100 text-slate-600 ring-slate-500/10 dark:bg-zinc-800 dark:text-zinc-300' })
                    <a wire:key="follow-{{ $issue->id }}" href="{{ route('issues.index') }}" wire:navigate class="flex items-start justify-between gap-3 px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-zinc-800/60 sm:px-6">
                        <div class="min-w-0"><div class="truncate text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ $issue->title }}</div><div class="mt-1 flex flex-wrap gap-x-2 text-xs text-slate-500 dark:text-zinc-400"><span>{{ $issue->shift->name }}</span><span>·</span><span>{{ $issue->assignee?->name ?? 'Belum ditugaskan' }}</span></div></div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset {{ $priorityTone }}">{{ $issue->priority->label() }}</span>
                    </a>
                @empty
                    <div class="px-5 py-12 text-center sm:px-6"><span class="mx-auto flex size-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400"><flux:icon name="check" class="size-6" /></span><p class="mt-3 text-sm font-medium text-slate-700 dark:text-zinc-200">Semua kendala tertangani</p><p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Belum ada kendala yang menunggu tindak lanjut.</p></div>
                @endforelse
            </div>
        </article>

        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/50 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-none">
            <header class="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-zinc-800 sm:px-6"><div><flux:heading size="lg">Handover terbaru</flux:heading><flux:text class="mt-0.5">Aktivitas serah terima shift</flux:text></div><a class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400" href="{{ route('handovers.index') }}" wire:navigate>Riwayat <span aria-hidden="true">→</span></a></header>
            <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                @forelse ($recentHandovers as $handover)
                    <a wire:key="recent-handover-{{ $handover->id }}" href="{{ route('handovers.index') }}" wire:navigate class="flex gap-3 px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-zinc-800/60 sm:px-6">
                        <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-950/50 dark:text-violet-300"><flux:icon name="arrow-path-rounded-square" class="size-4" /></span>
                        <span class="min-w-0"><span class="block text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ $handover->fromShift->name }} <span class="px-1 text-slate-400">→</span> {{ $handover->toShift->name }}</span><span class="mt-1 block text-xs text-slate-500 dark:text-zinc-400">{{ $handover->handed_over_at->format('d M Y, H:i') }} · {{ $handover->creator->name }}</span></span>
                    </a>
                @empty
                    <div class="px-5 py-12 text-center sm:px-6"><span class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400"><flux:icon name="clock" class="size-5" /></span><p class="mt-3 text-sm font-medium text-slate-700 dark:text-zinc-200">Belum ada handover</p><p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Catatan shift terbaru akan muncul di sini.</p></div>
                @endforelse
            </div>
        </article>
    </section>
</div>
