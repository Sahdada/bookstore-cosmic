@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Toko Buku')
@section('page_description', 'Pantau kinerja penjualan, stok buku, dan pesanan pelanggan COSMIC')

@section('content')
<div class="space-y-8">

    <!-- Quick Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat 1: Pendapatan Selesai -->
        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex items-center justify-between hover:border-[#A8B59A] hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#879B83] uppercase tracking-wider">Total Pendapatan (Selesai)</span>
                <h3 class="text-2xl font-black text-[#26382C]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-[#556852] font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up text-[#879B83]"></i> Penjualan Pembayaran Online
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#26382C] to-[#879B83] text-white flex items-center justify-center text-xl font-bold shadow-sm">
                <i class="fa-solid fa-rupiah-sign"></i>
            </div>
        </div>

        <!-- Stat 2: Total Pesanan -->
        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex items-center justify-between hover:border-[#A8B59A] hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#879B83] uppercase tracking-wider">Total Pesanan</span>
                <h3 class="text-2xl font-black text-[#26382C]">{{ $totalOrders }}</h3>
                <span class="text-[11px] text-[#6E836A] font-bold">
                    {{ $pendingOrders }} menunggu konfirmasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <!-- Stat 3: Total Judul Buku -->
        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex items-center justify-between hover:border-[#A8B59A] hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#879B83] uppercase tracking-wider">Katalog Buku</span>
                <h3 class="text-2xl font-black text-[#26382C]">{{ $totalBooks }}</h3>
                <span class="text-[11px] text-[#556852] font-medium">
                    Dalam {{ $totalCategories }} kategori berbeda
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#F7F7F0] text-[#6E836A] border border-[#E1E7DC] flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>

        <!-- Stat 4: Total User Terdaftar -->
        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] flex items-center justify-between hover:border-[#A8B59A] hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#879B83] uppercase tracking-wider">User Terdaftar</span>
                <h3 class="text-2xl font-black text-[#26382C]">{{ $totalUsers }}</h3>
                <span class="text-[11px] text-[#6E836A] font-bold">
                    {{ $unreadMessages }} pesan user belum dibaca
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Quick Actions Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#1E2D23] via-[#26382C] to-[#3B4E3F] rounded-3xl p-6 sm:p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl shadow-[#26382C]/15 border border-[#879B83]/30">
        <!-- Ambient Glowing Orbs & Dots -->
        <div class="absolute inset-0 sage-dots opacity-45 pointer-events-none"></div>
        <div class="absolute -top-16 -right-16 w-60 h-60 rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

        <div class="space-y-1 text-center md:text-left relative z-10">
            <h3 class="text-lg font-black flex items-center justify-center md:justify-start gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-[#C5D2BD]"></i>
                <span>Aksi Cepat Pengelolaan Toko COSMIC</span>
            </h3>
            <p class="text-xs text-[#E1E7DC]/85">Tambahkan buku baru, atur kategori, atau verifikasi pesanan online yang baru masuk.</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
            <a href="{{ route('admin.books.create') }}" class="bg-gradient-to-r from-[#6E836A] to-[#879B83] hover:brightness-110 text-white font-extrabold px-4 py-2.5 rounded-xl text-xs transition shadow-md border border-[#C5D2BD]/30 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah Buku Baru
            </a>
            <a href="{{ route('admin.categories.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition border border-white/25 backdrop-blur-md flex items-center gap-2">
                <i class="fa-solid fa-layer-group"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.orders.index') }}" class="bg-[#879B83]/25 hover:bg-[#879B83]/40 text-[#E1E7DC] border border-[#C5D2BD]/35 font-bold px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                <i class="fa-solid fa-receipt"></i> Proses Pesanan Online
            </a>
        </div>
    </div>

    <!-- Recent Orders & Low Stock Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Col 1: Recent Orders (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
            <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
                <div>
                    <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                        <i class="fa-solid fa-cart-shopping text-[#6E836A]"></i>
                        <span>Pesanan Pelanggan Terbaru</span>
                    </h3>
                    <p class="text-xs text-[#556852]">Pantau pesanan yang baru masuk dari berbagai user</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] transition flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-10 text-center text-xs text-[#879B83]">
                    Belum ada pesanan yang masuk saat ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#F7F7F0] text-[#556852] font-bold uppercase tracking-wider border-b border-[#E1E7DC]">
                                <th class="py-3 px-6">Pesanan</th>
                                <th class="py-3 px-6">Pelanggan</th>
                                <th class="py-3 px-6">Metode</th>
                                <th class="py-3 px-6">Total</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E1E7DC] text-[#26382C]">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-[#F7F7F0]/60 transition">
                                    <td class="py-4 px-6 font-extrabold text-[#26382C]">
                                        {{ $order->order_number }}
                                        <span class="block text-[10px] text-[#879B83] font-normal">{{ $order->created_at->diffForHumans() }}</span>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-[#26382C]">
                                        {{ $order->recipient_name }}
                                        <span class="block text-[10px] text-[#879B83] font-normal">{{ $order->recipient_phone }}</span>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-xs text-[#26382C] bg-[#EDF1E9] border border-[#C5D2BD]/80 px-2.5 py-1 rounded-lg">
                                            <i class="fa-solid fa-credit-card text-[10px] text-[#6E836A]"></i>
                                            <span>{{ $order->payment_method }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 font-black text-[#556852]">
                                        {{ $order->formatted_total }}
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-3 py-1.5 rounded-xl text-xs transition shadow-xs">
                                            Detail &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Col 2: Low Stock Warning (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#E1E7DC]">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                    <h3 class="text-sm font-extrabold text-[#26382C]">Peringatan Stok Menipis</h3>
                </div>
                <a href="{{ route('admin.books.index') }}" class="text-[11px] font-bold text-[#556852] hover:text-[#26382C] transition">Semua Buku</a>
            </div>

            @if($lowStockBooks->isEmpty())
                <div class="p-6 text-center text-xs text-[#556852] bg-[#EDF1E9] border border-[#C5D2BD] rounded-2xl">
                    <i class="fa-solid fa-check-circle text-[#556852] text-lg block mb-1"></i>
                    Semua stok buku dalam jumlah aman (&gt; 5 eksemplar).
                </div>
            @else
                <div class="space-y-3">
                    @foreach($lowStockBooks as $lBook)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC]">
                            <div class="min-w-0 pr-2">
                                <h4 class="font-bold text-[#26382C] text-xs truncate">{{ $lBook->title }}</h4>
                                <span class="text-[10px] text-[#879B83]">{{ $lBook->author }}</span>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $lBook->stock == 0 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                    Sisa {{ $lBook->stock }}
                                </span>
                                <a href="{{ route('admin.books.edit', $lBook->id) }}" class="block text-[10px] text-[#556852] hover:text-[#26382C] font-bold mt-1">
                                    Tambah Stok
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
