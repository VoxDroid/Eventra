<div class="space-y-6">
    {{-- Controls --}}
    <div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-[var(--ev-surface)] p-6 rounded-sm border border-[var(--ev-border)] shadow-none">
        <div class="relative w-full md:w-96 group">
            <input type="text" aria-label="Search attendees" wire:model.live="search" placeholder="Search by name or email..."
                class="w-full bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm pl-10 pr-4 py-2.5 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all">
            <svg class="absolute left-3 top-3 h-4 w-4 text-[var(--ev-ink-faint)] group-focus-within:text-[var(--ev-accent)] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <div class="flex items-center gap-4 w-full md:w-auto">
            <select aria-label="Filter attendees by status" wire:model.live="status" class="bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm px-4 py-2.5 text-xs font-bold text-[var(--ev-ink-muted)] focus:ring-2 focus:ring-[var(--ev-accent)] uppercase tracking-widest transition-all">
                <option value="">All Statuses</option>
                <option value="registered">Registered</option>
                <option value="attended">Attended</option>
                <option value="no_show">No Show</option>
            </select>
            <a href="{{ route('events.attendees.export', $event->slug) }}" class="px-4 py-2.5 rounded-sm border border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] text-xs font-bold uppercase tracking-widest whitespace-nowrap transition-colors">Export CSV</a>
        </div>
    </div>

    {{-- Attendees Table --}}
    <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] shadow-none overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[var(--ev-bg)] border-b border-[var(--ev-border)]">
                        <th scope="col" class="px-6 py-4 text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">Attendee</th>
                        <th scope="col" class="px-6 py-4 text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">Contact</th>
                        <th scope="col" class="px-6 py-4 text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">Registration Date</th>
                        <th scope="col" class="px-6 py-4 text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--ev-border)]">
                    @forelse($attendees as $attendee)
                        <tr class="hover:bg-[var(--ev-surface-subtle)] transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $attendee->user->getAvatarUrl() }}" class="w-8 h-8 rounded-lg border border-[var(--ev-border)] shadow-sm" alt="">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-[var(--ev-ink)]">{{ $attendee->user->name }}</span>
                                        <span class="text-[11px] text-[var(--ev-ink-faint)] uppercase">@ {{ $attendee->user->username }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs text-[var(--ev-ink-muted)] font-medium">{{ $attendee->user->email }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs text-[var(--ev-ink-faint)]">{{ $attendee->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'registered' => 'bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] border-[var(--ev-accent)]',
                                        'attended' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                        'no_show' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg border text-[11px] font-black uppercase tracking-widest {{ $statusClasses[$attendee->status] ?? 'bg-[var(--ev-surface-subtle)] text-[var(--ev-ink-muted)]' }}">
                                    {{ $attendee->status === 'no_show' ? 'No Show' : $attendee->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                @if($attendee->status !== 'attended')
                                    <button type="button" aria-label="Mark {{ $attendee->user->name }} as attended" wire:click="markAsAttended({{ $attendee->id }})" class="p-1.5 text-green-500 hover:bg-green-500/10 rounded-lg transition-all active:scale-95 group relative">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="absolute bottom-full right-0 mb-2 px-2 py-1 bg-[var(--ev-bg)] border border-[var(--ev-border)] rounded text-[11px] text-[var(--ev-ink)] opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap uppercase font-bold">Mark Attended</span>
                                    </button>
                                @endif

                                @if($attendee->status !== 'no_show')
                                    <button type="button" aria-label="Mark {{ $attendee->user->name }} as no show" wire:click="markAsNoShow({{ $attendee->id }})" class="p-1.5 text-[var(--ev-danger)] hover:bg-red-500/10 rounded-lg transition-all active:scale-95 group relative">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                         <span class="absolute bottom-full right-0 mb-2 px-2 py-1 bg-[var(--ev-bg)] border border-[var(--ev-border)] rounded text-[11px] text-[var(--ev-ink)] opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap uppercase font-bold">No Show</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="p-4 rounded-full bg-[var(--ev-surface-subtle)] mb-4">
                                        <svg class="h-8 w-8 text-[var(--ev-ink-faint)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-sm text-[var(--ev-ink-faint)] italic">No attendees found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendees->hasPages())
           <div class="px-6 py-4 bg-[var(--ev-bg)] border-t border-[var(--ev-border)]">
                {{ $attendees->links() }}
           </div>
        @endif
    </div>
</div>
