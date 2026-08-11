@extends('layouts.admin')

@section('title', 'Panel Admin - Ringkasan')

@section('content')
<section class="py-6 sm:py-12 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Dashboard Outer Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Analytics Overview -->
            <div class="col-span-1 lg:col-span-9 space-y-6 sm:space-y-8">
                
                <!-- Welcome header -->
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">RINGKASAN SISTEM</h2>
                        <p class="text-xs text-brand-light-grey">Statistik operasional platform PT Andalan Reka Karya</p>
                    </div>
                    <span class="text-[10px] px-3 py-1 rounded bg-green-500/10 border border-green-500/20 text-green-400 font-mono flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-ping"></span>
                        Cloud Storage Disk: {{ strtoupper(App\Models\CompanySetting::getVal('storage_disk', 'public')) }}
                    </span>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                    <div class="p-4 sm:p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-[10px] sm:text-xs text-brand-light-grey uppercase font-semibold block">Total Solusi ITS</span>
                        <h3 class="text-2xl sm:text-3xl font-black text-white dark:text-white mt-1 sm:mt-2">{{ $stats['products_count'] }}</h3>
                        <p class="text-[9px] text-brand-red mt-1">Produk terdaftar</p>
                    </div>
                    
                    <div class="p-4 sm:p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-[10px] sm:text-xs text-brand-light-grey uppercase font-semibold block">Pesan Unread</span>
                        <h3 class="text-2xl sm:text-3xl font-black text-brand-red mt-1 sm:mt-2 animate-pulse">{{ $stats['unread_messages'] }}</h3>
                        <p class="text-[9px] text-brand-red mt-1">Butuh respon</p>
                    </div>

                    <div class="p-4 sm:p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-[10px] sm:text-xs text-brand-light-grey uppercase font-semibold block">Total Pesan</span>
                        <h3 class="text-2xl sm:text-3xl font-black text-white dark:text-white mt-1 sm:mt-2">{{ $stats['messages_count'] }}</h3>
                        <p class="text-[9px] text-brand-light-grey mt-1">Kontak klien</p>
                    </div>

                    <div class="p-4 sm:p-6 rounded-xl border border-slate-800/80 bg-brand-black/40 glass-card">
                        <span class="text-[10px] sm:text-xs text-brand-light-grey uppercase font-semibold block">Total Anggota</span>
                        <h3 class="text-2xl sm:text-3xl font-black text-white dark:text-white mt-1 sm:mt-2">{{ $stats['total_users'] }}</h3>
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
