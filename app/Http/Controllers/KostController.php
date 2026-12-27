<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class KostController extends Controller
{
    public function show($slug)
    {
        $kost = Kost::with(['owner', 'rooms', 'reviews.tenant'])
            ->where('slug', $slug)
            ->where('is_verified', true)
            ->firstOrFail();

        $mainRoom = $kost->rooms->first();

        return view('pages.kost.show', compact('kost', 'mainRoom'));
    }

   public function search(Request $request)
{
    $query = Kost::with(['rooms', 'owner'])
        ->join('users', 'kosts.owner_id', '=', 'users.id')
        ->where('kosts.is_verified', true)
        ->select('kosts.*');

    // Filter Lokasi / Kata Kunci
    if ($request->filled('location')) {
        $location = $request->location;
        $query->where(function ($q) use ($location) {
            $q->where('kosts.name', 'like', "%{$location}%")
            ->orWhere('kosts.city', 'like', "%{$location}%")
            ->orWhere('kosts.address', 'like', "%{$location}%")
            ->orWhere('kosts.nearby_campus', 'like', "%{$location}%");
        });
    }
    // Filter Tipe Kost (Putra / Putri / Campur)
    if ($request->filled('type')) {
        $query->where('kosts.type', $request->type);
    }

    // Filter Rentang Harga Kamar
    if ($request->filled('min_price') || $request->filled('max_price')) {
        $min = $request->input('min_price', 0);
        $max = $request->input('max_price', 100000000);

        $query->whereHas('rooms', function ($q) use ($min, $max) {
            $q->whereBetween('price_per_month', [$min, $max]);
        });
    }

    // Sorting / Pengurutan Hasil
    if ($request->sort === 'price_asc') {
        $query->whereHas('rooms')
              ->withMin('rooms', 'price_per_month')
              ->orderBy('rooms_min_price_per_month', 'asc');
    } elseif ($request->sort === 'price_desc') {
        $query->whereHas('rooms')
              ->withMin('rooms', 'price_per_month')
              ->orderBy('rooms_min_price_per_month', 'desc');
    } else {
    // Default: Prioritaskan paket Enterprise -> Pro -> Starter yang masih aktif, lalu terbaru
    $query->orderByRaw("CASE 
        WHEN users.package_type = 'enterprise' AND (users.package_expires_at IS NULL OR users.package_expires_at > NOW()) THEN 3 
        WHEN users.package_type = 'pro' AND (users.package_expires_at IS NULL OR users.package_expires_at > NOW()) THEN 2 
        ELSE 1 
    END DESC")
    ->orderByDesc('kosts.created_at');
    }

    $kosts = $query->get();

    return view('pages.search.index', compact('kosts'));
}
}