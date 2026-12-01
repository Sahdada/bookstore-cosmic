@extends('layouts.admin')

@section('title', 'Edit Buku: ' . $book->title)
@section('page_title', 'Perbarui Data Buku')
@section('page_description', 'Ubah informasi judul, pengarang, harga, stok, atau cover buku')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.books.index') }}" class="text-xs font-bold text-[#556852] hover:text-[#26382C] transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Buku
        </a>
    </div>

    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-[#E1E7DC] shadow-sm shadow-[#26382C]/[0.04]">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Kategori & Judul -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Kategori Buku -->
                <div class="md:col-span-4">
                    <label for="category_id" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Kategori Buku <span class="text-[#6E836A]">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Judul Buku -->
                <div class="md:col-span-8">
                    <label for="title" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Judul Buku <span class="text-[#6E836A]">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none font-bold bg-[#F7F7F0]/70 focus:bg-white">
                </div>
            </div>

            <!-- 2. Penulis, Penerbit & ISBN -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Penulis -->
                <div>
                    <label for="author" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Nama Penulis / Pengarang <span class="text-[#6E836A]">*</span>
                    </label>
                    <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                </div>

                <!-- Penerbit -->
                <div>
                    <label for="publisher" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Penerbit
                    </label>
                    <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}"
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                </div>

                <!-- ISBN -->
                <div>
                    <label for="isbn" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Nomor ISBN
                    </label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">
                </div>
            </div>

            <!-- 3. Harga & Stok -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Harga Satuan -->
                <div>
                    <label for="price" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Harga Buku (Rp) <span class="text-[#6E836A]">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center font-bold text-[#6E836A] text-sm">Rp</span>
                        <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" min="0" required
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none font-bold bg-[#F7F7F0]/70 focus:bg-white">
                    </div>
                </div>

                <!-- Jumlah Stok -->
                <div>
                    <label for="stock" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                        Jumlah Stok Buku <span class="text-[#6E836A]">*</span>
                    </label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}" min="0" required
                        class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none font-bold bg-[#F7F7F0]/70 focus:bg-white">
                </div>
            </div>

            <!-- 4. Gambar Sampul Buku & Preview Saat Ini -->
            <div class="p-6 rounded-2xl bg-[#EDF1E9]/70 border border-[#C5D2BD] space-y-4">
                <div class="flex items-start gap-4">
                    <!-- Current Image Preview -->
                    <div class="w-20 h-28 rounded-xl overflow-hidden bg-[#F7F7F0] shrink-0 border border-[#E1E7DC] shadow-xs">
                        <img src="{{ $book->image_url }}" alt="Preview" class="w-full h-full object-cover">
                    </div>
                    <div class="space-y-1">
                        <span class="block text-xs font-bold text-[#26382C] uppercase tracking-wider">
                            Ganti Sampul Buku (Opsional)
                        </span>
                        <p class="text-xs text-[#556852]">Biarkan kosong jika tidak ingin mengubah cover gambar saat ini.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <!-- Upload File Baru -->
                    <div>
                        <label class="block text-xs font-semibold text-[#26382C] mb-1.5">Unggah File Baru</label>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-xs text-[#556852] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gradient-to-r file:from-[#556852] file:to-[#879B83] file:text-white hover:file:brightness-105 file:cursor-pointer border border-[#E1E7DC] rounded-xl bg-white p-1">
                    </div>

                    <!-- Input URL Gambar Baru -->
                    <div>
                        <label class="block text-xs font-semibold text-[#26382C] mb-1.5">Atau Perbarui Tautan URL Gambar</label>
                        <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($book->image ?? '', 'http') ? $book->image : '') }}"
                            placeholder="https://..."
                            class="w-full px-4 py-2.5 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-xs transition outline-none bg-white">
                    </div>
                </div>
            </div>

            <!-- 5. Sinopsis / Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold text-[#26382C] uppercase tracking-wider mb-2">
                    Sinopsis &amp; Deskripsi Buku
                </label>
                <textarea name="description" id="description" rows="5"
                    class="w-full px-4 py-3 rounded-xl border border-[#E1E7DC] focus:border-[#879B83] focus:ring-4 focus:ring-[#879B83]/15 text-sm transition outline-none bg-[#F7F7F0]/70 focus:bg-white">{{ old('description', $book->description) }}</textarea>
            </div>

            <!-- 6. Featured Toggle -->
            <div class="flex items-center gap-2.5 pt-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $book->is_featured) ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-[#6E836A] focus:ring-[#879B83]">
                <label for="is_featured" class="text-xs font-semibold text-[#26382C] cursor-pointer">
                    Jadikan Buku Unggulan (Tampilkan di Bagian Featured / Rekomendasi)
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-[#E1E7DC]">
                <a href="{{ route('admin.books.index') }}" class="px-5 py-3 rounded-xl text-xs font-bold text-[#556852] hover:bg-[#F7F7F0] hover:text-[#26382C] transition">
                    Batal
                </a>
                <button type="submit" class="px-7 py-3 rounded-xl text-xs font-bold bg-gradient-to-r from-[#556852] via-[#6E836A] to-[#879B83] hover:brightness-105 text-white transition shadow-lg shadow-[#26382C]/20 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Buku</span>
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
