<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the LensaCamp dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'equipments' => Equipment::count(),
            'total_stock' => (int) Equipment::sum('stock'),
            'users' => User::count(),
            'active_rentals' => Rental::where('status', 'dipinjam')->count(),
        ];

        $recentRentals = Rental::with(['user', 'equipment'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRentals'));
    }
}
