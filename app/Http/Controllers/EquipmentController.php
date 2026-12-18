<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Allowed equipment categories.
     *
     * @var list<string>
     */
    private const CATEGORIES = [
        'Kamera',
        'Lensa',
        'Tenda & Camping',
        'Aksesoris Outdoor',
        'Tenda Camping',
        'Tas & Carrier',
        'Aksesoris',
    ];

    /**
     * Display a listing of equipments.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $equipments = Equipment::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('equipments.index', compact('equipments'));
    }

    /**
     * Show the form for creating a new equipment.
     */
    public function create(): View
    {
        return view('equipments.create');
    }

    /**
     * Store a newly created equipment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEquipment($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('equipments', 'public');
        }

        Equipment::create($validated);

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Alat baru berhasil ditambahkan ke katalog.');
    }

    /**
     * Show the form for editing the specified equipment.
     */
    public function edit(Equipment $equipment): View
    {
        return view('equipments.edit', compact('equipment'));
    }

    /**
     * Update the specified equipment in storage.
     */
    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $this->validateEquipment($request, $equipment);

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }
            $validated['image'] = $request->file('image')->store('equipments', 'public');
        }

        $equipment->update($validated);

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    /**
     * Remove the specified equipment from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->rentals()->where('status', 'dipinjam')->exists()) {
            return redirect()
                ->route('equipments.index')
                ->with('error', 'Alat tidak dapat dihapus karena masih ada penyewaan aktif.');
        }

        if ($equipment->image) {
            Storage::disk('public')->delete($equipment->image);
        }

        $equipment->delete();

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }

    /**
     * Validate equipment request input.
     *
     * @return array<string, mixed>
     */
    private function validateEquipment(Request $request, ?Equipment $equipment = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipments', 'code')->ignore($equipment?->id),
            ],
            'category' => ['required', 'string', Rule::in(self::CATEGORIES)],
            'name' => ['required', 'string', 'max:255'],
            'price_per_day' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}