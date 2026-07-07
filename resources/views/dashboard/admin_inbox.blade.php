@extends('layouts.admin')

@section('title', 'Panel Admin - Kotak Masuk')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-6 shadow-xl sticky top-24 bg-black/45">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800/60">
                        <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white font-extrabold text-sm">A</div>
                        <div>
                            <h4 class="font-bold text-slate-100 dark:text-slate-100 text-slate-900 text-sm">Administrator</h4>
                            <span class="text-[9px] uppercase tracking-wider text-brand-red font-semibold">Tingkat Tertinggi</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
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
                            <a href="{{ route('admin.inbox') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-brand-red text-white font-bold transition">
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

            <!-- Right Main Panel: Inbox Submissions List -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">
                
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">Kotak Masuk Pesan (Inbox)</h2>
                    <p class="text-xs text-brand-light-grey">Lihat pengajuan kemitraan, pertanyaan, dan proposal penawaran dari calon klien</p>
                </div>

                <div class="space-y-6">
                    @forelse($submissions as $sub)
                        <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 flex flex-col justify-between overflow-hidden shadow-lg bg-black/35">
                            
                            <!-- Header info -->
                            <div class="flex justify-between items-start gap-4 flex-wrap border-b border-slate-800/50 pb-3 mb-4">
                                <div class="text-xs">
                                    <h4 class="font-bold text-sm text-slate-200">{{ $sub->name }}</h4>
                                    <span class="text-brand-light-grey block mt-0.5">Email: <strong>{{ $sub->email }}</strong> @if($sub->company) | Perusahaan: <strong>{{ $sub->company }}</strong> @endif</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] text-brand-light-grey font-mono">{{ $sub->created_at->format('d M Y H:i') }} WIB</span>
                                    @if($sub->status === 'unread')
                                        <span class="text-[9px] px-2.5 py-0.5 rounded bg-brand-red/15 border border-brand-red/25 text-brand-red uppercase font-semibold animate-pulse">Belum Dibaca</span>
                                    @else
                                        <span class="text-[9px] px-2.5 py-0.5 rounded bg-green-500/15 border border-green-500/25 text-green-400 uppercase font-semibold">Telah Dibaca</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Message content -->
                            <p class="text-xs text-slate-300 dark:text-slate-300 text-slate-800 leading-relaxed whitespace-pre-wrap">{{ $sub->message }}</p>

                            <!-- Actions -->
                            <div class="mt-6 pt-4 border-t border-slate-800/50 flex justify-between items-center flex-wrap gap-4 text-xs">
                                <form method="POST" action="{{ route('admin.inbox.toggle', $sub->id) }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold {{ $sub->status === 'unread' ? 'text-blue-400 hover:text-blue-300' : 'text-slate-400 hover:text-white' }} transition">
                                        {{ $sub->status === 'unread' ? 'Tandai Telah Dibaca' : 'Tandai Belum Dibaca' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.inbox.destroy', $sub->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-brand-red hover:text-brand-red-dark transition">
                                        Hapus Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-20 glass-card rounded-xl border border-slate-800/60 p-8">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <h4 class="font-bold text-slate-400">Kotak Masuk Kosong</h4>
                            <p class="text-xs text-brand-light-grey mt-2">Belum ada calon klien atau pengunjung yang mengisi formulir kontak saat ini.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div>{{ $submissions->links() }}</div>

            </div>

        </div>
    </div>
</section>
@endsection
