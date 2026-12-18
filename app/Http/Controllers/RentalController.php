<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Display a listing of rentals.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $rentals = Rental::with(['user', 'equipment'])
            ->when(in_array($status, ['dipinjam', 'dikembalikan'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new rental.
     */
    public function create(): View
    {
        $equipments = Equipment::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('rentals.create', compact('equipments'));
    }

    /**
     * Store a newly created rental in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_id' => ['required', 'integer', Rule::exists('equipments', 'id')],
            'rental_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:rental_date'],
        ]);

        $created = DB::transaction(function () use ($validated): bool {
            $equipment = Equipment::lockForUpdate()->findOrFail($validated['equipment_id']);

            if ($equipment->stock < 1) {
                return false;
            }

            $rentalDate = Carbon::parse($validated['rental_date']);
            $returnDate = Carbon::parse($validated['return_date']);
            $days = max(1, (int) $rentalDate->diffInDays($returnDate));

            Rental::create([
                'user_id' => Auth::id(),
                'equipment_id' => $equipment->id,
                'rental_date' => $rentalDate->toDateString(),
                'return_date' => $returnDate->toDateString(),
                'total_price' => $days * $equipment->price_per_day,
                'status' => 'dipinjam',
            ]);

            $equipment->decrement('stock');

            return true;
        });

        if (! $created) {
            return back()
                ->withInput()
                ->with('error', 'Stok alat sedang habis dan tidak dapat disewa.');
        }

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Transaksi penyewaan berhasil dicatat.');
    }

    /**
     * Mark a rental as returned and restore equipment stock.
     */
    public function returnEquipment(Rental $rental): RedirectResponse
    {
        $updated = DB::transaction(function () use ($rental): bool {
            $lockedRental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($lockedRental->status !== 'dipinjam') {
                return false;
            }

            $lockedRental->update(['status' => 'dikembalikan']);
            Equipment::whereKey($lockedRental->equipment_id)->increment('stock');

            return true;
        });

        if (! $updated) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Transaksi penyewaan ini sudah dikembalikan sebelumnya.');
        }

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Alat berhasil dikembalikan dan stok diperbarui.');
    }

    /**
     * Remove the specified rental from storage.
     */
    public function destroy(Rental $rental): RedirectResponse
    {
        DB::transaction(function () use ($rental): void {
            $lockedRental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($lockedRental->status === 'dipinjam') {
                Equipment::whereKey($lockedRental->equipment_id)->increment('stock');
            }

            $lockedRental->delete();
        });

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Data transaksi penyewaan berhasil dihapus.');
    }
}
