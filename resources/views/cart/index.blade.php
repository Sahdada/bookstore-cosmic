@extends('layouts.app')

@section('title', 'Keranjang Belanja - COSMIC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EDF1E9] border border-[#C5D2BD] text-[#556852] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="fa-solid fa-basket-shopping text-[#6E836A]"></i> Checkout Ready
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#26382C] leading-tight">Keranjang Belanja</h1>
            <p class="text-xs text-[#556852] mt-1">Periksa kembali daftar buku yang ingin Anda pesan sebelum melanjutkan ke pembayaran</p>
        </div>

        @if($carts->isNotEmpty())
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang?')">
                @csrf
                <button type="submit" class="text-xs font-bold text-rose-700 hover:text-rose-900 flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition shadow-xs">
                    <i class="fa-regular fa-trash-can"></i> Kosongkan Keranjang
                </button>
            </form>
        @endif
    </div>

    @if($carts->isEmpty())
        <!-- Empty Cart State -->
        <div class="bg-white rounded-3xl p-16 text-center border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] max-w-xl mx-auto space-y-5">
            <div class="w-24 h-24 bg-[#EDF1E9] text-[#556852] rounded-3xl flex items-center justify-center mx-auto text-3xl border border-[#C5D2BD]">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-lg font-bold text-[#26382C]">Keranjang Belanja Anda Masih Kosong</h3>
                <p class="text-xs text-[#556852]/85 leading-relaxed max-w-sm mx-auto">
                    Anda belum memasukkan buku apa pun ke dalam keranjang. Jelajahi katalog buku COSMIC sekarang dan temukan bacaan favorit Anda!
                </p>
            </div>
            <div class="pt-2">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white text-xs font-bold px-6 py-3.5 rounded-xl transition shadow-lg shadow-[#26382C]/20">
                    <i class="fa-solid fa-compass"></i> Jelajahi Katalog Buku
                </a>
            </div>
        </div>
    @else
        <!-- Cart Items & Summary Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Col 1: Cart Items Table (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
                <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
                    <span class="text-sm font-extrabold text-[#26382C] flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-[#6E836A]"></i>
                        <span>Daftar Buku ({{ $carts->count() }} item)</span>
                    </span>
                    <a href="{{ route('landing') }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] flex items-center gap-1.5 transition">
                        <i class="fa-solid fa-plus text-[10px]"></i> Tambah Buku Lain
                    </a>
                </div>

                <div class="divide-y divide-[#E1E7DC]">
                    @foreach($carts as $cart)
                        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 group hover:bg-[#F7F7F0]/60 transition">
                            <!-- Book Info -->
                            <div class="flex items-center gap-4 flex-grow min-w-0">
                                <a href="{{ route('books.detail', $cart->book_id) }}" class="w-16 h-22 rounded-xl overflow-hidden bg-[#F7F7F0] shrink-0 shadow-xs border border-[#E1E7DC] group-hover:scale-105 transition-transform duration-300">
                                    <img src="{{ $cart->book->image_url }}" alt="{{ $cart->book->title }}" class="w-full h-full object-cover">
                                </a>
                                <div class="space-y-1 min-w-0">
                                    <span class="text-[10px] font-bold text-[#556852] bg-[#EDF1E9] border border-[#C5D2BD]/70 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                        {{ $cart->book->category->name ?? 'Buku' }}
                                    </span>
                                    <h4 class="font-bold text-[#26382C] text-sm truncate group-hover:text-[#6E836A] transition">
                                        <a href="{{ route('books.detail', $cart->book_id) }}">{{ $cart->book->title }}</a>
                                    </h4>
                                    <p class="text-xs text-[#879B83]">Oleh {{ $cart->book->author }}</p>
                                    <p class="text-xs font-bold text-[#556852] sm:hidden">{{ $cart->book->formatted_price }}</p>
                                </div>
                            </div>

                            <!-- Quantity Controls & Subtotal -->
                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto shrink-0 pt-2 sm:pt-0 border-t sm:border-0 border-[#E1E7DC]">
                                <!-- Unit Price (Desktop) -->
                                <div class="hidden sm:block text-right">
                                    <span class="text-xs text-[#879B83] block">Harga Satuan</span>
                                    <span class="text-xs font-bold text-[#26382C]">{{ $cart->book->formatted_price }}</span>
                                </div>

                                <!-- Quantity Form -->
                                <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center border border-[#E1E7DC] rounded-xl p-0.5 bg-[#F7F7F0]">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" name="quantity" value="{{ max(1, $cart->quantity - 1) }}"
                                        class="w-7 h-7 rounded-lg bg-white hover:bg-[#EDF1E9] text-[#26382C] flex items-center justify-center font-bold text-xs shadow-xs transition border border-[#E1E7DC] {{ $cart->quantity <= 1 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                        {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-minus text-[10px]"></i>
                                    </button>
                                    <span class="w-10 text-center font-extrabold text-xs text-[#26382C]">{{ $cart->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $cart->quantity + 1 }}"
                                        class="w-7 h-7 rounded-lg bg-white hover:bg-[#EDF1E9] text-[#26382C] flex items-center justify-center font-bold text-xs shadow-xs transition border border-[#E1E7DC] {{ $cart->quantity >= $cart->book->stock ? 'opacity-40 cursor-not-allowed' : '' }}"
                                        {{ $cart->quantity >= $cart->book->stock ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                    </button>
                                </form>

                                <!-- Subtotal -->
                                <div class="text-right min-w-[95px]">
                                    <span class="text-xs text-[#879B83] block sm:hidden">Total Item</span>
                                    <span class="text-sm font-black text-[#26382C]">{{ $cart->formatted_subtotal }}</span>
                                </div>

                                <!-- Delete Action -->
                                <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-[#879B83] hover:text-rose-700 rounded-xl hover:bg-rose-50 transition" title="Hapus dari keranjang">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Col 2: Order Summary Box (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-6">
                    <h3 class="text-base font-extrabold text-[#26382C] border-b border-[#E1E7DC] pb-4 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-[#6E836A]"></i>
                        <span>Ringkasan Pesanan</span>
                    </h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between text-[#556852]">
                            <span>Subtotal Buku ({{ $carts->sum('quantity') }} eks)</span>
                            <span class="font-bold text-[#26382C]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between text-[#556852]">
                            <span class="flex items-center gap-1">
                                <span>Estimasi Ongkos Kirim</span>
                                <i class="fa-solid fa-circle-question text-[10px] text-[#879B83]" title="Tarif flat standar kurir express"></i>
                            </span>
                            <span class="font-bold text-[#26382C]">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>

                        <div class="pt-3 border-t border-[#E1E7DC] flex items-center justify-between text-sm">
                            <span class="font-bold text-[#26382C]">Total Pembayaran</span>
                            <span class="font-black text-[#26382C] text-xl">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Online Payment Highlight Callout -->
                    <div class="bg-[#EDF1E9] border border-[#C5D2BD] rounded-2xl p-4 space-y-1.5 text-xs text-[#26382C]">
                        <div class="font-bold flex items-center gap-2 text-[#26382C]">
                            <i class="fa-solid fa-credit-card text-[#556852]"></i>
                            <span>Pembayaran Online Tersedia</span>
                        </div>
                        <p class="text-[#556852] leading-relaxed text-[11px]">
                            Mendukung Transfer Bank (BCA &amp; Mandiri) serta QRIS / E-Wallet (GoPay, OVO, ShopeePay, DANA) dengan verifikasi cepat &amp; aman.
                        </p>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ route('checkout.index') }}" class="w-full py-4 px-6 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold rounded-xl text-sm transition shadow-lg shadow-[#26382C]/20 flex items-center justify-center gap-2 group">
                        <span>Lanjut ke Checkout</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>

                    <!-- Safe Shopping Guarantee -->
                    <div class="text-center text-[11px] text-[#879B83] flex items-center justify-center gap-2">
                        <i class="fa-solid fa-shield-halved text-[#6E836A]"></i>
                        <span>Transaksi Aman &amp; Terpercaya &bull; Garansi 100% Asli</span>
                    </div>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection
