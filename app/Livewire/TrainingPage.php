<?php

namespace App\Livewire;

use App\Models\TrainingEnrollment;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class TrainingPage extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $selected = null;

    public ?int $choice = null;

    public function open(int $id): void
    {
        $enrollment = $this->enrollments()->findOrFail($id);
        $this->enrollments()->whereKey($id)->whereNull('started_at')->update(['started_at' => now()]);
        $this->selected = $enrollment->id;
        $this->reset('choice');
        $this->resetValidation();
    }

    public function close(): void
    {
        $this->reset('selected', 'choice');
        $this->resetValidation();
    }

    public function submit(): void
    {
        $enrollment = $this->enrollments()->with('run')->findOrFail($this->selected);
        $this->validate(['choice' => 'required|integer|min:0|max:2']);

        $this->enrollments()->whereKey($enrollment->id)->whereNotNull('started_at')
            ->whereNull('completed_at')->update([
                'completed_at' => now(), 'correct' => $this->choice === $enrollment->run->lesson['answer'],
            ]);
        $this->reset('choice');
    }

    public function render()
    {
        $query = $this->enrollments();

        return view('livewire.training-page', [
            'enrollments' => (clone $query)->with('run')->latest('id')->paginate(12),
            'enrollment' => $this->selected ? (clone $query)->with('run')->findOrFail($this->selected) : null,
            'assigned' => (clone $query)->count(),
            'completed' => (clone $query)->whereNotNull('completed_at')->count(),
            'correct' => (clone $query)->where('correct', true)->count(),
        ]);
    }

    private function enrollments(): Builder
    {
        abort_unless(auth()->user()?->active && ! auth()->user()->must_change_password, 403);

        return TrainingEnrollment::where('user_id', auth()->id());
    }
}
