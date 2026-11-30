<?php

namespace App\Livewire;

use App\Models\MessageTemplate;
use App\Services\TemplateAssistant;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Layout('components.layouts.app')]
class TemplatesPage extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $editing = null;

    #[Locked]
    public bool $editorOpen = false;

    #[Locked]
    public bool $confirmDelete = false;

    public string $name = '';

    public string $subject = '';

    public string $body = '';

    public string $brief = '';

    public function open(?int $id = null): void
    {
        if ($id === null) {
            Gate::authorize('edit-workspace');
        }

        $this->close();
        $this->editing = $id;

        if ($id !== null) {
            $template = MessageTemplate::findOrFail($id);
            $this->name = $template->name;
            $this->subject = $template->subject;
            $this->body = $template->body;
        }

        $this->editorOpen = true;
    }

    public function close(): void
    {
        $this->reset('editing', 'editorOpen', 'confirmDelete', 'name', 'subject', 'body', 'brief');
        $this->resetValidation();
    }

    public function save(): void
    {
        Gate::authorize('edit-workspace');
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'subject' => ['required', 'string', 'max:180', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:12000',
        ]);

        $template = $this->editing === null ? new MessageTemplate : MessageTemplate::findOrFail($this->editing);
        $template->fill($data)->save();
        $this->close();
        $this->resetPage();
        session()->flash('status', __('app.saved'));
    }

    public function askDelete(): void
    {
        Gate::authorize('edit-workspace');
        abort_unless($this->editing !== null, 404);
        $this->confirmDelete = true;
    }

    public function cancelDelete(): void
    {
        $this->confirmDelete = false;
    }

    public function delete(): void
    {
        Gate::authorize('edit-workspace');
        abort_unless($this->confirmDelete && $this->editing !== null, 409);
        MessageTemplate::findOrFail($this->editing)->delete();
        $this->close();
        $this->resetPage();
        session()->flash('status', __('app.deleted'));
    }

    public function generate(TemplateAssistant $assistant): void
    {
        Gate::authorize('edit-workspace');
        abort_unless($assistant->enabled(), 404);
        $data = $this->validate(['brief' => 'required|string|min:10|max:2000']);
        $this->resetValidation('brief');

        if (RateLimiter::tooManyAttempts('ai:'.auth()->id(), 5)) {
            $this->addError('brief', __('app.ai_limited'));

            return;
        }

        RateLimiter::hit('ai:'.auth()->id(), 60);

        try {
            $draft = $assistant->draft($data['brief'], app()->getLocale());
            $this->subject = $draft['subject'];
            $this->body = $draft['body'];
        } catch (Throwable) {
            $this->addError('brief', __('app.ai_error'));
        }
    }

    public function render(TemplateAssistant $assistant)
    {
        Gate::authorize('view-workspace');

        return view('livewire.templates-page', [
            'templates' => MessageTemplate::latest('id')->paginate(12),
            'aiEnabled' => $assistant->enabled(),
        ]);
    }
}
