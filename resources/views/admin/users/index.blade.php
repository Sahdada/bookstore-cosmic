@extends('layouts.admin')

@section('title', 'List User Terdaftar')
@section('page_title', 'List User yang Sudah Terdaftar')
@section('page_description', 'Kelola dan pantau seluruh pengguna terdaftar pada aplikasi toko buku COSMIC')

@section('content')
<div class="space-y-6">

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto flex-grow">
            <!-- Search Bar -->
            <div class="relative flex-grow max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#879B83]">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau nomor HP user..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-xs transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
            </div>

            <!-- Role Selector -->
            <select name="role" onchange="this.form.submit()" class="bg-[#F7F7F0] border border-[#E1E7DC] text-[#26382C] text-xs font-semibold rounded-xl px-3.5 py-2.5 outline-none focus:border-[#879B83]">
                <option value="">Semua Peran (Role)</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User (Pelanggan)</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
            </select>

            <button type="submit" class="bg-[#26382C] hover:bg-[#556852] text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-xs">
                Filter
            </button>

            @if(request('search') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-rose-700 hover:text-rose-900 flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>

        <div class="text-xs text-[#879B83] shrink-0 font-medium">
            Total Terdaftar: <strong class="text-[#26382C] font-bold">{{ $users->total() }} User</strong>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
        <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
            <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                <i class="fa-solid fa-users text-[#6E836A]"></i>
                <span>Daftar Pengguna Aplikasi</span>
            </h3>
        </div>

        @if($users->isEmpty())
            <div class="p-16 text-center space-y-3">
                <div class="w-16 h-16 bg-[#EDF1E9] text-[#556852] rounded-2xl flex items-center justify-center mx-auto text-2xl border border-[#C5D2BD]">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Tidak Ada Data User</h4>
                <p class="text-xs text-[#556852]">Tidak ditemukan user yang cocok dengan kriteria pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F7F7F0] text-[#556852] font-bold uppercase tracking-wider border-b border-[#E1E7DC]">
                            <th class="py-3 px-6">Informasi User</th>
                            <th class="py-3 px-6">Peran (Role)</th>
                            <th class="py-3 px-6">Kontak / Telepon</th>
                            <th class="py-3 px-6">Alamat Domisili</th>
                            <th class="py-3 px-6 text-center">Total Pesanan</th>
                            <th class="py-3 px-6 text-right">Terdaftar Pada</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E7DC] text-[#26382C]">
                        @foreach($users as $u)
                            <tr class="hover:bg-[#F7F7F0]/60 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 shadow-xs {{ $u->isAdmin() ? 'bg-[#26382C] text-[#C5D2BD] border border-[#879B83]/40' : 'bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD]' }}">
                                            <i class="fa-solid {{ $u->isAdmin() ? 'fa-user-shield' : 'fa-user' }}"></i>
                                        </div>
                                        <div>
                                            <span class="font-extrabold text-[#26382C] block">{{ $u->name }}</span>
                                            <span class="text-[#879B83] text-[11px] block">{{ $u->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if($u->isAdmin())
                                        <span class="inline-flex items-center gap-1 bg-[#26382C] text-[#C5D2BD] border border-[#879B83]/40 font-extrabold px-2.5 py-0.5 rounded-full text-[10px] uppercase tracking-wider">
                                            <i class="fa-solid fa-shield-halved text-[9px]"></i> Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-[#EDF1E9] border border-[#C5D2BD] text-[#556852] font-bold px-2.5 py-0.5 rounded-full text-[10px] uppercase tracking-wider">
                                            <i class="fa-solid fa-user text-[9px]"></i> User
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="font-semibold text-[#26382C]">{{ $u->phone ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6 max-w-xs text-[#556852]">
                                    <span class="truncate block" title="{{ $u->address }}">
                                        {{ $u->address ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center whitespace-nowrap">
                                    <span class="inline-block bg-[#EDF1E9] border border-[#C5D2BD] text-[#556852] font-bold px-2.5 py-1 rounded-full text-[11px]">
                                        {{ $u->orders_count }} pesanan
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap text-[#879B83]">
                                    {{ $u->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-[#E1E7DC]">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
