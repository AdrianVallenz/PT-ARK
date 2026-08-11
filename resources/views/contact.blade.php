@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-left mb-12">
            <span data-i18n="contact.tagline" class="text-brand-red font-bold text-sm tracking-wider uppercase">Hubungi Kami</span>
            <h1 data-i18n="contact.title" class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase">HUBUNGI PT ANDALAN REKA KARYA</h1>
            <p data-i18n="contact.subtitle" class="text-xs text-black dark:text-brand-light-grey mt-1">Diskusikan Kebutuhan Rekayasa Lalu Lintas & Jalan Tol Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Contact details & Map -->
            <div class="col-span-1 lg:col-span-5 space-y-6">
                <!-- Details Card -->
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl">
                    <h2 data-i18n="contact.infoTitle" class="text-xl font-bold text-black dark:text-slate-100 mb-6 uppercase">Informasi Kontak</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 data-i18n="contact.hqAddress" class="font-bold text-black dark:text-slate-200 text-sm">Alamat Kantor Pusat</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1 leading-relaxed">{{ $address }}</p>
                                <a href="https://www.google.com/maps/search/?api=1&query=-7.545255,110.784100" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 mt-2 text-xs font-bold text-brand-red hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span data-i18n="contact.openMap">Buka Lokasi di Google Maps &rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 data-i18n="contact.emailLabel" class="font-bold text-black dark:text-slate-200 text-sm">Surat Elektronik (Email)</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1">{{ $email }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 data-i18n="contact.phoneLabel" class="font-bold text-black dark:text-slate-200 text-sm">Telepon / Fax</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1">{{ $phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive glassmorphism form -->
            <div class="col-span-1 lg:col-span-7">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 sm:p-12 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-12 -left-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
                    
                    <h2 data-i18n="contact.formTitle" class="text-2xl font-bold text-black dark:text-slate-100 mb-2 uppercase">Kirim Pesan</h2>
                    <p data-i18n="contact.formSubtitle" class="text-xs text-black dark:text-brand-light-grey mb-8">Pesan Anda akan langsung masuk ke Dashboard Admin kami.</p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Rate limiter error / Success -->
                        @if(session('error'))
                            <div class="p-4 rounded-lg bg-brand-red/10 border border-brand-red/20 text-xs text-brand-red">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" data-i18n="contact.nameLabel" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Nama Lengkap *</label>
                                <input type="text" id="name" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                                @error('name') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="email" data-i18n="contact.emailInputLabel" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Alamat Email *</label>
                                <input type="email" id="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                                @error('email') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="company" data-i18n="contact.companyLabel" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Nama Perusahaan / Instansi (Opsional)</label>
                            <input type="text" id="company" name="company" value="{{ old('company') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                            @error('company') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="message" data-i18n="contact.messageLabel" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Isi Pesan Anda *</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">{{ old('message') }}</textarea>
                            @error('message') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4 flex-wrap pt-4">
                            <button type="submit" class="w-full sm:w-auto px-8 py-4 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center justify-center gap-2 group">
                                <span data-i18n="contact.sendBtn">Kirim Pesan</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
