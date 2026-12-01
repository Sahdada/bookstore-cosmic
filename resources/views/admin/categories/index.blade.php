@extends('layouts.admin')

@section('title', 'Kelola Kategori Buku')
@section('page_title', 'Kategori Buku')
@section('page_description', 'Tambah, edit, dan kelola kategori untuk pengelompokan buku COSMIC')

@section('content')
<div class="space-y-8">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Col 1: Form Tambah Kategori Baru (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-8 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] space-y-5">
            <div class="flex items-center gap-2.5 pb-3 border-b border-[#E1E7DC]">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#556852] to-[#879B83] text-white flex items-center justify-center font-bold text-sm shadow-xs">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 class="text-base font-extrabold text-[#26382C]">Tambah Kategori Baru</h3>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Kategori -->
                <div>
                    <label for="name" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        placeholder="Contoh: Novel Remaja, Teknologi AI"
                        class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                </div>

                <!-- Deskripsi Kategori -->
                <div>
                    <label for="description" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Deskripsi Singkat (Opsional)</label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="Penjelasan singkat mengenai kategori buku ini..."
                        class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white font-extrabold rounded-xl text-xs transition shadow-md shadow-[#26382C]/15 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Kategori Baru</span>
                </button>
            </form>
        </div>

        <!-- Col 2: Tabel Daftar Kategori (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04] overflow-hidden space-y-4">
            <div class="p-6 border-b border-[#E1E7DC] flex items-center justify-between bg-[#F7F7F0]/80">
                <div>
                    <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-[#6E836A]"></i>
                        <span>Daftar Kategori Buku ({{ $categories->total() }})</span>
                    </h3>
                    <p class="text-xs text-[#556852]">Semua kategori buku yang aktif di katalog COSMIC</p>
                </div>
            </div>

            @if($categories->isEmpty())
                <div class="p-12 text-center text-xs text-[#879B83]">
                    Belum ada kategori buku yang dibuat.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#F7F7F0] text-[#556852] font-bold uppercase tracking-wider border-b border-[#E1E7DC]">
                                <th class="py-3 px-6">Nama Kategori</th>
                                <th class="py-3 px-6">Slug URL</th>
                                <th class="py-3 px-6">Deskripsi</th>
                                <th class="py-3 px-6 text-center">Jumlah Buku</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E1E7DC] text-[#26382C]">
                            @foreach($categories as $category)
                                <tr class="hover:bg-[#F7F7F0]/60 transition">
                                    <td class="py-4 px-6 font-extrabold text-[#26382C]">
                                        {{ $category->name }}
                                    </td>
                                    <td class="py-4 px-6 text-[#879B83] font-mono text-[11px]">
                                        {{ $category->slug }}
                                    </td>
                                    <td class="py-4 px-6 text-[#556852] max-w-xs">
                                        {{ Str::limit($category->description ?? '-', 50) }}
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-block bg-[#EDF1E9] text-[#556852] border border-[#C5D2BD]/80 font-extrabold px-2.5 py-1 rounded-full text-[11px]">
                                            {{ $category->books_count }} buku
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap space-x-2">
                                        <!-- Edit Modal Button -->
                                        <button type="button"
                                            onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description ?? '') }}')"
                                            class="inline-flex items-center gap-1 bg-[#EDF1E9] hover:bg-[#E1E7DC] border border-[#C5D2BD] text-[#26382C] font-bold px-3 py-1.5 rounded-xl text-xs transition shadow-xs">
                                            <i class="fa-solid fa-pen-to-square text-[#556852]"></i> Edit
                                        </button>

                                        <!-- Delete Form -->
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 text-rose-700 font-bold px-3 py-1.5 rounded-xl text-xs transition shadow-xs">
                                                <i class="fa-regular fa-trash-can"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-[#E1E7DC]">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

    </div>

</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="fixed inset-0 bg-[#1A271E]/65 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-5 shadow-2xl border border-[#E1E7DC]">
        <div class="flex items-center justify-between pb-3 border-b border-[#E1E7DC]">
            <h3 class="text-base font-extrabold text-[#26382C] flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-[#6E836A]"></i>
                <span>Edit Kategori Buku</span>
            </h3>
            <button type="button" onclick="closeEditCategoryModal()" class="text-[#879B83] hover:text-[#26382C]">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_name" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Nama Kategori</label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
            </div>

            <div>
                <label for="edit_description" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" id="edit_description" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#556852] hover:bg-[#F7F7F0] transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-gradient-to-r from-[#556852] to-[#879B83] hover:brightness-105 text-white transition shadow-md shadow-[#26382C]/15">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditCategoryModal(id, name, description) {
        document.getElementById('editCategoryForm').action = '/admin/categories/' + id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endsection
