@extends('layouts.app')

@section('title', 'Dashboard Saya - COSMIC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Page Header & Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#1E2D23] via-[#26382C] to-[#3B4E3F] rounded-3xl p-6 sm:p-10 text-white shadow-2xl shadow-[#26382C]/20 border border-[#879B83]/30 flex flex-col md:flex-row items-center justify-between gap-6">
        <!-- Soft Sage Dots & Glow Accents -->
        <div class="absolute inset-0 sage-dots opacity-45 pointer-events-none"></div>
        <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-[#879B83]/25 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

        <div class="space-y-2 text-center md:text-left relative z-10">
            <span class="bg-[#879B83]/25 border border-[#C5D2BD]/35 text-[#E1E7DC] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider inline-flex items-center gap-1.5 backdrop-blur-md">
                <i class="fa-solid fa-sparkles text-[#C5D2BD]"></i> Dashboard Pelanggan
            </span>
            <h1 class="text-2xl sm:text-3xl font-black">Halo, {{ $user->name }}!</h1>
            <p class="text-xs sm:text-sm text-[#E1E7DC]/85 max-w-xl">
                Kelola pesanan buku Anda di COSMIC dan pantau status transaksi serta proses pengiriman langsung di sini.
            </p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
            <a href="{{ route('landing') }}" class="bg-gradient-to-r from-[#6E836A] to-[#879B83] hover:brightness-110 text-white font-extrabold px-5 py-3 rounded-xl text-xs transition shadow-lg border border-[#C5D2BD]/30 flex items-center gap-2">
                <i class="fa-solid fa-cart-shopping"></i> Belanja Buku Lagi
            </a>
            <a href="{{ route('contact') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3 rounded-xl text-xs transition border border-white/25 backdrop-blur-md flex items-center gap-2">
                <i class="fa-solid fa-headset"></i> Butuh Bantuan?
            </a>
        </div>
    </div>

    <!-- User Profile & Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        <!-- Profile Card (4 cols) -->
        <div class="md:col-span-4 bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-[#E1E7DC]">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#26382C] to-[#879B83] text-white border border-[#C5D2BD]/40 flex items-center justify-center text-xl font-bold shadow-xs">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-extrabold text-[#26382C] text-sm truncate">{{ $user->name }}</h3>
                    <p class="text-xs text-[#879B83] truncate">{{ $user->email }}</p>
                </div>
            </div>

            <div class="space-y-2.5 text-xs text-[#556852]">
                <div class="p-3 rounded-xl bg-[#F7F7F0] border border-[#E1E7DC]">
                    <span class="block text-[#879B83] text-[11px]">Nomor Telepon:</span>
                    <span class="font-bold text-[#26382C]">{{ $user->phone ?? 'Belum ditambahkan' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F7F7F0] border border-[#E1E7DC]">
                    <span class="block text-[#879B83] text-[11px]">Alamat Pengiriman Default:</span>
                    <span class="font-bold text-[#26382C]">{{ $user->address ?? 'Belum ditambahkan' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#EDF1E9] border border-[#C5D2BD]/70">
                    <span class="block text-[#556852] text-[11px]">Terdaftar Sejak:</span>
                    <span class="font-semibold text-[#26382C]">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats Cards (8 cols) -->
        <div class="md:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Stat 1 -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex flex-col justify-between space-y-2 hover:border-[#A8B59A] transition">
                <div class="w-10 h-10 rounded-xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-base">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <span class="text-xs text-[#879B83] font-medium">Total Pesanan</span>
                    <h4 class="text-2xl font-black text-[#26382C]">{{ $orders->total() }}</h4>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex flex-col justify-between space-y-2 hover:border-[#A8B59A] transition">
                <div class="w-10 h-10 rounded-xl bg-[#F7F7F0] text-[#6E836A] border border-[#E1E7DC] flex items-center justify-center text-base">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <span class="text-xs text-[#879B83] font-medium">Pesanan Aktif / Berjalan</span>
                    <h4 class="text-2xl font-black text-[#26382C]">{{ $activeOrdersCount }}</h4>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex flex-col justify-between space-y-2 hover:border-[#A8B59A] transition">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#26382C] to-[#879B83] text-white flex items-center justify-center text-base shadow-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div>
                    <span class="text-xs text-[#879B83] font-medium">Total Pembelian Selesai</span>
                    <h4 class="text-xl font-black text-[#26382C]">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- Order History Section -->
    <div class="bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
        <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
            <div>
                <h2 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-[#6E836A]"></i>
                    <span>Riwayat Pesanan Buku Anda</span>
                </h2>
                <p class="text-xs text-[#556852]">Semua pesanan yang pernah Anda lakukan di COSMIC</p>
            </div>
            <a href="{{ route('landing') }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] transition flex items-center gap-1">
                <span>Pesan Buku Baru</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="p-12 text-center space-y-4">
                <div class="w-16 h-16 bg-[#EDF1E9] text-[#556852] rounded-2xl flex items-center justify-center mx-auto text-2xl border border-[#C5D2BD]">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-[#26382C] text-sm">Belum Ada Riwayat Pesanan</h4>
                    <p class="text-xs text-[#556852] max-w-sm mx-auto">
                        Anda belum pernah membuat pesanan buku. Silakan buka katalog kami dan nikmati kemudahan transaksi online!
                    </p>
                </div>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-md shadow-[#26382C]/15">
                    Mulai Belanja Sekarang
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F7F7F0] text-[#556852] font-bold uppercase tracking-wider border-b border-[#E1E7DC]">
                            <th class="py-3.5 px-6">No. Pesanan</th>
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-6">Daftar Buku</th>
                            <th class="py-3.5 px-6">Metode Bayar</th>
                            <th class="py-3.5 px-6">Total Harga</th>
                            <th class="py-3.5 px-6">Status Pesanan</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E7DC] text-[#26382C]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#F7F7F0]/60 transition">
                                <td class="py-4 px-6 font-extrabold text-[#26382C]">
                                    {{ $order->order_number }}
                                </td>
                                <td class="py-4 px-6 text-[#556852] whitespace-nowrap">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 max-w-xs">
                                    <div class="space-y-1">
                                        @foreach($order->items as $item)
                                            <div class="truncate text-[#26382C] font-medium">
                                                &bull; {{ $item->book_title }} <span class="text-[#879B83]">({{ $item->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-[#26382C] bg-[#EDF1E9] border border-[#C5D2BD]/80 px-2.5 py-1 rounded-lg">
                                        <i class="fa-solid fa-credit-card text-[11px] text-[#6E836A]"></i>
                                        <span>{{ $order->payment_method }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-black text-[#556852] whitespace-nowrap text-sm">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-full font-bold text-[11px] border {{ $order->status_badge_class }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('user.order.detail', $order->id) }}" class="inline-flex items-center gap-1.5 bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-3.5 py-2 rounded-xl transition shadow-xs">
                                        <i class="fa-solid fa-file-invoice text-xs text-[#556852]"></i>
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-[#E1E7DC]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
