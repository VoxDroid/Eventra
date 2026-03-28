<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Connection Status --}}
        <x-filament::section>
            <x-slot name="heading">Connection Status</x-slot>
            @php $conn = $this->getConnectionStatus(); @endphp
            @if($conn['status'] == 'connected')
                <div class="flex items-center gap-4 text-sm">
                    <div class="p-2 rounded-full bg-success-500/10 text-success-500">
                        <x-heroicon-o-check-circle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-gray-100 uppercase tracking-wider text-xs">Status: Online</p>
                        <p class="text-gray-500 dark:text-gray-400">Driver: {{ $conn['connection'] }} | Version: {{ $conn['version'] }}</p>
                        <p class="text-gray-500 dark:text-gray-400">Host: {{ $conn['host'] }} | DB: {{ $conn['database'] }}</p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4 text-sm">
                    <div class="p-2 rounded-full bg-danger-500/10 text-danger-500">
                        <x-heroicon-o-x-circle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="font-bold text-red-600 uppercase tracking-wider text-xs">Status: Offline</p>
                        <p class="text-red-500">{{ $conn['error'] }}</p>
                    </div>
                </div>
            @endif
        </x-filament::section>

        {{-- Artisan Commands --}}
        <x-filament::section>
            <x-slot name="heading">Artisan Commands</x-slot>
            <div class="flex flex-wrap gap-2">
                @foreach (['cache:clear', 'config:clear', 'view:clear', 'route:clear', 'queue:restart', 'migrate:status'] as $cmd)
                <x-filament::button
                    wire:click="runArtisanCommand('{{ $cmd }}')"
                    size="sm"
                    color="gray"
                    class="font-mono text-[10px]"
                    icon="heroicon-o-command-line">
                    {{ $cmd }}
                </x-filament::button>
                @endforeach
            </div>
            @if ($artisanOutput)
            <div class="mt-4 p-4 bg-gray-950 rounded-xl overflow-x-auto border border-white/5">
                <pre class="text-xs font-mono text-emerald-400"><code>{{ $artisanOutput }}</code></pre>
            </div>
            @endif
        </x-filament::section>
    </div>

    {{-- SQL Query Panel --}}
    <x-filament::section collapsible class="mt-6">
        <x-slot name="heading">SQL Query Preview (SELECT Only)</x-slot>
        <div class="space-y-4">
            <x-filament::input.wrapper :error="$sqlError">
                <x-filament::input.textarea
                    wire:model.defer="sqlQuery"
                    placeholder="SELECT * FROM users LIMIT 10;"
                    class="font-mono text-sm h-32"
                />
            </x-filament::input.wrapper>

            <div class="flex items-center justify-between">
                <x-filament::button wire:click="executeSql" icon="heroicon-o-play">
                    Run Query
                </x-filament::button>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Limited to 100 results</p>
            </div>

            @if ($sqlError)
            <p class="text-danger-500 text-sm font-mono mt-2">{{ $sqlError }}</p>
            @endif

            @if (count($sqlResults))
            <div class="mt-4 overflow-x-auto border border-white/10 rounded-xl">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-gray-800 text-gray-300">
                        <tr>
                            @foreach (array_keys($sqlResults[0]) as $column)
                            <th class="px-4 py-2 border-b border-white/10 uppercase tracking-wider">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($sqlResults as $row)
                        <tr class="hover:bg-white/5 transition-colors">
                            @foreach ($row as $value)
                            <td class="px-4 py-2 text-gray-400 whitespace-nowrap">{{ is_null($value) ? 'NULL' : $value }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </x-filament::section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        {{-- Tables List --}}
        <x-filament::section collapsible>
            <x-slot name="heading">Database Tables</x-slot>
            <div class="max-h-[500px] overflow-y-auto border border-white/10 rounded-xl">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-gray-800 text-gray-300 sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 border-b border-white/10">Table Name</th>
                            <th class="px-4 py-3 border-b border-white/10 text-right">Rows</th>
                            <th class="px-4 py-3 border-b border-white/10 text-right">Total Size</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($this->getTableData() as $table)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-4 py-2 font-bold text-gray-100">{{ $table->name }}</td>
                            <td class="px-4 py-2 text-right text-gray-400">{{ number_format($table->rows) }}</td>
                            <td class="px-4 py-2 text-right text-gray-400">{{ ($table->data_size + $table->index_size) }} MB</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        {{-- Migrations List --}}
        <x-filament::section collapsible>
            <x-slot name="heading">Recent Migrations</x-slot>
            <div class="max-h-[500px] overflow-y-auto border border-white/10 rounded-xl">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-gray-800 text-gray-300 sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 border-b border-white/10">Migration</th>
                            <th class="px-4 py-3 border-b border-white/10 text-right">Batch</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($this->getMigrationData() as $m)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-4 py-2 text-gray-100 truncate max-w-[300px]" title="{{ $m->migration }}">{{ $m->migration }}</td>
                            <td class="px-4 py-2 text-right">
                                <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-400 font-bold border border-indigo-500/20">
                                    #{{ $m->batch }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
