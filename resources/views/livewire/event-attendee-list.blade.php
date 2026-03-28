<div class="space-y-6">
    {{-- Controls --}}
    <div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-slate-900 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div class="relative w-full md:w-96 group">
            <input type="text" wire:model.live="search" placeholder="Search by name or email..." 
                class="w-full bg-slate-800 border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            <svg class="absolute left-3 top-3 h-4 w-4 text-slate-500 group-focus-within:text-indigo-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <div class="flex items-center gap-4 w-full md:w-auto">
            <select wire:model.live="status" class="bg-slate-800 border-slate-700 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-300 focus:ring-2 focus:ring-indigo-500 uppercase tracking-widest transition-all">
                <option value="">All Statuses</option>
                <option value="registered">Registered</option>
                <option value="attended">Attended</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    {{-- Attendees Table --}}
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/50 border-b border-white/5">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Attendee</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Contact</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Registration Date</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($attendees as $attendee)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $attendee->user->getAvatarUrl() }}" class="w-8 h-8 rounded-lg border border-slate-700 shadow-sm" alt="">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-white">{{ $attendee->user->name }}</span>
                                        <span class="text-[10px] text-slate-500 uppercase">@ {{ $attendee->user->username }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs text-slate-400 font-medium">{{ $attendee->user->email }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs text-slate-500">{{ $attendee->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'registered' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                                        'attended' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                        'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg border text-[9px] font-black uppercase tracking-widest {{ $statusClasses[$attendee->status] ?? 'bg-slate-800 text-slate-400' }}">
                                    {{ $attendee->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                @if($attendee->status !== 'attended')
                                    <button wire:click="markAsAttended({{ $attendee->id }})" class="p-1.5 text-green-500 hover:bg-green-500/10 rounded-lg transition-all active:scale-95 group relative">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="absolute bottom-full right-0 mb-2 px-2 py-1 bg-slate-950 border border-slate-700 rounded text-[9px] text-white opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap uppercase font-bold">Mark Attended</span>
                                    </button>
                                @endif
                                
                                @if($attendee->status !== 'cancelled')
                                    <button wire:click="markAsCancelled({{ $attendee->id }})" class="p-1.5 text-red-500 hover:bg-red-500/10 rounded-lg transition-all active:scale-95 group relative">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                         <span class="absolute bottom-full right-0 mb-2 px-2 py-1 bg-slate-950 border border-slate-700 rounded text-[9px] text-white opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap uppercase font-bold">Cancel</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="p-4 rounded-full bg-slate-800/30 mb-4">
                                        <svg class="h-8 w-8 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-sm text-slate-500 italic">No attendees found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($attendees->hasPages())
           <div class="px-6 py-4 bg-slate-950/30 border-t border-white/5">
                {{ $attendees->links() }}
           </div>
        @endif
    </div>
</div>
