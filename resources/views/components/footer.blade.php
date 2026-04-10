<footer class="mt-auto border-t border-white/5 bg-slate-950/50 pt-16 pb-8 backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <a href="/" class="flex items-center gap-2 mb-6 group">
                    <img class="h-9 w-9 rounded-lg object-cover shadow-glow group-hover:scale-110 transition-transform" src="{{ asset('logo.png') }}" alt="{{ config('app.name', 'Eventra') }}">
                    <span class="text-xl font-extrabold tracking-tighter text-white font-display">EVENTRA</span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    The ultimate platform for discovering and managing world-class events, venues, and professional organizations.
                </p>
                <div class="flex gap-4">
                    <a href="https://github.com/VoxDroid" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-white transition-colors" aria-label="GitHub @VoxDroid"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.486 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.009-.866-.014-1.699-2.782.605-3.369-1.343-3.369-1.343-.455-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.004.07 1.532 1.032 1.532 1.032.892 1.53 2.341 1.088 2.91.832.091-.647.349-1.088.635-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.027A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.297 2.748-1.027 2.748-1.027.546 1.378.203 2.397.1 2.65.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.481A10.019 10.019 0 0022 12.017C22 6.486 17.523 2 12 2z"/></svg></a>
                    <a href="mailto:izeno.contact@gmail.com" class="text-slate-500 hover:text-white transition-colors" aria-label="Email izeno.contact@gmail.com"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 10h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg></a>
                </div>
            </div>

            <div class="col-span-1">
                <h3 class="font-bold text-white mb-6 uppercase tracking-widest text-xs">Explore</h3>
                <ul class="space-y-4">
                    <li><a href="/events" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">Upcoming Events</a></li>
                    <li><a href="/venues" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">Venue Directory</a></li>
                    <li><a href="/organizations" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">Organizations</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <h3 class="font-bold text-white mb-6 uppercase tracking-widest text-xs">Contact</h3>
                <ul class="space-y-4">
                    <li><a href="https://github.com/VoxDroid" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">@VoxDroid</a></li>
                    <li><a href="mailto:izeno.contact@gmail.com" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">izeno.contact@gmail.com</a></li>
                    <li><a href="https://voxdroid.vercel.app" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-indigo-400 transition-colors text-sm">voxdroid.vercel.app</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <h3 class="font-bold text-white mb-6 uppercase tracking-widest text-xs">Stay Updated</h3>
                <p class="text-slate-400 text-sm mb-4">Get the latest event news delivered to your inbox.</p>
                <form action="#" class="relative">
                    <input type="email" placeholder="Email Address" class="w-full bg-slate-900/50 border border-white/5 rounded-lg pl-4 pr-12 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all">
                    <button type="submit" class="absolute right-2 top-2 w-8 h-8 bg-indigo-600 rounded flex items-center justify-center hover:bg-indigo-500 transition-colors">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </button>
                </form>
            </div>
        </div>

        <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-xs text-center md:text-left">
                &copy; {{ date('Y') }} Eventra. All rights reserved. Built by VoxDroid (@VoxDroid).
            </p>
            <div class="flex gap-6">
                <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                    System Online
                </span>
            </div>
        </div>
    </div>
</footer>
