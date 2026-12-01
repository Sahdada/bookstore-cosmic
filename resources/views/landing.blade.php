@extends('layouts.app')

@section('title', 'COSMIC - Toko Buku Online Modern & Terpercaya')

@section('content')
<!-- Hero Section: Split 2-Column Editorial Sage & Forest Green Layout -->
<section class="relative overflow-hidden bg-gradient-to-br from-[#1E2D23] via-[#26382C] to-[#3B4E3F] text-white py-14 sm:py-20 px-4 border-b border-[#879B83]/30">
    <!-- Ambient Soft Sage Glows & Pattern -->
    <div class="absolute inset-0 sage-dots opacity-50 pointer-events-none"></div>
    <div class="absolute inset-0 sage-grid opacity-25 pointer-events-none"></div>
    <div class="absolute -top-28 -left-24 w-96 h-96 rounded-full bg-[#879B83]/25 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-28 -right-24 w-[28rem] h-[28rem] rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center relative z-10">

        <!-- Left Hero Column: Copywriting & Search Bar (7 cols) -->
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <div class="inline-flex items-center gap-2.5 bg-[#879B83]/20 text-[#E1E7DC] border border-[#C5D2BD]/35 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase backdrop-blur-md shadow-xs">
                <span class="w-2 h-2 rounded-full bg-[#C5D2BD] animate-ping"></span>
                <span>COSMIC Bookstore &middot; 100% Produk Original</span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.12]">
                Jelajahi Semesta Ilmu Lewat <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E1E7DC] via-[#C5D2BD] to-[#A8B59A]">Lembaran Buku</span> Terbaik
            </h1>

            <p class="text-[#E1E7DC]/85 text-sm sm:text-base font-normal leading-relaxed max-w-xl mx-auto lg:mx-0">
                Temukan buku bacaan berkualitas dari fiksi, teknologi, sains hingga bisnis di <strong class="text-white">COSMIC</strong> dengan kemudahan <strong class="text-[#C5D2BD]">Pembayaran Online Cepat &amp; Terverifikasi</strong> (Transfer Bank &amp; QRIS).
            </p>

            <!-- Search Form Card -->
            <div class="pt-2">
                <form action="{{ route('landing') }}" method="GET" class="bg-white/10 backdrop-blur-xl border border-[#C5D2BD]/30 p-2 rounded-2xl shadow-2xl shadow-[#1A271E]/40 flex flex-col sm:flex-row items-center gap-2 focus-within:border-[#C5D2BD]/70 transition">
                    <div class="relative w-full flex-grow flex items-center">
                        <div class="pl-3.5 pr-2.5 text-[#C5D2BD]">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul buku, penulis, penerbit..."
                            class="w-full py-2.5 text-xs sm:text-sm text-white placeholder-[#E1E7DC]/60 outline-none bg-transparent">
                        @if(request('search'))
                            <a href="{{ route('landing') }}" class="p-2 text-[#C5D2BD] hover:text-white transition" title="Hapus pencarian">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif
                    </div>

                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#6E836A] via-[#7B9077] to-[#879B83] hover:brightness-110 text-white text-xs sm:text-sm font-extrabold px-6 py-3 rounded-xl transition shadow-lg shadow-[#1A271E]/30 flex items-center justify-center gap-2 shrink-0 border border-[#C5D2BD]/30">
                        <i class="fa-solid fa-compass text-xs"></i>
                        <span>Eksplorasi Katalog</span>
                    </button>
                </form>
            </div>

            <!-- Value Chips Strip -->
            <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-5 text-xs text-[#E1E7DC]/90">
                <span class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-[#C5D2BD]"></i> Garansi Asli 100%</span>
                <span class="flex items-center gap-2"><i class="fa-solid fa-bolt text-[#C5D2BD]"></i> Verifikasi Cepat</span>
                <span class="flex items-center gap-2"><i class="fa-solid fa-truck-fast text-[#A8B59A]"></i> Pengemasan Aman</span>
            </div>
        </div>

        <!-- Right Hero Column: Spotlight Featured Book Widget (5 cols) -->
        <div class="lg:col-span-5 hidden sm:block">
            @php
                $featuredBook = $books->firstWhere('is_featured', true) ?? $books->first();
            @endphp
            @if($featuredBook)
                <div class="relative bg-gradient-to-br from-[#2F4336]/90 to-[#1F2E24]/95 backdrop-blur-xl border border-[#C5D2BD]/30 rounded-3xl p-6 shadow-2xl shadow-[#1A271E]/50 space-y-5 group hover:border-[#C5D2BD]/60 transition-all duration-300">
                    <div class="flex items-center justify-between gap-2">
                        <span class="bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white text-[10px] font-black uppercase px-3 py-1 rounded-full shadow-xs tracking-wider flex items-center gap-1.5 border border-[#C5D2BD]/30">
                            <i class="fa-solid fa-star text-[#F7F7F0]"></i> Sorotan Buku Hari Ini
                        </span>
                        <span class="text-[11px] text-[#E1E7DC] font-semibold bg-white/10 px-2.5 py-0.5 rounded-full border border-white/15">{{ $featuredBook->category->name ?? 'Pilihan Editor' }}</span>
                    </div>

                    <div class="flex items-center gap-5">
                        <a href="{{ route('books.detail', $featuredBook->id) }}" class="w-24 sm:w-28 h-36 sm:h-40 rounded-2xl overflow-hidden bg-[#1D2B22] shrink-0 shadow-lg shadow-black/30 border border-[#C5D2BD]/30 group-hover:scale-105 transition-transform duration-300">
                            <img src="{{ $featuredBook->image_url }}" alt="{{ $featuredBook->title }}" class="w-full h-full object-cover">
                        </a>
                        <div class="space-y-1.5 min-w-0 flex-grow">
                            <h4 class="font-extrabold text-white text-base line-clamp-2 leading-snug group-hover:text-[#C5D2BD] transition">
                                <a href="{{ route('books.detail', $featuredBook->id) }}">{{ $featuredBook->title }}</a>
                            </h4>
                            <p class="text-xs text-[#E1E7DC]/80">Karya: <strong class="text-white">{{ $featuredBook->author }}</strong></p>
                            <div class="flex items-center gap-1 text-amber-300 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                                <span class="text-[#C5D2BD] text-[11px] ml-1 font-bold">4.9 / 5.0</span>
                            </div>
                            <div class="pt-1">
                                <span class="text-lg font-black text-[#F7F7F0]">{{ $featuredBook->formatted_price }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-1 flex items-center gap-2.5">
                        <a href="{{ route('books.detail', $featuredBook->id) }}" class="flex-1 text-center bg-[#F7F7F0] hover:bg-white text-[#26382C] font-extrabold py-2.5 rounded-xl text-xs transition shadow-sm">
                            Lihat Detail Buku
                        </a>
                        @auth
                            @if(!Auth::user()->isAdmin() && $featuredBook->stock > 0)
                                <form action="{{ route('cart.add', $featuredBook->id) }}" method="POST" class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="p-2.5 rounded-xl bg-[#879B83] hover:bg-[#A8B59A] text-white transition shadow-md" title="Tambah ke Keranjang">
                                        <i class="fa-solid fa-cart-plus text-xs"></i>
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>

<!-- Main Bookstore Section: 2-Column Catalog Layout (Sidebar + Books Grid) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- SISI KIRI: Sidebar Filter Kategori & Info (3 Kolom Desktop) -->
        <aside class="lg:col-span-3 space-y-6">

            <!-- Category Navigation Card -->
            <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
                <div class="flex items-center gap-3 pb-3.5 border-b border-[#E1E7DC]">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#556852] to-[#879B83] text-white flex items-center justify-center font-bold text-xs shadow-xs">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#26382C]">Kategori Buku</h3>
                        <p class="text-[11px] text-[#879B83]">Pilih genre bacaan</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <!-- Semua Kategori Link -->
                    <a href="{{ route('landing', array_merge(request()->except(['category', 'page']))) }}"
                        class="flex items-center justify-between p-2.5 rounded-xl text-xs font-bold transition-all {{ !request('category') ? 'bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] text-white shadow-sm' : 'text-[#26382C]/80 hover:bg-[#F7F7F0] hover:text-[#26382C]' }}">
                        <span class="flex items-center gap-2.5">
                            <i class="fa-solid fa-border-all text-[11px] {{ !request('category') ? 'text-[#E1E7DC]' : 'text-[#879B83]' }}"></i>
                            <span>Semua Kategori</span>
                        </span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ !request('category') ? 'bg-white/20 text-white' : 'bg-[#F7F7F0] text-[#556852] border border-[#E1E7DC]' }}">
                            {{ $categories->sum('books_count') }}
                        </span>
                    </a>

                    <!-- Category List -->
                    @foreach($categories as $cat)
                        <a href="{{ route('landing', array_merge(request()->except(['page']), ['category' => $cat->slug])) }}"
                            class="flex items-center justify-between p-2.5 rounded-xl text-xs font-bold transition-all {{ request('category') === $cat->slug ? 'bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] text-white shadow-sm' : 'text-[#26382C]/80 hover:bg-[#F7F7F0] hover:text-[#26382C]' }}">
                            <span class="flex items-center gap-2.5 truncate">
                                <i class="fa-solid fa-bookmark text-[11px] {{ request('category') === $cat->slug ? 'text-[#E1E7DC]' : 'text-[#A8B59A]' }}"></i>
                                <span class="truncate">{{ $cat->name }}</span>
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full shrink-0 {{ request('category') === $cat->slug ? 'bg-white/20 text-white' : 'bg-[#F7F7F0] text-[#556852] border border-[#E1E7DC]' }}">
                                {{ $cat->books_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Quick Service Promo Card -->
            <div class="relative overflow-hidden bg-gradient-to-br from-[#26382C] via-[#34493A] to-[#4A5E4D] text-white rounded-3xl p-6 border border-[#879B83]/35 shadow-lg shadow-[#26382C]/15 space-y-3">
                <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-[#C5D2BD]/20 blur-2xl pointer-events-none"></div>
                <span class="relative z-10 inline-block bg-[#879B83]/30 border border-[#C5D2BD]/40 text-[#E1E7DC] text-[10px] font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                    Layanan Prioritas
                </span>
                <h4 class="relative z-10 font-extrabold text-white text-sm">Pembayaran Online Cepat &amp; Praktis</h4>
                <p class="relative z-10 text-xs text-[#E1E7DC]/85 leading-relaxed">
                    Selesaikan pesanan secara instan melalui <strong class="text-white">Transfer BCA, Mandiri</strong> atau <strong class="text-[#C5D2BD]">QRIS</strong> tanpa perlu upload bukti manual.
                </p>
                <div class="relative z-10 pt-1 flex items-center gap-4 text-[#C5D2BD] text-xs font-bold">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-check"></i> Aman</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-clock-rotate-left"></i> Instan</span>
                </div>
            </div>

        </aside>

        <!-- SISI KANAN: Kontrol Sorting & Grid Buku (9 Kolom Desktop) -->
        <main class="lg:col-span-9 space-y-6">

            <!-- Controls Header: Total Books & Sort Dropdown -->
            <div class="bg-white rounded-2xl p-4 sm:px-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.03] flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-[#556852]">
                    Menampilkan <strong class="text-[#26382C] font-extrabold">{{ $books->total() }}</strong> judul buku
                    @if(request('category'))
                        pada kategori <strong class="text-[#6E836A] font-extrabold">"{{ $categories->firstWhere('slug', request('category'))->name ?? request('category') }}"</strong>
                    @endif
                    @if(request('search'))
                        dengan kata kunci <strong class="text-[#6E836A] font-extrabold">"{{ request('search') }}"</strong>
                    @endif
                </div>

                <div class="flex items-center gap-3 self-end sm:self-auto">
                    <!-- Sorting Dropdown -->
                    <form action="{{ route('landing') }}" method="GET" class="flex items-center gap-2">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <label for="sort" class="text-xs font-bold text-[#556852] whitespace-nowrap">Urutkan:</label>
                        <select name="sort" id="sort" onchange="this.form.submit()" class="bg-[#F7F7F0] border border-[#E1E7DC] text-[#26382C] text-xs font-bold rounded-xl px-3 py-2 outline-none focus:border-[#879B83] focus:ring-2 focus:ring-[#879B83]/20 transition">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Judul (A-Z)</option>
                        </select>
                    </form>

                    @if(request('search') || request('category') || request('sort'))
                        <a href="{{ route('landing') }}" class="text-xs font-bold text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 p-2 rounded-xl transition flex items-center gap-1" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Books Grid Catalog -->
            @if($books->isEmpty())
                <div class="bg-white rounded-3xl p-16 text-center border border-[#E1E7DC] shadow-sm space-y-4">
                    <div class="w-16 h-16 bg-[#EDF1E9] text-[#556852] rounded-2xl flex items-center justify-center mx-auto text-2xl border border-[#C5D2BD]">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#26382C]">Tidak Ada Buku yang Ditemukan</h3>
                    <p class="text-xs text-[#556852] max-w-md mx-auto">
                        Coba gunakan kata kunci lain atau pilih kategori yang berbeda dari panel samping untuk menemukan buku favorit Anda.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#556852] to-[#879B83] hover:brightness-105 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-md shadow-[#26382C]/15">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Semua Katalog
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <div class="bg-white rounded-3xl shadow-sm shadow-[#26382C]/[0.04] border border-[#E1E7DC] overflow-hidden hover:shadow-xl hover:shadow-[#26382C]/10 hover:border-[#A8B59A] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <!-- Cover Image Container -->
                                <div class="relative h-64 overflow-hidden bg-[#F7F7F0]">
                                    <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full">
                                        <img src="{{ $book->image_url }}" alt="{{ $book->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    </a>

                                    <!-- Stock Badge -->
                                    <div class="absolute top-3 left-3">
                                        @if($book->stock > 0)
                                            <span class="bg-[#556852]/95 backdrop-blur-md text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-xs border border-[#C5D2BD]/30">
                                                Stok: {{ $book->stock }}
                                            </span>
                                        @else
                                            <span class="bg-rose-600/95 backdrop-blur-md text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-xs">
                                                Habis
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Online Pay Available Badge -->
                                    <div class="absolute top-3 right-3">
                                        <span class="bg-[#26382C]/85 backdrop-blur-md text-[#E1E7DC] text-[10px] font-bold px-2.5 py-1 rounded-xl shadow-xs border border-[#C5D2BD]/25">
                                            <i class="fa-solid fa-credit-card mr-1 text-[#C5D2BD]"></i> Online Pay
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="p-5 space-y-2">
                                    <!-- Category Name -->
                                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#556852] bg-[#EDF1E9] border border-[#C5D2BD]/70 px-2.5 py-0.5 rounded-full">
                                        {{ $book->category->name ?? 'Umum' }}
                                    </span>

                                    <!-- Title -->
                                    <h3 class="font-extrabold text-[#26382C] text-base line-clamp-1 group-hover:text-[#6E836A] transition">
                                        <a href="{{ route('books.detail', $book->id) }}">{{ $book->title }}</a>
                                    </h3>

                                    <!-- Author -->
                                    <p class="text-xs text-[#556852]/80 line-clamp-1">
                                        Penulis: <span class="text-[#26382C] font-semibold">{{ $book->author }}</span>
                                    </p>

                                    <!-- Price -->
                                    <div class="pt-1">
                                        <span class="text-[#26382C] font-black text-lg">{{ $book->formatted_price }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Actions -->
                            <div class="p-5 pt-0 space-y-2">
                                @if($book->stock > 0)
                                    @auth
                                        @if(Auth::user()->isAdmin())
                                            <a href="{{ route('admin.books.edit', $book->id) }}" class="w-full flex items-center justify-center gap-2 bg-[#EDF1E9] hover:bg-[#E1E7DC] text-[#26382C] text-xs font-bold py-2.5 rounded-xl transition border border-[#C5D2BD]">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit Data Buku (Admin)
                                            </a>
                                        @else
                                            <div class="grid grid-cols-2 gap-2">
                                                <!-- Add to Cart Form -->
                                                <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-[#F7F7F0] hover:bg-[#EDF1E9] text-[#26382C] text-xs font-bold py-2.5 rounded-xl transition border border-[#C5D2BD]" title="Tambah ke Keranjang">
                                                        <i class="fa-solid fa-cart-plus text-[#6E836A]"></i> +Keranjang
                                                    </button>
                                                </form>

                                                <!-- Buy Now / Checkout Directly -->
                                                <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <input type="hidden" name="action" value="buy_now">
                                                    <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white text-xs font-bold py-2.5 rounded-xl transition shadow-md shadow-[#26382C]/15">
                                                        <i class="fa-solid fa-bag-shopping"></i> Beli
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 bg-[#26382C] hover:bg-[#556852] text-white text-xs font-bold py-3 rounded-xl transition shadow-xs">
                                            <i class="fa-solid fa-cart-shopping text-xs"></i> Masuk untuk Membeli
                                        </a>
                                    @endauth
                                @else
                                    <button disabled class="w-full bg-[#F7F7F0] text-[#879B83] border border-[#E1E7DC] text-xs font-bold py-2.5 rounded-xl cursor-not-allowed">
                                        Stok Buku Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $books->links() }}
                </div>
            @endif

        </main>

    </div>
</section>

<!-- Value Proposition Strip Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] hover:border-[#A8B59A] hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-certificate"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#26382C] text-sm">100% Original</h4>
                <p class="text-xs text-[#556852]/80">Langsung dari penerbit resmi</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] hover:border-[#A8B59A] hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#F7F7F0] text-[#6E836A] border border-[#C5D2BD] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-credit-card"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#26382C] text-sm">Transfer &amp; QRIS</h4>
                <p class="text-xs text-[#556852]/80">Pembayaran online praktis</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] hover:border-[#A8B59A] hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#26382C] text-sm">Packing Ekstra Aman</h4>
                <p class="text-xs text-[#556852]/80">Bubble wrap ganda gratis</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] hover:border-[#A8B59A] hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#26382C] text-[#C5D2BD] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#26382C] text-sm">Layanan Ramah</h4>
                <p class="text-xs text-[#556852]/80">Bantuan admin responsif</p>
            </div>
        </div>
    </div>
</section>
@endsection
