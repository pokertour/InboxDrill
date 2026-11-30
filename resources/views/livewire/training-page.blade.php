<div>
    <x-ui.heading :title="__('training.mine')" :description="__('training.mine_intro')" icon="file-text" />
    <div class="mb-6 grid grid-cols-3 gap-2 sm:gap-4">
        @foreach (['assigned' => $assigned, 'completed' => $completed, 'correct' => $correct] as $metric => $count)
            <x-ui.panel class="p-3 sm:p-5">
                <h2 class="text-xs font-bold text-muted sm:text-sm">{{ __('training.'.$metric) }}</h2>
                <p class="mt-2 text-2xl font-extrabold tabular-nums sm:text-3xl">{{ $count }}</p>
            </x-ui.panel>
        @endforeach
    </div>
    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @forelse ($enrollments as $item)
                <x-ui.record icon="file-text" :title="$item->run->title" :meta="$item->run->name.' · '.strtoupper($item->run->locale)" wire:key="lesson-{{ $item->id }}">
                    <span class="rounded-full bg-brand-soft px-2.5 py-1 text-xs font-extrabold text-brand-dark">
                        {{ __('training.'.($item->completed_at ? 'done' : ($item->started_at ? 'started' : 'pending'))) }}
                    </span>
                    <x-ui.button variant="secondary" icon="eye" wire:click="open({{ $item->id }})">{{ __('app.open') }}</x-ui.button>
                </x-ui.record>
            @empty
                <x-ui.empty icon="files" :message="__('training.empty')" />
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $enrollments->links('components.ui.pagination') }}</div>

    @if($enrollment)
        @php($lesson = $enrollment->run->lesson)
        <x-ui.modal id="training-lesson" :title="$enrollment->run->title" close="close" icon="file-text" wide>
            <div lang="{{ $enrollment->run->locale }}" class="space-y-5">
                <p class="whitespace-pre-wrap wrap-anywhere rounded-2xl bg-paper p-4 leading-relaxed">{{ $lesson['body'] }}</p>
                @if($enrollment->completed_at)
                    <x-ui.notice :warning="!$enrollment->correct">{{ __('training.'.($enrollment->correct ? 'answer_right' : 'answer_review')) }}</x-ui.notice>
                    <p class="font-extrabold">{{ $lesson['options'][$lesson['answer']] }}</p>
                    <p class="whitespace-pre-wrap wrap-anywhere leading-relaxed text-muted">{{ $lesson['explanation'] }}</p>
                @else
                    <form wire:submit="submit" class="space-y-4">
                        <fieldset class="space-y-2">
                            <legend class="mb-2 font-extrabold">{{ $lesson['question'] }}</legend>
                            @foreach ($lesson['options'] as $index => $label)
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-edge p-3 has-checked:border-brand has-checked:bg-brand-soft">
                                    <input type="radio" value="{{ $index }}" wire:model="choice" class="mt-1 size-4 shrink-0 accent-brand" required>
                                    <span class="wrap-anywhere">{{ $label }}</span>
                                </label>
                            @endforeach
                        </fieldset>
                        @error('choice') <x-ui.notice error>{{ $message }}</x-ui.notice> @enderror
                        <x-ui.button type="submit" icon="check" wire:loading.attr="disabled">{{ __('training.check_answer') }}</x-ui.button>
                    </form>
                @endif
            </div>
        </x-ui.modal>
    @endif
</div>
