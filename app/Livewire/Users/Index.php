<?php

namespace App\Livewire\Users;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'staff';

    public string $password = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create', User::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('update', $user);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role->value;
        $this->password = '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $user = $this->editingId ? User::query()->findOrFail($this->editingId) : null;
        $this->authorize($user ? 'update' : 'create', $user ?? User::class);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:12', 'max:255'],
        ], [
            'password.required' => 'Kata sandi wajib diisi untuk pengguna baru.',
            'password.min' => 'Kata sandi minimal 12 karakter.',
        ]);

        if ($user && $user->isAdmin() && $validated['role'] !== UserRole::Admin->value) {
            $this->ensureAnotherActiveAdminExists($user);
        }

        $user ??= new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = UserRole::from($validated['role']);
        if (filled($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        $this->showForm = false;
        $this->resetForm();
        session()->flash('status', 'Data pengguna berhasil disimpan.');
    }

    public function toggleActive(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('toggleActive', $user);

        if ($user->isAdmin() && $user->is_active) {
            $this->ensureAnotherActiveAdminExists($user);
        }

        $user->is_active = ! $user->is_active;
        $user->save();
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function render(): mixed
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->when($this->search !== '', function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password']);
        $this->role = UserRole::Staff->value;
        $this->resetValidation();
    }

    private function ensureAnotherActiveAdminExists(User $admin): void
    {
        $anotherAdminExists = User::query()
            ->where('role', UserRole::Admin->value)
            ->where('is_active', true)
            ->whereKeyNot($admin->id)
            ->exists();

        if (! $anotherAdminExists) {
            $this->addError('user', 'Harus selalu ada minimal satu admin aktif.');
            $this->showForm = true;
            $this->dispatch('user-form-error');
            throw \Illuminate\Validation\ValidationException::withMessages([
                'user' => 'Harus selalu ada minimal satu admin aktif.',
            ]);
        }
    }
}
