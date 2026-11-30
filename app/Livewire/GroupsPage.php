<?php

namespace App\Livewire;

use App\Models\AudienceGroup;
use App\Models\User;
use App\Services\DirectoryImport;
use App\Services\EntraDirectory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Layout('components.layouts.app')]
class GroupsPage extends Component
{
    use WithPagination;

    #[Locked]
    public bool $open = false;

    #[Locked]
    public ?int $groupId = null;

    public string $name = '';

    public string $entra = '';

    public string $members = '';

    public function edit(?int $id = null): void
    {
        Gate::authorize('manage-users');
        $this->reset('groupId', 'name', 'entra', 'members');
        $this->resetValidation();
        if ($id) {
            $group = AudienceGroup::findOrFail($id);
            $this->groupId = $group->id;
            $this->name = $group->name;
            $this->entra = $group->entra_group_id ?? '';
            $this->members = $group->users()->wherePivot('source', 'manual')->orderBy('users.email')->pluck('users.email')->implode("\n");
        }
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->open, 409);
        $this->entra = Str::lower(trim($this->entra));
        $data = $this->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('audience_groups')->ignore($this->groupId)],
            'entra' => ['nullable', 'uuid', Rule::unique('audience_groups', 'entra_group_id')->ignore($this->groupId)],
            'members' => 'nullable|string|max:30000',
        ]);
        $emails = collect(preg_split('/[\r\n,;]+/', $this->members))
            ->map(fn ($email) => Str::lower(trim($email)))->filter()->unique()->values();
        if ($emails->count() > DirectoryImport::LIMIT) {
            $this->addError('members', __('training.unknown_members'));

            return;
        }
        $ids = User::whereIn('email', $emails)->pluck('id');
        if ($ids->count() !== $emails->count()) {
            $this->addError('members', __('training.unknown_members'));

            return;
        }

        DB::transaction(function () use ($data, $ids) {
            $group = $this->groupId ? AudienceGroup::lockForUpdate()->findOrFail($this->groupId) : new AudienceGroup;
            $entra = $data['entra'] ?: null;
            if ($group->exists && $group->entra_group_id !== $entra) {
                $group->users()->wherePivot('source', 'entra')->detach();
            }
            $group->fill(['name' => $data['name'], 'entra_group_id' => $entra])->save();
            DB::table('audience_group_user')->where('audience_group_id', $group->id)->where('source', 'manual')->delete();
            foreach ($ids->chunk(250) as $chunk) {
                $group->users()->attach($chunk->all(), ['source' => 'manual']);
            }
        });

        $this->close();
        session()->flash('status', __('app.saved'));
    }

    public function sync(int $id, EntraDirectory $directory, DirectoryImport $import): void
    {
        Gate::authorize('manage-users');
        $group = AudienceGroup::findOrFail($id);
        abort_unless($directory->enabled() && $group->entra_group_id, 404);
        try {
            $count = Cache::lock('entra-group-import:'.$group->id, 60)->get(
                fn () => $import->save($directory->people($import, $group->entra_group_id), $group, synchronize: true),
            );
            if ($count === false) {
                $this->addError('sync', __('training.import_running'));

                return;
            }
            session()->flash('status', __('training.imported', ['count' => $count]));
        } catch (Throwable) {
            $this->addError('sync', __('training.directory_error'));
        }
    }

    public function render(EntraDirectory $directory)
    {
        Gate::authorize('manage-users');

        return view('livewire.groups-page', [
            'groups' => AudienceGroup::latest('id')->paginate(12), 'directoryEnabled' => $directory->enabled(),
        ]);
    }
}
