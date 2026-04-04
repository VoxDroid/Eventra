<x-filament-panels::page>
    @php
        $conn = $this->getConnectionStatus();
        $overview = $this->getDatabaseOverview();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-filament::section>
            <x-slot name="heading">Database Health</x-slot>
            <x-slot name="description">
                Live system status and quick totals to help with safe maintenance decisions.
            </x-slot>

            @if($conn['status'] === 'connected')
                <div class="rounded-xl border border-success-200 bg-success-50 p-4 dark:border-success-700/40 dark:bg-success-500/10">
                    <div class="flex items-start gap-3">
                        <x-heroicon-o-check-circle class="h-4 w-4 mt-0.5 text-success-600 dark:text-success-400" />
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-success-700 dark:text-success-300">Database is online</p>
                            <p class="text-gray-700 dark:text-gray-300">Driver: {{ $conn['connection'] }} | Version: {{ $conn['version'] }}</p>
                            <p class="text-gray-700 dark:text-gray-300">Host: {{ $conn['host'] }} | DB: {{ $conn['database'] }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-xl border border-danger-200 bg-danger-50 p-4 dark:border-danger-700/40 dark:bg-danger-500/10">
                    <div class="flex items-start gap-3">
                        <x-heroicon-o-x-circle class="h-4 w-4 mt-0.5 text-danger-600 dark:text-danger-400" />
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-danger-700 dark:text-danger-300">Database is unreachable</p>
                            <p class="text-danger-700 dark:text-danger-300">{{ $conn['error'] }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="rounded-xl border border-gray-200 bg-white p-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Tables</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($overview['table_count']) }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Estimated Rows</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($overview['estimated_rows']) }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Latest Export</p>
                    <p class="mt-1 truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $overview['latest_export'] ?? 'No export yet' }}</p>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Safe Operations</x-slot>
            <x-slot name="description">
                Use the header actions above to export, import, or reset data with built-in confirmations.
            </x-slot>

            <div class="space-y-3 text-sm">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-white/10 dark:bg-white/5">
                    <p class="font-semibold text-gray-900 dark:text-white">1. Export Database</p>
                    <p class="text-gray-600 dark:text-gray-300">Creates a full SQL backup file that you can download immediately.</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-white/10 dark:bg-white/5">
                    <p class="font-semibold text-gray-900 dark:text-white">2. Import Database</p>
                    <p class="text-gray-600 dark:text-gray-300">Upload a trusted SQL file. Optional reset is available for full restores.</p>
                </div>
                <div class="rounded-xl border border-danger-200 bg-danger-50 p-3 dark:border-danger-700/40 dark:bg-danger-500/10">
                    <p class="font-semibold text-danger-700 dark:text-danger-300">3. Reset Database (Danger Zone)</p>
                    <p class="text-danger-700 dark:text-danger-300">Rebuilds the database from migrations and reseeds baseline data.</p>
                </div>
            </div>
        </x-filament::section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <x-filament::section>
            <x-slot name="heading">Maintenance Utilities</x-slot>
            <x-slot name="description">
                Clears stale cache/config/view artifacts without touching your actual event data.
            </x-slot>

            <div class="flex flex-wrap gap-2">
                @foreach (['cache:clear', 'config:clear', 'view:clear', 'route:clear', 'queue:restart'] as $cmd)
                    <x-filament::button
                        size="sm"
                        color="gray"
                        icon="heroicon-o-wrench-screwdriver"
                        wire:click="runMaintenanceCommand('{{ $cmd }}')"
                    >
                        {{ $cmd }}
                    </x-filament::button>
                @endforeach
            </div>

            @if ($artisanOutput)
                <div class="mt-4 rounded-xl border border-white/10 bg-gray-900 p-4 overflow-x-auto">
                    <pre class="text-xs text-emerald-300"><code>{{ $artisanOutput }}</code></pre>
                </div>
            @endif
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Table Snapshot</x-slot>
            <x-slot name="description">
                Read-only table overview for estimating database size before export/import operations.
            </x-slot>

            <div class="mt-4 max-h-[420px] overflow-y-auto rounded-xl border border-gray-200 dark:border-white/10">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 dark:bg-white/5 sticky top-0">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700 dark:text-gray-200">Table</th>
                            <th class="px-3 py-2 text-right font-semibold text-gray-700 dark:text-gray-200">Rows</th>
                            <th class="px-3 py-2 text-right font-semibold text-gray-700 dark:text-gray-200">Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->getTableData() as $table)
                            <tr class="border-t border-gray-100 dark:border-white/5">
                                <td class="px-3 py-2 text-gray-900 dark:text-white">{{ $table->name }}</td>
                                <td class="px-3 py-2 text-right text-gray-600 dark:text-gray-300">{{ number_format($table->row_count) }}</td>
                                <td class="px-3 py-2 text-right text-gray-600 dark:text-gray-300">{{ number_format(($table->data_size + $table->index_size), 2) }} MB</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-gray-500 dark:text-gray-400">
                                    No table statistics available for this database driver.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
