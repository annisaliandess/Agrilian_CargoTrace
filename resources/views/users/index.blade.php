@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Staff & User Management - AgriLian' : 'Manajemen Staf & Pengguna - AgriLian')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
@endphp

<div class="space-y-6">

    <!-- Top Breadcrumb & Actions Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-2 border-b border-[#CFE1B9]/60">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-[#728156] transition-colors">{{ $isEn ? 'Dashboard' : 'Dasbor' }}</a>
                <span>/</span>
                <span class="text-[#1D2617] font-bold">{{ $isEn ? 'Staff Management' : 'Manajemen Staf & Akses' }}</span>
            </div>
            <h1 class="text-2xl font-black text-[#1D2617] tracking-tight flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#728156] text-white flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </span>
                <span>{{ $isEn ? 'Staff & Access Governance' : 'Pusat Manajemen Staf & Otorisasi' }}</span>
            </h1>
            <p class="text-xs text-slate-600 mt-1">
                {{ $isEn 
                    ? 'Official provisioning center for internal operational staff, logistics managers, and system administrators.' 
                    : 'Pusat penerbitan akun resmi internal untuk staf operasional logistik, manajer, dan administrator sistem.' }}
            </p>
        </div>

        <!-- Tombol Tambah Staf Baru -->
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="openCreateStaffModal()" 
                    class="btn-brand-accent px-4 py-2.5 rounded-xl text-xs font-bold shadow-md cursor-pointer flex items-center gap-2 hover:scale-[1.02] active:scale-95 transition-all">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>{{ $isEn ? '+ Provision New Staff' : '+ Terbitkan Staf Baru' }}</span>
            </button>
        </div>
    </div>

    <!-- Alert Keamanan Role-Based Access Control (RBAC) -->
    <div class="p-4 rounded-2xl bg-gradient-to-r from-[#E7F5DC] to-[#f4fbf0] border border-[#CFE1B9] flex items-start gap-3.5 shadow-2xs">
        <div class="p-2 rounded-xl bg-[#728156] text-white shrink-0 mt-0.5 shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <div class="text-xs leading-relaxed">
            <h4 class="font-bold text-[#1D2617] text-sm">
                {{ $isEn ? 'Security Governance: Strict Role Segregation' : 'Tata Kelola Keamanan: Isolasi Hak Akses Staf' }}
            </h4>
            <p class="text-slate-700 mt-0.5">
                {{ $isEn 
                    ? 'Public self-registration is strictly restricted to Customers (Shippers/Buyers). Operational staff members who have permissions to advance cargo state machine and create checkpoints can only be provisioned internally through this admin dashboard.' 
                    : 'Pendaftaran mandiri di web publik dibatasi ketat hanya untuk Customer (Eksportir/Buyer). Seluruh akun Staf Operasional yang memiliki hak istimewa mengubah status kargo dan menerbitkan checkpoint wajib diterbitkan secara internal melalui dasbor ini.' }}
            </p>
        </div>
    </div>

    <!-- Metric KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#CFE1B9] shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-mono">{{ $isEn ? 'Internal Staff' : 'Staf Internal' }}</span>
            <div class="text-2xl font-black text-[#1D2617] mt-1">{{ $stats['total_staff'] }}</div>
            <span class="text-[10px] text-[#728156] font-semibold mt-0.5 block">{{ $isEn ? 'Authorized Personnel' : 'Personel Berwenang' }}</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-[#CFE1B9] shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-mono">{{ $isEn ? 'Field Operators' : 'Staf Operasional' }}</span>
            <div class="text-2xl font-black text-emerald-800 mt-1">{{ $stats['total_operator'] }}</div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $isEn ? 'Cargo & Checkpoint Ops' : 'Update Kargo & Checkpoint' }}</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-[#CFE1B9] shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-mono">{{ $isEn ? 'Administrators' : 'Administrator' }}</span>
            <div class="text-2xl font-black text-purple-900 mt-1">{{ $stats['total_admin'] }}</div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $isEn ? 'Full System Governance' : 'Kontrol Sistem Penuh' }}</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-[#CFE1B9] shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-mono">{{ $isEn ? 'Customers / Shippers' : 'Mitra / Customer' }}</span>
            <div class="text-2xl font-black text-blue-900 mt-1">{{ $stats['total_customer'] }}</div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $isEn ? 'Public Waybill Access' : 'Akses Resi Mandiri' }}</span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-[#CFE1B9] shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ $isEn ? 'Search name or email...' : 'Cari nama atau email...' }}" 
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-[#CFE1B9] text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-slate-50/50">
            </div>

            <!-- Role Filter -->
            <select name="role" onchange="this.form.submit()" 
                    class="px-3 py-2 rounded-xl border border-[#CFE1B9] text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-slate-50/50">
                <option value="">{{ $isEn ? 'All Account Roles' : 'Semua Peran Akun' }}</option>
                <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>{{ $isEn ? 'Logistics Operator Staff' : 'Staf Operasional Logistik' }}</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>{{ $isEn ? 'Logistics Manager' : 'Manajer Operasional' }}</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>{{ $isEn ? 'Customer / Shipper' : 'Mitra Kargo (Customer)' }}</option>
            </select>

            @if(request('search') || request('role'))
                <a href="{{ route('users.index') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        <span class="text-xs text-slate-500 font-mono">
            {{ $isEn ? 'Total Records:' : 'Total Terdata:' }} <b>{{ $users->total() }}</b>
        </span>
    </div>

    <!-- Table of Users -->
    <div class="bg-white rounded-2xl border border-[#CFE1B9] shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAF6] text-[#1D2617] uppercase text-[10px] font-bold tracking-wider font-mono border-b border-[#CFE1B9]">
                    <tr>
                        <th class="py-3 px-4">#ID</th>
                        <th class="py-3 px-4">{{ $isEn ? 'User Profile & Contact' : 'Profil Pengguna & Kontak' }}</th>
                        <th class="py-3 px-4">{{ $isEn ? 'Role / Privilege' : 'Peran / Hak Akses' }}</th>
                        <th class="py-3 px-4">{{ $isEn ? 'System Scope' : 'Cakupan Wewenang' }}</th>
                        <th class="py-3 px-4">{{ $isEn ? 'Registered Date' : 'Tanggal Bergabung' }}</th>
                        <th class="py-3 px-4 text-center">{{ $isEn ? 'Status' : 'Status Akun' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-[#F8FAF6]/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-400">#{{ $u->id }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @php
                                        $initial = strtoupper(substr($u->name, 0, 1));
                                        $avatarBg = match($u->role) {
                                            'admin' => 'bg-purple-100 text-purple-800 border-purple-300',
                                            'operator' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                            'manager' => 'bg-blue-100 text-blue-800 border-blue-300',
                                            default => 'bg-slate-100 text-slate-700 border-slate-300',
                                        };
                                    @endphp
                                    <div class="w-8 h-8 rounded-full border flex items-center justify-center font-bold text-xs {{ $avatarBg }}">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-[#1D2617] text-xs flex items-center gap-1.5">
                                            <span>{{ $u->name }}</span>
                                            @if($u->id === auth()->id())
                                                <span class="px-1.5 py-0.2 rounded text-[9px] bg-[#E7F5DC] text-[#235347] font-bold border border-[#728156]/30">Anda</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 font-mono">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($u->role === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-purple-100 text-purple-900 border border-purple-200 uppercase font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                        Administrator
                                    </span>
                                @elseif($u->role === 'operator')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200 uppercase font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $isEn ? 'Operations Staff' : 'Staf Operasional' }}
                                    </span>
                                @elseif($u->role === 'manager')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-blue-100 text-blue-900 border border-blue-200 uppercase font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        {{ $isEn ? 'Manager' : 'Manajer Operasi' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200 uppercase font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        {{ $isEn ? 'Customer / Shipper' : 'Mitra Kargo' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[11px] text-slate-600">
                                @if($u->role === 'admin')
                                    <span class="font-semibold text-purple-950">Akses Penuh: Pengguna, Kargo, Sistem & Log</span>
                                @elseif($u->role === 'operator')
                                    <span class="text-emerald-950">Update Checkpoint, Rekam Event, Status Kargo</span>
                                @elseif($u->role === 'manager')
                                    <span class="text-blue-950">Monitoring Analytics, Laporan & Audit Log</span>
                                @else
                                    <span class="text-slate-500">Pelacakan Resi Mandiri & Informasi Komoditas</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[11px] font-mono text-slate-600">
                                {{ $u->created_at ? $u->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>Aktif</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                {{ $isEn ? 'No staff or users found matching criteria.' : 'Tidak ada data pengguna yang sesuai dengan pencarian.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-[#CFE1B9] bg-[#F8FAF6]">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal: Terbitkan Akun Staf Baru -->
<div id="create-staff-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs hidden transition-opacity">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-[#CFE1B9] shadow-2xl overflow-hidden animate-in fade-in duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B2B26] to-[#163832] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-[#E7F5DC]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </span>
                <div>
                    <h3 class="font-bold text-sm text-white">
                        {{ $isEn ? 'Provision Internal Staff Account' : 'Terbitkan Akun Staf Operasional Baru' }}
                    </h3>
                    <p class="text-[10px] text-[#CFE1B9]">
                        {{ $isEn ? 'Official credential issuance by Administrator' : 'Otorisasi resmi penerbitan akun oleh Administrator' }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCreateStaffModal()" class="text-white/60 hover:text-white p-1 rounded-lg transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Form Body -->
        <form method="POST" action="{{ route('users.store') }}" class="p-6 space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label for="staff-name" class="block text-xs font-bold text-[#1D2617] mb-1">
                    {{ $isEn ? 'Staff Full Name' : 'Nama Lengkap Staf' }} <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="staff-name" name="name" required placeholder="Contoh: Rahmad Dani, S.T." 
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#CFE1B9] text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-slate-50/50">
            </div>

            <!-- Email Staf -->
            <div>
                <label for="staff-email" class="block text-xs font-bold text-[#1D2617] mb-1">
                    {{ $isEn ? 'Official Work Email' : 'Alamat Email Staf' }} <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="staff-email" name="email" required placeholder="staf.operasional@agrilian.com" 
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#CFE1B9] text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-slate-50/50">
            </div>

            <!-- Peran / Jabatan Staf -->
            <div>
                <label for="staff-role" class="block text-xs font-bold text-[#1D2617] mb-1">
                    {{ $isEn ? 'Assigned Internal Role' : 'Jabatan / Peran Akses' }} <span class="text-rose-500">*</span>
                </label>
                <select id="staff-role" name="role" required 
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#CFE1B9] text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-white">
                    <option value="operator" selected>🟢 {{ $isEn ? 'Logistics Operations Staff (Update Status & Checkpoint)' : 'Staf Operasional Logistik (Hak Akses Update Checkpoint)' }}</option>
                    <option value="manager">🔵 {{ $isEn ? 'Logistics Manager (Monitoring & Analytics)' : 'Manajer Operasional (Monitoring & Laporan)' }}</option>
                    <option value="admin">🟣 {{ $isEn ? 'Administrator (Full System Control)' : 'Administrator (Kontrol Penuh Sistem)' }}</option>
                </select>
            </div>

            <!-- Grid Kata Sandi Baru dengan Buka/Tutup Mata -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                <!-- Password Baru -->
                <div>
                    <label for="staff-password" class="block text-xs font-bold text-[#1D2617] mb-1">
                        {{ $isEn ? 'Temporary Password' : 'Kata Sandi Baru' }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="staff-password" name="password" required placeholder="Min. 8 karakter" 
                               class="w-full pl-3 pr-9 py-2 rounded-xl border border-[#CFE1B9] text-xs font-mono font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-white shadow-2xs">
                        
                        <!-- Tombol Buka/Tutup Mata -->
                        <button type="button" onclick="toggleStaffPwd('staff-password', 'eye-open-spwd', 'eye-closed-spwd')" 
                                title="Buka/Tutup sandi" 
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer focus:outline-none">
                            <svg id="eye-open-spwd" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed-spwd" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="staff-password-conf" class="block text-xs font-bold text-[#1D2617] mb-1">
                        {{ $isEn ? 'Confirm Password' : 'Ulangi Sandi' }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="staff-password-conf" name="password_confirmation" required placeholder="Ulangi sandi" 
                               class="w-full pl-3 pr-9 py-2 rounded-xl border border-[#CFE1B9] text-xs font-mono font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#728156] bg-white shadow-2xs">
                        
                        <!-- Tombol Buka/Tutup Mata -->
                        <button type="button" onclick="toggleStaffPwd('staff-password-conf', 'eye-open-sconf', 'eye-closed-sconf')" 
                                title="Buka/Tutup sandi" 
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer focus:outline-none">
                            <svg id="eye-open-sconf" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed-sconf" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-3 border-t border-[#CFE1B9] flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeCreateStaffModal()" 
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                    {{ $isEn ? 'Cancel' : 'Batal' }}
                </button>
                <button type="submit" 
                        class="btn-brand-accent px-5 py-2 rounded-xl text-xs font-bold shadow-md cursor-pointer flex items-center gap-1.5 transition-transform active:scale-95">
                    <span>{{ $isEn ? 'Create Staff Account' : 'Terbitkan Akun Staf' }}</span>
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </form>

    </div>
</div>

@push('scripts')
<script>
    function openCreateStaffModal() {
        const m = document.getElementById('create-staff-modal');
        if (m) m.classList.remove('hidden');
    }

    function closeCreateStaffModal() {
        const m = document.getElementById('create-staff-modal');
        if (m) m.classList.add('hidden');
    }

    function toggleStaffPwd(inputId, openIconId, closedIconId) {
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
@endpush
@endsection
