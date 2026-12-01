@extends('layouts.app')

@section('title', $book->title . ' - COSMIC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#879B83] font-medium">
        <a href="{{ route('landing') }}" class="hover:text-[#26382C] transition flex items-center gap-1.5">
            <i class="fa-solid fa-house text-[11px]"></i>
            <span>Katalog Buku</span>
        </a>
        <i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i>
        <a href="{{ route('landing', ['category' => $book->category->slug ?? '']) }}" class="hover:text-[#26382C] transition">
            {{ $book->category->name ?? 'Kategori' }}
        </a>
        <i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i>
        <span class="text-[#26382C] font-bold truncate max-w-sm">{{ $book->title }}</span>
    </nav>

    <!-- 3-Column Modern Bookstore Detail Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM 1 (KIRI, 4 Kolom): Gallery & Cover Showcase + Badges -->
        <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
            <div class="bg-white rounded-3xl p-6 shadow-sm shadow-[#26382C]/[0.05] border border-[#E1E7DC] space-y-5">
                <!-- Cover Image Box -->
                <div class="relative w-full rounded-2xl overflow-hidden shadow-md shadow-[#26382C]/10 border border-[#E1E7DC] bg-[#F7F7F0] aspect-[3/4] group">
                    <img src="{{ $book->image_url }}" alt="{{ $book->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    <div class="absolute top-3.5 left-3.5">
                        <span class="bg-gradient-to-r from-[#26382C] to-[#556852] text-white text-[10px] font-black uppercase px-3 py-1 rounded-full shadow-md tracking-wider border border-[#C5D2BD]/30">
                            {{ $book->category->name ?? 'Buku' }}
                        </span>
                    </div>

                    @if($book->is_featured)
                        <div class="absolute top-3.5 right-3.5">
                            <span class="bg-[#C5D2BD] text-[#26382C] text-[10px] font-black uppercase px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1">
                                <i class="fa-solid fa-star"></i> Featured
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Guarantee Seals Grid -->
                <div class="grid grid-cols-2 gap-2.5 text-xs text-[#26382C]">
                    <div class="bg-[#F7F7F0] p-3 rounded-2xl border border-[#E1E7DC] flex items-center gap-2.5">
                        <i class="fa-solid fa-shield-halved text-[#556852] text-base"></i>
                        <div>
                            <span class="block font-bold text-[#26382C] text-[11px]">100% Original</span>
                            <span class="block text-[10px] text-[#556852]/80">Penerbit Resmi</span>
                        </div>
                    </div>
                    <div class="bg-[#EDF1E9] p-3 rounded-2xl border border-[#C5D2BD]/70 flex items-center gap-2.5">
                        <i class="fa-solid fa-truck-fast text-[#556852] text-base"></i>
                        <div>
                            <span class="block font-bold text-[#26382C] text-[11px]">Kirim Cepat</span>
                            <span class="block text-[10px] text-[#556852]/80">Bubble Wrap</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM 2 (TENGAH, 5 Kolom): Detail Buku, Metadata & Sinopsis -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm shadow-[#26382C]/[0.05] border border-[#E1E7DC] space-y-6">

                <!-- Title & Author Block -->
                <div class="space-y-3 pb-6 border-b border-[#E1E7DC]">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-[#556852] bg-[#EDF1E9] border border-[#C5D2BD] px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $book->category->name ?? 'Kategori' }}
                        </span>
                        <div class="flex items-center gap-1 text-amber-500 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <span class="text-[#556852] font-bold ml-1 text-xs">4.9 (Ulasan Pembaca)</span>
                        </div>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-[#26382C] leading-tight">
                        {{ $book->title }}
                    </h1>

                    <div class="flex items-center gap-2 text-xs text-[#556852]">
                        <span>Penulis:</span>
                        <strong class="text-[#26382C] font-bold bg-[#F7F7F0] px-2.5 py-0.5 rounded-lg border border-[#E1E7DC]">{{ $book->author }}</strong>
                    </div>
                </div>

                <!-- Book Specification Grid -->
                <div class="space-y-3">
                    <h3 class="text-xs font-extrabold text-[#26382C] uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-[#879B83]"></i>
                        <span>Spesifikasi &amp; Detail Teknis</span>
                    </h3>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC] space-y-0.5">
                            <span class="block text-[#879B83] text-[10px] uppercase font-bold tracking-wider">Penerbit</span>
                            <span class="font-bold text-[#26382C]">{{ $book->publisher ?? 'Penerbit Mitra Indonesia' }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC] space-y-0.5">
                            <span class="block text-[#879B83] text-[10px] uppercase font-bold tracking-wider">Nomor ISBN</span>
                            <span class="font-bold text-[#26382C] font-mono">{{ $book->isbn ?? '978-602-xxx-xxx' }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#EDF1E9]/80 border border-[#C5D2BD]/70 space-y-0.5">
                            <span class="block text-[#879B83] text-[10px] uppercase font-bold tracking-wider">Bahasa</span>
                            <span class="font-bold text-[#26382C]">Bahasa Indonesia</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#EDF1E9]/80 border border-[#C5D2BD]/70 space-y-0.5">
                            <span class="block text-[#879B83] text-[10px] uppercase font-bold tracking-wider">Metode Bayar</span>
                            <span class="font-bold text-[#556852]">Online Pay (BCA &amp; QRIS)</span>
                        </div>
                    </div>
                </div>

                <!-- Sinopsis / Deskripsi Buku -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-xs font-extrabold text-[#26382C] uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-[#879B83]"></i>
                        <span>Sinopsis &amp; Ulasan Buku</span>
                    </h3>
                    <div class="p-5 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC] text-xs sm:text-sm text-[#26382C]/90 leading-relaxed whitespace-pre-line font-normal">
                        {{ $book->description ?? 'Belum ada sinopsis lengkap untuk judul buku ini.' }}
                    </div>
                </div>

            </div>
        </div>

        <!-- KOLOM 3 (KANAN, 3 Kolom): Sticky Modern "Buy Box" Card -->
        <div class="lg:col-span-3 space-y-5 lg:sticky lg:top-28">
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xl shadow-[#26382C]/[0.06] border-2 border-[#C5D2BD] space-y-5">

                <!-- Buy Box Header: Price & Stock -->
                <div class="space-y-2 pb-4 border-b border-[#E1E7DC]">
                    <span class="text-[11px] font-bold text-[#879B83] block uppercase tracking-wider">Harga Resmi</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-black text-[#26382C]">
                            {{ $book->formatted_price }}
                        </span>
                    </div>

                    <div class="pt-1">
                        @if($book->stock > 0)
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#26382C] bg-[#EDF1E9] border border-[#C5D2BD] px-3 py-1 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-[#6E836A] animate-pulse"></span>
                                <span>Stok Tersedia: <strong>{{ $book->stock }} eks</strong></span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                                <i class="fa-solid fa-circle-xmark"></i>
                                <span>Stok Buku Habis</span>
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Purchase Forms & Controls -->
                @if($book->stock > 0)
                    @auth
                        @if(Auth::user()->isAdmin())
                            <div class="bg-[#F7F7F0] border border-[#C5D2BD] rounded-2xl p-4 text-center space-y-2">
                                <span class="text-xs text-[#26382C] font-bold block">Aktor: Administrator Toko</span>
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="inline-flex items-center justify-center gap-1.5 w-full bg-gradient-to-r from-[#556852] to-[#879B83] text-white text-xs font-extrabold py-2.5 rounded-xl shadow-sm">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit Data Buku
                                </a>
                            </div>
                        @else
                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="space-y-4">
                                @csrf

                                <!-- Quantity Selector -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-[#26382C]">Jumlah Pesanan:</label>
                                    <div class="flex items-center justify-between border border-[#E1E7DC] rounded-2xl p-1 bg-[#F7F7F0]">
                                        <button type="button" onclick="decrementQty()" class="w-9 h-9 rounded-xl bg-white hover:bg-[#EDF1E9] text-[#26382C] flex items-center justify-center font-bold transition shadow-xs border border-[#E1E7DC]">
                                            <i class="fa-solid fa-minus text-xs text-[#556852]"></i>
                                        </button>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}"
                                            class="w-14 text-center bg-transparent text-sm font-black text-[#26382C] outline-none">
                                        <button type="button" onclick="incrementQty({{ $book->stock }})" class="w-9 h-9 rounded-xl bg-white hover:bg-[#EDF1E9] text-[#26382C] flex items-center justify-center font-bold transition shadow-xs border border-[#E1E7DC]">
                                            <i class="fa-solid fa-plus text-xs text-[#556852]"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Dual Action Buttons: Add Cart & Buy Now -->
                                <div class="space-y-2.5 pt-1">
                                    <button type="submit" name="action" value="add_cart" class="w-full py-3.5 px-4 rounded-xl font-bold text-xs bg-[#F7F7F0] hover:bg-[#EDF1E9] text-[#26382C] transition flex items-center justify-center gap-2 border border-[#C5D2BD] shadow-xs">
                                        <i class="fa-solid fa-cart-plus text-[#556852]"></i>
                                        <span>+ Tambah ke Keranjang</span>
                                    </button>

                                    <button type="submit" name="action" value="buy_now" class="w-full py-3.5 px-4 rounded-xl font-extrabold text-xs bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white transition shadow-md shadow-[#26382C]/20 flex items-center justify-center gap-2 group">
                                        <i class="fa-solid fa-credit-card"></i>
                                        <span>Beli Langsung Sekarang</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    @else
                        <!-- Guest Prompt -->
                        <div class="space-y-3 bg-[#F7F7F0] p-4 rounded-2xl border border-[#E1E7DC] text-center">
                            <p class="text-xs text-[#26382C] leading-relaxed font-medium">
                                Masuk ke akun Anda untuk langsung memesan buku ini secara online.
                            </p>
                            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#556852] to-[#879B83] hover:brightness-105 text-white font-bold py-3 rounded-xl text-xs transition shadow-md shadow-[#26382C]/15">
                                <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i> Masuk Sekarang
                            </a>
                        </div>
                    @endauth
                @else
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 text-xs font-semibold text-center">
                        Stok buku habis saat ini.
                    </div>
                @endif

                <!-- Payment Trust Seals -->
                <div class="pt-3 border-t border-[#E1E7DC] text-center space-y-2">
                    <span class="text-[10px] font-bold text-[#879B83] block uppercase tracking-wider">Mendukung Pembayaran Online</span>
                    <div class="flex items-center justify-center gap-2 text-xs text-[#26382C]">
                        <span class="bg-[#F7F7F0] border border-[#E1E7DC] px-2.5 py-0.5 rounded-lg text-[10px] font-bold text-[#556852]">Transfer BCA</span>
                        <span class="bg-[#F7F7F0] border border-[#E1E7DC] px-2.5 py-0.5 rounded-lg text-[10px] font-bold text-[#556852]">Mandiri</span>
                        <span class="bg-[#EDF1E9] border border-[#C5D2BD] px-2.5 py-0.5 rounded-lg text-[10px] font-bold text-[#26382C]">QRIS</span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Related Books Slider / Grid -->
    @if(isset($relatedBooks) && $relatedBooks->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#E1E7DC]">
                <div>
                    <h3 class="text-lg font-black text-[#26382C] flex items-center gap-2">
                        <i class="fa-solid fa-bookmark text-[#879B83]"></i>
                        <span>Buku Terkait dalam Kategori Ini</span>
                    </h3>
                    <p class="text-xs text-[#556852]/80">Pilihan bacaan lain yang mungkin Anda sukai</p>
                </div>
                <a href="{{ route('landing', ['category' => $book->category->slug ?? '']) }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] transition flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedBooks as $rBook)
                    <div class="bg-[#F7F7F0]/70 rounded-2xl shadow-xs border border-[#E1E7DC] overflow-hidden hover:shadow-lg hover:shadow-[#26382C]/10 hover:border-[#A8B59A] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="h-44 overflow-hidden bg-[#EDF1E9] relative">
                                <a href="{{ route('books.detail', $rBook->id) }}" class="block w-full h-full">
                                    <img src="{{ $rBook->image_url }}" alt="{{ $rBook->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </a>
                            </div>
                            <div class="p-4 space-y-1">
                                <h4 class="font-extrabold text-[#26382C] text-sm line-clamp-1 group-hover:text-[#6E836A] transition">
                                    <a href="{{ route('books.detail', $rBook->id) }}">{{ $rBook->title }}</a>
                                </h4>
                                <p class="text-xs text-[#556852]/80">{{ $rBook->author }}</p>
                                <p class="text-[#26382C] font-black text-sm pt-1">{{ $rBook->formatted_price }}</p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="{{ route('books.detail', $rBook->id) }}" class="block text-center w-full py-2 bg-white hover:bg-[#EDF1E9] text-[#26382C] text-xs font-bold rounded-xl transition border border-[#E1E7DC] shadow-xs">
                                Lihat Detail Buku
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<script>
    function decrementQty() {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }

    function incrementQty(max) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val < max) {
            input.value = val + 1;
        }
    }
</script>
@endsection
