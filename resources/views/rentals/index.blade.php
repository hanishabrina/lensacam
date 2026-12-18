@extends('layouts.app')

@section('title', 'Data Penyewaan')

@section('content')
<div class="rounded-3xl bg-[#EFE6B8] border border-[#3E2721]/20 p-6 sm:p-8 mb-7 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.14)] flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#D4E4F2] border border-[#8EB4D6] text-[#231815] text-[11px] font-bold uppercase mb-2">
            ★ Sirkulasi &amp; Peminjaman
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#231815]">Data <span class="italic text-[#8B1E24]">Penyewaan</span></h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('rentals.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold border transition {{ !request('status') ? 'bg-[#3E2721] text-[#F5EFC6] border-[#231815]' : 'bg-[#F8F3D4] text-[#3E2721] border-[#3E2721]/25 hover:bg-[#D4E4F2]' }}">
            Semua
        </a>
        <a href="{{ route('rentals.index', ['status' => 'dipinjam']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold border transition {{ request('status') === 'dipinjam' ? 'bg-[#8B1E24] text-[#F5EFC6] border-[#231815]' : 'bg-[#F8F3D4] text-[#3E2721] border-[#3E2721]/25 hover:bg-[#8B1E24]/15' }}">
            Dipinjam
        </a>
        <a href="{{ route('rentals.index', ['status' => 'dikembalikan']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold border transition {{ request('status') === 'dikembalikan' ? 'bg-[#8EB4D6] text-[#231815] border-[#3E2721]/40' : 'bg-[#F8F3D4] text-[#3E2721] border-[#3E2721]/25 hover:bg-[#D4E4F2]' }}">
            Dikembalikan
        </a>

        <a href="{{ route('rentals.create') }}"
           class="px-4 py-1.5 rounded-xl bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition shadow-sm">
            + Catat Sewa
        </a>
    </div>
</div>

<div class="space-y-4">
    @if ($rentals->count() > 0)
        @foreach ($rentals as $rental)
            <div class="rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.12)]">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-12 h-12 rounded-xl {{ $rental->status === 'dipinjam' ? 'bg-[#8B1E24] text-[#F5EFC6]' : 'bg-[#8EB4D6] text-[#231815]' }} font-bold text-sm flex items-center justify-center shrink-0">
                        #{{ $rental->id }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-serif text-lg font-bold text-[#231815]">{{ $rental->equipment->name }}</h2>
                            <span class="px-2 py-0.5 rounded-full bg-[#D4E4F2] border border-[#8EB4D6] text-[#231815] text-[10px] font-bold">
                                {{ $rental->equipment->code }}
                            </span>
                        </div>
                        <p class="text-xs font-medium text-[#3E2721]/80 mt-1">
                            Penyewa: <span class="font-bold text-[#231815]">{{ $rental->user->name }}</span> • {{ $rental->rental_date->format('d M Y') }} – {{ $rental->return_date->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between md:justify-end gap-3 pt-3 md:pt-0 border-t md:border-t-0 border-[#3E2721]/15">
                    <div class="text-left md:text-right mr-2">
                        <span class="text-[10px] font-bold uppercase text-[#3E2721]/65 block">Total</span>
                        <span class="text-sm font-extrabold text-[#8B1E24]">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</span>
                    </div>

                    @if ($rental->status === 'dipinjam')
                        <span class="px-3 py-1 rounded-full bg-[#8B1E24] text-[#F5EFC6] text-[10px] font-bold uppercase">Sedang Dipinjam</span>
                        <form action="{{ route('rentals.return', $rental) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl bg-[#8EB4D6] hover:bg-[#D4E4F2] text-[#231815] text-xs font-bold border border-[#3E2721]/25 transition">
                                ✓ Kembali
                            </button>
                        </form>
                    @else
                        <span class="px-3 py-1 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-bold uppercase">✓ Dikembalikan</span>
                    @endif

                    <form action="{{ route('rentals.destroy', $rental) }}" method="POST" onsubmit="return confirm('Hapus data transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#3E2721] hover:bg-[#8B1E24] text-[#F5EFC6] text-xs font-bold transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <div class="rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 p-12 text-center shadow-[0_14px_34px_-10px_rgba(35,24,21,0.14)]">
            <p class="font-serif text-2xl font-bold text-[#231815]">Belum ada data penyewaan.</p>
            <a href="{{ route('rentals.create') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition">+ Catat Penyewaan Baru</a>
        </div>
    @endif
</div>

@if (method_exists($rentals, 'links') && $rentals->hasPages())
    <div class="mt-8">
        {{ $rentals->links() }}
    </div>
@endif
@endsection