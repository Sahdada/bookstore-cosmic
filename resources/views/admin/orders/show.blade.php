@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('page_title', 'Faktur & Pengelolaan Pesanan')
@section('page_description', 'Kelola pengiriman, verifikasi pembayaran online, dan status pesanan COSMIC')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-4 py-2 rounded-xl text-xs transition shadow-xs">
            <i class="fa-solid fa-print text-[#556852]"></i> Cetak Bukti Transaksi
        </button>
    </div>

    <!-- Status Updater Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E1E7DC]">
            <div>
                <span class="text-xs text-[#879B83] block font-medium">Nomor Referensi Transaksi</span>
                <h2 class="text-2xl font-black text-[#26382C]">{{ $order->order_number }}</h2>
                <span class="text-xs text-[#879B83]">Dibuat pada {{ $order->created_at->translatedFormat('l, d F Y - H:i') }} WIB</span>
            </div>
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full font-extrabold text-xs border {{ $order->status_badge_class }}">
                    Status Saat Ini: {{ $order->status }}
                </span>
            </div>
        </div>

        <!-- Form Update Status & Pembayaran -->
        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="bg-[#EDF1E9]/70 p-6 rounded-2xl border border-[#C5D2BD] space-y-4">
            @csrf
            @method('PATCH')

            <h4 class="text-xs font-bold text-[#26382C] uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-[#6E836A]"></i>
                <span>Perbarui Status Pesanan &amp; Pembayaran</span>
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#26382C] mb-1.5">Status Alur Pengiriman</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] text-xs font-bold bg-white outline-none focus:border-[#879B83]">
                        <option value="Menunggu Konfirmasi" {{ $order->status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses (Packing Gudang)</option>
                        <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim (Sedang dalam Perjalanan Kurir)</option>
                        <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai (Barang Tiba &amp; Pembayaran Diterima)</option>
                        <option value="Dibatalkan" {{ $order->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#26382C] mb-1.5">Status Pembayaran Tagihan</label>
                    <select name="payment_status" class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] text-xs font-bold bg-white outline-none focus:border-[#879B83]">
                        <option value="Pending" {{ $order->payment_status === 'Pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran Online)</option>
                        <option value="Dibayar" {{ $order->payment_status === 'Dibayar' || $order->payment_status === 'Lunas saat Pengiriman' ? 'selected' : '' }}>Dibayar (Pembayaran Terverifikasi)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs transition shadow-md shadow-[#26382C]/15 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pembaruan Status
                </button>
            </div>
        </form>
    </div>

    <!-- Order Items & Shipping Details -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

        <!-- Col 1: Ordered Items (8 cols) -->
        <div class="md:col-span-8 bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
            <div class="p-6 border-b border-[#E1E7DC] bg-[#F7F7F0]/80">
                <h3 class="text-sm font-extrabold text-[#26382C] flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-[#6E836A]"></i>
                    <span>Rincian Buku dalam Pesanan Ini</span>
                </h3>
            </div>

            <div class="p-6 divide-y divide-[#E1E7DC] space-y-4">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 pt-4 first:pt-0">
                        <div class="w-14 h-20 rounded-xl overflow-hidden bg-[#F7F7F0] shrink-0 border border-[#E1E7DC] shadow-xs">
                            <img src="{{ $item->book->image_url ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80' }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-grow min-w-0 space-y-1">
                            <h4 class="font-bold text-[#26382C] text-sm truncate">{{ $item->book_title }}</h4>
                            <p class="text-xs text-[#879B83]">Harga Satuan: {{ $item->formatted_price }}</p>
                            <p class="text-xs text-[#556852] font-medium">Banyaknya: <strong>{{ $item->quantity }} eksemplar</strong></p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs text-[#879B83] block">Subtotal</span>
                            <span class="font-black text-[#26382C] text-sm">{{ $item->formatted_subtotal }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-[#F7F7F0]/80 p-6 border-t border-[#E1E7DC] space-y-2 text-xs">
                <div class="flex items-center justify-between text-[#556852]">
                    <span>Subtotal Buku</span>
                    <span class="font-bold text-[#26382C]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-[#556852]">
                    <span>Ongkos Kirim Kurir</span>
                    <span class="font-bold text-[#26382C]">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2 border-t border-[#E1E7DC] flex items-center justify-between text-sm">
                    <span class="font-black text-[#26382C]">Total Tagihan Pesanan</span>
                    <span class="font-black text-[#26382C] text-xl">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <!-- Col 2: Customer & Shipping Address (4 cols) -->
        <div class="md:col-span-4 space-y-6">
            <!-- Shipping Card -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
                <h3 class="text-sm font-extrabold text-[#26382C] pb-2 border-b border-[#E1E7DC] flex items-center gap-2">
                    <i class="fa-solid fa-truck text-[#6E836A]"></i> Tujuan Pengiriman
                </h3>

                <div class="space-y-3 text-xs text-[#556852]">
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Nama Penerima:</span>
                        <span class="font-bold text-[#26382C] text-sm">{{ $order->recipient_name }}</span>
                    </div>
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Nomor Telepon:</span>
                        <span class="font-semibold text-[#26382C]">{{ $order->recipient_phone }}</span>
                    </div>
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Alamat Pengiriman Lengkap:</span>
                        <span class="font-medium text-[#26382C] leading-relaxed block">{{ $order->shipping_address }}</span>
                        <span class="text-[#556852] font-medium">{{ $order->city }} {{ $order->postal_code }}</span>
                    </div>
                    @if($order->notes)
                        <div class="pt-2 border-t border-[#E1E7DC]">
                            <span class="block text-[#879B83] text-[11px]">Catatan Khusus:</span>
                            <span class="italic text-[#26382C] bg-[#F7F7F0] p-2 rounded-xl block border border-[#E1E7DC]">{{ $order->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Method Card -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
                <h3 class="text-sm font-extrabold text-[#26382C] pb-2 border-b border-[#E1E7DC] flex items-center gap-2">
                    <i class="fa-solid fa-credit-card text-[#6E836A]"></i> Pembayaran
                </h3>

                <div class="space-y-3 text-xs text-[#556852]">
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Metode Pembayaran:</span>
                        <span class="font-black text-[#26382C]">{{ $order->payment_method }}</span>
                    </div>
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Status Pembayaran:</span>
                        <span class="font-bold {{ $order->payment_status === 'Lunas saat Pengiriman' || $order->payment_status === 'Dibayar' ? 'text-[#556852]' : 'text-amber-700' }}">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-[#879B83] text-[11px]">Akun Pemesan:</span>
                        <span class="font-semibold text-[#26382C]">{{ $order->user->name ?? 'Guest' }} ({{ $order->user->email ?? '-' }})</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
