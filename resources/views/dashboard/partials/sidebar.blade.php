<div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-4 sm:p-6 shadow-xl lg:sticky lg:top-24 bg-black/45">
    <div class="flex items-center justify-between pb-3 lg:pb-4 border-b border-slate-800/60">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-red flex items-center justify-center text-white font-extrabold text-sm shadow-md animate-pulse shrink-0">A</div>
            <div>
                <h4 class="font-bold text-slate-100 dark:text-slate-100 text-slate-900 text-sm">Administrator</h4>
                <span class="text-[9px] uppercase tracking-wider text-brand-red font-semibold">Tingkat Tertinggi</span>
            </div>
        </div>
        <!-- Mobile Toggle Button -->
        <button type="button" onclick="document.getElementById('admin-sidebar-menu').classList.toggle('hidden')" class="lg:hidden px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition">
            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            <span>Menu Sidebar</span>
        </button>
    </div>
    
    <ul id="admin-sidebar-menu" class="hidden lg:block space-y-2 text-xs pt-4">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-red text-white font-bold' : 'border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                <span>Ringkasan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products*') ? 'bg-brand-red text-white font-bold' : 'border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span>Kelola Produk</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.inbox') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.inbox*') ? 'bg-brand-red text-white font-bold' : 'border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>Kotak Masuk</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.partners') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.partners*') || request()->routeIs('admin.partner.*') ? 'bg-brand-red text-white font-bold' : 'border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Logo Partner</span>
            </a>
        </li>

        <li class="pt-4 pb-1 border-t border-slate-800/60">
            <span class="px-4 text-[9px] uppercase tracking-wider text-slate-500 font-bold">Sistem</span>
        </li>
        <li>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.settings*') ? 'bg-brand-red text-white font-bold' : 'border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Pengaturan Web</span>
            </a>
        </li>
    </ul>
</div>
