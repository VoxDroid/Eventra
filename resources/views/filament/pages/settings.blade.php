<x-filament-panels::page>
    <form wire:submit.prevent="save" class="space-y-6">
        {{ $this->settingsSchema }}

        <div style="margin-top: 1rem;">
            <x-filament::section>
                <x-slot name="heading">Database Operations</x-slot>
                <x-slot name="description">Run export, import, reset, and maintenance commands directly from settings.</x-slot>

                <div style="display: grid; gap: 0.9rem;">
                    <x-filament::fieldset label="Import SQL File">
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="file"
                                wire:model="importUpload"
                                accept=".sql,.txt"
                            />
                        </x-filament::input.wrapper>

                        <label style="margin-top: 0.75rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <x-filament::input.checkbox wire:model.live="importWithReset" />
                            <span>Reset database before import</span>
                        </label>

                        @if($importWithReset)
                            <div style="margin-top: 0.75rem;">
                                <x-filament::input.wrapper>
                                    <x-filament::input
                                        type="text"
                                        wire:model.live="importConfirmation"
                                        placeholder="Type IMPORT"
                                    />
                                </x-filament::input.wrapper>
                            </div>
                        @endif
                    </x-filament::fieldset>

                    <x-filament::fieldset label="Reset Confirmation">
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="text"
                                wire:model.live="resetConfirmation"
                                placeholder="Type RESET"
                            />
                        </x-filament::input.wrapper>
                        <p style="margin-top: 0.5rem;">Type RESET before pressing Reset Database.</p>
                    </x-filament::fieldset>

                    <x-filament::fieldset label="Database Actions">
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <x-filament::button type="button" color="primary" wire:click="exportDatabase">Export Database</x-filament::button>

                            @if (blank($latestExportPath))
                                <x-filament::button type="button" color="gray" disabled>Download Latest Export</x-filament::button>
                            @else
                                <x-filament::button type="button" color="gray" wire:click="downloadLatestExport">Download Latest Export</x-filament::button>
                            @endif

                            <x-filament::button type="button" color="warning" wire:click="importDatabase">Import Database</x-filament::button>
                            <x-filament::button type="button" color="danger" wire:click="resetDatabase">Reset Database</x-filament::button>
                        </div>
                    </x-filament::fieldset>

                    <x-filament::fieldset label="Maintenance Actions">
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <x-filament::button type="button" color="gray" wire:click="runMaintenanceCommand('cache:clear')">Clear Cache</x-filament::button>
                            <x-filament::button type="button" color="gray" wire:click="runMaintenanceCommand('config:clear')">Clear Config</x-filament::button>
                            <x-filament::button type="button" color="gray" wire:click="runMaintenanceCommand('view:clear')">Clear Views</x-filament::button>
                            <x-filament::button type="button" color="gray" wire:click="runMaintenanceCommand('route:clear')">Clear Routes</x-filament::button>
                            <x-filament::button type="button" color="gray" wire:click="runMaintenanceCommand('queue:restart')">Restart Queue</x-filament::button>
                        </div>
                    </x-filament::fieldset>

                    @if ($this->artisanOutput !== '')
                        <x-filament::fieldset label="Last Command Output">
                            <pre style="max-height: 12rem; overflow: auto; white-space: pre-wrap;">{{ $this->artisanOutput }}</pre>
                        </x-filament::fieldset>
                    @endif
                </div>
            </x-filament::section>
        </div>
    </form>
</x-filament-panels::page>
