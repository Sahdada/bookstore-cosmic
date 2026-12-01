@extends('layouts.app')

@section('title', 'Hubungi Admin - COSMIC Bookstore')

@section('content')
<!-- Header Banner Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-[#1E2D23] via-[#26382C] to-[#3B4E3F] text-white py-16 px-4 text-center border-b border-[#879B83]/30">
    <!-- Ambient Soft Sage Glows & Pattern -->
    <div class="absolute inset-0 sage-dots opacity-50 pointer-events-none"></div>
    <div class="absolute inset-0 sage-grid opacity-20 pointer-events-none"></div>
    <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-[#879B83]/25 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-20 -right-20 w-72 h-72 rounded-full bg-[#C5D2BD]/15 blur-3xl pointer-events-none"></div>

    <div class="max-w-2xl mx-auto space-y-3 relative z-10">
        <span class="inline-flex items-center gap-1.5 bg-[#879B83]/20 text-[#E1E7DC] border border-[#C5D2BD]/35 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase backdrop-blur-md">
            <i class="fa-solid fa-headset text-[#C5D2BD]"></i> Bantuan &amp; Layanan Pelanggan
        </span>
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">
            Hubungi <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E1E7DC] via-[#C5D2BD] to-[#A8B59A]">Admin COSMIC</span>
        </h1>
        <p class="text-[#E1E7DC]/90 text-xs sm:text-sm font-normal leading-relaxed">
            Punya pertanyaan mengenai stok buku, konfirmasi pembayaran online, atau ingin memberikan masukan? Kirimkan pesan langsung kepada administrator kami.
        </p>
    </div>
</section>

<!-- Main Container -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Col 1: Contact Information (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-xl shadow-[#26382C]/[0.05] border border-[#E1E7DC] space-y-6">
                <div>
                    <h3 class="text-lg font-extrabold text-[#26382C]">Saluran Komunikasi Resmi</h3>
                    <p class="text-xs text-[#556852]/80 mt-1">Kami siap merespons Anda pada jam kerja operasional.</p>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC]">
                        <div class="w-9 h-9 rounded-xl bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <span class="block text-[#879B83] font-medium">Email Dukungan Pelanggan</span>
                            <span class="font-bold text-[#26382C] text-sm">support@cosmic.id</span>
                            <span class="block text-[#6E836A] text-[11px] mt-0.5">Respons dalam 1 &times; 24 jam</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-[#EDF1E9]/60 border border-[#C5D2BD]/70">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#556852] border border-[#C5D2BD] flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                        </div>
                        <div>
                            <span class="block text-[#879B83] font-medium">Layanan WhatsApp Cepat</span>
                            <span class="font-bold text-[#26382C] text-sm">+62 812-3456-7890</span>
                            <span class="block text-[#6E836A] text-[11px] mt-0.5">Senin - Minggu: 09.00 - 20.00 WIB</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-[#F7F7F0] border border-[#E1E7DC]">
                        <div class="w-9 h-9 rounded-xl bg-[#26382C] text-[#C5D2BD] flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="block text-[#879B83] font-medium">Alamat Kantor &amp; Toko Utama</span>
                            <span class="font-bold text-[#26382C] text-sm">Gedung COSMIC Center Lt. 3</span>
                            <span class="block text-[#556852] text-xs mt-0.5">Jl. MH Thamrin No. 45, Menteng, Jakarta Pusat 10350</span>
                        </div>
                    </div>
                </div>

                <!-- Operating hours note -->
                @if($isOperatingHours ?? false)
                    <div class="bg-[#EDF1E9] border border-[#C5D2BD] rounded-2xl p-4 text-xs text-[#26382C] space-y-1.5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold flex items-center gap-1.5 text-[#26382C]">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#6E836A] animate-pulse"></span>
                                <i class="fa-solid fa-headset text-[#556852]"></i> Admin Sedang Online
                            </span>
                            <span class="bg-[#556852] text-white font-extrabold text-[10px] px-2.5 py-0.5 rounded-full uppercase tracking-wider">Aktif</span>
                        </div>
                        <p class="text-[#26382C]/85 leading-relaxed text-[11px]">
                            Jam operasional: <strong>09.00 &ndash; 21.00 WIB</strong> (Waktu saat ini: <strong class="font-bold">{{ $currentTime ?? now('Asia/Jakarta')->format('H:i') }} WIB</strong>). Pesan Anda akan langsung direspons admin.
                        </p>
                    </div>
                @else
                    <div class="bg-[#F7F7F0] border border-[#E1E7DC] rounded-2xl p-4 text-xs text-[#26382C] space-y-1.5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold flex items-center gap-1.5 text-[#26382C]">
                                <i class="fa-solid fa-moon text-[#6E836A]"></i> Di Luar Jam Kerja Admin
                            </span>
                            <span class="bg-[#26382C] text-[#C5D2BD] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full uppercase tracking-wider">Offline</span>
                        </div>
                        <p class="text-[#556852] leading-relaxed text-[11px]">
                            Jam operasional: <strong>09.00 &ndash; 21.00 WIB</strong> (Waktu saat ini: <strong class="font-bold text-[#26382C]">{{ $currentTime ?? now('Asia/Jakarta')->format('H:i') }} WIB</strong>). Pesan Anda tetap diterima dan admin akan menghubungi Anda kembali pada jam kerja.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Col 2: Message Form (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-[#26382C]/[0.05] border border-[#E1E7DC] space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold text-[#26382C]">Formulir Kirim Pesan ke Admin</h2>
                    <p class="text-xs text-[#556852]/80 mt-1">Silakan lengkapi formulir di bawah ini dengan pesan yang jelas.</p>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Pengirim -->
                        <div>
                            <label for="name" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required
                                placeholder="Nama Anda"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>

                        <!-- Email Pengirim -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Alamat Email</label>
                            <input type="email" name="email" id="email"
                                value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required
                                placeholder="email@domain.com"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Phone / WhatsApp -->
                        <div>
                            <label for="phone" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">No. Telepon / WhatsApp (Opsional)</label>
                            <input type="text" name="phone" id="phone"
                                value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>

                        <!-- Subjek Pesan -->
                        <div>
                            <label for="subject" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Topik / Subjek</label>
                            <input type="text" name="subject" id="subject"
                                value="{{ old('subject') }}" required
                                placeholder="Contoh: Tanya Stok Novel / Konfirmasi Pembayaran"
                                class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">
                        </div>
                    </div>

                    <!-- Isi Pesan -->
                    <div>
                        <label for="message" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Isi Pesan Anda</label>
                        <textarea name="message" id="message" rows="5" required
                            placeholder="Tuliskan pertanyaan, keluhan, atau pesan Anda secara rinci di sini..."
                            class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 bg-[#F7F7F0]/70 focus:bg-white text-sm transition outline-none">{{ old('message') }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold rounded-xl text-sm transition shadow-lg shadow-[#26382C]/20 flex items-center justify-center gap-2 group">
                        <i class="fa-solid fa-paper-plane text-xs group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                        <span>Kirim Pesan ke Admin Sekarang</span>
                    </button>

                    @if(!($isOperatingHours ?? false))
                        <p class="text-center text-[11px] text-[#556852] flex items-center justify-center gap-1.5 pt-1">
                            <i class="fa-solid fa-clock text-[#879B83]"></i>
                            <span>Catatan: Pesan yang dikirim di luar jam kerja akan dihubungi kembali pada jam operasional admin berikutnya.</span>
                        </p>
                    @endif
                </form>
            </div>
        </div>

    </div>
</section>
@endsection
