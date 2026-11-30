<x-ui.field name="name" :label="__('app.name')" wire:model="name" required maxlength="120" />
<x-ui.field name="subject" :label="__('app.subject')" wire:model="subject" required maxlength="180" />
<x-ui.field name="body" :label="__('app.body')" type="textarea" :rows="7" wire:model="body" required maxlength="12000" />
