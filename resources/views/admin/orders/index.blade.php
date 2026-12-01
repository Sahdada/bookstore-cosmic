@extends('layouts.admin')

@section('title', 'List Pesanan Buku')
@section('page_title', 'List Pesanan Buku dari Berbagai User')
@section('page_description', 'Pantau dan perbarui status pesanan buku pelanggan toko COSMIC')

@section('content')
<div class="space-y-6">

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'all'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status', 'all') === 'all' ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Semua Pesanan ({{ $statusCounts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Menunggu Konfirmasi'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'Menunggu Konfirmasi' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Menunggu Konfirmasi ({{ $statusCounts['Menunggu Konfirmasi'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Diproses'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'Diproses' ? 'bg-[#6E836A] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Diproses ({{ $statusCounts['Diproses'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Dikirim'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'Dikirim' ? 'bg-[#556852] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Sedang Dikirim ({{ $statusCounts['Dikirim'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Selesai'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'Selesai' ? 'bg-[#26382C] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Selesai ({{ $statusCounts['Selesai'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Dibatalkan'])) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'Dibatalkan' ? 'bg-rose-700 text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Dibatalkan ({{ $statusCounts['Dibatalkan'] }})
        </a>
    </div>

    <!-- Search Bar Form -->
    <div class="bg-white rounded-3xl p-6 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04]">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="relative flex-grow max-w-lg">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#879B83]">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari No. Pesanan (ORD-...), nama penerima, atau nomor HP..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-xs transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
            </div>

            <button type="submit" class="bg-[#26382C] hover:bg-[#556852] text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-xs">
                Cari Pesanan
            </button>

            @if(request('search'))
                <a href="{{ route('admin.orders.index', ['status' => request('status', 'all')]) }}" class="text-xs font-bold text-rose-700 hover:text-rose-900 flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
        <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
            <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                <i class="fa-solid fa-receipt text-[#6E836A]"></i>
                <span>Daftar Transaksi Pesanan ({{ $orders->total() }})</span>
            </h3>
        </div>

        @if($orders->isEmpty())
            <div class="p-16 text-center space-y-3">
                <div class="w-16 h-16 bg-[#EDF1E9] text-[#556852] rounded-2xl flex items-center justify-center mx-auto text-2xl border border-[#C5D2BD]">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Tidak Ada Data Pesanan</h4>
                <p class="text-xs text-[#556852]">Tidak ada pesanan buku yang sesuai dengan filter yang dipilih.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F7F7F0] text-[#556852] font-bold uppercase tracking-wider border-b border-[#E1E7DC]">
                            <th class="py-3 px-6">No. Pesanan &amp; Waktu</th>
                            <th class="py-3 px-6">Penerima &amp; User</th>
                            <th class="py-3 px-6">Buku yang Dipesan</th>
                            <th class="py-3 px-6">Metode &amp; Status Bayar</th>
                            <th class="py-3 px-6">Total Tagihan</th>
                            <th class="py-3 px-6">Status Pesanan</th>
                            <th class="py-3 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E7DC] text-[#26382C]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#F7F7F0]/60 transition group">
                                <!-- Order Number -->
                                <td class="py-4 px-6 font-extrabold text-[#26382C] whitespace-nowrap">
                                    <span class="block text-[#556852] font-black group-hover:underline">{{ $order->order_number }}</span>
                                    <span class="text-[10px] text-[#879B83] font-normal block">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </td>

                                <!-- Customer Details -->
                                <td class="py-4 px-6">
                                    <span class="font-bold text-[#26382C] block text-sm">{{ $order->recipient_name }}</span>
                                    <span class="text-[#556852] text-[11px] block">{{ $order->recipient_phone }}</span>
                                    <span class="text-[#879B83] text-[10px] block truncate max-w-xs">{{ $order->city }}</span>
                                </td>

                                <!-- Books Summary -->
                                <td class="py-4 px-6 max-w-xs">
                                    <div class="space-y-1">
                                        @foreach($order->items as $item)
                                            <div class="text-[#26382C] truncate font-medium">
                                                &bull; {{ $item->book_title }} <span class="text-[#879B83] text-[10px]">({{ $item->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <!-- Payment Method & Status -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-xs text-[#26382C] bg-[#EDF1E9] border border-[#C5D2BD]/80 px-2.5 py-1 rounded-lg">
                                        <i class="fa-solid fa-credit-card text-[11px] text-[#6E836A]"></i>
                                        <span>{{ $order->payment_method }}</span>
                                    </span>
                                    <span class="block text-[10px] font-semibold text-[#879B83] mt-1">
                                        Status: <span class="{{ $order->payment_status === 'Dibayar' || $order->payment_status === 'Lunas saat Pengiriman' ? 'text-[#556852] font-bold' : 'text-[#556852]' }}">{{ $order->payment_status }}</span>
                                    </span>
                                </td>

                                <!-- Total Price -->
                                <td class="py-4 px-6 font-black text-[#556852] whitespace-nowrap text-sm">
                                    {{ $order->formatted_total }}
                                </td>

                                <!-- Status with Dropdown Form -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="text-xs font-bold px-3 py-1.5 rounded-full border outline-none cursor-pointer {{ $order->status_badge_class }}">
                                            <option value="Menunggu Konfirmasi" {{ $order->status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                            <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim (Kurir)</option>
                                            <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai (Lunas)</option>
                                            <option value="Dibatalkan" {{ $order->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>

                                <!-- Detail Action -->
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-1.5 bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-3.5 py-1.5 rounded-xl transition shadow-xs">
                                        <i class="fa-solid fa-file-invoice text-xs text-[#556852]"></i>
                                        <span>Faktur</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-[#E1E7DC]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
