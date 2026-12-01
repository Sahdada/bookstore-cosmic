@extends('layouts.app')

@section('title', 'Checkout Pesanan - COSMIC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#879B83] mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#26382C] transition">Katalog Buku</a>
        <i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i>
        <a href="{{ route('cart.index') }}" class="hover:text-[#26382C] transition">Keranjang Belanja</a>
        <i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i>
        <span class="text-[#26382C] font-bold">Formulir Checkout &amp; Pembayaran</span>
    </nav>

    <!-- Page Title -->
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EDF1E9] border border-[#C5D2BD] text-[#556852] text-xs font-bold uppercase tracking-wider mb-2">
            <i class="fa-solid fa-credit-card text-[#6E836A]"></i> Langkah Terakhir
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-[#26382C] leading-tight">Checkout &amp; Konfirmasi Pesanan</h1>
        <p class="text-xs text-[#556852] mt-1">Lengkapi alamat pengiriman dan pilih metode pembayaran favorit Anda</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Col 1: Delivery Details & Payment Method (8 cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- 1. Alamat Pengiriman -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-[#E1E7DC]">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-bold text-sm shadow-xs">
                            1
                        </div>
                        <h2 class="text-base font-extrabold text-[#26382C]">Alamat Pengiriman Buku</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Penerima -->
                        <div>
                            <label for="recipient_name" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Nama Penerima Paket</label>
                            <input type="text" name="recipient_name" id="recipient_name"
                                value="{{ old('recipient_name', $user->name) }}" required
                                placeholder="Nama lengkap penerima"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>

                        <!-- No. Telepon / WA -->
                        <div>
                            <label for="recipient_phone" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">No. Telepon / WhatsApp Aktif</label>
                            <input type="text" name="recipient_phone" id="recipient_phone"
                                value="{{ old('recipient_phone', $user->phone) }}" required
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div>
                        <label for="shipping_address" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Alamat Lengkap (Nama Jalan, No. Rumah, RT/RW, Patokan)</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" required
                            placeholder="Contoh: Jl. Melati No. 15, RT 02/RW 04, Kel. Kebayoran, dekat Masjid Al-Falah"
                            class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">{{ old('shipping_address', $user->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kota / Kabupaten -->
                        <div>
                            <label for="city" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Kota / Kabupaten</label>
                            <input type="text" name="city" id="city"
                                value="{{ old('city', 'Jakarta Selatan') }}" required
                                placeholder="Kota tujuan"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>

                        <!-- Kode Pos -->
                        <div>
                            <label for="postal_code" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code"
                                value="{{ old('postal_code', '12150') }}"
                                placeholder="Contoh: 12150"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>
                    </div>

                    <!-- Catatan Pengiriman -->
                    <div>
                        <label for="notes" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Catatan untuk Kurir (Opsional)</label>
                        <input type="text" name="notes" id="notes"
                            value="{{ old('notes') }}"
                            placeholder="Contoh: Tolong hubungi sebelum tiba atau titip di pos security"
                            class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                    </div>
                </div>

                <!-- 2. Pilihan Metode Pembayaran Online -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-[#E1E7DC]">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-bold text-sm shadow-xs">
                            2
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-[#26382C]">Pilihan Metode Pembayaran Online</h2>
                            <p class="text-xs text-[#556852]">Pilih opsi pembayaran transfer atau QRIS yang Anda inginkan</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <!-- OPSI 1: Transfer Bank BCA (Default) -->
                        <label class="relative flex items-start gap-4 p-5 rounded-2xl border-2 border-[#879B83] bg-[#EDF1E9]/60 cursor-pointer transition shadow-xs">
                            <input type="radio" name="payment_method" value="Transfer Bank (BCA)" checked
                                class="mt-1 w-4 h-4 text-[#556852] focus:ring-[#879B83]">
                            <div class="space-y-1 flex-grow">
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-[#26382C] text-sm">Transfer Bank BCA</span>
                                    <span class="bg-gradient-to-r from-[#556852] to-[#879B83] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider shadow-xs">
                                        Rekomendasi
                                    </span>
                                </div>
                                <p class="text-xs text-[#556852]">
                                    No. Rekening: <strong class="text-[#26382C] font-bold">882-019-4821</strong> a/n PT COSMIC Indonesia
                                </p>
                                <p class="text-[11px] text-[#879B83]">Verifikasi otomatis &ndash; proses pengemasan langsung dimulai setelah transfer.</p>
                            </div>
                            <div class="text-2xl text-[#556852] shrink-0">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                        </label>

                        <!-- OPSI 2: Transfer Bank Mandiri -->
                        <label class="relative flex items-start gap-4 p-4 rounded-2xl border border-[#E1E7DC] hover:border-[#879B83] hover:bg-[#F7F7F0]/70 cursor-pointer transition">
                            <input type="radio" name="payment_method" value="Transfer Bank (Mandiri)"
                                class="mt-1 w-4 h-4 text-[#556852] focus:ring-[#879B83]">
                            <div class="space-y-1 flex-grow">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#26382C] text-sm">Transfer Bank Mandiri</span>
                                </div>
                                <p class="text-xs text-[#556852]">
                                    No. Rekening: <strong class="text-[#26382C]">137-00-9821-4455</strong> a/n COSMIC Store
                                </p>
                            </div>
                            <div class="text-xl text-[#879B83] shrink-0">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                        </label>

                        <!-- OPSI 3: QRIS / E-Wallet -->
                        <label class="relative flex items-start gap-4 p-4 rounded-2xl border border-[#E1E7DC] hover:border-[#879B83] hover:bg-[#F7F7F0]/70 cursor-pointer transition">
                            <input type="radio" name="payment_method" value="QRIS / E-Wallet"
                                class="mt-1 w-4 h-4 text-[#556852] focus:ring-[#879B83]">
                            <div class="space-y-1 flex-grow">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#26382C] text-sm">QRIS / E-Wallet (GoPay, OVO, ShopeePay, DANA)</span>
                                </div>
                                <p class="text-xs text-[#556852]">
                                    Scan kode QRIS instan yang muncul setelah konfirmasi pesanan.
                                </p>
                            </div>
                            <div class="text-xl text-[#879B83] shrink-0">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Col 2: Order Review & Total (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-6 sticky top-28">
                    <h3 class="text-base font-extrabold text-[#26382C] border-b border-[#E1E7DC] pb-4 flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-[#6E836A]"></i>
                        <span>Ringkasan Belanja</span>
                    </h3>

                    <!-- List of items to be purchased -->
                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($carts as $cart)
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-16 rounded-xl overflow-hidden bg-[#F7F7F0] shrink-0 border border-[#E1E7DC]">
                                    <img src="{{ $cart->book->image_url }}" alt="{{ $cart->book->title }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0 flex-grow text-xs space-y-0.5">
                                    <h4 class="font-bold text-[#26382C] truncate">{{ $cart->book->title }}</h4>
                                    <p class="text-[#879B83]">{{ $cart->quantity }} &times; {{ $cart->book->formatted_price }}</p>
                                    <p class="font-bold text-[#556852]">{{ $cart->formatted_subtotal }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price Calculations -->
                    <div class="space-y-2.5 pt-4 border-t border-[#E1E7DC] text-xs">
                        <div class="flex items-center justify-between text-[#556852]">
                            <span>Subtotal Buku</span>
                            <span class="font-bold text-[#26382C]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[#556852]">
                            <span>Ongkos Kirim (Flat Kurir)</span>
                            <span class="font-bold text-[#26382C]">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-3 border-t border-[#E1E7DC] flex items-center justify-between text-sm">
                            <span class="font-extrabold text-[#26382C]">Total Tagihan</span>
                            <span class="font-black text-[#26382C] text-xl">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold rounded-xl text-sm transition shadow-lg shadow-[#26382C]/20 flex items-center justify-center gap-2 group">
                        <i class="fa-solid fa-credit-card text-sm"></i>
                        <span>Konfirmasi &amp; Bayar Pesanan Online</span>
                    </button>

                    <p class="text-center text-[11px] text-[#879B83]">
                        Dengan membuat pesanan, Anda menyetujui syarat &amp; ketentuan pengiriman toko buku COSMIC.
                    </p>
                </div>
            </div>

        </div>

    </form>

</div>
@endsection
