@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Multimodal Fleet & Expedition Carriers' : 'Armada Ekspedisi & Logistik Multimodal')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5 font-mono">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#E7F5DC] text-[#384226] border border-[#B6C99B] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#728156] animate-pulse"></span>
                    {{ $isEn ? '4 Authorized Multimodal Carriers' : '4 Mitra Armada Ekspedisi Resmi' }}
                </span>
                <span class="text-xs text-stone-300">&bull;</span>
                <span class="text-xs text-[#728156] font-semibold">Inland • Ocean • Air Logistics</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1D2617] tracking-tight">
                {{ $isEn ? 'Multimodal Transport Fleet & Carriers' : 'Armada Ekspedisi Logistik Multimodal' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                {{ $isEn ? 'Profile and specifications of the 4 multimodal transport fleets operating the freight corridor from Takengon Highlands to domestic and global destination hubs.' : 'Profil dan spesifikasi 4 armada ekspedisi terpadu yang mengoperasikan koridor angkutan barang dari Dataran Tinggi Gayo hingga pelabuhan tujuan nasional dan global.' }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('shipments.create') }}" class="btn-brand-accent px-4 py-2.5 rounded-2xl text-xs font-bold flex items-center gap-1.5 shadow-md active:scale-95 transition-all">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ $isEn ? 'New Cargo Shipment' : 'Buat Pengiriman Baru' }}</span>
            </a>
        </div>
    </div>

    <!-- 4 Cards Grid: 4 Dedicated Carriers -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @php
            $carrierDetails = [
                'AGLN' => [
                    'title' => 'AgriLian Logistics Fleet',
                    'subtitle' => 'Highland Refrigerated Cold-Chain & Heavy-Duty Wingbox Trucking',
                    'subtitle_id' => 'Armada Truk Rantai Dingin & Wingbox Pegunungan Gayo',
                    'mode_badge' => 'TRUK DARAT',
                    'mode_color' => 'bg-amber-100 text-amber-900 border-amber-300',
                    'mode_color_badge' => 'bg-amber-950/85 text-amber-200 border-amber-400/40',
                    'image' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=900&q=80',
                    'image_alt' => 'Truk Pendingin Rantai Dingin Logistik AgriLian Gayo',
                    'icon' => '<svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>',
                    'route' => 'Hub Takengon (1.400 mdpl) ➔ Koridor Bireuen ➔ Pelabuhan Belawan / Bandara KNO',
                    'spec' => 'Truk Isuzu Giga FVR Wingbox & Thermo-King Reefer (-20°C s/d +15°C)',
                    'capacity' => '12.000 kg (12 Ton / Muatan 200 Karung Kopi)',
                    'features' => ['Sensor Suhu & Kelembaban IoT', 'Pelacakan GPS Satelit Realtime', 'Proteksi GrainPro Hermetis'],
                ],
                'SMDR' => [
                    'title' => 'Samudera Indonesia Feeder',
                    'subtitle' => 'Strait of Malacca Container Feeder Liner Service',
                    'subtitle_id' => 'Kapal Feeder Petikemas Selat Malaka (Belawan - Singapura)',
                    'mode_badge' => 'KAPAL FEEDER LAUT',
                    'mode_color' => 'bg-cyan-100 text-cyan-900 border-cyan-300',
                    'mode_color_badge' => 'bg-cyan-950/85 text-cyan-200 border-cyan-400/40',
                    'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=900&q=80',
                    'image_alt' => 'Kapal Petikemas Feeder Samudera Indonesia Selat Malaka',
                    'icon' => '<svg class="w-5 h-5 text-cyan-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
                    'route' => 'Terminal Petikemas Pelabuhan Belawan ➔ Selat Malaka ➔ Port of Singapore',
                    'spec' => 'Kapal Petikemas Feeder Dedikasi KM Samudera Nusantara (130 Meter)',
                    'capacity' => '450 TEUs Kontainer Petikemas Ekspor-Impor',
                    'features' => ['Koneksi Plug Reefer Dingin Aktif', 'Jadwal Reguler 2x Seminggu', 'Sertifikasi Karantina Tumbuhan'],
                ],
                'MAERSK' => [
                    'title' => 'Maersk Line Ocean Transport',
                    'subtitle' => 'Intercontinental Ultra-Large Ocean Container Liner',
                    'subtitle_id' => 'Kapal Petikemas Samudera Jalur Internasional (Rotterdam Direct)',
                    'mode_badge' => 'KAPAL SAMUDERA',
                    'mode_color' => 'bg-blue-100 text-blue-900 border-blue-300',
                    'mode_color_badge' => 'bg-blue-950/85 text-blue-200 border-blue-400/40',
                    'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=900&q=80',
                    'image_alt' => 'Kapal Petikemas Samudera Internasional Maersk Line Rotterdam',
                    'icon' => '<svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>',
                    'route' => 'Port of Singapore Transshipment Hub ➔ Terusan Suez ➔ Port of Rotterdam (Maasvlakte)',
                    'spec' => 'Triple-E Class Ocean Liner Vessel (400 Meter, Kapasitas Raksasa)',
                    'capacity' => '18.000 TEUs Petikemas Global',
                    'features' => ['Sertifikat ISO 22000 & HACCP Pangan', 'Segel Pabean Bea Cukai Global', 'Telemetri AIS Satelit Terkoneksi'],
                ],
                'GIA' => [
                    'title' => 'Garuda Indonesia Cargo',
                    'subtitle' => 'High-Priority Express Air Freight Service',
                    'subtitle_id' => 'Pesawat Kargo Udara Cepat Ekspor-Impor Prioritas Tinggi',
                    'mode_badge' => 'PESAWAT UDARA',
                    'mode_color' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                    'mode_color_badge' => 'bg-emerald-950/85 text-emerald-200 border-emerald-400/40',
                    'image' => 'https://images.unsplash.com/photo-1570710891163-6d3b5c47248b?auto=format&fit=crop&w=900&q=80',
                    'image_alt' => 'Pesawat Kargo Udara Cepat Garuda Indonesia Cargo',
                    'icon' => '<svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>',
                    'route' => 'Bandara Kualanamu (KNO) ➔ Bandara Soekarno-Hatta (CGK) ➔ Bandara Schiphol (AMS)',
                    'spec' => 'Boeing 737-800 Freighter & Airbus A330 Main Deck Cargo Hold',
                    'capacity' => '4.500 kg Muatan Udara Cepat',
                    'features' => ['Waktu Transit Tercepat (24-48 Jam)', 'Khusus Sampel Kopi Specialty & Buah Segar', 'Pengawasan Suhu Kabin Presisi'],
                ],
            ];
        @endphp

        @foreach($carriers as $c)
            @php
                $meta = $carrierDetails[$c->code] ?? [
                    'title' => $c->name,
                    'subtitle' => $c->transport_mode . ' Transport Fleet',
                    'subtitle_id' => 'Armada Transportasi ' . $c->transport_mode,
                    'mode_badge' => $c->transport_mode,
                    'mode_color' => 'bg-slate-100 text-slate-800 border-slate-300',
                    'mode_color_badge' => 'bg-slate-900/85 text-slate-200 border-slate-400/40',
                    'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80',
                    'image_alt' => 'Armada Transportasi Multimodal',
                    'icon' => '<svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>',
                    'route' => 'Koridor Logistik Terjadwal',
                    'spec' => 'Armada Standar Multimodal Ekspor-Impor',
                    'capacity' => 'Sesuai Kapasitas Operasional',
                    'features' => ['Pelacakan GPS Aktif', 'Kepatuhan Standar Keselamatan'],
                ];
            @endphp

            <div class="group bg-white rounded-3xl border-2 border-[#CFE1B9] shadow-2xs hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col">
                <!-- Carrier Real Image Banner -->
                <div class="relative h-44 sm:h-48 w-full overflow-hidden bg-slate-900 shrink-0">
                    <img src="{{ $meta['image'] }}" 
                         alt="{{ $meta['image_alt'] ?? $meta['title'] }}" 
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out brightness-95" 
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80'">
                    
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent"></div>
                    
                    <!-- Top Badges on Image -->
                    <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold uppercase border backdrop-blur-md shadow-xs {{ $meta['mode_color_badge'] }}">
                            {{ $meta['mode_badge'] }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/95 text-emerald-800 backdrop-blur-md shadow-xs font-mono">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $isEn ? 'Fleet Active' : 'Armada Aktif' }}
                        </span>
                    </div>

                    <!-- Bottom Info on Image -->
                    <div class="absolute bottom-3 left-4 right-4">
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <span class="font-mono text-xs font-black text-amber-300 drop-shadow">[{{ $c->code }}]</span>
                            <span class="text-white/60 text-xs">&bull;</span>
                            <span class="text-[11px] font-mono font-medium text-white/90 drop-shadow">{{ $c->name }}</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-black text-white tracking-tight drop-shadow-md leading-tight">
                            {{ $meta['title'] }}
                        </h3>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-4">
                        <!-- Subtitle & Mode -->
                        <div class="flex items-center gap-2.5 text-xs text-slate-500 border-b border-[#E7F5DC] pb-3">
                            <div class="w-8 h-8 rounded-xl bg-[#F9FBF7] border border-[#CFE1B9] flex items-center justify-center shrink-0 shadow-2xs">
                                {!! $meta['icon'] !!}
                            </div>
                            <p class="text-[11px] text-slate-600 font-medium leading-relaxed">
                                {{ $isEn ? $meta['subtitle'] : $meta['subtitle_id'] }}
                            </p>
                        </div>

                        <!-- Spesifikasi Teknis & Rute -->
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                <span class="text-[9px] font-bold text-slate-400 uppercase font-mono block mb-0.5">
                                    {{ $isEn ? 'Primary Logistics Corridor / Route:' : 'Rute / Koridor Logistik Utama:' }}
                                </span>
                                <span class="text-slate-800 font-bold block text-xs">{{ $meta['route'] }}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase font-mono block mb-0.5">
                                        {{ $isEn ? 'Vessel / Fleet Type:' : 'Jenis Kendaraan / Armada:' }}
                                    </span>
                                    <span class="text-slate-700 font-semibold block text-[11px]">{{ $meta['spec'] }}</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase font-mono block mb-0.5">
                                        {{ $isEn ? 'Payload Capacity:' : 'Kapasitas Muatan:' }}
                                    </span>
                                    <span class="text-slate-900 font-mono font-bold block text-[11px]">{{ $meta['capacity'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Fitur Unggulan -->
                        <div>
                            <span class="text-[9px] font-bold text-slate-400 uppercase font-mono block mb-1.5">
                                {{ $isEn ? 'Key Capabilities & Compliance:' : 'Standar Kepatuhan & Fitur Unggulan:' }}
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($meta['features'] as $f)
                                    <span class="px-2 py-0.5 rounded-md bg-[#E7F5DC] text-[#384226] border border-[#B6C99B]/60 text-[10px] font-semibold font-mono flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[#728156]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $f }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Kontak PIC & Statistik Operasional -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-500 mt-2">
                        <div class="flex items-center gap-2.5 font-mono text-[10px]">
                            <span class="flex items-center gap-1 text-slate-600">
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $c->contact_email }}</span>
                            </span>
                            <span>&bull;</span>
                            <span class="text-slate-600">{{ $c->phone }}</span>
                        </div>

                        <div class="font-mono font-bold text-[#728156] text-right text-xs">
                            <span>{{ number_format($c->shipments_count ?? 0) }} {{ $isEn ? 'Consignments' : 'Pengiriman' }}</span>
                            @if(($c->shipments_sum_weight_kg ?? 0) > 0)
                                <span class="text-slate-400 font-normal">({{ number_format($c->shipments_sum_weight_kg / 1000, 1) }} Ton)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>
@endsection
