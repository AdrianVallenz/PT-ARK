@extends('layouts.admin')

@section('title', 'Panel Admin - Ringkasan')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Dashboard Outer Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-6 shadow-xl sticky top-24 bg-black/45">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800/60">
                        <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white font-extrabold text-sm shadow-md animate-pulse">A</div>
                        <div>
                            <h4 class="font-bold text-slate-100 dark:text-slate-100 text-slate-900 text-sm">Administrator</h4>
                            <span class="text-[9px] uppercase tracking-wider text-brand-red font-semibold">Tingkat Tertinggi</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-brand-red text-white font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                                <span>Ringkasan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span>Kelola Produk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.inbox') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span>Kotak Masuk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>Pengaturan Web</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Main Panel: Analytics Overview -->
            <div class="col-span-1 lg:col-span-9 space-y-8">
                
                <!-- Welcome header -->
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">RINGKASAN SISTEM</h2>
                        <p class="text-xs text-brand-light-grey">Statistik operasional terenkripsi platform PT Andalan Reka Karya</p>
                    </div>
                    <span class="text-[10px] px-3 py-1 rounded bg-green-500/10 border border-green-500/20 text-green-400 font-mono flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-ping"></span>
                        Cloud Storage Disk: {{ strtoupper(App\Models\CompanySetting::getVal('storage_disk', 'public')) }}
                    </span>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
                    <div class="p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-xs text-brand-light-grey uppercase font-semibold">Total Solusi ITS</span>
                        <h3 class="text-3xl font-black text-white dark:text-white text-brand-black mt-2">{{ $stats['products_count'] }}</h3>
                        <p class="text-[9px] text-brand-red mt-1">Produk terdaftar di web</p>
                    </div>
                    
                    <div class="p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-xs text-brand-light-grey uppercase font-semibold">Pesan Belum Dibaca</span>
                        <h3 class="text-3xl font-black text-brand-red mt-2 animate-pulse">{{ $stats['unread_messages'] }}</h3>
                        <p class="text-[9px] text-brand-red mt-1">Butuh respon segera</p>
                    </div>

                    <div class="p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-xs text-brand-light-grey uppercase font-semibold">Total Pesan Masuk</span>
                        <h3 class="text-3xl font-black text-white dark:text-white text-brand-black mt-2">{{ $stats['messages_count'] }}</h3>
                        <p class="text-[9px] text-brand-light-grey mt-1">Keseluruhan kontak klien</p>
                    </div>

                    <div class="p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-xs text-brand-light-grey uppercase font-semibold">Total Anggota</span>
                        <h3 class="text-3xl font-black text-white dark:text-white text-brand-black mt-2">{{ $stats['total_users'] }}</h3>
                        <p class="text-[9px] text-brand-light-grey mt-1">User terdaftar</p>
                    </div>
                </div>

                <!-- Tables Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Recent contact inquiries -->
                    <div class="glass-card dark:glass-card glass-card-light border border-slate-800/60 rounded-xl p-6 bg-black/35 shadow-lg">
                        <h3 class="text-lg font-bold text-slate-100 dark:text-slate-100 text-slate-900 mb-4 border-b border-slate-800/50 pb-2 uppercase">Pesan Masuk Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($recentSubmissions as $sub)
                                <div class="p-4 rounded border border-slate-800/80 bg-brand-black/40 flex justify-between items-start gap-4">
                                    <div>
                                        <h4 class="font-bold text-xs text-slate-200">{{ $sub->name }}</h4>
                                        <span class="text-[9px] text-brand-light-grey">{{ $sub->email }}</span>
                                        <p class="text-[10px] text-brand-light-grey line-clamp-1 mt-1">{{ $sub->message }}</p>
                                    </div>
                                    <span class="text-[8px] px-2 py-0.5 rounded font-mono uppercase {{ $sub->status === 'unread' ? 'bg-brand-red/10 text-brand-red' : 'bg-green-500/10 text-green-400' }}">
                                        {{ $sub->status }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center py-8 text-xs text-brand-light-grey">Belum ada pesan masuk</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Users -->
                    <div class="glass-card dark:glass-card glass-card-light border border-slate-800/60 rounded-xl p-6 bg-black/35 shadow-lg">
                        <h3 class="text-lg font-bold text-slate-100 dark:text-slate-100 text-slate-900 mb-4 border-b border-slate-800/50 pb-2 uppercase">Pengguna Baru</h3>
                        <div class="space-y-4">
                            @foreach($recentUsers as $u)
                                <div class="p-4 rounded border border-slate-800/80 bg-brand-black/40 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-850 flex items-center justify-center text-xs font-bold text-slate-300">
                                            {{ substr($u->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-xs text-slate-200">{{ $u->name }}</h4>
                                            <span class="text-[9px] text-brand-light-grey">{{ $u->email }}</span>
                                        </div>
                                    </div>
                                    <span class="text-[8px] px-2 py-0.5 rounded font-mono bg-slate-800 text-slate-300 uppercase">
                                        {{ $u->role }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
