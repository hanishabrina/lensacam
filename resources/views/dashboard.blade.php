@extends('layouts.app')

@section('title', 'Dashboard — Heritage Expedition')

@section('content')
<!-- Banner Hero Maroon-Cokelat Tua -->
<div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#231815] via-[#3E2721] to-[#6E1A1E] border border-[#3E2721]/30 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.28)] mb-6">
    <div class="p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <!-- Kiri: Teks & CTA -->
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#F5EFC6]/10 border border-[#F5EFC6]/20 text-[#F5EFC6] text-[11px] font-semibold">
                ✦ Halo, {{ Auth::user()->name }} • <span class="text-[#8EB4D6]">Heritage Studio &amp; Expedition</span>
            </span>

            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-[#F5EFC6] leading-[1.12]">
                Abadikan Setiap <span class="italic text-[#8EB4D6]">Momen,</span><br>
                Jelajahi Alam Tanpa Batas.
            </h1>

            <p class="text-xs sm:text-sm text-[#F5EFC6]/80 max-w-lg leading-relaxed">
                Kelola inventaris kamera mirrorless, lensa sinema, hingga tenda ekspedisi dalam satu sistem penyewaan berkelas dengan perhitungan tarif otomatis.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('rentals.create') }}"
                   class="px-5 py-2.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold border border-[#F5EFC6]/15 transition shadow-sm">
                    + Catat Penyewaan Baru
                </a>
                <a href="{{ route('equipments.index') }}"
                   class="px-5 py-2.5 rounded-full bg-[#D4E4F2] hover:bg-[#8EB4D6] text-[#231815] text-xs font-bold transition shadow-sm">
                    Jelajahi Katalog Foto →
                </a>
            </div>
        </div>

        <!-- Kanan: Kolase 4 Kartu -->
        <div class="lg:col-span-5 grid grid-cols-12 gap-3 items-stretch">
            <div class="col-span-6 space-y-3">
                <div class="relative rounded-2xl overflow-hidden h-36 bg-[#231815] border border-[#F5EFC6]/15">
                    <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80" alt="Kamera Pro" class="w-full h-full object-cover">
                    <span class="absolute bottom-2 left-2 px-2.5 py-0.5 rounded-full bg-[#231815]/80 text-[#F5EFC6] text-[10px] font-bold">Kamera Pro</span>
                </div>
                <div class="relative rounded-2xl overflow-hidden h-28 bg-[#231815] border border-[#F5EFC6]/15">
                    <img src="https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=600&q=80" alt="Lensa Prime" class="w-full h-full object-cover">
                    <span class="absolute bottom-2 left-2 px-2.5 py-0.5 rounded-full bg-[#8B1E24] text-[#F5EFC6] text-[10px] font-bold">Lensa Prime</span>
                </div>
            </div>

            <div class="col-span-6 space-y-3">
                <div class="rounded-2xl bg-[#F5EFC6] text-[#231815] p-4 h-24 flex flex-col justify-center">
                    <span class="text-[10px] font-bold text-[#3E2721]">Unit Siap Sewa</span>
                    <div class="flex items-baseline gap-1.5 mt-0.5">
                        <span class="font-serif text-3xl font-bold leading-none">{{ $stats['total_stock'] }}</span>
                        <span class="text-xs font-semibold text-[#3E2721]">Unit</span>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden h-40 bg-[#231815] border border-[#F5EFC6]/15">
                    <img src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=600&q=80" alt="Camping Gear" class="w-full h-full object-cover">
                    <span class="absolute bottom-2 left-2 px-2.5 py-0.5 rounded-full bg-[#231815]/80 text-[#F5EFC6] text-[10px] font-bold">Camping Gear</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4 Kartu Statistik Berwarna -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- 1. Merah -->
    <div class="rounded-2xl bg-[#8B1E24] text-[#F5EFC6] p-5 border border-[#231815]/20 shadow-[0_10px_24px_-8px_rgba(35,24,21,0.22)] flex flex-col justify-between min-h-[135px]">
        <div class="flex items-start justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-[#F5EFC6] text-[#8B1E24] text-[10px] font-bold">Koleksi</span>
            <span class="w-8 h-8 rounded-lg bg-[#F5EFC6]/15 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="mt-4">
            <p class="font-serif text-3xl font-bold leading-none">{{ $stats['equipments'] }}</p>
            <span class="text-[11px] font-semibold text-[#F5EFC6]/85 block mt-1.5">Jenis Peralatan Terdaftar</span>
        </div>
    </div>

    <!-- 2. Cokelat Tua -->
    <div class="rounded-2xl bg-[#3E2721] text-[#F5EFC6] p-5 border border-[#231815]/20 shadow-[0_10px_24px_-8px_rgba(35,24,21,0.22)] flex flex-col justify-between min-h-[135px]">
        <div class="flex items-start justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-bold">Stok Gudang</span>
            <span class="w-8 h-8 rounded-lg bg-[#F5EFC6]/10 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </span>
        </div>
        <div class="mt-4">
            <p class="font-serif text-3xl font-bold leading-none">{{ $stats['total_stock'] }}</p>
            <span class="text-[11px] font-semibold text-[#F5EFC6]/80 block mt-1.5">Total Unit Siap Disewa</span>
        </div>
    </div>

    <!-- 3. Biru Muda -->
    <div class="rounded-2xl bg-[#D4E4F2] text-[#231815] p-5 border border-[#8EB4D6]/60 shadow-[0_10px_24px_-8px_rgba(35,24,21,0.12)] flex flex-col justify-between min-h-[135px]">
        <div class="flex items-start justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-[#231815] text-[#F5EFC6] text-[10px] font-bold">Peminjaman</span>
            <span class="w-8 h-8 rounded-lg bg-[#8B1E24] text-[#F5EFC6] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
            </span>
        </div>
        <div class="mt-4">
            <p class="font-serif text-3xl font-bold leading-none">{{ $stats['active_rentals'] }}</p>
            <span class="text-[11px] font-semibold text-[#3E2721] block mt-1.5">Sedang Berlangsung</span>
        </div>
    </div>

    <!-- 4. Krem -->
    <div class="rounded-2xl bg-[#EFE6B8] text-[#231815] p-5 border border-[#3E2721]/15 shadow-[0_10px_24px_-8px_rgba(35,24,21,0.14)] flex flex-col justify-between min-h-[135px]">
        <div class="flex items-start justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-[#231815] text-[#F5EFC6] text-[10px] font-bold">Komunitas</span>
            <span class="w-8 h-8 rounded-lg bg-[#3E2721] text-[#F5EFC6] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="mt-4">
            <p class="font-serif text-3xl font-bold leading-none">{{ $stats['users'] }}</p>
            <span class="text-[11px] font-semibold text-[#3E2721] block mt-1.5">Akun Member Aktif</span>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Terbaru -->
<div class="rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 overflow-hidden shadow-[0_14px_34px_-10px_rgba(35,24,21,0.14)]">
    <div class="px-6 py-4 flex items-center justify-between gap-4 bg-[#3E2721] text-[#F5EFC6]">
        <div>
            <h2 class="font-serif text-lg font-bold">Transaksi Terbaru</h2>
            <p class="text-[11px] text-[#F5EFC6]/75">Aktivitas penyewaan real-time</p>
        </div>
        <a href="{{ route('rentals.index') }}" class="px-3.5 py-1.5 rounded-full bg-[#8EB4D6] text-[#231815] text-xs font-bold hover:bg-[#D4E4F2] transition">
            Lihat Semua →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-[#EFE6B8] text-[#3E2721] text-[11px] font-bold uppercase tracking-wider border-b border-[#3E2721]/15">
                <tr>
                    <th class="px-6 py-3.5">Penyewa</th>
                    <th class="px-6 py-3.5">Alat Disewa</th>
                    <th class="px-6 py-3.5">Periode</th>
                    <th class="px-6 py-3.5">Total</th>
                    <th class="px-6 py-3.5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#3E2721]/10 text-xs sm:text-sm">
                @if ($recentRentals->count() > 0)
                    @foreach ($recentRentals as $rental)
                        <tr class="hover:bg-[#EFE6B8]/60 transition">
                            <td class="px-6 py-3.5 font-bold text-[#231815]">{{ $rental->user->name }}</td>
                            <td class="px-6 py-3.5 font-medium text-[#3E2721]">{{ $rental->equipment->name }}</td>
                            <td class="px-6 py-3.5 text-xs text-[#3E2721]/80">{{ $rental->rental_date->format('d M Y') }} – {{ $rental->return_date->format('d M Y') }}</td>
                            <td class="px-6 py-3.5 font-extrabold text-[#8B1E24]">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $rental->status === 'dipinjam' ? 'bg-[#8B1E24] text-[#F5EFC6]' : 'bg-[#8EB4D6] text-[#231815]' }}">
                                    {{ $rental->status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-[#3E2721] text-xs font-semibold">
                            Belum ada transaksi penyewaan.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection