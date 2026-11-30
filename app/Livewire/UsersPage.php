<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Models\AudienceGroup;
use App\Models\User;
use App\Services\DirectoryImport;
use App\Services\EntraDirectory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('components.layouts.app')]
class UsersPage extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public bool $importOpen = false;

    #[Locked]
    public bool $resetOpen = false;

    public $csv;

    public ?int $importGroup = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'learner';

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

    public function openImport(): void
    {
        Gate::authorize('manage-users');
        $this->reset('csv', 'importGroup');
        $this->resetValidation();
        $this->importOpen = true;
    }

    public function closeImport(): void
    {
        $this->reset('csv', 'importGroup', 'importOpen');
        $this->resetValidation();
    }

    public function importCsv(DirectoryImport $import): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->importOpen, 409);
        $this->validate(['csv' => 'required|file|max:512|extensions:csv,txt', 'importGroup' => 'nullable|exists:audience_groups,id']);
        $group = $this->importGroup ? AudienceGroup::findOrFail($this->importGroup) : null;
        $count = $import->save($import->csv($this->csv->getRealPath()), $group);
        $this->closeImport();
        $this->resetPage();
        session()->flash('status', __('training.imported', ['count' => $count]));
    }

    public function importEntra(EntraDirectory $directory, DirectoryImport $import): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->importOpen && $directory->enabled(), 409);
        try {
            $count = $import->save($directory->people($import));
            $this->closeImport();
            $this->resetPage();
            session()->flash('status', __('training.imported', ['count' => $count]));
        } catch (Throwable) {
            $this->addError('directory', __('training.directory_error'));
        }
    }

    public function confirmReset(): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->editing && $this->editorOpen, 409);
        $this->resetOpen = true;
    }

    public function cancelReset(): void
    {
        $this->resetOpen = false;
    }

    public function resetPassword(): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->resetOpen && $this->editing, 409);

        $password = Str::random(32);
        DB::transaction(function () use ($password) {
            $updated = User::whereKey($this->editing)->where('role', '!=', Role::Admin->value)->update([
                'password' => bcrypt($password), 'remember_token' => null, 'must_change_password' => true,
            ]);
            abort_unless($updated, 409);
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', $this->editing)->delete();
            }
        });
        $this->issuedPassword = $password;
        $this->cancelReset();
        $this->close();
        session()->flash('status', __('app.saved'));
    }

    public function render(EntraDirectory $directory)
    {
        Gate::authorize('manage-users');

        return view('livewire.users-page', ['users' => User::latest('id')->paginate(15), 'roles' => Role::cases(), 'issuedPassword' => $this->issuedPassword, 'groups' => $this->importOpen ? AudienceGroup::orderBy('name')->get() : collect(), 'directoryEnabled' => $directory->enabled()]);
    }
}
