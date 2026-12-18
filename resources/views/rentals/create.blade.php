@extends('layouts.app')

@section('title', 'Catat Penyewaan — Heritage Expedition')

@section('content')
<div class="mb-5">
    <a href="{{ route('rentals.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#3E2721] hover:text-[#8B1E24] transition">
        ← Kembali ke Data Penyewaan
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

<form action="{{ route('rentals.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf

    <!-- Kiri: Card Form Ber-header Cokelat Tua -->
    <div class="lg:col-span-7 rounded-2xl bg-[#F8F3D4] border border-[#3E2721]/20 overflow-hidden shadow-[0_14px_34px_-10px_rgba(35,24,21,0.16)]">
        <div class="bg-[#3E2721] text-[#F5EFC6] p-6 sm:p-7">
            <span class="inline-block px-3 py-0.5 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-bold uppercase tracking-wider mb-3">
                Formulir Reservasi
            </span>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold">Catat Penyewaan Baru</h1>
            <p class="text-xs text-[#F5EFC6]/75 mt-1">Pilih peralatan yang tersedia serta tentukan tanggal mulai dan pengembalian.</p>
        </div>

        <div class="p-6 sm:p-7 space-y-5">
            <div>
                <label for="equipment_id" class="block text-xs font-bold text-[#231815] mb-1.5">Pilih Peralatan (Stok Tersedia)</label>
                <select id="equipment_id" name="equipment_id" required
                        class="w-full rounded-xl bg-[#F5EFC6] text-[#231815] border border-[#8EB4D6] px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                    <option value="">-- Pilih kamera / gear camping --</option>
                    @foreach ($equipments as $equipment)
                        <option value="{{ $equipment->id }}"
                                data-name="{{ $equipment->name }}"
                                data-price="{{ $equipment->price_per_day }}"
                                {{ (string) old('equipment_id', request('equipment_id')) === (string) $equipment->id ? 'selected' : '' }}
                                {{ $equipment->stock < 1 ? 'disabled' : '' }}>
                            {{ $equipment->code }} — {{ $equipment->name }} (Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}/hari • Stok: {{ $equipment->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="rental_date" class="block text-xs font-bold text-[#231815] mb-1.5">Tanggal Mulai Sewa</label>
                    <input id="rental_date" type="date" name="rental_date"
                           value="{{ old('rental_date', date('Y-m-d')) }}" required
                           class="w-full rounded-xl bg-[#F5EFC6] text-[#231815] border border-[#3E2721]/20 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                </div>

                <div>
                    <label for="return_date" class="block text-xs font-bold text-[#231815] mb-1.5">Tanggal Pengembalian</label>
                    <input id="return_date" type="date" name="return_date"
                           value="{{ old('return_date', date('Y-m-d', strtotime('+2 days'))) }}" required
                           class="w-full rounded-xl bg-[#F5EFC6] text-[#231815] border border-[#3E2721]/20 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition shadow-sm">
                    Konfirmasi Penyewaan
                </button>
                <a href="{{ route('rentals.index') }}"
                   class="px-5 py-2.5 rounded-full bg-[#EFE6B8] hover:bg-[#D4E4F2] text-[#231815] text-xs font-bold border border-[#3E2721]/15 transition">
                    Batal
                </a>
            </div>
        </div>
    </div>

    <!-- Kanan: Live Interactive Calculator (#231815) -->
    <div class="lg:col-span-5 rounded-2xl bg-[#231815] text-[#F5EFC6] p-6 sm:p-7 border border-[#8B1E24]/50 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.3)] space-y-5">
        <div>
            <span class="inline-block px-3 py-0.5 rounded-full bg-[#8EB4D6] text-[#231815] text-[10px] font-bold mb-3">
                Live Interactive Calculator
            </span>
            <h2 class="font-serif text-2xl font-bold">Rincian Biaya Sewa</h2>
        </div>

        <div class="space-y-3 pt-4 border-t border-[#F5EFC6]/10 text-xs">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#F5EFC6]/70">Penyewa</span>
                <span class="font-bold">{{ Auth::user()->name }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#F5EFC6]/70">Unit Dipilih</span>
                <span id="calc-name" class="font-bold text-right truncate max-w-[190px]">Belum dipilih</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#F5EFC6]/70">Tarif / Hari</span>
                <span id="calc-price" class="font-bold">Rp 0</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#F5EFC6]/70">Durasi Sewa</span>
                <span id="calc-duration" class="font-bold text-[#8EB4D6]">1 Hari</span>
            </div>
        </div>

        <div class="pt-5 border-t border-[#F5EFC6]/10 flex items-center justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#F5EFC6]/75">Total Estimasi</span>
            <p id="calc-total" class="font-serif text-2xl sm:text-3xl font-bold text-[#8EB4D6]">Rp 0</p>
        </div>
    </div>
</form>

<script>
    const eqSelect = document.getElementById('equipment_id');
    const startInput = document.getElementById('rental_date');
    const endInput = document.getElementById('return_date');
    const nameEl = document.getElementById('calc-name');
    const priceEl = document.getElementById('calc-price');
    const durationEl = document.getElementById('calc-duration');
    const totalEl = document.getElementById('calc-total');

    function updateCalculator() {
        const opt = eqSelect.options[eqSelect.selectedIndex];
        const name = opt?.dataset?.name || 'Belum dipilih';
        const price = Number(opt?.dataset?.price || 0);
        const start = new Date(startInput.value);
        const end = new Date(endInput.value);

        let days = 1;
        if (!isNaN(start) && !isNaN(end)) {
            const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            days = diff > 0 ? diff : 1;
        }

        const total = price * days;
        nameEl.textContent = name;
        priceEl.textContent = 'Rp ' + price.toLocaleString('id-ID');
        durationEl.textContent = days + ' Hari';
        totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    eqSelect.addEventListener('change', updateCalculator);
    startInput.addEventListener('change', updateCalculator);
    endInput.addEventListener('change', updateCalculator);
    updateCalculator();
</script>
@endsection