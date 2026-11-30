@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Create Customer Account — AgriLian' : 'Daftar Akun Mitra Baru — AgriLian')

@section('content')
<div class="max-w-4xl lg:max-w-5xl mx-auto my-5 sm:my-8 px-3 sm:px-4">
    <!-- Register Split Card: 100% Harmonis & Konsisten dengan Login Card -->
    <div class="bg-gradient-to-b from-[#E7F5DC] via-[#F4F9EE] to-[#E7F5DC] rounded-2xl sm:rounded-3xl shadow-xl shadow-[#728156]/15 border-2 border-[#B6C99B] overflow-hidden grid grid-cols-1 sm:grid-cols-12 items-stretch">
        
        <!-- Kolom Samping Kiri: Panel Gambar Kebun Kopi Agro Highland (Konsisten dengan Login) -->
        <div class="sm:col-span-5 lg:col-span-6 relative overflow-hidden flex flex-col justify-between p-6 sm:p-7 lg:p-8 text-white min-h-[220px] sm:min-h-full">
            <!-- Background Image Kopi Agro Dataran Tinggi Gayo -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/coffee.jpg') }}');"></div>
            
            <!-- Directional Shading / Gradient Overlay Bernuansa Highland Forest Gelap -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#11180D] via-[#1D2617]/85 to-[#1D2617]/65 backdrop-blur-[0.5px]"></div>
            
            <!-- Konten Panel Gambar Samping Kiri -->
            <div class="relative z-10 flex flex-col justify-between h-full space-y-4 sm:space-y-6">
                <!-- Bagian Atas: Badge Koridor & Headline Informatif -->
                <div>
                    <!-- Badge Koridor Multimoda -->
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/20 text-[10px] sm:text-[11px] font-mono text-[#CFE1B9] font-semibold w-fit mb-2.5 sm:mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#B6C99B] animate-pulse"></span>
                        {{ $isEn ? 'Highland Agro-Export Network' : 'Jaringan Kemitraan Ekspor Agro' }}
                    </div>

                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight leading-tight">
                        {{ $isEn ? 'Join the Highland Multimodal Logistics Ecosystem' : 'Bergabung dengan Ekosistem Logistik Ekspor Agro Highland' }}
                    </h2>
                    
                    <p class="text-xs sm:text-sm text-stone-200/90 leading-relaxed mt-2 sm:mt-2.5 font-normal max-w-lg">
                        {{ $isEn 
                            ? 'Self-registration dedicated for commodity shippers, highland coffee cooperatives, and international buyers.' 
                            : 'Pendaftaran mandiri resmi untuk mitra pengirim komoditas, koperasi kopi dataran tinggi Gayo, dan pembeli internasional.' }}
                    </p>
                </div>

                <!-- Bagian Bawah: 3 Feature Badges Real-Time (Konsisten dengan Login) -->
                <div class="hidden sm:flex flex-col space-y-2.5 pt-3">
                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-white/95 font-medium">
                        <div class="w-5 h-5 rounded-lg bg-[#728156]/50 flex items-center justify-center shrink-0 text-[#CFE1B9]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xs leading-tight">{{ $isEn ? 'Direct Self-Service Waybill Visibility' : 'Akses Pelacakan Resi Waybill Terpadu & Mandiri' }}</span>
                    </div>

                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-white/95 font-medium">
                        <div class="w-5 h-5 rounded-lg bg-[#728156]/50 flex items-center justify-center shrink-0 text-[#CFE1B9]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-xs leading-tight">{{ $isEn ? 'Real-Time Cold-Chain & Weather Telemetry' : 'Pemantauan Telemetri Rantai Dingin & Cuaca Rute' }}</span>
                    </div>

                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-white/95 font-medium">
                        <div class="w-5 h-5 rounded-lg bg-[#728156]/50 flex items-center justify-center shrink-0 text-[#CFE1B9]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-xs leading-tight">{{ $isEn ? 'Automatic Multi-Currency Forex Valuation' : 'Valuasi Devisa Otomatis IDR, USD & EUR' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Samping Kanan: Formulir Pendaftaran Ramping & Lega (Konsisten dengan Login) -->
        <div class="sm:col-span-7 lg:col-span-6 bg-[#F7FAF4] p-5 sm:p-7 flex flex-col justify-center items-center">
            <div class="w-full max-w-[390px] flex flex-col justify-between h-full py-1">
                <div>
                    <!-- Top Header: Sub-label & Tautan Cepat Lacak Resi -->
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[9px] font-mono font-bold tracking-wider text-[#728156] uppercase">
                            {{ $isEn ? 'CUSTOMER REGISTRATION' : 'PENDAFTARAN MITRA KARGO' }}
                        </span>
                        <a href="{{ route('track.public') }}" class="text-[11px] font-semibold text-[#728156] hover:text-[#384226] transition-colors flex items-center gap-1 font-mono">
                            <span>{{ $isEn ? 'Track Waybill →' : 'Lacak Resi →' }}</span>
                        </a>
                    </div>

                    <!-- Judul Utama Halaman Daftar -->
                    <h1 class="text-lg sm:text-xl font-bold text-[#1D2617] tracking-tight mb-2.5">
                        {{ $isEn ? 'Create Your Partner Account' : 'Buat Akun Mitra Baru' }}
                    </h1>

                    @if ($errors->any())
                        <div class="p-3 mb-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>{{ $error }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST" class="space-y-3">
                        @csrf
                        
                        <!-- Nama Lengkap / Usaha -->
                        <div>
                            <label for="name" class="block text-[11px] font-bold text-[#1D2617] mb-1">
                                {{ $isEn ? 'Full Name / Company Entity' : 'Nama Lengkap / Nama Usaha' }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="{{ $isEn ? 'e.g. CV Gayo Highland Mandiri' : 'Contoh: Koperasi Kopi Gayo Mandiri' }}" required autofocus
                                       class="w-full pl-8 pr-3 py-2 rounded-xl border border-[#CFE1B9] text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] focus:border-transparent transition-all shadow-2xs bg-white">
                            </div>
                        </div>

                        <!-- Email Aktif -->
                        <div>
                            <label for="email" class="block text-[11px] font-bold text-[#1D2617] mb-1">
                                {{ $isEn ? 'Active Email Address' : 'Alamat Email Aktif' }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="nama@email.com" required
                                       class="w-full pl-8 pr-3 py-2 rounded-xl border border-[#CFE1B9] text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] focus:border-transparent transition-all shadow-2xs bg-white">
                            </div>
                        </div>

                        <!-- Peran Akun Otomatis: Customer / Mitra Kargo -->
                        <input type="hidden" name="role" value="customer">
                        <div class="p-2.5 rounded-xl bg-[#E7F5DC]/70 border border-[#CFE1B9] flex items-start gap-2">
                            <div class="p-1 rounded-lg bg-[#728156] text-white shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="text-[10px] leading-tight text-slate-600">
                                <div class="font-bold text-[#1D2617] flex items-center gap-1.5 mb-0.5">
                                    <span>{{ $isEn ? 'Role Category:' : 'Kategori Akun:' }}</span>
                                    <span class="px-1.5 py-0.2 rounded bg-[#728156]/20 text-[#235347] font-bold text-[9px] uppercase font-mono">Customer</span>
                                </div>
                                <span>{{ $isEn ? 'Dedicated for shippers & buyers. Staff accounts are issued by admin.' : 'Khusus mitra kargo. Akun staf operasional diterbitkan resmi oleh admin.' }}</span>
                            </div>
                        </div>

                        <!-- Password & Confirm Password (Grid 2 Kolom) dengan Tombol Buka/Tutup Mata -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="password" class="block text-[11px] font-bold text-[#1D2617] mb-1">
                                    {{ $isEn ? 'Password' : 'Kata Sandi' }}
                                </label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" 
                                           placeholder="Min. 8 karakter" required
                                           class="w-full pl-3 pr-8 py-2 rounded-xl border border-[#CFE1B9] text-xs font-mono font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] focus:border-transparent transition-all shadow-2xs bg-white">
                                    
                                    <!-- Tombol Buka/Tutup Mata -->
                                    <button type="button" onclick="toggleVisibility('password', 'eye-open-pwd', 'eye-closed-pwd')" title="{{ $isEn ? 'Show / hide password' : 'Buka / Tutup kata sandi' }}"
                                            class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer transition-colors focus:outline-none">
                                        <svg id="eye-open-pwd" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg id="eye-closed-pwd" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-[11px] font-bold text-[#1D2617] mb-1">
                                    {{ $isEn ? 'Confirm Password' : 'Ulangi Sandi' }}
                                </label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" 
                                           placeholder="Ulangi sandi" required
                                           class="w-full pl-3 pr-8 py-2 rounded-xl border border-[#CFE1B9] text-xs font-mono font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] focus:border-transparent transition-all shadow-2xs bg-white">
                                    
                                    <!-- Tombol Buka/Tutup Mata -->
                                    <button type="button" onclick="toggleVisibility('password_confirmation', 'eye-open-conf', 'eye-closed-conf')" title="{{ $isEn ? 'Show / hide password' : 'Buka / Tutup kata sandi' }}"
                                            class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer transition-colors focus:outline-none">
                                        <svg id="eye-open-conf" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg id="eye-closed-conf" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Submit Utama -->
                        <button type="submit" class="btn-brand-accent w-full py-2.5 px-3 rounded-xl text-xs font-bold cursor-pointer transition-transform active:scale-[0.98] shadow-md flex items-center justify-center gap-1.5 mt-2">
                            <span>{{ $isEn ? 'Complete Partner Registration' : 'Daftarkan Akun Kemitraan' }}</span>
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Tautan ke Halaman Login (Konsisten) -->
                <div class="pt-2.5 mt-3 border-t border-[#CFE1B9] text-center text-[11px] text-[#4C5836]">
                    {{ $isEn ? 'Already have an account?' : 'Sudah memiliki akun mitra?' }}
                    <a href="{{ route('login') }}" class="font-bold text-[#728156] hover:text-[#384226] transition-colors ml-1">
                        {{ $isEn ? 'Sign in to Portal' : 'Masuk ke Portal di sini' }}
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function toggleVisibility(inputId, openIconId, closedIconId) {
        const input = document.getElementById(inputId);
        const openIcon = document.getElementById(openIconId);
        const closedIcon = document.getElementById(closedIconId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (openIcon) openIcon.classList.add('hidden');
            if (closedIcon) closedIcon.classList.remove('hidden');
        } else {
            input.type = 'password';
            if (openIcon) openIcon.classList.remove('hidden');
            if (closedIcon) closedIcon.classList.add('hidden');
        }
    }
</script>
@endsection
