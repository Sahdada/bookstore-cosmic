@extends('layouts.app')

@section('title', 'Masuk ke Akun - COSMIC')

@section('content')
<div class="max-w-5xl mx-auto my-10 px-4 sm:px-6">
    <!-- Main Card Container: 2-Kolom Split Screen -->
    <div class="bg-white rounded-3xl shadow-2xl shadow-[#26382C]/10 border border-[#E1E7DC] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">

        <!-- KOLOM KIRI: Visual Branding & Keunggulan Toko (5 Kolom) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#1E2D23] via-[#26382C] to-[#3B4E3F] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <!-- Dekorasi Soft Sage Dots & Glows -->
            <div class="absolute inset-0 sage-dots opacity-50 pointer-events-none"></div>
            <div class="absolute -top-16 -left-16 w-56 h-56 rounded-full bg-[#879B83]/25 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

            <!-- Bagian Atas: Identitas Toko -->
            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2 bg-[#879B83]/20 backdrop-blur-md border border-[#C5D2BD]/35 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide text-[#E1E7DC]">
                    <span class="w-2 h-2 rounded-full bg-[#C5D2BD] animate-pulse"></span>
                    <span>COSMIC Bookstore</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-black leading-tight tracking-tight">
                    Jendela Literasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E1E7DC] to-[#C5D2BD]">Terpercaya</span>
                </h2>

                <p class="text-xs sm:text-sm text-[#E1E7DC]/85 leading-relaxed font-normal">
                    Masuk ke akun COSMIC Anda untuk menikmati kemudahan berbelanja buku berkualitas, promo eksklusif, dan fasilitas <strong class="text-white">Pembayaran Online Praktis</strong>.
                </p>
            </div>

            <!-- Bagian Tengah: 3 Poin Keunggulan Utama -->
            <div class="relative z-10 my-8 space-y-3">
                <div class="flex items-center gap-3.5 bg-white/10 backdrop-blur-md p-3.5 rounded-2xl border border-white/15">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center text-sm font-bold shrink-0 shadow-xs">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-white">Pembayaran Online Praktis</span>
                        <span class="block text-[11px] text-[#C5D2BD]">Transfer Bank (BCA, Mandiri) &amp; QRIS E-Wallet</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 bg-white/10 backdrop-blur-md p-3.5 rounded-2xl border border-white/15">
                    <div class="w-9 h-9 rounded-xl bg-[#C5D2BD] text-[#26382C] flex items-center justify-center text-sm font-bold shrink-0 shadow-xs">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-white">100% Buku Asli (Original)</span>
                        <span class="block text-[11px] text-[#C5D2BD]">Garansi langsung dari penerbit resmi</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 bg-white/10 backdrop-blur-md p-3.5 rounded-2xl border border-white/15">
                    <div class="w-9 h-9 rounded-xl bg-[#A8B59A] text-[#26382C] flex items-center justify-center text-sm font-bold shrink-0 shadow-xs">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-white">Pengiriman Cepat &amp; Rapi</span>
                        <span class="block text-[11px] text-[#C5D2BD]">Kardus tebal &amp; bubble wrap ganda</span>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Kutipan & Hak Cipta -->
            <div class="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-[#C5D2BD]">
                <span>&copy; {{ date('Y') }} COSMIC</span>
                <span class="flex items-center gap-1.5 font-semibold text-white">
                    <i class="fa-solid fa-lock text-[10px] text-[#C5D2BD]"></i> Sistem Aman
                </span>
            </div>
        </div>

        <!-- KOLOM KANAN: Formulir Login & Akun Demo (7 Kolom) -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-between space-y-6">

            <div class="space-y-6">
                <!-- Header Form -->
                <div>
                    <h3 class="text-2xl font-black text-[#26382C] tracking-tight">Selamat Datang Kembali!</h3>
                    <p class="text-xs text-[#556852] mt-1">Masukkan email dan kata sandi akun COSMIC Anda untuk melanjutkan</p>
                </div>

                <!-- Kotak Bantuan 1-Klik Isi Akun Demo -->
                <div class="bg-[#F7F7F0] border border-[#E1E7DC] rounded-2xl p-4 space-y-2.5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#26382C] flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles text-[#6E836A]"></i> Akun Pengujian / Demo (1-Klik Isi)
                        </span>
                        <span class="text-[10px] bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Pilih Aktor</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillLogin('admin@bookstore.com', 'admin123')"
                            class="text-left bg-white hover:bg-[#EDF1E9]/60 border border-[#E1E7DC] hover:border-[#879B83] p-3 rounded-xl transition duration-200 shadow-xs hover:shadow group">
                            <div class="flex items-center gap-2 font-bold text-xs text-[#26382C] group-hover:text-[#556852]">
                                <div class="w-6 h-6 rounded-lg bg-[#26382C] text-[#C5D2BD] flex items-center justify-center text-[11px]">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>
                                <span>Aktor Admin</span>
                            </div>
                            <span class="block text-[11px] text-[#879B83] mt-1 font-mono truncate">admin@bookstore.com</span>
                        </button>

                        <button type="button" onclick="fillLogin('user@bookstore.com', 'user123')"
                            class="text-left bg-white hover:bg-[#EDF1E9]/60 border border-[#E1E7DC] hover:border-[#879B83] p-3 rounded-xl transition duration-200 shadow-xs hover:shadow group">
                            <div class="flex items-center gap-2 font-bold text-xs text-[#26382C] group-hover:text-[#556852]">
                                <div class="w-6 h-6 rounded-lg bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-[11px]">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <span>Aktor User (Pembeli)</span>
                            </div>
                            <span class="block text-[11px] text-[#879B83] mt-1 font-mono truncate">user@bookstore.com</span>
                        </button>
                    </div>
                </div>

                <!-- Formulir Login -->
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#879B83]">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                placeholder="nama@email.com"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider">Kata Sandi (Password)</label>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#879B83]">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                        </div>
                    </div>

                    <!-- Checkbox Ingat Saya -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-[#556852] select-none">
                            <input type="checkbox" name="remember" class="rounded text-[#6E836A] focus:ring-[#879B83] w-4 h-4 cursor-pointer">
                            <span>Ingat sesi masuk saya</span>
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="w-full py-4 px-4 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold rounded-xl text-sm transition duration-200 shadow-lg shadow-[#26382C]/20 flex items-center justify-center gap-2 group">
                        <i class="fa-solid fa-arrow-right-to-bracket text-xs group-hover:translate-x-0.5 transition-transform"></i>
                        <span>Masuk ke Akun Sekarang</span>
                    </button>
                </form>
            </div>

            <!-- Link Pendaftaran Akun Baru -->
            <div class="text-center pt-4 border-t border-[#E1E7DC] text-xs text-[#556852]">
                Belum memiliki akun pembeli?
                <a href="{{ route('register') }}" class="font-extrabold text-[#556852] hover:text-[#26382C] underline decoration-[#A8B59A] ml-1 transition">
                    Daftar User Baru di Sini &rarr;
                </a>
            </div>

        </div>

    </div>
</div>

<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
