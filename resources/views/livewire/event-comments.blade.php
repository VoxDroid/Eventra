<div class="space-y-12" x-data="{ replyingTo: @entangle('replyingTo') }">
    {{-- Post Comment --}}
    @auth
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-transparent to-transparent rounded-sm blur opacity-25 group-focus-within:opacity-50 transition duration-1000"></div>
            <div class="relative bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-1 shadow-none">
                <textarea wire:model="content" placeholder="Leave a thoughtful comment..."
                    class="w-full bg-transparent border-none rounded-sm px-6 py-5 text-[var(--ev-ink)] focus:ring-0 transition-all placeholder-[var(--ev-ink-faint)] resize-none min-h-[140px] text-sm leading-relaxed" @error('content') aria-invalid="true" aria-describedby="error-content" @enderror></textarea>

                <div class="flex items-center justify-between px-4 py-3 border-t border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] rounded-b-2xl">
                    <div class="flex items-center gap-3 ml-2">
                        <img src="{{ auth()->user()->getAvatarUrl() }}" class="w-6 h-6 rounded-full border border-[var(--ev-border)]" alt="">
                        <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">{{ auth()->user()->username }}</span>
                    </div>
                    <button wire:click="postComment"
                        class="px-8 py-2.5 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] font-black rounded-sm shadow-none  transition-all active:scale-95 text-[11px] uppercase tracking-wider transform">
                        Post Discussion
                    </button>
                </div>
            </div>
            @error('content') <span role="alert" id="error-content" class="text-[var(--ev-danger)] text-[11px] font-bold mt-2 ml-4 flex items-center gap-1 uppercase tracking-wider"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>{{ $message }}</span> @enderror
        </div>
    @else
        <div class="bg-[var(--ev-accent-soft)] rounded-sm p-10 text-center border border-[var(--ev-accent)] border-dashed ">
            <div class="inline-flex p-4 rounded-full bg-[var(--ev-surface)] border border-[var(--ev-border)] mb-4 text-[var(--ev-accent)]">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
            </div>
            <h3 class="text-[var(--ev-ink)] font-bold mb-2">Join the conversation</h3>
            <p class="text-[var(--ev-ink-faint)] text-sm max-w-xs mx-auto mb-6">Sign in to share your thoughts and interact with the event organizer and other attendees.</p>
            <a href="{{ route('login') }}" class="inline-flex px-8 py-3 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] font-black rounded-sm hover:bg-[var(--ev-surface-subtle)] transition-all uppercase tracking-widest text-[11px] shadow-none">Sign In Now</a>
        </div>
    @endauth

    {{-- Comments List --}}
    <div class="space-y-10">
        <div class="flex items-center justify-between">
            <h3 class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">Community Discussion</h3>
            <span dusk="comment-count" class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-wider">
                {{ $totalCommentsCount }} {{ $totalCommentsCount === 1 ? 'comment' : 'comments' }}
            </span>
        </div>

        @forelse($comments as $comment)
            <div class="group/comment fade-in-up flex gap-6 relative" id="comment-{{ $comment->id }}">
                <div class="shrink-0 relative">
                    <a href="{{ route('profile.show', $comment->user->username) }}" class="block">
                        <img src="{{ $comment->user->getAvatarUrl() }}" class="w-12 h-12 rounded-sm border-2 border-[var(--ev-border)] shadow-none group-hover/comment:border-[var(--ev-accent)] transition-all duration-500" alt="">
                    </a>
                    @if($comment->user_id === $event->user_id)
                        <div class="absolute -bottom-2 -right-2 bg-[var(--ev-accent-btn)] text-white p-1 rounded-lg shadow-lg border-2 border-[var(--ev-surface)]" title="Organizer">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                        </div>
                    @endif
                </div>

                <div class="flex-1 space-y-3">
                    <div class="bg-[var(--ev-surface-subtle)] rounded-sm p-6 border border-[var(--ev-border)] transition-all group-hover/comment:bg-[var(--ev-surface-subtle)] group-hover/comment:border-[var(--ev-border)] shadow-inner">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('profile.show', $comment->user->username) }}" class="text-sm font-black text-[var(--ev-ink)] hover:text-[var(--ev-accent)] transition-colors tracking-tight">{{ $comment->user->name }}</a>
                                @if($comment->user_id === $event->user_id)
                                    <span class="text-[11px] font-black px-2 py-0.5 rounded-full bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] border border-[var(--ev-accent)] uppercase tracking-widest">Organizer</span>
                                @endif
                                <span class="text-[11px] uppercase font-black text-[var(--ev-ink-muted)] tracking-tighter">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>

                            @if ($comment->user_id === auth()->id() || auth()->user()?->hasRole('super_admin'))
                                <div class="flex items-center gap-2 opacity-0 group-hover/comment:opacity-100 transition-all">
                                    <button wire:click="startEditing({{ $comment->id }})" dusk="edit-comment-{{ $comment->id }}"
                                        class="px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-[var(--ev-ink-faint)] hover:text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)] rounded-sm transition-all">
                                        Edit
                                    </button>
                                    <button wire:click="deleteComment({{ $comment->id }})" wire:confirm="Remove this comment?" dusk="delete-comment-{{ $comment->id }}"
                                        class="p-2 text-[var(--ev-ink-muted)] hover:text-[var(--ev-danger)] hover:bg-rose-500/10 rounded-sm transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if($editingCommentId === $comment->id)
                            <div class="space-y-3">
                                <textarea wire:model="editingContent" dusk="edit-comment-textarea-{{ $comment->id }}" @error('editingContent') aria-invalid="true" aria-describedby="error-editingContent" @enderror
                                    class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border)] rounded-sm px-4 py-3 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] resize-none min-h-[120px]"></textarea>
                                @error('editingContent') <span role="alert" id="error-editingContent" class="text-[var(--ev-danger)] text-[11px] font-bold block uppercase tracking-wider">{{ $message }}</span> @enderror
                                <div class="flex justify-end gap-2">
                                    <button wire:click="cancelEditing" class="px-4 py-2 text-[11px] font-black text-[var(--ev-ink-faint)] hover:text-[var(--ev-ink)] uppercase tracking-wider transition-all">Cancel</button>
                                    <button wire:click="saveEdit" dusk="save-comment-edit-{{ $comment->id }}" class="px-5 py-2 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] text-[11px] font-black rounded-sm uppercase tracking-wider transition-all">Save</button>
                                </div>
                            </div>
                        @else
                            <div class="text-[var(--ev-ink-muted)] text-sm leading-relaxed font-medium" dusk="comment-content-{{ $comment->id }}">
                                {{ $comment->content }}
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-6 ml-2">
                        @auth
                            <button @click="replyingTo = replyingTo === {{ $comment->id }} ? null : {{ $comment->id }}"
                                class="text-[11px] font-black text-[var(--ev-accent)] hover:text-[var(--ev-ink)] transition-all uppercase tracking-wider flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" /></svg>
                                Reply
                            </button>
                        @endauth
                    </div>

                    {{-- Reply Form --}}
                    <div x-show="replyingTo === {{ $comment->id }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-6 ml-4 bg-[var(--ev-bg)] border border-[var(--ev-border)] p-2 rounded-sm shadow-none">
                        <textarea wire:model="replyContent" placeholder="Write a reply..." class="w-full bg-transparent border-none rounded-sm px-4 py-4 text-sm text-[var(--ev-ink)] focus:ring-0 transition-all placeholder-[var(--ev-ink-faint)] resize-none min-h-[100px]" @error('replyContent') aria-invalid="true" aria-describedby="error-replyContent" @enderror></textarea>
                        @error('replyContent') <span role="alert" id="error-replyContent" class="text-[var(--ev-danger)] text-[11px] font-bold mt-1 ml-4 block uppercase tracking-wider">{{ $message }}</span> @enderror
                        <div class="flex justify-end gap-2 p-2 pt-0">
                            <button @click="replyingTo = null" class="px-5 py-2 text-[11px] font-black text-[var(--ev-ink-faint)] hover:text-[var(--ev-ink)] transition-colors uppercase tracking-wider">Cancel</button>
                            <button wire:click="postReply({{ $comment->id }})" class="px-6 py-2.5 bg-[var(--ev-accent-btn)] text-white text-[11px] font-black rounded-sm hover:bg-[var(--ev-accent-btn-hover)] transition-all active:scale-95 uppercase tracking-wider shadow-lg ">Post</button>
                        </div>
                    </div>

                    {{-- Nested Replies --}}
                    @if($comment->replies->isNotEmpty())
                        <div class="mt-6 ml-6 space-y-6 border-l border-[var(--ev-border)] pl-8">
                            @foreach($comment->replies as $reply)
                                <div class="group/reply flex gap-4 relative" id="comment-{{ $reply->id }}">
                                    <img src="{{ $reply->user->getAvatarUrl() }}" class="w-8 h-8 rounded-sm shrink-0 border-2 border-[var(--ev-border)] shadow-none group-hover/reply:border-[var(--ev-accent)] transition-all duration-500" alt="">
                                    <div class="flex-1 space-y-2">
                                        <div class="bg-[var(--ev-surface-subtle)] rounded-sm p-4 border border-[var(--ev-border)] transition-all group-hover/reply:border-[var(--ev-border-strong)] group-hover/reply:border-[var(--ev-border)]">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('profile.show', $reply->user->username) }}" class="text-xs font-black text-[var(--ev-ink)] hover:text-[var(--ev-accent)] transition-colors tracking-tight">{{ $reply->user->name }}</a>
                                                    @if($reply->user_id === $event->user_id)
                                                        <span class="text-[11px] font-black px-1.5 py-0.5 rounded-full bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] border border-[var(--ev-accent)] uppercase tracking-widest">Organizer</span>
                                                    @endif
                                                    <span class="text-[11px] uppercase font-black text-[var(--ev-ink-muted)] tracking-tighter">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                                @if ($reply->user_id === auth()->id() || auth()->user()?->hasRole('super_admin'))
                                                    <button wire:click="deleteComment({{ $reply->id }})" class="opacity-0 group-hover/reply:opacity-100 text-[var(--ev-ink-muted)] hover:text-[var(--ev-danger)] transition-all">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                @endif
                                            </div>
                                            <div class="text-[var(--ev-ink-muted)] text-xs leading-relaxed font-medium">
                                                {{ $reply->content }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-20 px-8 bg-[var(--ev-bg)] border border-[var(--ev-border)] rounded-sm border-dashed">
                <div class="w-16 h-16 rounded-full bg-[var(--ev-surface)] border border-[var(--ev-border)] flex items-center justify-center mx-auto mb-6 text-[var(--ev-ink-muted)]">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.074-.865 5.99 5.99 0 01.823-2.106C4.101 16.772 3.513 15.442 3.513 14c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                </div>
                <h4 class="text-[var(--ev-ink)] font-bold mb-2 uppercase tracking-widest text-xs">No entries yet</h4>
                <p class="text-[var(--ev-ink-muted)] italic text-xs max-w-xs mx-auto leading-relaxed">No comments posted yet.</p>
            </div>
        @endforelse

        @if($hasMoreComments)
            <div class="text-center pt-2">
                <button wire:click="loadMoreComments" dusk="load-more-comments"
                    class="px-6 py-3 rounded-sm border border-[var(--ev-border)] text-[11px] font-black text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:border-[var(--ev-accent)] hover:bg-[var(--ev-accent-btn-hover)]/10 transition-all uppercase tracking-wider">
                    Load More Comments
                </button>
            </div>
        @endif
    </div>
</div>
