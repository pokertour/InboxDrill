<?php

namespace App\Livewire;

use App\Models\AudienceGroup;
use App\Models\TrainingModule;
use App\Services\TrainingAssignment;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class ManageTrainingPage extends Component
{
    use WithPagination;

    #[Locked]
    public string $dialog = '';

    #[Locked]
    public ?int $moduleId = null;

    public string $title = '';

    public string $locale = 'fr';

    public string $body = '';

    public string $question = '';

    public array $options = ['', '', ''];

    public int $answer = 0;

    public string $explanation = '';

    public string $runName = '';

    public array $groupIds = [];

    public function edit(?int $id = null): void
    {
        Gate::authorize('manage-users');
        $this->close();
        if ($id !== null) {
            $module = TrainingModule::findOrFail($id);
            $this->moduleId = $module->id;
            $this->title = $module->title;
            $this->locale = $module->locale;
            foreach (['body', 'question', 'options', 'answer', 'explanation'] as $field) {
                $this->$field = $module->lesson[$field];
            }
        } else {
            $this->locale = app()->getLocale();
        }
        $this->dialog = 'edit';
    }

    public function prepare(int $id): void
    {
        Gate::authorize('manage-users');
        $this->close();
        $module = TrainingModule::findOrFail($id);
        $this->moduleId = $module->id;
        $this->runName = $module->title;
        $this->dialog = 'assign';
    }

    public function save(): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->dialog === 'edit', 409);
        $data = $this->validate([
            'title' => 'required|string|max:140', 'locale' => 'required|in:fr,en',
            'body' => 'required|string|max:10000', 'question' => 'required|string|max:300',
            'options' => 'required|array|list|size:3', 'options.*' => 'required|string|distinct|max:250',
            'answer' => 'required|integer|min:0|max:2', 'explanation' => 'required|string|max:3000',
        ]);
        $module = $this->moduleId ? TrainingModule::findOrFail($this->moduleId) : new TrainingModule;
        $module->fill([
            'title' => $data['title'], 'locale' => $data['locale'],
            'lesson' => collect($data)->except(['title', 'locale'])->all(),
        ])->save();
        $this->close();
        $this->resetPage();
        session()->flash('status', __('app.saved'));
    }

    public function assign(TrainingAssignment $assignment): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->dialog === 'assign', 409);
        $data = $this->validate([
            'runName' => 'required|string|max:140', 'groupIds' => 'required|array|list|min:1|max:20',
            'groupIds.*' => 'required|integer|distinct|exists:audience_groups,id',
        ]);
        $assignment->create(TrainingModule::findOrFail($this->moduleId), $data['runName'], $data['groupIds']);
        $this->close();
        session()->flash('status', __('training.assigned_notice'));
    }

    public function close(): void
    {
        $this->reset('dialog', 'moduleId', 'title', 'locale', 'body', 'question', 'options', 'answer', 'explanation', 'runName', 'groupIds');
        $this->resetValidation();
    }

    public function render()
    {
        Gate::authorize('manage-users');

        return view('livewire.manage-training-page', [
            'modules' => TrainingModule::latest('id')->paginate(12),
            'groups' => $this->dialog === 'assign' ? AudienceGroup::orderBy('name')->get(['id', 'name']) : collect(),
        ]);
    }
}
