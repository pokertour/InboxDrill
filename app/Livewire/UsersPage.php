<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class UsersPage extends Component
{
    use WithPagination;

    public string $name = '';

    public string $email = '';

    public string $role = 'viewer';

    #[Locked]
    public ?int $editing = null;

    public bool $active = true;

    protected ?string $issuedPassword = null;

    #[Locked]
    public bool $editorOpen = false;

    public function create(): void
    {
        Gate::authorize('manage-users');
        $this->reset('name', 'email', 'role', 'active', 'editing');
        $this->resetValidation();
        $this->editorOpen = true;
    }

    public function edit(int $id): void
    {
        Gate::authorize('manage-users');
        $user = User::findOrFail($id);
        abort_if($user->role === Role::Admin, 403);
        $this->resetValidation();
        $this->editing = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role->value;
        $this->active = $user->active;
        $this->editorOpen = true;
    }

    public function close(): void
    {
        $this->editorOpen = false;
    }

    public function save(): void
    {
        Gate::authorize('manage-users');
        $this->email = Str::lower(trim($this->email));
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email:rfc', 'max:254', Rule::unique('users')->ignore($this->editing)],
            'role' => ['required', Rule::enum(Role::class)],
            'active' => 'boolean',
        ]);

        if ($data['role'] === Role::Admin->value) {
            $data['active'] = true;
        }

        if ($this->editing !== null) {
            $updated = User::query()->whereKey($this->editing)->where('role', '!=', Role::Admin->value)->update($data);
            abort_unless($updated, 409);
        } else {
            $password = Str::random(32);
            $user = new User($data + ['password' => $password]);
            $user->role = Role::from($data['role']);
            $user->active = $data['active'];
            $user->must_change_password = true;
            $user->save();
            $this->issuedPassword = $password;
        }

        $this->close();
        $this->resetPage();
        session()->flash('status', __('app.saved'));
    }

    public function render()
    {
        Gate::authorize('manage-users');

        return view('livewire.users-page', ['users' => User::latest('id')->paginate(15), 'roles' => Role::cases(), 'issuedPassword' => $this->issuedPassword]);
    }
}
