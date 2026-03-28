<div class="space-y-8">
    {{-- Post Comment --}}
    @auth
        <div class="space-y-4">
            <textarea wire:model="content" placeholder="Share your thoughts..." 
                class="w-full bg-slate-800 border-slate-700 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500 resize-none min-h-[120px]"></textarea>
            @error('content') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            <div class="flex justify-end">
                <button wire:click="postComment" class="px-8 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-95 text-sm uppercase tracking-wider">
                    Post Comment
                </button>
            </div>
        </div>
    @else
        <div class="bg-slate-800/30 rounded-2xl p-6 text-center border border-slate-800 border-dashed">
            <p class="text-slate-400 text-sm italic">Please <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:underline">sign in</a> to join the discussion.</p>
        </div>
    @endauth

    {{-- Comments List --}}
    <div class="space-y-6">
        @forelse($comments as $comment)
            <div class="group/comment flex gap-4 p-4 rounded-3xl hover:bg-slate-800/30 transition-all border border-transparent hover:border-slate-800">
                <img src="{{ $comment->user->getAvatarUrl() }}" class="w-10 h-10 rounded-xl flex-shrink-0 border border-slate-700 shadow-sm" alt="">
                <div class="flex-1 space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-white">{{ $comment->user->name }}</h4>
                            <span class="text-[10px] text-slate-500">•</span>
                            <span class="text-[10px] uppercase font-black text-slate-500 tracking-tighter">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($comment->user_id === auth()->id() || auth()->user()?->hasRole('super_admin'))
                            <button wire:click="deleteComment({{ $comment->id }})" class="opacity-0 group-hover/comment:opacity-100 p-1.5 text-slate-500 hover:text-red-500 transition-all rounded-lg hover:bg-red-500/10">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        @endif
                    </div>
                    <div class="text-slate-300 text-sm leading-relaxed">
                        {{ $comment->content }}
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                            <button wire:click="setReplyingTo({{ $comment->id }})" class="text-[10px] font-black text-indigo-400 hover:text-indigo-300 hover:underline transition-all uppercase tracking-widest">Reply</button>
                        @endauth
                    </div>

                    {{-- Reply Form --}}
                    @if ($replyingTo === $comment->id)
                        <div class="mt-4 space-y-3 bg-slate-800/50 p-4 rounded-2xl border border-slate-700/50 scale-in-center">
                            <textarea wire:model="replyContent" placeholder="Write a reply..." class="w-full bg-slate-900 border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-600 resize-none min-h-[100px]"></textarea>
                            @error('replyContent') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            <div class="flex justify-end gap-2">
                                <button wire:click="$set('replyingTo', null)" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors uppercase tracking-widest">Cancel</button>
                                <button wire:click="postReply({{ $comment->id }})" class="px-6 py-2 bg-indigo-600 text-white text-xs font-black rounded-lg hover:bg-indigo-500 transition-all active:scale-95 uppercase tracking-widest shadow-md">Post Reply</button>
                            </div>
                        </div>
                    @endif

                    {{-- Nested Replies --}}
                    @if($comment->replies->isNotEmpty())
                        <div class="mt-4 pl-4 border-l-2 border-indigo-500/20 space-y-6">
                            @foreach($comment->replies as $reply)
                                <div class="group/reply flex gap-4">
                                    <img src="{{ $reply->user->getAvatarUrl() }}" class="w-8 h-8 rounded-lg flex-shrink-0 border border-slate-700" alt="">
                                    <div class="flex-1 space-y-1">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <h5 class="text-xs font-bold text-white">{{ $reply->user->name }}</h5>
                                                <span class="text-[10px] text-slate-500 leading-none">•</span>
                                                <span class="text-[10px] uppercase font-black text-slate-500 tracking-tighter">{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                            @if ($reply->user_id === auth()->id() || auth()->user()?->hasRole('super_admin'))
                                                <button wire:click="deleteComment({{ $reply->id }})" class="opacity-0 group-hover/reply:opacity-100 p-1 text-slate-500 hover:text-red-500 transition-all rounded-md hover:bg-red-500/10">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                        <div class="text-slate-400 text-xs leading-relaxed">
                                            {{ $reply->content }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12 px-6 bg-slate-900 border border-slate-800 rounded-3xl border-dashed">
                <p class="text-slate-500 italic text-sm">No comments yet. Be the first to start the conversation!</p>
            </div>
        @endforelse
    </div>
</div>
