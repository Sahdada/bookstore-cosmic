<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - COSMIC Bookstore</title>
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
        .sage-dots {
            background-image:
                radial-gradient(1.5px 1.5px at 20px 30px, rgba(197, 210, 189, 0.4), transparent),
                radial-gradient(1px 1px at 90px 70px, rgba(247, 247, 240, 0.3), transparent),
                radial-gradient(1.5px 1.5px at 160px 25px, rgba(168, 181, 154, 0.4), transparent);
            background-size: 220px 100px;
        }
    </style>
</head>
<body class="bg-[#F7F7F0] text-[#26382C] flex min-h-screen antialiased selection:bg-[#879B83] selection:text-white">

    <!-- Mobile Sidebar Backdrop -->
    <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-[#1A271E]/65 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- Sidebar Navigation (Dark Forest & Sage Green) -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-68 bg-gradient-to-b from-[#26382C] via-[#1F2F24] to-[#17231B] text-[#E1E7DC] flex flex-col shrink-0 min-h-screen border-r border-[#879B83]/25 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 shadow-2xl shadow-[#26382C]/25">
        <!-- Logo Area -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-[#879B83]/20 relative overflow-hidden">
            <div class="absolute inset-0 sage-dots opacity-50 pointer-events-none"></div>
            <div class="flex items-center gap-3 relative z-10">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#556852] to-[#879B83] flex items-center justify-center text-white shadow-md shadow-black/20 border border-[#C5D2BD]/35">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <ellipse cx="12" cy="12" rx="10" ry="4.4" transform="rotate(-24 12 12)" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4"/>
                        <path d="M5.5 7.5C5.5 6.94772 5.94772 6.5 6.5 6.5H10.5C11.3284 6.5 12 7.17157 12 8V17.5C12 16.9477 11.5523 16.5 11 16.5H6.5C5.94772 16.5 5.5 16.0523 5.5 15.5V7.5Z" fill="currentColor" fill-opacity="0.95"/>
                        <path d="M18.5 7.5C18.5 6.94772 18.0523 6.5 17.5 6.5H13.5C12.6716 6.5 12 7.17157 12 8V17.5C12 16.9477 12.4477 16.5 13 16.5H17.5C18.0523 16.5 18.5 16.0523 18.5 15.5V7.5Z" fill="#C5D2BD"/>
                        <circle cx="18.8" cy="6.2" r="1.3" fill="#F7F7F0"/>
                    </svg>
                </div>
                <div>
                    <span class="font-black text-white text-base leading-tight block tracking-tight">COS<span class="text-[#C5D2BD]">MIC</span> Admin</span>
                    <span class="text-[10px] text-[#A8B59A] font-bold uppercase tracking-[0.18em]">COSMIC Store</span>
                </div>
            </div>
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden relative z-10 text-[#C5D2BD] hover:text-white p-1.5 rounded-lg">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-grow py-6 px-4 space-y-1.5 text-sm font-semibold overflow-y-auto">
            <div class="text-[10px] font-black text-[#A8B59A]/70 uppercase px-3 pb-2 tracking-widest">Menu Utama</div>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center text-xs {{ request()->routeIs('admin.dashboard') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>Dashboard</span>
            </a>

            <!-- Kategori Buku -->
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-layer-group w-5 text-center text-xs {{ request()->routeIs('admin.categories.*') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>Kategori Buku</span>
            </a>

            <!-- Data Buku -->
            <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.books.*') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-book w-5 text-center text-xs {{ request()->routeIs('admin.books.*') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>Data Buku</span>
            </a>

            <div class="text-[10px] font-black text-[#A8B59A]/70 uppercase px-3 pt-5 pb-2 tracking-widest">Aktivitas &amp; User</div>

            <!-- List User yang Sudah Terdaftar -->
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-users w-5 text-center text-xs {{ request()->routeIs('admin.users.*') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>List User Terdaftar</span>
            </a>

            <!-- List Pesanan Buku -->
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-bag-shopping w-5 text-center text-xs {{ request()->routeIs('admin.orders.*') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>List Pesanan Buku</span>
            </a>

            <!-- Pesan Masuk -->
            <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.messages.*') ? 'bg-gradient-to-r from-[#6E836A] to-[#879B83] text-white shadow-md shadow-black/15 font-bold border border-[#C5D2BD]/30' : 'text-[#E1E7DC]/80 hover:text-white hover:bg-[#34493A]/70' }}">
                <i class="fa-solid fa-envelope-open-text w-5 text-center text-xs {{ request()->routeIs('admin.messages.*') ? 'text-[#F7F7F0]' : 'text-[#A8B59A]' }}"></i>
                <span>Pesan dari User</span>
            </a>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-[#879B83]/20 space-y-2">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-[#E1E7DC] hover:text-white hover:bg-[#34493A]/70 transition">
                <i class="fa-solid fa-store w-4 text-center text-[#C5D2BD]"></i>
                <span>Lihat Toko Publik</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-200 hover:text-white hover:bg-rose-950/50 transition text-left">
                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-w-0">
        <!-- Top Navbar -->
        <header class="h-20 bg-white/90 backdrop-blur-xl border-b border-[#E1E7DC] px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-30 shadow-sm shadow-[#26382C]/[0.03]">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2.5 rounded-xl border border-[#E1E7DC] bg-white text-[#26382C] hover:bg-[#F7F7F0] transition shrink-0" aria-label="Buka sidebar admin">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-black text-[#26382C] leading-tight truncate">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-[#6E836A] font-medium truncate">@yield('page_description', 'Kelola data toko buku COSMIC Anda dengan mudah')</p>
                </div>
            </div>

            <!-- Admin Profile Badge -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <span class="block text-sm font-bold text-[#26382C] leading-tight">{{ Auth::user()->name }}</span>
                    <span class="text-xs text-[#879B83] font-medium">{{ Auth::user()->email }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#26382C] to-[#879B83] text-white font-bold flex items-center justify-center text-sm border border-[#C5D2BD]/50 shadow-sm">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-4 sm:px-8 pt-6">
            @if(session('success'))
                <div class="bg-[#EDF1E9] border border-[#C5D2BD] text-[#26382C] px-4 py-3 rounded-2xl text-sm flex items-center justify-between gap-3 shadow-xs mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#879B83] flex items-center justify-center text-white font-bold shrink-0">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#556852] hover:text-[#26382C] p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50/95 border border-rose-200 text-rose-900 px-4 py-3 rounded-2xl text-sm flex items-center justify-between gap-3 shadow-xs mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-rose-100 flex items-center justify-center text-rose-700 font-bold shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        </div>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-amber-50/95 border border-amber-200 text-amber-900 px-4 py-3 rounded-2xl text-sm shadow-xs mb-4">
                    <div class="flex items-center gap-2 font-bold mb-1 text-amber-900">
                        <i class="fa-solid fa-circle-exclamation"></i> Ada kesalahan pada data yang Anda kirimkan:
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-amber-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="p-4 sm:p-8 flex-grow">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }
    </script>

</body>
</html>
