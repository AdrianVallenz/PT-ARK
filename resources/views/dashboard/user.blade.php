@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-12">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Dashboard Pengguna</span>
            <h1 class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase">AKUN SAYA</h1>
            <p class="text-xs text-black dark:text-brand-light-grey mt-1">Kelola profil dan pantau pesan pengajuan Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Panel: Edit Profile Form -->
            <div class="col-span-1 lg:col-span-5">
                <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-8 shadow-xl relative overflow-hidden bg-black/40">
                    <h2 class="text-xl font-bold text-black dark:text-slate-100 mb-6 uppercase border-b border-slate-800/60 pb-3">Profil Saya</h2>
                    
                    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        
                        <!-- Avatar Display & Input -->
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-full bg-slate-800 border-2 border-brand-red overflow-hidden shrink-0 flex items-center justify-center">
                                @if($user->avatar)
                                    <img src="{{ Storage::disk('public')->url($user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-brand-red" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                @endif
                            </div>
                            <div>
                                <label for="avatar" class="block text-xs font-bold text-brand-red cursor-pointer hover:underline uppercase">Ubah Foto Profil</label>
                                <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*" onchange="document.getElementById('avatar-name').innerText = this.files[0].name">
                                <span id="avatar-name" class="text-[10px] text-black dark:text-brand-light-grey block mt-1">Format: JPG, PNG, WEBP (Max 2MB)</span>
                            </div>
                        </div>

                        <div>
                            <label for="name" class="block text-xs font-bold uppercase text-black dark:text-slate-350 tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                            @error('name') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-black dark:text-brand-light-grey tracking-wider mb-2">Alamat Email (Tidak Dapat Diubah)</label>
                            <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm opacity-50 cursor-not-allowed">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase text-black dark:text-slate-355 tracking-wider mb-2">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                            @error('phone') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <hr class="border-slate-800/80 my-6">

                        <div class="bg-brand-red/5 p-4 rounded-lg border border-brand-red/10 mb-4">
                            <span class="text-[10px] text-brand-red font-bold uppercase block mb-1">Keamanan Sandi</span>
                            <span class="text-[9px] text-black dark:text-brand-light-grey">Kosongkan jika Anda tidak ingin mengganti kata sandi lama Anda.</span>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold uppercase text-black dark:text-slate-350 tracking-wider mb-2">Kata Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red pr-10">
                                <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-red transition">
                                    <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                            @error('password') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase text-black dark:text-slate-350 tracking-wider mb-2">Konfirmasi Kata Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red pr-10">
                                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-red transition">
                                    <svg id="password_confirmation-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            <span>Simpan Profil</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Panel: Message Submission History -->
            <div class="col-span-1 lg:col-span-7">
                <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-8 shadow-xl bg-black/40">
                    <h2 class="text-xl font-bold text-black dark:text-slate-100 mb-6 uppercase border-b border-slate-800/60 pb-3">Riwayat Pengajuan Pesan</h2>
                    
                    @if(count($submissions) > 0)
                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2">
                            @foreach($submissions as $submission)
                                <div class="p-5 rounded-xl border border-slate-800/80 bg-brand-black/35 relative overflow-hidden">
                                    <div class="flex justify-between items-start gap-4 flex-wrap">
                                        <div>
                                            <span class="text-[10px] text-black dark:text-brand-light-grey">{{ $submission->created_at->format('d M Y H:i') }} WIB</span>
                                            <h4 class="font-bold text-sm text-black dark:text-slate-200 mt-1">Pesan dari Instansi/Perusahaan: {{ $submission->company ?? '-' }}</h4>
                                        </div>
                                        <div>
                                            @if($submission->status === 'unread')
                                                <span class="text-[9px] px-2 py-0.5 rounded bg-brand-red/10 border border-brand-red/20 text-brand-red uppercase font-semibold">Terkirim</span>
                                            @elseif($submission->status === 'read')
                                                <span class="text-[9px] px-2 py-0.5 rounded bg-blue-500/10 border border-blue-500/20 text-blue-400 uppercase font-semibold">Dibaca Admin</span>
                                            @else
                                                <span class="text-[9px] px-2 py-0.5 rounded bg-green-500/10 border border-green-500/20 text-green-400 uppercase font-semibold">Ditanggapi</span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-xs text-black dark:text-brand-light-grey mt-3 leading-relaxed whitespace-pre-line border-t border-slate-800/50 pt-3">{{ $submission->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="w-12 h-12 text-black dark:text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <h4 class="font-bold text-black dark:text-slate-400 text-sm">Belum Ada Riwayat Pesan</h4>
                            <p class="text-xs text-black dark:text-brand-light-grey mt-2">Pesan kontak yang Anda kirim menggunakan email ini akan tercatat di sini.</p>
                            <a href="{{ route('contact') }}" class="inline-block mt-4 px-4 py-2 bg-brand-red text-white text-xs font-semibold rounded hover:bg-brand-red-dark">Kirim Pesan Pertama</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
