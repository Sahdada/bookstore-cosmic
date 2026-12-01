<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'COSMIC - Toko Buku Online Modern')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: {
                            50: '#F7F7F0',
                            100: '#EDF1E9',
                            200: '#E1E7DC',
                            300: '#C5D2BD',
                            400: '#A8B59A',
                            500: '#879B83',
                            600: '#6E836A',
                            700: '#556852',
                            800: '#3D4F40',
                            900: '#26382C',
                            950: '#1A271E',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sage-grid {
            background-image: radial-gradient(rgba(197, 210, 189, 0.22) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .sage-dots {
            background-image:
                radial-gradient(1.5px 1.5px at 20px 30px, rgba(197, 210, 189, 0.45), transparent),
                radial-gradient(1px 1px at 90px 70px, rgba(247, 247, 240, 0.35), transparent),
                radial-gradient(1.5px 1.5px at 160px 25px, rgba(168, 181, 154, 0.45), transparent),
                radial-gradient(1px 1px at 230px 85px, rgba(225, 231, 220, 0.35), transparent);
            background-size: 260px 110px;
        }
    </style>
</head>
<body class="bg-[#F7F7F0] text-[#26382C] flex flex-col min-h-screen antialiased selection:bg-[#879B83] selection:text-white">

    <!-- Top Announcement Bar (Dark Forest to Muted Sage Gradient) -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#1D2B22] via-[#26382C] to-[#34493A] text-[#E1E7DC] text-xs py-2.5 px-4 text-center font-medium border-b border-[#879B83]/30">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-2 relative z-10">
            <span class="inline-flex items-center gap-1.5 bg-[#879B83] text-white font-extrabold px-2.5 py-0.5 rounded-full text-[10px] uppercase tracking-wider shadow-xs">
                <i class="fa-solid fa-sparkles text-[#F7F7F0]"></i> Online Payment
            </span>
            <span class="text-[#E1E7DC]">
                Belanja Buku Mudah &amp; Aman di <strong class="text-white tracking-wide">COSMIC</strong> &middot;
                <strong class="text-[#C5D2BD]">Pembayaran Online Instan (Transfer Bank &amp; QRIS)</strong> &middot; Buku 100% Original
            </span>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="bg-white/90 backdrop-blur-xl border-b border-[#E1E7DC] sticky top-0 z-50 transition-all shadow-sm shadow-[#26382C]/[0.04]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- COSMIC Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <div class="relative w-11 h-11 rounded-2xl bg-gradient-to-br from-[#26382C] via-[#556852] to-[#879B83] flex items-center justify-center text-white shadow-md shadow-[#26382C]/20 group-hover:scale-105 transition-transform duration-300 border border-[#C5D2BD]/40">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <ellipse cx="12" cy="12" rx="10" ry="4.4" transform="rotate(-24 12 12)" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4"/>
                        <path d="M5.5 7.5C5.5 6.94772 5.94772 6.5 6.5 6.5H10.5C11.3284 6.5 12 7.17157 12 8V17.5C12 16.9477 11.5523 16.5 11 16.5H6.5C5.94772 16.5 5.5 16.0523 5.5 15.5V7.5Z" fill="currentColor" fill-opacity="0.95"/>
                        <path d="M18.5 7.5C18.5 6.94772 18.0523 6.5 17.5 6.5H13.5C12.6716 6.5 12 7.17157 12 8V17.5C12 16.9477 12.4477 16.5 13 16.5H17.5C18.0523 16.5 18.5 16.0523 18.5 15.5V7.5Z" fill="#C5D2BD"/>
                        <circle cx="18.8" cy="6.2" r="1.3" fill="#F7F7F0"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="leading-none text-xl font-black tracking-tight text-[#26382C]">
                        COS<span class="text-transparent bg-clip-text bg-gradient-to-r from-[#556852] to-[#879B83]">MIC</span>
                    </span>
                    <span class="text-[10px] text-[#879B83] font-extrabold tracking-[0.22em] uppercase mt-0.5">Bookstore</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-1 bg-[#F7F7F0] p-1.5 rounded-2xl border border-[#E1E7DC]">
                <a href="{{ route('landing') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('landing') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white shadow-sm' : 'text-[#26382C]/75 hover:text-[#26382C] hover:bg-white' }}">
                    <i class="fa-solid fa-compass text-xs {{ request()->routeIs('landing') ? 'text-[#E1E7DC]' : 'text-[#879B83]' }}"></i>
                    <span>Katalog Buku</span>
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('about') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white shadow-sm' : 'text-[#26382C]/75 hover:text-[#26382C] hover:bg-white' }}">
                    <i class="fa-solid fa-circle-info text-xs {{ request()->routeIs('about') ? 'text-[#E1E7DC]' : 'text-[#879B83]' }}"></i>
                    <span>Tentang Kami</span>
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('contact') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white shadow-sm' : 'text-[#26382C]/75 hover:text-[#26382C] hover:bg-white' }}">
                    <i class="fa-solid fa-envelope text-xs {{ request()->routeIs('contact') ? 'text-[#E1E7DC]' : 'text-[#879B83]' }}"></i>
                    <span>Hubungi Kami</span>
                </a>
            </div>

            <!-- Right Controls (Cart & Auth & Mobile Toggle) -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                @auth
                    @if(Auth::user()->isAdmin())
                        <!-- Admin Quick Link -->
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#26382C] to-[#556852] hover:brightness-110 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition shadow-sm border border-[#A8B59A]/30">
                            <i class="fa-solid fa-shield-halved text-[#C5D2BD]"></i>
                            <span class="hidden sm:inline">Panel Admin</span>
                        </a>
                    @else
                        <!-- Shopping Cart Button with Dynamic Badge -->
                        <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl text-[#26382C] hover:text-[#556852] hover:bg-[#F7F7F0] transition border border-[#E1E7DC] bg-white shadow-xs" title="Keranjang Belanja">
                            <i class="fa-solid fa-cart-shopping text-base sm:text-lg"></i>
                            @if(($cartCount ?? 0) > 0)
                                <span class="absolute -top-1.5 -right-1.5 bg-gradient-to-r from-[#556852] to-[#879B83] text-white text-[10px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow-sm ring-2 ring-white">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <!-- User Dashboard Link -->
                        <a href="{{ route('user.dashboard') }}" class="hidden sm:inline-flex items-center gap-2 text-[#26382C] hover:text-[#556852] px-3.5 py-2 rounded-xl text-sm font-bold transition hover:bg-[#F7F7F0] border border-transparent hover:border-[#E1E7DC]">
                            <i class="fa-solid fa-box-open text-xs text-[#879B83]"></i>
                            <span>Pesanan Saya</span>
                        </a>
                    @endif

                    <!-- User Profile Dropdown Pill -->
                    <div class="flex items-center gap-2 bg-[#F7F7F0] border border-[#E1E7DC] py-1.5 pl-3 pr-2 rounded-2xl text-xs">
                        <span class="font-bold text-[#26382C] truncate max-w-[90px] sm:max-w-[120px]">{{ Auth::user()->name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ Auth::user()->isAdmin() ? 'bg-[#26382C] text-[#C5D2BD] border border-[#879B83]/40' : 'bg-[#879B83] text-white shadow-xs' }}">
                            {{ Auth::user()->role }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                            @csrf
                            <button type="submit" class="p-1.5 rounded-lg text-[#556852] hover:text-rose-700 hover:bg-rose-50 transition" title="Keluar">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Guest Links -->
                    <a href="{{ route('login') }}" class="text-[#26382C] hover:text-[#556852] text-xs sm:text-sm font-bold px-3 py-2 rounded-xl hover:bg-[#F7F7F0] transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-xl transition shadow-md shadow-[#26382C]/15">
                        Daftar Akun
                    </a>
                @endauth

                <!-- Mobile Navigation Toggle -->
                <button type="button" onclick="toggleMobileNav()" class="md:hidden p-2.5 rounded-xl border border-[#E1E7DC] bg-white text-[#26382C] hover:bg-[#F7F7F0] transition" aria-label="Buka menu navigasi">
                    <i class="fa-solid fa-bars text-base" id="mobileNavIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Slide-Down Navigation Menu -->
        <div id="mobileNavMenu" class="hidden md:hidden border-t border-[#E1E7DC] bg-white/95 backdrop-blur-xl px-4 py-4 space-y-2 shadow-lg">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('landing') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white' : 'text-[#26382C] hover:bg-[#F7F7F0]' }}">
                <i class="fa-solid fa-compass w-4 text-center"></i>
                <span>Katalog Buku</span>
            </a>
            <a href="{{ route('about') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('about') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white' : 'text-[#26382C] hover:bg-[#F7F7F0]' }}">
                <i class="fa-solid fa-circle-info w-4 text-center"></i>
                <span>Tentang Kami</span>
            </a>
            <a href="{{ route('contact') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('contact') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white' : 'text-[#26382C] hover:bg-[#F7F7F0]' }}">
                <i class="fa-solid fa-envelope w-4 text-center"></i>
                <span>Hubungi Kami</span>
            </a>
            @auth
                @if(!Auth::user()->isAdmin())
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('user.*') ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white' : 'text-[#26382C] hover:bg-[#F7F7F0]' }}">
                        <i class="fa-solid fa-box-open w-4 text-center"></i>
                        <span>Pesanan Saya</span>
                    </a>
                @endif
            @endauth
        </div>
    </nav>

    <!-- Global Alert Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="bg-[#EDF1E9] border border-[#C5D2BD] text-[#26382C] px-4 py-3.5 rounded-2xl text-sm flex items-center justify-between gap-3 shadow-xs mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-[#879B83] flex items-center justify-center text-white shrink-0 font-bold">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#556852] hover:text-[#26382C] p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50/95 border border-rose-200 text-rose-900 px-4 py-3.5 rounded-2xl text-sm flex items-center justify-between gap-3 shadow-xs mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-700 shrink-0 font-bold">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-amber-50/95 border border-amber-200 text-amber-900 px-4 py-3.5 rounded-2xl text-sm shadow-xs mb-4">
                <div class="flex items-center gap-2 font-bold mb-1 text-amber-900">
                    <i class="fa-solid fa-circle-exclamation"></i> Ada beberapa kesalahan dalam pengisian formulir:
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-amber-800">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Body Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Modern Editorial Dark Forest & Sage Footer -->
    <footer class="relative overflow-hidden bg-gradient-to-b from-[#26382C] via-[#1F2E24] to-[#17231B] text-[#E1E7DC] pt-16 pb-10 border-t border-[#879B83]/30 mt-20">
        <div class="absolute inset-0 sage-dots opacity-40 pointer-events-none"></div>
        <div class="absolute -top-28 left-1/4 w-96 h-96 rounded-full bg-[#879B83]/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 right-1/4 w-80 h-80 rounded-full bg-[#A8B59A]/10 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-[#879B83]/25">
                <!-- Col 1: Brand Info -->
                <div class="space-y-4 md:col-span-1">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#556852] to-[#879B83] flex items-center justify-center text-white shadow-md shadow-black/20 border border-[#C5D2BD]/35">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <ellipse cx="12" cy="12" rx="10" ry="4.4" transform="rotate(-24 12 12)" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4"/>
                                <path d="M5.5 7.5C5.5 6.94772 5.94772 6.5 6.5 6.5H10.5C11.3284 6.5 12 7.17157 12 8V17.5C12 16.9477 11.5523 16.5 11 16.5H6.5C5.94772 16.5 5.5 16.0523 5.5 15.5V7.5Z" fill="currentColor" fill-opacity="0.95"/>
                                <path d="M18.5 7.5C18.5 6.94772 18.0523 6.5 17.5 6.5H13.5C12.6716 6.5 12 7.17157 12 8V17.5C12 16.9477 12.4477 16.5 13 16.5H17.5C18.0523 16.5 18.5 16.0523 18.5 15.5V7.5Z" fill="#C5D2BD"/>
                                <circle cx="18.8" cy="6.2" r="1.3" fill="#F7F7F0"/>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-black text-white tracking-tight leading-none">COS<span class="text-[#C5D2BD]">MIC</span></span>
                            <span class="text-[9px] text-[#A8B59A] font-bold tracking-[0.22em] uppercase mt-1">Bookstore</span>
                        </div>
                    </div>
                    <p class="text-xs text-[#E1E7DC]/80 leading-relaxed">
                        COSMIC adalah toko buku online modern yang menyajikan koleksi buku bermutu tinggi, terlengkap, dan 100% original untuk menemani eksplorasi pengetahuan Anda.
                    </p>
                    <div class="flex items-center gap-2.5 pt-2 text-[#C5D2BD]">
                        <a href="#" class="w-8 h-8 rounded-xl bg-[#34493A] border border-[#879B83]/40 hover:bg-[#879B83] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-instagram text-xs"></i></a>
                        <a href="#" class="w-8 h-8 rounded-xl bg-[#34493A] border border-[#879B83]/40 hover:bg-[#879B83] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-whatsapp text-xs"></i></a>
                        <a href="#" class="w-8 h-8 rounded-xl bg-[#34493A] border border-[#879B83]/40 hover:bg-[#879B83] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-facebook text-xs"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold text-[#C5D2BD] uppercase tracking-widest">Navigasi Toko</h4>
                    <ul class="space-y-2.5 text-xs text-[#E1E7DC]/85">
                        <li><a href="{{ route('landing') }}" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i> Katalog Buku Lengkap</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i> Tentang Kami (About Us)</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i> Hubungi Admin (Contact Us)</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-[#A8B59A]"></i> Keranjang Belanja</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Kami -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold text-[#C5D2BD] uppercase tracking-widest">Layanan Kami</h4>
                    <ul class="space-y-2.5 text-xs text-[#E1E7DC]/85">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-shield-check text-[#A8B59A] mt-0.5"></i>
                            <span>Buku 100% Original dari Penerbit Resmi</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-truck-fast text-[#A8B59A] mt-0.5"></i>
                            <span>Pengiriman Cepat ke Seluruh Indonesia</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-credit-card text-[#A8B59A] mt-0.5"></i>
                            <span><strong class="text-white">Pembayaran Online Praktis</strong>: Transfer Bank (BCA, Mandiri) &amp; QRIS E-Wallet</span>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Kontak Toko -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold text-[#C5D2BD] uppercase tracking-widest">Lokasi &amp; Kontak</h4>
                    <p class="text-xs text-[#E1E7DC]/85 leading-relaxed">
                        <i class="fa-solid fa-location-dot text-[#A8B59A] mr-1.5"></i> Gedung COSMIC Center Lt. 3, Jl. MH Thamrin No. 45, Jakarta Pusat 10350
                    </p>
                    <p class="text-xs text-[#E1E7DC]/85">
                        <i class="fa-solid fa-envelope text-[#A8B59A] mr-1.5"></i> support@cosmic.id
                    </p>
                    <p class="text-xs text-[#E1E7DC]/85">
                        <i class="fa-solid fa-phone text-[#A8B59A] mr-1.5"></i> (021) 555-0192 / 0812-3456-7890
                    </p>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#A8B59A]">
                <p>&copy; {{ date('Y') }} COSMIC Bookstore. Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="flex items-center gap-4">
                    <span class="text-[#C5D2BD]/80 font-medium">Sertifikasi BNSP &bull; Platform Toko Buku Modern</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileNav() {
            const menu = document.getElementById('mobileNavMenu');
            const icon = document.getElementById('mobileNavIcon');
            if (menu) {
                menu.classList.toggle('hidden');
                if (icon) {
                    icon.classList.toggle('fa-bars');
                    icon.classList.toggle('fa-xmark');
                }
            }
        }
    </script>

</body>
</html>
