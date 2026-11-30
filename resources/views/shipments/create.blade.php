@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Create New Cargo Shipment' : 'Buat Pengiriman Kargo Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5 font-mono">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#E7F5DC] text-[#384226] border border-[#B6C99B] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#728156] animate-pulse"></span>
                    {{ $isEn ? 'New Cargo Shipment Entry (Export / Import / Domestic)' : 'Entri Pengiriman Kargo Baru (Ekspor / Impor / Domestik)' }}
                </span>
                <span class="text-xs text-stone-300">&bull;</span>
                <span class="text-xs text-[#728156] font-semibold">Takengon Highland Logistics Hub</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1D2617] tracking-tight">{{ $isEn ? 'Create New Cargo Shipment' : 'Buat Pengiriman Kargo Baru' }}</h1>
        </div>
        <a href="{{ route('shipments.index') }}" class="btn-brand-outline px-4 py-2 rounded-2xl text-xs flex items-center gap-2 font-bold self-start active:scale-95 shadow-2xs">
            &larr; {{ $isEn ? 'Back to Shipment List' : 'Kembali ke Daftar Pengiriman' }}
        </a>
    </div>

    <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. Consignee & Routing Logistics -->
        <div class="bg-white/95 rounded-3xl p-6 sm:p-7 border-2 border-[#CFE1B9] shadow-sm backdrop-blur-xs space-y-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#1D2617] border-b border-[#E7F5DC] pb-3 flex items-center gap-2 font-mono">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <span>{{ $isEn ? '1. Business Partner & Multimodal Logistics Corridor' : '1. Mitra Bisnis & Koridor Logistik Multimodal' }}</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-[#1D2617]">{{ $isEn ? 'Buyer / Consignee *' : 'Pembeli / Penerima (Consignee) *' }}</label>
                        <button type="button" onclick="openQuickCustomerModal()" class="text-[11px] font-bold text-[#728156] hover:text-[#051F20] flex items-center gap-1 transition-colors cursor-pointer" title="{{ $isEn ? 'Quick add a new customer / consignee' : 'Tambah cepat pembeli / mitra baru' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>{{ $isEn ? '+ Quick Add Partner' : '+ Tambah Mitra/Customer' }}</span>
                        </button>
                    </div>
                    <div class="space-y-1.5">
                        <div class="relative">
                            <input type="text" id="customer_search_input" 
                                   placeholder="{{ $isEn ? '🔍 Type name or email to search...' : '🔍 Ketik nama atau email untuk mencari...' }}" 
                                   class="w-full px-3.5 py-2 rounded-xl border border-stone-200 text-xs bg-slate-50 font-medium focus:bg-white focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                        </div>
                        <select name="customer_id" id="customer_select" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs bg-white font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                            <option value="">{{ $isEn ? 'Select Buyer / Consignee...' : 'Pilih Pembeli / Penerima (Consignee)...' }}</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                    {{ $cust->name }} ({{ $cust->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Carrier Fleet / Transport Mode *' : 'Armada Pengangkut / Carrier *' }}</label>
                    <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs bg-white font-mono font-semibold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                        <option value="">{{ $isEn ? 'Select Carrier Fleet...' : 'Pilih Armada Pengangkut...' }}</option>
                        @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }} [{{ $carrier->transport_mode }}]
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Origin Hub / Location *' : 'Lokasi / Pelabuhan Asal (Origin) *' }}</label>
                    <select name="origin_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs bg-white font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ (old('origin_id') == $loc->id || $loc->code === 'IDTKN') ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Destination Hub / Location *' : 'Lokasi / Pelabuhan Tujuan (Destination) *' }}</label>
                    <select name="destination_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs bg-white font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                        <option value="">{{ $isEn ? 'Select Destination...' : 'Pilih Lokasi / Pelabuhan Tujuan...' }}</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ (old('destination_id') == $loc->id || $loc->code === 'NLRTM') ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Commodity Classification & Volume -->
        <div class="bg-white/95 rounded-3xl p-6 sm:p-7 border-2 border-[#CFE1B9] shadow-sm backdrop-blur-xs space-y-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#1D2617] border-b border-[#E7F5DC] pb-3 flex items-center gap-2 font-mono">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <span>{{ $isEn ? '2. Commodity Classification & Scheduling' : '2. Klasifikasi Komoditas & Estimasi Waktu' }}</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Commodity Name / Cargo Description *' : 'Nama Komoditas / Jenis Muatan *' }}</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', 'Kopi Arabika Gayo Specialty Grade 1 (Organik Fairtrade)') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                    <div class="flex items-center gap-2 mt-2 text-[11px] text-stone-500">
                        <span class="font-medium">{{ $isEn ? 'Quick Presets:' : 'Preset Pilihan:' }}</span>
                        <button type="button" onclick="document.querySelector('[name=cargo_type]').value='Kopi Arabika Gayo Specialty Grade 1 (Organik Fairtrade)'" class="hover:underline text-[#728156] font-bold cursor-pointer">Kopi Gayo Organik</button>
                        <span>&bull;</span>
                        <button type="button" onclick="document.querySelector('[name=cargo_type]').value='Alpukat Mentega Gayo & Cabai Merah Segar (Rantai Dingin)'" class="hover:underline text-[#728156] font-bold cursor-pointer">Alpukat & Cabai Dingin</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Total Weight (KG) *' : 'Total Bobot (KG) *' }}</label>
                    <input type="number" step="0.01" name="weight_kg" value="{{ old('weight_kg', '12000') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Estimated Volume (CBM)' : 'Estimasi Volume (CBM)' }}</label>
                    <input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm', '30.00') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Scheduled Departure Time *' : 'Jadwal Keberangkatan / Muat *' }}</label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs font-mono font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-[#1D2617] mb-1.5">{{ $isEn ? 'Destination Target Arrival (ETA) *' : 'Target Estimasi Tiba di Lokasi Tujuan (ETA) *' }}</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(21)->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-xs font-mono font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all shadow-2xs">
                </div>
            </div>
        </div>

        <!-- 3. Packing Shipment Items (Multi-Item Dynamic) -->
        <div class="bg-white/95 rounded-3xl p-6 sm:p-7 border-2 border-[#CFE1B9] shadow-sm backdrop-blur-xs space-y-5">
            <div class="flex items-center justify-between border-b border-[#E7F5DC] pb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#1D2617] flex items-center gap-2 font-mono">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>{{ $isEn ? '3. Lot Specifications & Packaging (Multi-Item)' : '3. Spesifikasi Lot Barang & Kemasan (Multi-Item)' }}</span>
                </h3>
                <button type="button" onclick="addItemRow()" class="px-3 py-1.5 rounded-xl bg-[#E7F5DC] hover:bg-[#CFE1B9] text-[#384226] border border-[#B6C99B] text-xs font-bold font-mono flex items-center gap-1.5 transition-all cursor-pointer shadow-2xs active:scale-95">
                    <span>+ {{ $isEn ? 'Add Commodity Lot' : 'Tambah Lot Komoditas' }}</span>
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                <div class="item-row p-4 rounded-2xl bg-[#F9FBF7] border border-[#CFE1B9]/80 grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs items-end">
                    <div class="sm:col-span-5">
                        <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Lot Description / Bag Specification *' : 'Deskripsi Lot / Karung *' }}</label>
                        <input type="text" name="items[0][item_name]" value="Arabica Gayo Wet Hulled Premium Lot #01" required
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Quantity (Bags/Units) *' : 'Jumlah (Karung/Koli) *' }}</label>
                        <input type="number" name="items[0][quantity]" value="200" min="1" required
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Total Weight (kg) *' : 'Berat Total (kg) *' }}</label>
                        <input type="number" step="0.01" name="items[0][weight_kg]" value="12000" min="0.1" required
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
                    </div>
                    <div class="sm:col-span-1 flex justify-center pb-1">
                        <button type="button" disabled class="p-2 text-stone-300 cursor-not-allowed" title="{{ $isEn ? 'Minimum 1 primary item' : 'Minimal 1 item utama' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('shipments.index') }}" class="btn-brand-outline px-5 py-2.5 rounded-2xl text-xs font-bold active:scale-95">
                {{ $isEn ? 'Cancel' : 'Batal' }}
            </a>
            <button type="submit" class="btn-brand-accent px-6 py-2.5 rounded-2xl text-xs font-bold shadow-md cursor-pointer active:scale-95">
                {{ $isEn ? 'Save & Register Shipment →' : 'Simpan & Daftarkan Pengiriman →' }}
            </button>
        </div>
    </form>
</div>

<!-- Modal Pop-up: Tambah Cepat Mitra / Customer Baru -->
<div id="quickCustomerModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full border border-stone-200 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#E7F5DC] flex items-center justify-center text-[#728156]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#1D2617]">{{ $isEn ? 'Quick Register New Partner' : 'Tambah Cepat Mitra / Customer' }}</h3>
                    <p class="text-[11px] text-stone-500">{{ $isEn ? 'Instantly creates buyer / consignee account' : 'Daftarkan pembeli / penerima langsung di tempat' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeQuickCustomerModal()" class="text-stone-400 hover:text-stone-700 text-xl font-bold p-1 cursor-pointer">&times;</button>
        </div>

        <div id="quickCustError" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs"></div>
        <div id="quickCustSuccess" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold"></div>

        <form id="quickCustForm" onsubmit="submitQuickCustomer(event)" class="space-y-3.5 text-xs">
            <div>
                <label class="block font-bold text-stone-700 mb-1">{{ $isEn ? 'Company / Partner Name *' : 'Nama Perusahaan / Mitra Pembeli *' }}</label>
                <input type="text" id="quick_cust_name" required placeholder="{{ $isEn ? 'e.g. PT Kopi Sejahtera Nusantara' : 'Misal: PT Kopi Sejahtera Nusantara' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 font-medium focus:ring-2 focus:ring-[#728156] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-stone-700 mb-1">{{ $isEn ? 'Active Email Address *' : 'Alamat Email Aktif *' }}</label>
                <input type="email" id="quick_cust_email" required placeholder="{{ $isEn ? 'e.g. partner@example.com' : 'Misal: buyer.global@gmail.com' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 font-medium focus:ring-2 focus:ring-[#728156] focus:outline-none">
                <p class="text-[10px] text-stone-400 mt-1">{{ $isEn ? 'Default initial password: password123' : 'Kata sandi awal otomatis: password123' }}</p>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
                <button type="button" onclick="closeQuickCustomerModal()" class="px-4 py-2 rounded-xl border border-stone-300 font-bold text-stone-600 hover:bg-stone-50 cursor-pointer">
                    {{ $isEn ? 'Cancel' : 'Batal' }}
                </button>
                <button type="submit" id="quickCustBtn" class="px-5 py-2 rounded-xl bg-[#728156] hover:bg-[#051F20] text-white font-bold flex items-center gap-1.5 transition-colors cursor-pointer">
                    <span>{{ $isEn ? 'Save & Select Partner' : 'Simpan & Pilih Mitra' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Searchable Customer Dropdown Filter
    const searchInput = document.getElementById('customer_search_input');
    const customerSelect = document.getElementById('customer_select');
    let originalOptions = Array.from(customerSelect.options);

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.toLowerCase().trim();
            customerSelect.innerHTML = '';
            
            const matched = originalOptions.filter((opt, idx) => {
                if (idx === 0) return true; // keep placeholder
                return opt.text.toLowerCase().includes(term);
            });
            
            matched.forEach(opt => customerSelect.appendChild(opt.cloneNode(true)));
            
            // If user typed something and exactly 1 partner matches, auto-select it!
            if (matched.length === 2 && term.length > 0) {
                customerSelect.selectedIndex = 1;
            }
        });
    }

    // Quick Customer Modal
    function openQuickCustomerModal() {
        document.getElementById('quickCustError').classList.add('hidden');
        document.getElementById('quickCustSuccess').classList.add('hidden');
        document.getElementById('quickCustForm').reset();
        document.getElementById('quickCustomerModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('quick_cust_name').focus(), 100);
    }

    function closeQuickCustomerModal() {
        document.getElementById('quickCustomerModal').classList.add('hidden');
    }

    async function submitQuickCustomer(e) {
        e.preventDefault();
        const btn = document.getElementById('quickCustBtn');
        const errBox = document.getElementById('quickCustError');
        const name = document.getElementById('quick_cust_name').value.trim();
        const email = document.getElementById('quick_cust_email').value.trim();

        errBox.classList.add('hidden');
        btn.disabled = true;
        btn.innerHTML = '<span>Menyimpan...</span>';

        try {
            const res = await fetch("{{ route('shipments.quickCustomer') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name, email })
            });

            const data = await res.json();

            if (!res.ok) {
                let errMsg = data.message || 'Gagal mendaftarkan mitra baru.';
                if (data.errors) {
                    errMsg = Object.values(data.errors).flat().join('<br>');
                }
                errBox.innerHTML = errMsg;
                errBox.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = '<span>{{ $isEn ? "Save & Select Partner" : "Simpan & Pilih Mitra" }}</span>';
                return;
            }

            // Successfully created: add to select option and select it!
            const newOpt = document.createElement('option');
            newOpt.value = data.user.id;
            newOpt.textContent = `${data.user.name} (${data.user.email})`;
            newOpt.selected = true;

            customerSelect.appendChild(newOpt);
            originalOptions.push(newOpt.cloneNode(true));
            customerSelect.value = data.user.id;

            if (searchInput) {
                searchInput.value = data.user.name;
            }

            closeQuickCustomerModal();

            // Friendly toast alert
            alert("✓ " + (data.message || 'Mitra baru berhasil didaftarkan dan langsung terpilih!'));

        } catch (err) {
            errBox.textContent = 'Terjadi kesalahan jaringan atau server.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span>{{ $isEn ? "Save & Select Partner" : "Simpan & Pilih Mitra" }}</span>';
        }
    }

    // Dynamic Multi-Item Rows
    let itemIndex = 1;
    function addItemRow() {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'item-row p-4 rounded-2xl bg-[#F9FBF7] border border-[#CFE1B9]/80 grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs items-end';
        row.innerHTML = `
            <div class="sm:col-span-5">
                <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Lot Description / Bag Specification *' : 'Deskripsi Lot / Karung *' }}</label>
                <input type="text" name="items[${itemIndex}][item_name]" placeholder="{{ $isEn ? 'e.g. Arabica Gayo Wine Anaerobic Lot #02' : 'Misal: Arabica Gayo Wine Anaerob Lot #02' }}" required
                       class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-medium focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
            </div>
            <div class="sm:col-span-3">
                <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Quantity (Bags/Units) *' : 'Jumlah (Karung/Koli) *' }}</label>
                <input type="number" name="items[${itemIndex}][quantity]" value="50" min="1" required
                       class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
            </div>
            <div class="sm:col-span-3">
                <label class="block font-bold text-[#1D2617] mb-1">{{ $isEn ? 'Total Weight (kg) *' : 'Berat Total (kg) *' }}</label>
                <input type="number" step="0.01" name="items[${itemIndex}][weight_kg]" value="3000" min="0.1" required
                       class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-mono font-bold focus:ring-2 focus:ring-[#728156] focus:border-[#728156] focus:outline-none transition-all">
            </div>
            <div class="sm:col-span-1 flex justify-center pb-1">
                <button type="button" onclick="this.closest('.item-row').remove()" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl cursor-pointer transition-colors active:scale-90" title="{{ $isEn ? 'Remove this lot' : 'Hapus Lot Ini' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }
</script>
@endsection
