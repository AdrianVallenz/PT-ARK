@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<section class="py-24 flex items-center justify-center relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light min-h-[80vh]">
    <div class="max-w-md w-full px-4 z-10 animate-fade-in-up">
        
        <!-- Auth Card -->
        <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/80 p-8 shadow-2xl relative overflow-hidden bg-black/45">
            <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
            
            <div class="text-center mb-8">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4">
                    <svg class="h-10 w-10 text-brand-red" viewBox="0 0 100 100" fill="currentColor">
                        <polygon points="10,90 40,10 60,10 30,90" />
                        <polygon points="45,90 65,30 80,30 60,90" fill="#ffffff" class="dark:fill-white fill-brand-dark-grey" />
                        <polygon points="50,90 70,50 90,50 70,90" fill="#e01a22" />
                    </svg>
                </a>
                <h2 class="text-2xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase tracking-wide">DAFTAR AKUN BARU</h2>
                <p class="text-xs text-brand-light-grey mt-2">Daftar untuk mengajukan penawaran dan memantau tiket pesan</p>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase text-slate-300 dark:text-slate-300 text-slate-700 tracking-wider mb-1">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" required value="{{ old('name') }}" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                    @error('name') <span class="text-[10px] text-brand-red mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase text-slate-300 dark:text-slate-300 text-slate-700 tracking-wider mb-1">Alamat Email *</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                    @error('email') <span class="text-[10px] text-brand-red mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase text-slate-300 dark:text-slate-300 text-slate-700 tracking-wider mb-1">Nomor Telepon (Opsional)</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                    @error('phone') <span class="text-[10px] text-brand-red mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase text-slate-300 dark:text-slate-300 text-slate-700 tracking-wider mb-1">Kata Sandi *</label>
                    <input type="password" id="password" name="password" required class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                    @error('password') <span class="text-[10px] text-brand-red mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase text-slate-300 dark:text-slate-300 text-slate-700 tracking-wider mb-1">Konfirmasi Kata Sandi *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center border-t border-slate-800/60 pt-4">
                <span class="text-xs text-brand-light-grey">Sudah memiliki akun?</span>
                <a href="{{ route('login') }}" class="text-xs text-brand-red font-semibold hover:underline ml-1">Masuk di sini</a>
            </div>
        </div>

    </div>
</section>
@endsection
