<x-filament-panels::page>
    <form wire:submit.prevent="save">
        {{ $this->settingsSchema }}

        <div class="mt-4">
            <x-filament::button type="submit">
                {{ __('filament-panels::resources/pages/edit-record.form.actions.save.label') }}
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
