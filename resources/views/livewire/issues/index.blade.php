<div class="mx-auto w-full max-w-[1500px] space-y-6 px-4 py-6 sm:px-6 lg:px-10 lg:py-9">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Operasional</p><flux:heading size="xl" class="mt-1 tracking-tight">Log kendala</flux:heading><flux:text class="mt-1">Catat masalah, pantau progres, dan jaga tindak lanjut tetap jelas.</flux:text></div>
        @if ($canCreate)<flux:button variant="primary" icon="plus" wire:click="create">Catat kendala</flux:button>@endif
    </header>

    @if (session('status'))<flux:callout variant="success" icon="check-circle">{{ session('status') }}</flux:callout>@endif

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/50 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-none">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 dark:border-zinc-800 sm:flex-row sm:items-center sm:p-5">
            <label class="relative block min-w-0 flex-1"><span class="sr-only">Cari kendala berdasarkan judul</span><svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari judul kendala..." class="h-11 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-500" /></label>
            <details class="group"><summary class="flex h-11 cursor-pointer list-none items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800"><svg class="size-4 text-slate-500" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M7 12h10m-7 6h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Filter<span class="text-slate-400 transition group-open:rotate-180">⌄</span></summary>
                <div class="mt-3 grid gap-3 rounded-xl bg-slate-50 p-3 dark:bg-zinc-950 sm:grid-cols-2 lg:grid-cols-5">
                    <flux:input wire:model.live="dateFrom" label="Dari tanggal" type="date" />
                    <flux:input wire:model.live="dateTo" label="Sampai tanggal" type="date" />
                    <flux:select wire:model.live="shiftFilter" label="Shift"><option value="">Semua shift</option>@foreach ($shifts as $shift)<option value="{{ $shift->id }}">{{ $shift->name }}</option>@endforeach</flux:select>
                    <flux:select wire:model.live="statusFilter" label="Status"><option value="">Semua status</option>@foreach ($statuses as $statusOption)<option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>@endforeach</flux:select>
                    <flux:select wire:model.live="priorityFilter" label="Prioritas"><option value="">Semua prioritas</option>@foreach ($priorities as $priorityOption)<option value="{{ $priorityOption->value }}">{{ $priorityOption->label() }}</option>@endforeach</flux:select>
                </div>
            </details>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-zinc-800">
            @forelse ($issues as $issue)
                @php($statusTone = match ($issue->status->value) { 'open' => 'bg-amber-50 text-amber-700 ring-amber-600/15 dark:bg-amber-950/50 dark:text-amber-300', 'in_progress' => 'bg-sky-50 text-sky-700 ring-sky-600/15 dark:bg-sky-950/50 dark:text-sky-300', default => 'bg-emerald-50 text-emerald-700 ring-emerald-600/15 dark:bg-emerald-950/50 dark:text-emerald-300' })
                @php($priorityTone = match ($issue->priority->value) { 'critical' => 'bg-rose-50 text-rose-700 ring-rose-600/15 dark:bg-rose-950/50 dark:text-rose-300', 'high' => 'bg-orange-50 text-orange-700 ring-orange-600/15 dark:bg-orange-950/50 dark:text-orange-300', default => 'bg-slate-100 text-slate-600 ring-slate-500/10 dark:bg-zinc-800 dark:text-zinc-300' })
                <article wire:key="issue-{{ $issue->id }}" class="p-4 transition hover:bg-slate-50/70 dark:hover:bg-zinc-800/30 sm:p-5 lg:px-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">{{ $issue->title }}</h2><span class="rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset {{ $statusTone }}">{{ $issue->status->label() }}</span><span class="rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset {{ $priorityTone }}">{{ $issue->priority->label() }}</span></div>
                            <details class="mt-2 max-w-4xl text-sm text-slate-500 dark:text-zinc-400"><summary class="w-fit cursor-pointer select-none hover:text-indigo-600 dark:hover:text-indigo-400">Lihat deskripsi</summary><p class="mt-2 whitespace-pre-line leading-6">{{ $issue->description }}</p></details>
                            <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-zinc-400"><span class="inline-flex items-center gap-1.5"><flux:icon name="tag" class="size-3.5" />{{ $issue->category->name }}</span><span class="inline-flex items-center gap-1.5"><flux:icon name="clock" class="size-3.5" />{{ $issue->occurred_at->format('d M Y, H:i') }}</span><span>{{ $issue->shift->name }} · dilaporkan {{ $issue->reporter->name }}</span><span>Penanggung jawab: {{ $issue->assignee?->name ?? 'Belum ditentukan' }}</span></div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3 dark:border-zinc-800 lg:border-0 lg:pt-0">
                            <flux:button size="sm" variant="filled" icon="arrow-trending-up" wire:click="openProgress({{ $issue->id }})">Progres</flux:button>
                            @if ($canEdit)<flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="edit({{ $issue->id }})">Ubah</flux:button>@endif
                            @if ($canDelete)<flux:button size="sm" variant="ghost" icon="archive-box" wire:click="delete({{ $issue->id }})" wire:confirm="Arsipkan kendala ini?">Arsipkan</flux:button>@endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="px-5 py-14 text-center"><span class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400"><flux:icon name="magnifying-glass" class="size-5" /></span><p class="mt-3 text-sm font-semibold text-slate-700 dark:text-zinc-200">Tidak ada kendala ditemukan</p><p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Coba ubah filter atau catat kendala baru.</p></div>
            @endforelse
        </div>
        @if ($issues->hasPages())<div class="border-t border-slate-100 px-4 py-3 dark:border-zinc-800 sm:px-6">{{ $issues->links() }}</div>@endif
    </section>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:key="issue-form"><div class="max-h-[92vh] w-full max-w-2xl space-y-5 overflow-y-auto rounded-t-2xl bg-white p-5 shadow-2xl dark:bg-zinc-900 sm:rounded-2xl sm:p-7">
            <div><p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Log kendala</p><flux:heading size="lg" class="mt-1">{{ $editingId ? 'Ubah kendala' : 'Catat kendala baru' }}</flux:heading><flux:text class="mt-1">Lengkapi informasi agar shift lain dapat menindaklanjuti.</flux:text></div>
            <form wire:submit="save" class="space-y-4">
                <flux:input wire:model="title" label="Judul kendala" placeholder="Contoh: Mesin packing berhenti" required />@error('title')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
                <flux:textarea wire:model="description" label="Deskripsi" placeholder="Jelaskan dampak dan kondisi yang ditemukan" rows="4" required />@error('description')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
                <div class="grid gap-4 sm:grid-cols-2"><flux:select wire:model="categoryId" label="Kategori" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</flux:select><flux:select wire:model="priority" label="Prioritas" required>@foreach ($priorities as $item)<option value="{{ $item->value }}">{{ $item->label() }}</option>@endforeach</flux:select>
                    <flux:input wire:model="occurredAt" label="Tanggal dan waktu kejadian" type="datetime-local" required /><flux:select wire:model="shiftId" label="Shift pelapor" required><option value="">Pilih shift</option>@foreach ($shifts as $shift)<option value="{{ $shift->id }}">{{ $shift->name }} ({{ substr($shift->starts_at, 0, 5) }}–{{ substr($shift->ends_at, 0, 5) }})</option>@endforeach</flux:select></div>
                @error('categoryId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('priority')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('occurredAt')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('shiftId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 dark:border-zinc-800"><flux:button type="button" variant="ghost" wire:click="cancel">Batal</flux:button><flux:button type="submit" variant="primary">Simpan kendala</flux:button></div>
            </form>
        </div></div>
    @endif

    @if ($showProgress && $progressIssue)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 p-0 backdrop-blur-sm sm:items-center sm:p-4"><div class="max-h-[92vh] w-full max-w-2xl space-y-5 overflow-y-auto rounded-t-2xl bg-white p-5 shadow-2xl dark:bg-zinc-900 sm:rounded-2xl sm:p-7">
            <div><p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Monitoring kendala</p><flux:heading size="lg" class="mt-1">{{ $progressIssue->title }}</flux:heading><flux:text class="mt-1">Perbarui status dan tambahkan catatan tindak lanjut.</flux:text></div>
            <section class="rounded-xl bg-slate-50 p-4 dark:bg-zinc-950"><h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Riwayat progres</h3><div class="mt-3 max-h-48 space-y-3 overflow-y-auto">@forelse ($progressIssue->updates->sortByDesc('created_at') as $update)<div class="relative border-l-2 border-indigo-200 pl-3 dark:border-indigo-900"><div class="flex flex-wrap justify-between gap-x-3 text-xs"><span class="font-semibold text-slate-800 dark:text-zinc-200">{{ $update->status->label() }} · {{ $update->user->name }}</span><time class="text-slate-500 dark:text-zinc-400">{{ $update->created_at->format('d M Y, H:i') }}</time></div><p class="mt-1 whitespace-pre-line text-sm text-slate-600 dark:text-zinc-300">{{ $update->note }}</p></div>@empty<p class="text-sm text-slate-500">Belum ada riwayat progres.</p>@endforelse</div></section>
            <form wire:submit="saveProgress" class="space-y-4"><div class="grid gap-4 sm:grid-cols-2"><flux:select wire:model="progressStatus" label="Status"><option value="open">Open</option><option value="in_progress">In Progress</option><option value="resolved">Resolved</option></flux:select>
                    @if (auth()->user()->isAdmin())<flux:select wire:model="assigneeId" label="Penanggung jawab"><option value="">Belum ditentukan</option>@foreach ($activeUsers as $activeUser)<option value="{{ $activeUser->id }}">{{ $activeUser->name }}</option>@endforeach</flux:select>@else<flux:select wire:model="assigneeId" label="Penanggung jawab"><option value="{{ $progressIssue->assignee_id }}">{{ $progressIssue->assignee?->name ?? 'Belum ditentukan' }}</option>@if ($progressIssue->assignee_id !== auth()->id())<option value="{{ auth()->id() }}">Tugaskan kepada saya</option>@endif</flux:select>@endif</div>
                @error('progressStatus')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('assigneeId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror<flux:textarea wire:model="progressNote" label="Catatan tindak lanjut" placeholder="Apa yang sudah dicoba atau langkah berikutnya?" rows="3" required />@error('progressNote')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 dark:border-zinc-800"><flux:button type="button" variant="ghost" wire:click="closeProgress">Tutup</flux:button><flux:button type="submit" variant="primary">Simpan progres</flux:button></div>
            </form>
        </div></div>
    @endif
</div>
