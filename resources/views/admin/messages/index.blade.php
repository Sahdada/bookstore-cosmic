@extends('layouts.admin')

@section('title', 'Pesan Kontak dari User')
@section('page_title', 'Pesan Masuk dari Pelanggan')
@section('page_description', 'Kelola pesan, pertanyaan, dan masukan yang dikirim melalui formulir Contact to Admin')

@section('content')
<div class="space-y-6">

    <!-- Status Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.messages.index') }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ !request('status') || request('status') === 'all' ? 'bg-gradient-to-r from-[#556852] to-[#879B83] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Semua Pesan
        </a>
        <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ request('status') === 'unread' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Belum Dibaca
        </a>
        <a href="{{ route('admin.messages.index', ['status' => 'replied']) }}"
            class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ request('status') === 'replied' ? 'bg-[#26382C] text-white shadow-sm' : 'bg-white text-[#556852] hover:bg-[#EDF1E9] border border-[#E1E7DC]' }}">
            Sudah Dibalas
        </a>
    </div>

    <!-- Messages Container -->
    <div class="bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden">
        <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
            <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                <i class="fa-solid fa-inbox text-[#6E836A]"></i>
                <span>Total Pesan: {{ $messages->total() }} Pesan</span>
            </h3>
        </div>

        @if($messages->isEmpty())
            <div class="p-16 text-center space-y-3">
                <div class="w-16 h-16 bg-[#EDF1E9] text-[#556852] rounded-2xl flex items-center justify-center mx-auto text-2xl border border-[#C5D2BD]">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h4 class="font-bold text-[#26382C] text-sm">Tidak Ada Pesan Masuk</h4>
                <p class="text-xs text-[#556852]">Kotak pesan saat ini kosong.</p>
            </div>
        @else
            <div class="divide-y divide-[#E1E7DC]">
                @foreach($messages as $msg)
                    <div class="p-6 space-y-4 hover:bg-[#F7F7F0]/60 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <!-- Sender Info -->
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 {{ $msg->status === 'unread' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD]' }}">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-[#26382C] text-sm">{{ $msg->name }}</h4>
                                        @if($msg->user_id)
                                            <span class="bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD] text-[10px] font-bold px-2 py-0.2 rounded-full">User Terdaftar</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#879B83]">{{ $msg->email }} &bull; {{ $msg->phone ?? 'Tanpa nomor HP' }}</p>
                                </div>
                            </div>

                            <!-- Status Badge & Date -->
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-[#879B83] whitespace-nowrap">{{ $msg->created_at->translatedFormat('d M Y, H:i') }}</span>
                                @if($msg->status === 'unread')
                                    <span class="bg-amber-100 text-amber-800 border border-amber-200 font-bold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Belum Dibaca</span>
                                @elseif($msg->status === 'replied')
                                    <span class="bg-[#EDF1E9] text-[#26382C] border border-[#C5D2BD] font-bold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Sudah Dibalas</span>
                                @else
                                    <span class="bg-[#F7F7F0] text-[#556852] border border-[#E1E7DC] font-bold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Dibaca</span>
                                @endif
                            </div>
                        </div>

                        <!-- Subject & Content -->
                        <div class="bg-[#F7F7F0] p-4 rounded-2xl border border-[#E1E7DC] space-y-1.5 text-xs">
                            <span class="font-extrabold text-[#26382C] block text-sm">Topik: {{ $msg->subject }}</span>
                            <p class="text-[#556852] leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                        </div>

                        <!-- Previous Reply if any -->
                        @if($msg->reply)
                            <div class="bg-[#EDF1E9] p-4 rounded-2xl border border-[#C5D2BD] space-y-1 text-xs">
                                <span class="font-bold text-[#26382C] flex items-center gap-1.5">
                                    <i class="fa-solid fa-reply text-[#556852]"></i> Balasan Anda (Admin):
                                </span>
                                <p class="text-[#26382C]/85 leading-relaxed">{{ $msg->reply }}</p>
                            </div>
                        @endif

                        <!-- Actions / Reply Form -->
                        <div class="pt-1 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                @if($msg->status === 'unread')
                                    <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-bold text-[#556852] hover:text-[#26382C] flex items-center gap-1.5 transition">
                                            <i class="fa-regular fa-envelope-open"></i> Tandai Sudah Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Toggle Reply Box Button -->
                            <button type="button" onclick="document.getElementById('replyBox-{{ $msg->id }}').classList.toggle('hidden')"
                                class="bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-4 py-2 rounded-xl text-xs transition flex items-center gap-1.5 shadow-xs">
                                <i class="fa-solid fa-reply text-[#556852]"></i>
                                <span>{{ $msg->reply ? 'Edit Balasan' : 'Balas Pesan Ini' }}</span>
                            </button>
                        </div>

                        <!-- Hidden Reply Box Form -->
                        <div id="replyBox-{{ $msg->id }}" class="hidden pt-3 border-t border-[#E1E7DC]">
                            <form action="{{ route('admin.messages.reply', $msg->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <label class="block text-xs font-bold text-[#26382C]">Tuliskan Balasan untuk {{ $msg->name }}:</label>
                                <textarea name="reply" rows="3" required
                                    placeholder="Tuliskan jawaban atau konfirmasi untuk pertanyaan user di sini..."
                                    class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] text-xs focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 outline-none bg-[#F7F7F0]/70 focus:bg-white">{{ $msg->reply }}</textarea>
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="document.getElementById('replyBox-{{ $msg->id }}').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#556852] hover:bg-[#F7F7F0]">
                                        Tutup
                                    </button>
                                    <button type="submit" class="bg-gradient-to-r from-[#556852] to-[#879B83] hover:brightness-105 text-white font-bold px-5 py-2 rounded-xl text-xs transition shadow-md shadow-[#26382C]/15">
                                        Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-6 border-t border-[#E1E7DC]">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
