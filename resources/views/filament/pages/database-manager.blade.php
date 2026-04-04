<x-filament-panels::page>
    @php
        $conn = $this->getConnectionStatus();
        $overview = $this->getDatabaseOverview();
        $defaultAccounts = $this->getDefaultAccounts();
        $isConnected = $conn['status'] === 'connected';
        $tableData = collect($this->getTableData());
        $estimatedStorageMb = (float) $tableData->sum(fn ($table) => (float) $table->data_size + (float) $table->index_size);
        $environment = app()->environment();
    @endphp

    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl border border-gray-200/80 bg-white px-6 py-7 shadow-sm dark:border-white/10 dark:bg-slate-900">
            <div class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-primary-500/10 blur-2xl"></div>

            <div class="relative space-y-5">
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gray-500 dark:text-slate-400">Data Safety Center</p>
                    <h2 class="text-3xl font-black tracking-tight text-gray-900 dark:text-white">Database Manager</h2>
                    <p class="max-w-4xl text-sm text-gray-600 dark:text-slate-300">Use the action buttons above to backup, import, refresh permissions, or reset your database.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-gray-200/80 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/[0.03]">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Connection</p>
                        <p class="mt-1 text-base font-bold {{ $isConnected ? 'text-success-600 dark:text-success-300' : 'text-danger-600 dark:text-danger-300' }}">
                            {{ $isConnected ? 'Healthy' : 'Needs Attention' }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-gray-200/80 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/[0.03]">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Environment</p>
                        <p class="mt-1 text-base font-bold text-gray-900 dark:text-white">{{ $environment }}</p>
                    </div>
                    <div class="rounded-2xl border border-gray-200/80 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/[0.03]">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Tables</p>
                        <p class="mt-1 text-base font-bold text-gray-900 dark:text-white">{{ number_format($overview['table_count']) }}</p>
                    </div>
                    <div class="rounded-2xl border border-gray-200/80 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/[0.03]">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Latest Backup</p>
                        <p class="mt-1 truncate text-base font-bold text-gray-900 dark:text-white">{{ $overview['latest_export'] ?? 'No backup yet' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <x-filament::section>
            <x-slot name="heading">Database and Environment</x-slot>
            <x-slot name="description">
                High-level information only.
            </x-slot>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Database Name</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ $conn['database'] ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Connection Driver</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ $conn['connection'] ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Host</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ $conn['host'] ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Total Records</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ number_format($overview['estimated_rows']) }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Estimated Storage</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ number_format($estimatedStorageMb, 2) }} MB</p>
                </div>
                <div class="rounded-2xl border border-gray-200/80 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Server Version</p>
                    <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ $conn['version'] ?? 'N/A' }}</p>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Starter Login Accounts</x-slot>
            <x-slot name="description">
                Available after reset.
            </x-slot>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($defaultAccounts as $account)
                    <div class="rounded-xl border border-gray-200/80 bg-white px-4 py-3 dark:border-white/10 dark:bg-white/[0.03]">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $account['email'] }}</p>
                        <p class="text-xs text-gray-600 dark:text-slate-300">Role: {{ str_replace('_', ' ', $account['role']) }}</p>
                        <p class="text-xs text-gray-600 dark:text-slate-300">Password: {{ $account['password'] }}</p>
                    </div>
                @endforeach
            </div>
        </x-filament::section>

    </div>
</x-filament-panels::page>
