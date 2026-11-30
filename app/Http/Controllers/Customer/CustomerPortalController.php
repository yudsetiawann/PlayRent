<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RentalPackage;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    /**
     * Tampilkan katalog konsol PlayStation dengan status ketersediaan waktu nyata.
     */
    public function units(Request $request): View
    {
        $query = Unit::query()->orderBy('type', 'desc')->orderBy('code');

        if ($type = $request->input('type')) {
            $query->filterType($type);
        }

        if ($status = $request->input('status')) {
            $query->filterStatus($status);
        }

        $units = $query->paginate(9)->withQueryString();

        $stats = [
            'total' => Unit::count(),
            'available' => Unit::where('status', Unit::STATUS_AVAILABLE)->count(),
            'in_use' => Unit::where('status', Unit::STATUS_IN_USE)->count(),
            'booked' => Unit::where('status', Unit::STATUS_BOOKED)->count(),
            'maintenance' => Unit::where('status', Unit::STATUS_MAINTENANCE)->count(),
        ];

        return view('catalog.units', compact('units', 'stats'));
    }

    /**
     * Tampilkan katalog paket tarif sewa rental PlayStation PlayRent.
     */
    public function packages(Request $request): View
    {
        $query = RentalPackage::where('is_active', true)->orderBy('console_type')->orderBy('duration_hours');

        if ($type = $request->input('console_type')) {
            $query->filterType($type);
        }

        $packages = $query->get();

        return view('catalog.packages', compact('packages'));
    }
}
