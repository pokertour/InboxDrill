@props(['icon', 'message'])

<li class="grid justify-items-center gap-3 px-4 py-12 text-center sm:py-16">
    <span class="grid size-14 place-items-center rounded-2xl bg-brand-soft text-2xl text-brand"><x-ui.icon :name="$icon" /></span>
    <p class="text-sm leading-relaxed font-bold text-muted">{{ $message }}</p>
</li>
