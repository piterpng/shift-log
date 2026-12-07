<div class="mx-auto w-full max-w-7xl space-y-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Manajemen Pengguna</flux:heading>
            <flux:text class="mt-1">Atur akun, role, dan status akses tim.</flux:text>
        </div>
        <flux:button variant="primary" wire:click="create">Tambah pengguna</flux:button>
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle">{{ session('status') }}</flux:callout>
    @endif

    <flux:input wire:model.live.debounce.300ms="search" label="Cari pengguna" placeholder="Nama atau email" />

    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->role->label() }}</td>
                        <td class="px-4 py-3">
                            <flux:badge :color="$user->is_active ? 'green' : 'zinc'">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </flux:badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <flux:button size="sm" variant="ghost" wire:click="edit({{ $user->id }})">Ubah</flux:button>
                                <flux:button size="sm" variant="ghost" wire:click="toggleActive({{ $user->id }})">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:key="user-form">
            <div class="w-full max-w-xl space-y-5 rounded-2xl bg-white p-6 shadow-xl dark:bg-zinc-900">
                <div>
                    <flux:heading size="lg">{{ $editingId ? 'Ubah pengguna' : 'Tambah pengguna' }}</flux:heading>
                    <flux:text class="mt-1">Pengguna nonaktif tidak dapat masuk ke aplikasi.</flux:text>
                </div>

                @error('user') <flux:callout variant="danger">{{ $message }}</flux:callout> @enderror

                <form wire:submit="save" class="space-y-4">
                    <flux:input wire:model="name" label="Nama" required />
                    <flux:input wire:model="email" label="Email" type="email" required />
                    <flux:select wire:model="role" label="Role" required>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->value }}">{{ $roleOption->label() }}</option>
                        @endforeach
                    </flux:select>
                    <flux:input
                        wire:model="password"
                        label="{{ $editingId ? 'Kata sandi baru (opsional)' : 'Kata sandi' }}"
                        type="password"
                        :required="! $editingId"
                        autocomplete="new-password"
                    />
                    @error('name') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror
                    @error('email') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror
                    @error('password') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror

                    <div class="flex justify-end gap-2 pt-2">
                        <flux:button type="button" variant="ghost" wire:click="cancel">Batal</flux:button>
                        <flux:button type="submit" variant="primary">Simpan</flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
