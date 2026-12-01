@extends('layouts.app')

@section('title', 'Tentang Kami - COSMIC Bookstore')

@section('content')
<!-- Header Banner Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-[#1E2D23] via-[#26382C] to-[#3B4E3F] text-white py-20 px-4 text-center border-b border-[#879B83]/30">
    <!-- Ambient Soft Sage Glows & Pattern -->
    <div class="absolute inset-0 sage-dots opacity-50 pointer-events-none"></div>
    <div class="absolute inset-0 sage-grid opacity-20 pointer-events-none"></div>
    <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#879B83]/25 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

    <div class="max-w-3xl mx-auto space-y-4 relative z-10">
        <span class="inline-flex items-center gap-1.5 bg-[#879B83]/20 text-[#E1E7DC] border border-[#C5D2BD]/35 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase backdrop-blur-md">
            <i class="fa-solid fa-book-bookmark text-[#C5D2BD]"></i> Profil Toko Buku
        </span>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight">
            Tentang <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E1E7DC] via-[#C5D2BD] to-[#A8B59A]">COSMIC</span>
        </h1>
        <p class="text-[#E1E7DC]/90 text-sm sm:text-base font-normal leading-relaxed max-w-2xl mx-auto">
            Mendedikasikan diri untuk menyalakan lentera literasi, menghadirkan buku-buku bermutu dan original langsung ke tangan para pembaca di seluruh penjuru nusantara.
        </p>
    </div>
</section>

<!-- Content Overview -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20 pb-20 space-y-16">

    <!-- Story Card & Interactive Visual Showcase -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-xl shadow-[#26382C]/[0.06] border border-[#E1E7DC] grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
        <!-- Kolom Cerita & Visi (6 cols) -->
        <div class="md:col-span-6 space-y-5">
            <div class="inline-flex items-center gap-2 bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] px-3.5 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wider">
                <i class="fa-solid fa-feather-pointed text-[#6E836A]"></i> Cerita Perjalanan Kami
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#26382C] leading-tight">
                Membangun Ekosistem Baca yang Tenang, Elegan, dan Terpercaya
            </h2>
            <p class="text-sm text-[#26382C]/80 leading-relaxed">
                Didirikan dengan kecintaan mendalam terhadap dunia literasi, <strong class="text-[#26382C]">COSMIC</strong> berawal dari sebuah toko buku kurasi di jantung ibu kota. Kini, melalui platform digital bernuansa modern dan menenangkan kami, pembaca dari Sabang sampai Merauke dapat dengan mudah menjelajahi dan memesan buku-buku idaman mereka.
            </p>
            <p class="text-sm text-[#26382C]/80 leading-relaxed">
                Kami memahami bahwa kenyamanan dan keamanan bertransaksi adalah prioritas utama pelanggan. Itulah mengapa kami menyediakan sistem <strong class="text-[#26382C]">Pembayaran Online Cepat &amp; Terverifikasi</strong> melalui Transfer Bank dan QRIS untuk kemudahan proses transaksi Anda.
            </p>

            <!-- Quick Badges -->
            <div class="pt-2 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1.5 bg-[#EDF1E9] text-[#26382C] border border-[#C5D2BD] text-xs font-bold px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-check-circle text-[#6E836A]"></i> 100% Produk Original
                </span>
                <span class="inline-flex items-center gap-1.5 bg-[#F7F7F0] text-[#26382C] border border-[#E1E7DC] text-xs font-bold px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-credit-card text-[#6E836A]"></i> Pembayaran Online Praktis
                </span>
                <span class="inline-flex items-center gap-1.5 bg-[#EDF1E9] text-[#26382C] border border-[#C5D2BD] text-xs font-bold px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-truck-fast text-[#6E836A]"></i> Pengiriman Seluruh Indonesia
                </span>
            </div>
        </div>

        <!-- Kolom Visual Showcase Interaktif (6 cols) -->
        <div class="md:col-span-6">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-[#26382C]/20 border border-[#879B83]/40 bg-gradient-to-br from-[#26382C] via-[#34493A] to-[#4A5E4D] text-white min-h-[380px] p-6 sm:p-8 flex flex-col justify-between group">
                <div class="absolute inset-0 sage-dots opacity-40 pointer-events-none"></div>

                <!-- Background Image dengan Overlay Elegan -->
                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=800&q=80"
                    alt="Interior Toko Buku COSMIC"
                    onerror="this.style.display='none'"
                    class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-overlay group-hover:scale-105 transition-transform duration-700 pointer-events-none">

                <!-- Header Showcase -->
                <div class="relative z-10 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 bg-white/10 backdrop-blur-md border border-[#C5D2BD]/30 px-3.5 py-1.5 rounded-2xl">
                        <div class="w-6 h-6 rounded-lg bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center text-xs font-bold">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <span class="text-xs font-bold text-white tracking-wide">COSMIC Official Store</span>
                    </div>

                    <span class="bg-[#879B83] text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider flex items-center gap-1 shadow-xs border border-[#C5D2BD]/35">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Terverifikasi
                    </span>
                </div>

                <!-- Showcase Center Quote & Highlights -->
                <div class="relative z-10 space-y-3 my-6">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#556852] to-[#879B83] flex items-center justify-center text-white text-xl shadow-lg border border-[#C5D2BD]/30">
                        <i class="fa-solid fa-quote-left"></i>
                    </div>
                    <blockquote class="text-base sm:text-lg font-bold leading-snug text-[#F7F7F0]">
                        "Buku adalah jendela semesta. Melalui COSMIC, setiap lembaran inspirasi dapat Anda genggam dengan mudah, tenang, dan aman."
                    </blockquote>
                    <p class="text-xs text-[#C5D2BD] font-medium">&mdash; Tim Kurasi Buku COSMIC</p>
                </div>

                <!-- Floating Stats Bar (3 Metric Counters) -->
                <div class="relative z-10 grid grid-cols-3 gap-2.5 pt-4 border-t border-white/15 text-center">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 border border-white/15">
                        <span class="block text-base sm:text-xl font-black text-[#E1E7DC]">10.000+</span>
                        <span class="block text-[10px] text-[#C5D2BD] uppercase tracking-wider font-semibold">Buku Terjual</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 border border-white/15">
                        <span class="block text-base sm:text-xl font-black text-[#E1E7DC]">99.8%</span>
                        <span class="block text-[10px] text-[#C5D2BD] uppercase tracking-wider font-semibold">Puas Belanja</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 border border-white/15">
                        <span class="block text-base sm:text-xl font-black text-[#E1E7DC]">50+ Kota</span>
                        <span class="block text-[10px] text-[#C5D2BD] uppercase tracking-wider font-semibold">Jangkauan</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Alur Mudah Belanja dengan Pembayaran Online -->
    <div class="bg-[#EDF1E9]/80 rounded-3xl p-8 sm:p-12 border border-[#C5D2BD]/70 shadow-sm space-y-8">
        <div class="text-center space-y-2 max-w-2xl mx-auto">
            <span class="text-xs font-black text-[#556852] uppercase tracking-widest bg-white px-3.5 py-1 rounded-full border border-[#C5D2BD]">
                Kemudahan Layanan Pelanggan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#26382C]">
                Cara Kerja Belanja &amp; Pembayaran Online
            </h2>
            <p class="text-xs sm:text-sm text-[#556852] leading-relaxed">
                Empat langkah mudah membeli buku impian Anda dengan transaksi online yang aman dan terpercaya.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Step 1 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-3 relative hover:border-[#879B83] hover:-translate-y-1 transition-all">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-black text-sm shadow-sm">
                    1
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Pilih Buku di Katalog</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Cari dan pilih buku favorit Anda dari berbagai kategori yang tersedia, lalu masukkan ke keranjang belanja.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-3 relative hover:border-[#879B83] hover:-translate-y-1 transition-all">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-black text-sm shadow-sm">
                    2
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Isi Alamat Pengiriman</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Tentukan alamat lengkap penerima dan nomor WhatsApp yang aktif untuk mempermudah kurir saat pengantaran.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-3 relative hover:border-[#879B83] hover:-translate-y-1 transition-all">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-black text-sm shadow-sm">
                    3
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Pilih Metode Online</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Pilih opsi <strong>Transfer Bank (BCA, Mandiri)</strong> atau <strong>QRIS</strong> untuk pembayaran yang instan dan aman.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-3 relative hover:border-[#879B83] hover:-translate-y-1 transition-all">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#26382C] to-[#6E836A] text-white flex items-center justify-center font-black text-sm shadow-sm">
                    4
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Buku Dikemas &amp; Dikirim</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Setelah pembayaran terverifikasi, tim kami segera mengemas paket buku dengan aman dan mengirimkannya ke alamat Anda.
                </p>
            </div>
        </div>
    </div>

    <!-- Visi & Misi Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-[#EDF1E9] text-[#556852] flex items-center justify-center text-xl font-bold border border-[#C5D2BD]">
                <i class="fa-solid fa-eye"></i>
            </div>
            <h3 class="text-xl font-extrabold text-[#26382C]">Visi Kami</h3>
            <p class="text-sm text-[#26382C]/80 leading-relaxed">
                Menjadi platform toko buku digital paling terpercaya dan menginspirasi di Indonesia yang mampu menyemangati generasi muda melalui akses bahan bacaan bermutu tinggi, terjangkau, dan menyenangkan untuk siapa saja.
            </p>
        </div>

        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-[#F7F7F0] text-[#6E836A] flex items-center justify-center text-xl font-bold border border-[#E1E7DC]">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <h3 class="text-xl font-extrabold text-[#26382C]">Misi Kami</h3>
            <ul class="space-y-2.5 text-sm text-[#26382C]/80">
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-[#879B83] mt-1 text-xs"></i>
                    <span>Menjamin keaslian (100% original) setiap eksemplar buku langsung dari penerbit terakreditasi.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-[#6E836A] mt-1 text-xs"></i>
                    <span>Memberikan kenyamanan berbelanja dengan opsi pembayaran online yang fleksibel &amp; aman.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-[#879B83] mt-1 text-xs"></i>
                    <span>Menyediakan pengemasan ekstra aman (bubble wrap ganda) bebas biaya tambahan.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- 4 Keunggulan Toko Buku -->
    <div class="space-y-8">
        <div class="text-center space-y-2 max-w-xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#26382C]">Mengapa Memilih COSMIC?</h2>
            <p class="text-xs sm:text-sm text-[#556852]">Komitmen kami demi kepuasan dan ketenangan berbelanja Anda</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm space-y-3 hover:border-[#A8B59A] hover:shadow-md transition">
                <div class="w-10 h-10 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">100% Produk Asli</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Kami menentang pembajakan buku. Semua buku bersumber langsung dari penerbit resmi Indonesia maupun internasional.
                </p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm space-y-3 hover:border-[#A8B59A] hover:shadow-md transition">
                <div class="w-10 h-10 rounded-2xl bg-[#F7F7F0] text-[#6E836A] border border-[#C5D2BD] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Pembayaran Online Cepat</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Mendukung transaksi instan Transfer Bank (BCA, Mandiri) dan QRIS terverifikasi tanpa ribet.
                </p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm space-y-3 hover:border-[#A8B59A] hover:shadow-md transition">
                <div class="w-10 h-10 rounded-2xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Pengemasan Aman</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Setiap paket dilapisi kardus tebal dan bubble wrap premium agar buku tidak tertekuk atau rusak saat transit.
                </p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-[#E1E7DC] shadow-sm space-y-3 hover:border-[#A8B59A] hover:shadow-md transition">
                <div class="w-10 h-10 rounded-2xl bg-[#26382C] text-[#C5D2BD] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Layanan Ramah</h4>
                <p class="text-xs text-[#556852]/85 leading-relaxed">
                    Admin kami siap membantu konsultasi rekomendasi buku atau melacak status pengiriman Anda kapan saja.
                </p>
            </div>
        </div>
    </div>

    <!-- Store Location & Operating Hours Card -->
    <div class="bg-gradient-to-r from-[#1E2D23] via-[#26382C] to-[#3B4E3F] text-white rounded-3xl p-8 sm:p-12 shadow-2xl shadow-[#26382C]/20 grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative overflow-hidden border border-[#879B83]/30">
        <div class="absolute inset-0 sage-dots opacity-45 pointer-events-none"></div>
        <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-[#C5D2BD]/15 blur-2xl pointer-events-none"></div>

        <div class="space-y-4 relative z-10">
            <span class="text-xs font-bold text-[#E1E7DC] uppercase tracking-widest bg-[#879B83]/25 px-3 py-1 rounded-full border border-[#C5D2BD]/35">Kunjungi Toko Fisik Kami</span>
            <h3 class="text-2xl font-extrabold text-white">Gerai COSMIC Sentra Buku</h3>
            <p class="text-xs sm:text-sm text-[#E1E7DC]/85 leading-relaxed">
                Selain berbelanja online, Anda juga dipersilakan untuk berkunjung langsung ke galeri membaca COSMIC untuk menikmati suasana toko buku yang tenang dan modern didampingi kopi hangat.
            </p>
            <div class="space-y-2 pt-2 text-xs text-[#E1E7DC]">
                <p><i class="fa-solid fa-location-dot text-[#C5D2BD] mr-2"></i> Gedung COSMIC Center Lt. 3, Jl. MH Thamrin No. 45, Menteng, Jakarta Pusat 10350</p>
                <p><i class="fa-solid fa-clock text-[#C5D2BD] mr-2"></i> Jam Buka: Senin &ndash; Minggu (09.00 &ndash; 21.00 WIB)</p>
                <p><i class="fa-solid fa-phone text-[#C5D2BD] mr-2"></i> Telepon: (021) 555-0192 | WhatsApp: 0812-3456-7890</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 relative z-10">
            <a href="{{ route('landing') }}" class="w-full sm:w-auto text-center bg-gradient-to-r from-[#6E836A] to-[#879B83] hover:brightness-110 text-white font-extrabold px-6 py-3.5 rounded-2xl text-xs transition shadow-lg border border-[#C5D2BD]/30">
                <i class="fa-solid fa-book-open mr-2"></i> Mulai Belanja Sekarang
            </a>
            <a href="{{ route('contact') }}" class="w-full sm:w-auto text-center bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-3.5 rounded-2xl text-xs transition border border-white/25 backdrop-blur-md">
                <i class="fa-solid fa-envelope mr-2"></i> Hubungi Admin
            </a>
        </div>
    </div>

</section>
@endsection
