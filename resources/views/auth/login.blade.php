@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="py-24 flex items-center justify-center relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light min-h-[80vh]">
    <div class="max-w-md w-full px-4 z-10 animate-fade-in-up">
        
        <!-- Auth Card -->
        <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/80 p-8 shadow-2xl relative overflow-hidden bg-black/45">
            <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
            
            <div class="text-center mb-8">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="inline-block mb-4">
                    <img src="{{ asset('images/logoark.png') }}" alt="PT Andalan Reka Karya Logo" class="h-16 w-auto object-contain mx-auto">
                </a>
                <h2 class="text-2xl font-extrabold text-black dark:text-slate-100 uppercase tracking-wide">MASUK KE PLATFORM</h2>
                <p class="text-xs text-black dark:text-brand-light-grey mt-2">Gunakan akun Anda untuk masuk ke sistem PT ARK</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-6">
                @csrf

                <!-- General Error (e.g. rate limiting or bad credentials) -->
                @if($errors->has('email'))
                    <div class="p-4 rounded-lg bg-brand-red/10 border border-brand-red/20 text-xs text-brand-red">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Alamat Email</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider">Kata Sandi (Password)</label>
                        <a href="#" onclick="alert('Fitur reset password dapat diaktifkan setelah mail server dikonfigurasi.'); return false;" class="text-[10px] text-brand-red hover:underline uppercase font-semibold">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="w-full px-4 py-3 rounded-lg glass-input dark:glass-input glass-input-light text-sm focus:outline-none focus:border-brand-red pr-10">
                        <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-red transition">
                            <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                    @error('password') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-slate-700 text-brand-red focus:ring-brand-red focus:ring-opacity-20 bg-slate-900">
                    <label for="remember" class="ml-2 text-xs text-black dark:text-slate-300">Ingat Saya di Perangkat Ini</label>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center justify-center gap-2">
                    <span>Masuk Aplikasi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                </button>
            </form>

            <div class="mt-8 text-center border-t border-slate-800/60 pt-6">
                <span class="text-xs text-black dark:text-brand-light-grey">Belum memiliki akun?</span>
                <a href="{{ route('register') }}" class="text-xs text-brand-red font-semibold hover:underline ml-1">Daftar Akun Baru</a>
            </div>
        </div>

    </div>
</section>
@endsection
