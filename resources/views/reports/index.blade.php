@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Cargo Reports & Data Export' : 'Laporan & Ekspor Data Kargo')

@section('content')
<div class="space-y-6">

    <!-- Header Section (Screen Only) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <div class="flex items-center gap-2 mb-1.5 font-mono">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#E7F5DC] text-[#384226] border border-[#B6C99B] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#728156] animate-pulse"></span>
                    {{ $isEn ? 'Official Freight Audit Reports' : 'Pusat Laporan & Audit Rekapitulasi Kargo' }}
                </span>
                <span class="text-xs text-stone-300">&bull;</span>
                <span class="text-xs text-[#728156] font-semibold">Real-Time Data & CSV Export</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1D2617] tracking-tight">
                {{ $isEn ? 'Cargo Reports & Data Export Center' : 'Laporan Rekapitulasi & Ekspor Data' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                {{ $isEn ? 'Complete recapitulation of multimodal shipments, commodity tonnage, transit compliance, and downloadable audit archives.' : 'Rekapitulasi lengkap pengiriman kargo multimoda, tonase komoditas, kepatuhan pabean, dan arsip audit yang dapat diunduh.' }}
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <!-- Tombol Ekspor CSV / Excel -->
            <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-4 py-2.5 rounded-2xl bg-white text-slate-700 hover:text-[#1D2617] hover:bg-[#E7F5DC] border border-[#CFE1B9] text-xs font-bold inline-flex items-center gap-2 shadow-2xs active:scale-95 transition-all"
               title="{{ $isEn ? 'Export to CSV / Excel' : 'Unduh File CSV / Excel' }}">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>{{ $isEn ? 'Export CSV' : 'Ekspor CSV' }}</span>
            </a>

            <!-- Tombol Cetak / PDF -->
            <button onclick="window.print()" class="btn-brand-accent px-4 py-2.5 rounded-2xl text-xs font-bold flex items-center gap-2 shadow-md active:scale-95 transition-all cursor-pointer">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>{{ $isEn ? 'Print / PDF' : 'Cetak Laporan' }}</span>
            </button>
        </div>
    </div>

    <!-- Kop Surat Resmi (Hanya Muncul Saat Dicetak / Save PDF) -->
    <div class="hidden print:block border-b-2 border-slate-900 pb-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight">AGRILIAN CARGOTRACE LOGISTICS</h1>
                <div class="text-[11px] font-bold text-slate-700 font-mono uppercase">LAPORAN REKAPITULASI RESMI AUDIT PENGIRIMAN KARGO MULTIMODA</div>
                <div class="text-[9px] text-slate-500">Hub Takengon • Pelabuhan Belawan • Bandara Kualanamu • Rotterdam Direct</div>
            </div>
            <div class="text-right text-[10px] font-mono text-slate-600">
                <div>Tanggal Cetak: {{ now()->format('d M Y, H:i') }} WIB</div>
                <div>User / Auditor: {{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
            </div>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border-2 border-[#CFE1B9] shadow-2xs">
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider block">{{ $isEn ? 'Total Consignments' : 'Total Pengiriman' }}</span>
            <div class="text-2xl font-black text-[#1D2617] mt-1 font-mono">{{ number_format($stats['total_shipments']) }}</div>
            <span class="text-[11px] text-slate-500 mt-0.5 block">{{ $isEn ? 'Shipments recorded' : 'Data kargo tercatat' }}</span>
        </div>

        <div class="bg-white rounded-3xl p-5 border-2 border-[#CFE1B9] shadow-2xs">
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider block">{{ $isEn ? 'Total Cargo Tonnage' : 'Total Tonase Bersih' }}</span>
            <div class="text-2xl font-black text-[#728156] mt-1 font-mono">{{ number_format($stats['total_tonnage_kg'] / 1000, 1) }} <span class="text-xs font-bold text-slate-500">Ton</span></div>
            <span class="text-[11px] text-slate-500 mt-0.5 block font-mono">({{ number_format($stats['total_tonnage_kg']) }} kg)</span>
        </div>

        <div class="bg-white rounded-3xl p-5 border-2 border-[#CFE1B9] shadow-2xs">
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider block">{{ $isEn ? 'Delivered Safely' : 'Terkirim Sukses' }}</span>
            <div class="text-2xl font-black text-emerald-700 mt-1 font-mono">{{ number_format($stats['delivered_count']) }}</div>
            <span class="text-[11px] text-emerald-600 mt-0.5 block font-semibold">{{ $isEn ? 'Reached Destination' : 'Selesai di Tujuan' }}</span>
        </div>

        <div class="bg-white rounded-3xl p-5 border-2 border-[#CFE1B9] shadow-2xs">
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider block">{{ $isEn ? 'On-Time Reliability' : 'Tingkat Keandalan' }}</span>
            <div class="text-2xl font-black text-blue-700 mt-1 font-mono">{{ $stats['on_time_rate'] }}%</div>
            <span class="text-[11px] text-slate-500 mt-0.5 block">{{ $stats['delayed_count'] }} {{ $isEn ? 'delayed shipments' : 'mengalami kendala' }}</span>
        </div>
    </div>

    <!-- Filter Bar (Screen only, hidden on print) -->
    <div class="bg-white rounded-3xl p-5 border-2 border-[#CFE1B9] shadow-2xs no-print">
        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs items-end">
            <div>
                <label class="block font-bold text-slate-700 mb-1 font-mono text-[11px]">{{ $isEn ? 'Cargo Status' : 'Status Pengiriman' }}</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-stone-300 font-medium focus:ring-2 focus:ring-[#728156] focus:outline-none">
                    <option value="">{{ $isEn ? 'All Statuses' : 'Semua Status' }}</option>
                    <option value="CREATED" {{ request('status') === 'CREATED' ? 'selected' : '' }}>Created / Draft</option>
                    <option value="BOOKED" {{ request('status') === 'BOOKED' ? 'selected' : '' }}>Booked / Scheduled</option>
                    <option value="IN_TRANSIT" {{ request('status') === 'IN_TRANSIT' ? 'selected' : '' }}>In Transit (Dalam Perjalanan)</option>
                    <option value="DELIVERED" {{ request('status') === 'DELIVERED' ? 'selected' : '' }}>Delivered (Terkirim)</option>
                    <option value="CUSTOMS_HOLD" {{ request('status') === 'CUSTOMS_HOLD' ? 'selected' : '' }}>Customs Hold (Bea Cukai)</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1 font-mono text-[11px]">{{ $isEn ? 'Expedition Carrier' : 'Armada Ekspedisi' }}</label>
                <select name="carrier_id" class="w-full px-3 py-2 rounded-xl border border-stone-300 font-medium focus:ring-2 focus:ring-[#728156] focus:outline-none">
                    <option value="">{{ $isEn ? 'All 4 Carriers' : 'Semua 4 Armada' }}</option>
                    @foreach($carriers as $car)
                        <option value="{{ $car->id }}" {{ request('carrier_id') == $car->id ? 'selected' : '' }}>
                            {{ $car->name }} [{{ $car->transport_mode }}]
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1 font-mono text-[11px]">{{ $isEn ? 'Departure Date' : 'Tanggal Berangkat Mulai' }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-xl border border-stone-300 font-mono focus:ring-2 focus:ring-[#728156] focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#728156] hover:bg-[#051F20] text-white font-bold transition-colors cursor-pointer shadow-2xs">
                    {{ $isEn ? 'Filter Report' : 'Terapkan Filter' }}
                </button>
                @if(request()->hasAny(['status', 'carrier_id', 'date_from', 'date_to']))
                    <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-xl border border-stone-300 font-bold text-stone-600 hover:bg-stone-50 transition-colors" title="Reset filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Report -->
    <div class="bg-white rounded-3xl border-2 border-[#CFE1B9] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E7F5DC] flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-[#1D2617] uppercase tracking-wider font-mono flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#728156]"></span>
                <span>{{ $isEn ? 'Consignment Audit Data Table' : 'Tabel Rekapitulasi Data Pengiriman Kargo' }}</span>
            </h3>
            <span class="text-xs font-mono font-bold text-slate-400">{{ count($shipments) }} {{ $isEn ? 'records' : 'baris data' }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-[#F9FBF7] text-slate-700 font-mono text-[11px] border-b border-[#CFE1B9]">
                    <tr>
                        <th class="py-3 px-4 font-bold">No.</th>
                        <th class="py-3 px-4 font-bold">Nomor Resi / Waybill</th>
                        <th class="py-3 px-4 font-bold">Tanggal</th>
                        <th class="py-3 px-4 font-bold">Komoditas & Muatan</th>
                        <th class="py-3 px-4 font-bold text-right">Bobot (kg)</th>
                        <th class="py-3 px-4 font-bold">Mitra / Customer</th>
                        <th class="py-3 px-4 font-bold">Armada & Moda</th>
                        <th class="py-3 px-4 font-bold">Rute Asal ➔ Tujuan</th>
                        <th class="py-3 px-4 font-bold text-center">Status</th>
                        <th class="py-3 px-4 font-bold text-right no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $idx => $s)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-[#1D2617]">
                                <a href="{{ route('track.public', $s->tracking_number) }}" target="_blank" class="hover:underline text-[#728156]">
                                    {{ $s->tracking_number }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap">
                                {{ $s->expected_departure ? date('d/m/Y', strtotime($s->expected_departure)) : '-' }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900 max-w-xs truncate" title="{{ $s->cargo_type }}">
                                {{ $s->cargo_type }}
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-right text-slate-900 whitespace-nowrap">
                                {{ number_format($s->weight_kg) }} kg
                            </td>
                            <td class="py-3 px-4 text-slate-700 font-medium">
                                {{ $s->customer->name ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap">
                                {{ $s->carrier->name ?? '-' }}
                                <span class="block text-[10px] text-slate-400">[{{ $s->carrier->transport_mode ?? '-' }}]</span>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                                {{ $s->origin->city ?? 'Origin' }} ➔ {{ $s->destination->city ?? 'Dest' }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase border
                                    {{ $s->status === 'DELIVERED' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : '' }}
                                    {{ $s->status === 'IN_TRANSIT' ? 'bg-blue-50 text-blue-700 border-blue-300' : '' }}
                                    {{ in_array($s->status, ['CREATED', 'BOOKED']) ? 'bg-amber-50 text-amber-700 border-amber-300' : '' }}
                                    {{ $s->status === 'CUSTOMS_HOLD' ? 'bg-purple-50 text-purple-700 border-purple-300' : '' }}
                                ">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right no-print whitespace-nowrap">
                                <a href="{{ route('shipments.print', $s->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#E7F5DC] text-slate-700 hover:text-[#1D2617] font-bold text-[11px] inline-flex items-center gap-1 transition-colors" title="Cetak Surat Jalan">
                                    <svg class="w-3 h-3 text-[#728156]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    <span>Resi</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400 italic">
                                {{ $isEn ? 'No consignment records found matching the filter.' : 'Tidak ada data pengiriman yang sesuai dengan kriteria filter.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-[#F9FBF7] font-mono font-bold text-slate-800 border-t border-[#CFE1B9]">
                    <tr>
                        <td colspan="4" class="py-3.5 px-4 text-right uppercase text-[11px]">TOTAL TONASE MUATAN:</td>
                        <td class="py-3.5 px-4 text-right text-sm text-[#728156]">{{ number_format($stats['total_tonnage_kg']) }} kg</td>
                        <td colspan="5" class="py-3.5 px-4 text-slate-500 font-normal text-[11px]">({{ number_format($stats['total_tonnage_kg'] / 1000, 2) }} Ton Metrik)</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Lembar Tanda Tangan Pengesahan Laporan (Hanya Muncul Saat Print / PDF) -->
    <div class="hidden print:block pt-8 mt-6 border-t border-slate-300">
        <div class="grid grid-cols-2 gap-8 text-xs text-center font-mono">
            <div>
                <p class="text-slate-500">Mengetahui,</p>
                <p class="font-bold text-slate-800 mt-0.5">Manajer Operasional Logistik</p>
                <div class="h-20"></div>
                <p class="font-bold border-t border-slate-400 pt-1 w-48 mx-auto">( ........................................ )</p>
            </div>
            <div>
                <p class="text-slate-500">Takengon, {{ now()->format('d M Y') }}</p>
                <p class="font-bold text-slate-800 mt-0.5">Petugas Verifikator Data</p>
                <div class="h-20"></div>
                <p class="font-bold border-t border-slate-400 pt-1 w-48 mx-auto">( {{ auth()->user()->name }} )</p>
            </div>
        </div>
    </div>

</div>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            padding: 0 !important;
        }
    }
</style>
@endsection
