@extends('layouts.app')

@section('title', 'Katalog Alat — Heritage Expedition')

@section('content')
<!-- Header Banner Gelap -->
<div class="rounded-3xl bg-gradient-to-br from-[#231815] via-[#3E2721] to-[#6E1A1E] border border-[#3E2721]/30 p-7 sm:p-9 mb-6 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.24)] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div class="max-w-xl">
        <span class="inline-flex px-3 py-1 rounded-full bg-[#F5EFC6]/10 border border-[#F5EFC6]/15 text-[#8EB4D6] text-[10px] font-bold uppercase tracking-wider mb-3">
            Katalog &amp; Galeri Peralatan
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#F5EFC6] leading-tight">
            Kamera &amp; <span class="italic text-[#8EB4D6]">Perlengkapan Camping</span>
        </h1>
        <p class="text-xs text-[#F5EFC6]/80 mt-2.5 leading-relaxed">
            Eksplorasi koleksi kamera mirrorless, lensa pro, drone, hingga perlengkapan mendaki dan berkemah dengan ketersediaan stok real-time.
        </p>
    </div>

    <div class="flex flex-col items-start lg:items-end gap-2.5 shrink-0">
        <form action="{{ route('equipments.index') }}" method="GET" class="flex items-center gap-2">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Sony, Canon, Tenda..."
                   class="w-48 sm:w-56 rounded-full bg-[#F5EFC6] text-[#231815] px-4 py-2 text-xs font-medium placeholder:text-[#3E2721]/50 focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
            <button type="submit" class="px-4 py-2 rounded-full bg-[#8EB4D6] hover:bg-[#D4E4F2] text-[#231815] text-xs font-bold transition">
                Cari
            </button>
        </form>
        <a href="{{ route('equipments.create') }}"
           class="px-4 py-1.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold border border-[#F5EFC6]/15 transition">
            + Tambah Alat Baru
        </a>
    </div>
</div>

<!-- Filter Kategori Pill -->
@php
    $filterCategories = [
        '' => 'Semua',
        'Kamera' => 'Kamera',
        'Lensa' => 'Lensa',
        'Tenda & Camping' => 'Tenda & Camping',
        'Aksesoris Outdoor' => 'Aksesoris Outdoor',
    ];
    $activeCategory = (string) request('category', '');
@endphp
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap items-center gap-2">
        @foreach ($filterCategories as $value => $label)
            <a href="{{ route('equipments.index', array_filter(['category' => $value ?: null, 'search' => request('search')])) }}"
               class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeCategory === $value ? 'bg-[#3E2721] text-[#F5EFC6]' : 'bg-[#F8F3D4] text-[#3E2721] border border-[#3E2721]/20 hover:bg-[#EFE6B8]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="text-xs font-semibold text-[#3E2721]">
        Menampilkan {{ $equipments->count() }} dari {{ $equipments->total() }} peralatan
        @if (request('search') || request('category'))
            <a href="{{ route('equipments.index') }}" class="ml-2 text-[#8B1E24] font-bold hover:underline">Reset</a>
        @endif
    </div>
</div>

@php
    $cameraPhotos = [
        'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=900&q=80',
    ];
    $lensPhotos = [
        'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=900&q=80',
    ];
    $campPhotos = [
        'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=900&q=80',
    ];
    $accessoryPhotos = [
        'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=900&q=80',
    ];
@endphp

<!-- Grid 3 Kolom Kartu Produk dengan Animasi Mantul -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @if ($equipments->count() > 0)
        @foreach ($equipments as $index => $equipment)
            @php
                $nameLower = strtolower($equipment->name);
                $catLower = strtolower($equipment->category);

                if (str_contains($nameLower, 'drone') || str_contains($nameLower, 'mavic')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1473968512647-3e447244af8f?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, 'gimbal') || str_contains($nameLower, 'ronin')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1589872307379-0ffdf9829123?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, 'kompor') || str_contains($nameLower, 'masak')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, 'carrier') || str_contains($nameLower, 'osprey') || str_contains($nameLower, 'tas')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, 'fujifilm') || str_contains($nameLower, 'retro')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, 'canon') && str_contains($catLower, 'kamera')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($nameLower, '70-200') || str_contains($nameLower, 'tele')) {
                    $photoUrl = 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=900&q=80';
                } elseif (str_contains($catLower, 'lensa')) {
                    $photoUrl = $lensPhotos[$index % count($lensPhotos)];
                } elseif (str_contains($catLower, 'kamera')) {
                    $photoUrl = $cameraPhotos[$index % count($cameraPhotos)];
                } elseif (str_contains($catLower, 'aksesoris')) {
                    $photoUrl = $accessoryPhotos[$index % count($accessoryPhotos)];
                } else {
                    $photoUrl = $campPhotos[$index % count($campPhotos)];
                }
            @endphp

            <div class="card-bounce rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/15 overflow-hidden shadow-[0_12px_28px_-10px_rgba(35,24,21,0.14)] flex flex-col justify-between"
                 style="animation-delay: {{ ($index % 6) * 70 }}ms;">
                <div>
                    <!-- Foto Produk -->
                    <div class="relative h-48 overflow-hidden bg-[#231815]">
                        <img src="{{ $photoUrl }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F5EFC6] text-[#231815] text-[10px] font-bold">
                                {{ $equipment->code }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $equipment->stock > 0 ? 'bg-[#8EB4D6] text-[#231815]' : 'bg-[#8B1E24] text-[#F5EFC6]' }}">
                                ● {{ $equipment->stock > 0 ? 'Ready: ' . $equipment->stock . ' Unit' : 'Habis' }}
                            </span>
                        </div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-bold">
                            {{ $equipment->category }}
                        </span>
                    </div>

                    <!-- Judul -->
                    <div class="px-5 pt-4 pb-3">
                        <h2 class="font-serif text-lg font-bold text-[#231815] leading-snug">
                            {{ $equipment->name }}
                        </h2>
                    </div>
                </div>

                <!-- Harga + Sewa Unit + Baris Edit/Hapus -->
                <div class="px-5 pb-5 pt-2 space-y-3">
                    <div class="flex items-end justify-between gap-2">
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#3E2721]/65 block">Tarif Sewa Harian</span>
                            <p class="font-serif text-base font-bold text-[#8B1E24]">
                                Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}
                                <span class="font-sans text-[10px] font-semibold text-[#3E2721]/70">/ hari</span>
                            </p>
                        </div>

                        @if ($equipment->stock > 0)
                            <a href="{{ route('rentals.create', ['equipment_id' => $equipment->id]) }}"
                               class="px-3.5 py-1.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-[11px] font-bold transition shadow-sm">
                                Sewa Unit →
                            </a>
                        @else
                            <span class="px-3 py-1 rounded-full bg-[#EFE6B8] text-[#3E2721]/60 text-[11px] font-bold">Habis</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 pt-2 border-t border-[#3E2721]/10">
                        <a href="{{ route('equipments.edit', $equipment) }}"
                           class="flex-1 py-1.5 rounded-full bg-[#3E2721] hover:bg-[#231815] text-[#F5EFC6] text-[11px] font-bold text-center transition">
                            Edit
                        </a>
                        <form action="{{ route('equipments.destroy', $equipment) }}" method="POST" onsubmit="return confirm('Hapus alat ini dari katalog?')" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-full bg-[#EFE6B8] hover:bg-[#8B1E24] text-[#8B1E24] hover:text-[#F5EFC6] text-[11px] font-bold border border-[#3E2721]/15 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-span-full rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 p-12 text-center">
            <h2 class="font-serif text-2xl font-bold text-[#231815]">Belum Ada Peralatan</h2>
            <p class="text-xs text-[#3E2721]/80 mt-2 mb-5">Tambahkan unit baru atau ubah filter pencarian Anda.</p>
            <a href="{{ route('equipments.create') }}" class="inline-block px-5 py-2.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition">+ Tambah Peralatan</a>
        </div>
    @endif
</div>

@if (method_exists($equipments, 'links') && $equipments->hasPages())
    <div class="mt-8">
        {{ $equipments->links() }}
    </div>
@endif
@endsection