@props(['dark' => false])

<span {{ $attributes->class(['inline-flex items-center gap-3']) }}>
    <span class="grid size-10 shrink-0 place-items-center rounded-[.85rem] bg-linear-to-br from-indigo-400 to-brand text-white shadow-lg shadow-indigo-950/20">
        <x-ui.icon name="paper-plane-tilt" class="text-[1.35rem]" />
    </span>
    <span @class(['text-[1.3rem] font-extrabold tracking-[-.055em]', 'text-white' => $dark, 'text-ink' => !$dark])>InboxDrill</span>
</span>
