@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
<div>
    <a href="{{ route('equipments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3E2721] hover:text-[#231815] mb-5">
        ← Kembali ke Katalog Alat
    </a>

    <div class="bg-[#EFE6B8] rounded-3xl border border-[#3E2721]/20 overflow-hidden shadow-[0_14px_34px_-10px_rgba(35,24,21,0.14)]">
        <div class="bg-[#3E2721] text-[#F5EFC6] px-7 sm:px-10 py-6 border-b border-[#231815]/30">
            <span class="px-3 py-1 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-extrabold uppercase tracking-wider">
                Inventaris Baru
            </span>
            <h1 class="font-serif text-2xl sm:text-3xl font-extrabold text-[#F5EFC6] mt-3">Tambah Alat Baru</h1>
            <p class="text-xs sm:text-sm text-[#F5EFC6]/80 mt-1">Masukkan informasi kode, kategori, tarif sewa harian, stok unit, dan foto peralatan.</p>
        </div>

        <form action="{{ route('equipments.store') }}" method="POST" enctype="multipart/form-data" class="p-7 sm:p-10 space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-extrabold text-[#231815] mb-1.5">Kode Alat</label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: CAM-01" required
                           class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-3 text-sm text-[#231815] placeholder:text-[#3E2721]/55 focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                    @error('code') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#231815] mb-1.5">Kategori</label>
                    <select name="category" required
                            class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-3 text-sm text-[#231815] focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (['Kamera', 'Lensa', 'Tenda & Camping', 'Aksesoris Outdoor'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-[#231815] mb-1.5">Nama Peralatan</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Sony Alpha A7 IV Mirrorless Body" required
                       class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-3 text-sm text-[#231815] placeholder:text-[#3E2721]/55 focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                @error('name') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-extrabold text-[#231815] mb-1.5">Tarif Sewa per Hari (Rp)</label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day') }}" placeholder="250000" min="0" required
                           class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-3 text-sm text-[#231815] placeholder:text-[#3E2721]/55 focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                    @error('price_per_day') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#231815] mb-1.5">Jumlah Stok Unit</label>
                    <input type="number" name="stock" value="{{ old('stock', 1) }}" min="0" required
                           class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-3 text-sm text-[#231815] focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                    @error('stock') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="image" class="block text-xs font-extrabold text-[#231815] mb-1.5">Foto Peralatan (Opsional)</label>
                <input id="image" type="file" name="image" accept="image/*"
                       class="w-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 px-4 py-2.5 text-xs font-semibold text-[#231815] file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#3E2721] file:text-[#F5EFC6] hover:file:bg-[#8B1E24] focus:bg-[#F5EFC6] focus:border-[#3E2721] focus:ring-4 focus:ring-[#8EB4D6] focus:outline-none transition">
                <p class="text-[11px] text-[#3E2721]/70 mt-1.5">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('image') <p class="text-xs text-[#8B1E24] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-extrabold transition shadow-lg shadow-[#8B1E24]/25">
                    Simpan Alat
                </button>
                <a href="{{ route('equipments.index') }}" class="px-5 py-3.5 rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 text-xs font-extrabold text-[#231815] hover:bg-[#3E2721] hover:text-[#F5EFC6] transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection