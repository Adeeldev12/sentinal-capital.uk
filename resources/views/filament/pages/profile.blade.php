<x-filament-panels::page>
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <div class="flex justify-end mt-6">
            {{ $this->saveAction }}
        </div>
    </x-filament-panels::form>

    <x-filament-actions::modals />
</x-filament-panels::page>
