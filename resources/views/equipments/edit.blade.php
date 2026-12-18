@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
<div>
    <div class="mb-7 pb-4 border-b border-[#3E2721]/20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#8B1E24]">★ Perbarui Data</span>
            <h1 class="font-serif text-3xl font-bold text-[#231815] mt-1">Edit: {{ $equipment->name }}</h1>
        </div>
        <a href="{{ route('equipments.index') }}" class="text-xs font-bold text-[#3E2721] hover:text-[#8B1E24] underline">
            ← Kembali ke Katalog
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-[#8B1E24] text-[#F5EFC6] px-5 py-4 text-xs">
            <span class="font-bold uppercase block mb-1">Periksa kembali inputan:</span>
            <ul class="list-disc list-inside space-y-0.5 text-[#F5EFC6]/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipments.update', $equipment) }}" method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-[#EFE6B8] border border-[#3E2721]/20 p-6 sm:p-8 space-y-5 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.14)]">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="code" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Kode Alat</label>
                <input id="code" type="text" name="code" value="{{ old('code', $equipment->code) }}" required
                       class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
            </div>
            <div>
                <label for="category" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Kategori</label>
                <select id="category" name="category" required
                        class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                    @foreach (['Kamera', 'Lensa', 'Tenda & Camping', 'Aksesoris Outdoor'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $equipment->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="name" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Nama Peralatan</label>
            <input id="name" type="text" name="name" value="{{ old('name', $equipment->name) }}" required
                   class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="price_per_day" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Tarif per Hari (Rp)</label>
                <input id="price_per_day" type="number" name="price_per_day" value="{{ old('price_per_day', $equipment->price_per_day) }}" required min="0"
                       class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
            </div>
            <div>
                <label for="stock" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Jumlah Stok</label>
                <input id="stock" type="number" name="stock" value="{{ old('stock', $equipment->stock) }}" required min="0"
                       class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
            </div>
        </div>

        <div>
            <label for="image" class="block text-xs font-bold uppercase text-[#3E2721] mb-1.5">Foto Peralatan (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*"
                   class="w-full rounded-xl bg-[#F8F3D4] text-[#231815] border border-[#3E2721]/25 px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#3E2721] file:text-[#F5EFC6] hover:file:bg-[#8B1E24] focus:outline-none focus:ring-2 focus:ring-[#8EB4D6] transition">
            <p class="text-[11px] text-[#3E2721]/70 mt-1.5">Kosongkan jika tidak ingin mengubah foto. Format: JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
            @if ($equipment->image)
                <div class="mt-3">
                    <span class="block text-[10px] font-bold uppercase text-[#3E2721]/70 mb-1">Foto Saat Ini:</span>
                    <img src="{{ asset('storage/' . $equipment->image) }}" alt="{{ $equipment->name }}"
                         class="h-28 w-auto rounded-xl object-cover border border-[#3E2721]/20 shadow-sm">
                </div>
            @endif
        </div>

        <div class="pt-4 border-t border-[#3E2721]/15 flex items-center justify-end gap-3">
            <a href="{{ route('equipments.index') }}" class="px-5 py-2.5 rounded-xl bg-[#F8F3D4] border border-[#3E2721]/25 text-[#3E2721] text-xs font-bold hover:bg-[#D4E4F2] transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition shadow-sm">
                Simpan Perubahan →
            </button>
        </div>
    </form>
</div>
@endsection