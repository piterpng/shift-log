<div class="mx-auto w-full max-w-7xl space-y-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><flux:heading size="xl">Log Kendala</flux:heading><flux:text class="mt-1">Catat dan telusuri kendala operasional.</flux:text></div>
        @if ($canCreate)<flux:button variant="primary" wire:click="create">Catat kendala</flux:button>@endif
    </div>
    @if (session('status'))<flux:callout variant="success" icon="check-circle">{{ session('status') }}</flux:callout>@endif
    <flux:input wire:model.live.debounce.300ms="search" label="Cari kendala" placeholder="Judul kendala" />
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <flux:input wire:model.live="dateFrom" label="Dari tanggal" type="date" />
        <flux:input wire:model.live="dateTo" label="Sampai tanggal" type="date" />
        <flux:select wire:model.live="shiftFilter" label="Shift"><option value="">Semua shift</option>@foreach ($shifts as $shift)<option value="{{ $shift->id }}">{{ $shift->name }}</option>@endforeach</flux:select>
        <flux:select wire:model.live="statusFilter" label="Status"><option value="">Semua status</option>@foreach ($statuses as $statusOption)<option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>@endforeach</flux:select>
        <flux:select wire:model.live="priorityFilter" label="Prioritas"><option value="">Semua prioritas</option>@foreach ($priorities as $priorityOption)<option value="{{ $priorityOption->value }}">{{ $priorityOption->label() }}</option>@endforeach</flux:select>
    </div>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm"><thead class="bg-zinc-50 dark:bg-zinc-900"><tr>
            <th class="px-4 py-3">Kendala</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Prioritas</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Shift / Pelapor</th><th class="px-4 py-3">Kejadian</th><th class="px-4 py-3 text-right">Aksi</th>
        </tr></thead><tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
        @forelse ($issues as $issue)<tr wire:key="issue-{{ $issue->id }}">
            <td class="px-4 py-3"><div class="font-medium">{{ $issue->title }}</div><details class="max-w-sm text-zinc-500"><summary class="cursor-pointer truncate">Lihat deskripsi</summary><p class="mt-1 whitespace-pre-line">{{ $issue->description }}</p></details></td>
            <td class="px-4 py-3">{{ $issue->category->name }}</td><td class="px-4 py-3">{{ $issue->priority->label() }}</td>
            <td class="px-4 py-3"><flux:badge>{{ $issue->status->label() }}</flux:badge></td>
            <td class="px-4 py-3">{{ $issue->shift->name }}<div class="text-zinc-500">{{ $issue->reporter->name }}</div></td>
            <td class="whitespace-nowrap px-4 py-3">{{ $issue->occurred_at->format('d/m/Y H:i') }}</td>
            <td class="whitespace-nowrap px-4 py-3 text-right"><div class="flex justify-end gap-1"><flux:button size="sm" variant="ghost" wire:click="openProgress({{ $issue->id }})">Progres</flux:button>@if ($canEdit)<flux:button size="sm" variant="ghost" wire:click="edit({{ $issue->id }})">Ubah</flux:button>@endif @if ($canDelete)<flux:button size="sm" variant="ghost" wire:click="delete({{ $issue->id }})" wire:confirm="Arsipkan kendala ini?">Arsipkan</flux:button>@endif</div></td>
        </tr>@empty<tr><td colspan="7" class="px-4 py-8 text-center text-zinc-500">Belum ada kendala.</td></tr>@endforelse
        </tbody></table>
    </div>
    {{ $issues->links() }}
    @if ($showForm)<div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"><div class="my-auto w-full max-w-2xl space-y-5 rounded-2xl bg-white p-6 shadow-xl dark:bg-zinc-900">
        <flux:heading size="lg">{{ $editingId ? 'Ubah kendala' : 'Catat kendala' }}</flux:heading>
        <form wire:submit="save" class="space-y-4">
            <flux:input wire:model="title" label="Judul" required />@error('title')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
            <flux:textarea wire:model="description" label="Deskripsi" rows="4" required />@error('description')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
            <div class="grid gap-4 sm:grid-cols-2"><flux:select wire:model="categoryId" label="Kategori" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</flux:select>
            <flux:select wire:model="priority" label="Prioritas" required>@foreach ($priorities as $item)<option value="{{ $item->value }}">{{ $item->label() }}</option>@endforeach</flux:select>
            <flux:input wire:model="occurredAt" label="Tanggal dan waktu kejadian" type="datetime-local" required />
            <flux:select wire:model="shiftId" label="Shift" required><option value="">Pilih shift</option>@foreach ($shifts as $shift)<option value="{{ $shift->id }}">{{ $shift->name }} ({{ substr($shift->starts_at, 0, 5) }}–{{ substr($shift->ends_at, 0, 5) }})</option>@endforeach</flux:select></div>
            @error('categoryId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('priority')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('occurredAt')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('shiftId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
            <div class="flex justify-end gap-2"><flux:button type="button" variant="ghost" wire:click="cancel">Batal</flux:button><flux:button type="submit" variant="primary">Simpan</flux:button></div>
        </form>
    </div></div>@endif
    @if ($showProgress && $progressIssue)<div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"><div class="my-auto w-full max-w-2xl space-y-5 rounded-2xl bg-white p-6 shadow-xl dark:bg-zinc-900">
        <div><flux:heading size="lg">Progres: {{ $progressIssue->title }}</flux:heading><flux:text class="mt-1">Riwayat perubahan status dan tindak lanjut.</flux:text></div>
        <div class="max-h-48 space-y-3 overflow-y-auto rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">@forelse ($progressIssue->updates->sortByDesc('created_at') as $update)<div class="border-b border-zinc-200 pb-2 last:border-0 dark:border-zinc-700"><div class="flex justify-between gap-3 text-sm font-medium"><span>{{ $update->status->label() }} · {{ $update->user->name }}</span><span class="text-zinc-500">{{ $update->created_at->format('d/m/Y H:i') }}</span></div><p class="mt-1 whitespace-pre-line text-sm">{{ $update->note }}</p></div>@empty<p class="text-sm text-zinc-500">Belum ada riwayat progres.</p>@endforelse</div>
        <form wire:submit="saveProgress" class="space-y-4"><div class="grid gap-4 sm:grid-cols-2"><flux:select wire:model="progressStatus" label="Status"><option value="open">Open</option><option value="in_progress">In Progress</option><option value="resolved">Resolved</option></flux:select>
            @if (auth()->user()->isAdmin())<flux:select wire:model="assigneeId" label="Penanggung jawab"><option value="">Belum ditentukan</option>@foreach ($activeUsers as $activeUser)<option value="{{ $activeUser->id }}">{{ $activeUser->name }}</option>@endforeach</flux:select>
            @else<flux:select wire:model="assigneeId" label="Penanggung jawab"><option value="{{ $progressIssue->assignee_id }}">{{ $progressIssue->assignee?->name ?? 'Belum ditentukan' }}</option>@if ($progressIssue->assignee_id !== auth()->id())<option value="{{ auth()->id() }}">Tugaskan kepada saya</option>@endif</flux:select>@endif
        </div>@error('progressStatus')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror @error('assigneeId')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
        <flux:textarea wire:model="progressNote" label="Catatan tindak lanjut" rows="3" required />@error('progressNote')<flux:text class="text-red-600">{{ $message }}</flux:text>@enderror
        <div class="flex justify-end gap-2"><flux:button type="button" variant="ghost" wire:click="closeProgress">Tutup</flux:button><flux:button type="submit" variant="primary">Simpan progres</flux:button></div></form>
    </div></div>@endif
</div>
