@extends('layouts.admin')

@section('title', 'Panel Admin - Kotak Masuk')

@section('content')
<section class="py-6 sm:py-12 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Inbox Submissions List -->
            <div class="col-span-1 lg:col-span-9 space-y-6 sm:space-y-8 animate-fade-in-up">
                
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">Kotak Masuk Pesan (Inbox)</h2>
                    <p class="text-xs text-brand-light-grey">Lihat pengajuan kemitraan, pertanyaan, dan proposal penawaran dari calon klien</p>
                </div>

                {{-- Flash success message --}}
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error messages --}}
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-brand-red/10 border border-brand-red/30 text-brand-red text-sm font-semibold flex items-start gap-2">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <div class="space-y-6">
                    @forelse($submissions as $sub)
                        <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 overflow-hidden shadow-lg bg-black/35">
                            
                            <!-- Header info -->
                            <div class="p-6 pb-4">
                                <div class="flex justify-between items-start gap-4 flex-wrap border-b border-slate-800/50 pb-3 mb-4">
                                    <div class="text-xs">
                                        <h4 class="font-bold text-sm text-slate-200">{{ $sub->name }}</h4>
                                        <span class="text-brand-light-grey block mt-0.5">Email: <strong>{{ $sub->email }}</strong> @if($sub->company) | Perusahaan: <strong>{{ $sub->company }}</strong> @endif</span>
                                    </div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[9px] text-brand-light-grey font-mono">{{ $sub->created_at->format('d M Y H:i') }} WIB</span>
                                        @if($sub->replied_at)
                                            <span class="text-[9px] px-2.5 py-0.5 rounded bg-blue-500/15 border border-blue-500/25 text-blue-400 uppercase font-semibold">Sudah Dibalas</span>
                                        @endif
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
                                <div class="mt-5 pt-4 border-t border-slate-800/50 flex justify-between items-center flex-wrap gap-3 text-xs">
                                    <div class="flex items-center gap-3">
                                        <!-- Toggle Read -->
                                        <form method="POST" action="{{ route('admin.inbox.toggle', $sub->id) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold {{ $sub->status === 'unread' ? 'text-blue-400 hover:text-blue-300' : 'text-slate-400 hover:text-white' }} transition">
                                                {{ $sub->status === 'unread' ? 'Tandai Telah Dibaca' : 'Tandai Belum Dibaca' }}
                                            </button>
                                        </form>

                                        @if($sub->email)
                                            <!-- Reply Button -->
                                            <button type="button"
                                                onclick="toggleReplyForm({{ $sub->id }})"
                                                class="text-xs font-semibold text-green-400 hover:text-green-300 transition flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                                Balas via Email
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('admin.inbox.destroy', $sub->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-brand-red hover:text-brand-red-dark transition">
                                            Hapus Pesan
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Reply Form (hidden by default) -->
                            @if($sub->email)
                            <div id="reply-form-{{ $sub->id }}" class="hidden border-t border-slate-700/50 bg-slate-900/40 dark:bg-slate-900/60 p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                    <span class="text-xs font-bold text-slate-300 uppercase tracking-wider">Balas ke: <span class="text-green-400">{{ $sub->email }}</span></span>
                                </div>

                                <form method="POST" action="{{ route('admin.inbox.reply', $sub->id) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-1.5">Pesan Balasan *</label>
                                        <textarea
                                            name="reply_message"
                                            rows="5"
                                            required
                                            placeholder="Tulis balasan Anda di sini. Email akan dikirim langsung ke {{ $sub->email }}..."
                                            class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-slate-100 placeholder-slate-500 text-xs focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 transition resize-y"
                                        ></textarea>
                                        <p class="text-[10px] text-slate-500 mt-1">Email akan dikirim dengan format terstruktur beserta pesan asli pengirim.</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 hover:bg-green-500 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                            Kirim Balasan
                                        </button>
                                        <button type="button" onclick="toggleReplyForm({{ $sub->id }})" class="text-xs text-slate-400 hover:text-white transition">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                            @endif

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

<script>
    function toggleReplyForm(id) {
        const form = document.getElementById('reply-form-' + id);
        if (form) {
            form.classList.toggle('hidden');
            if (!form.classList.contains('hidden')) {
                form.querySelector('textarea')?.focus();
            }
        }
    }
</script>
@endsection
