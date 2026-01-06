<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HotelController extends Controller
{
    /**
     * Display a listing of hotels (Homepage).
     */
    public function index()
    {
        $hotels = Hotel::active()
            ->with('rooms')
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();

        return view('hotels.index', compact('hotels'));
    }

    /**
     * Search hotels with filters.
     */
    public function search(Request $request)
    {
        $query = Hotel::active()->with('rooms', 'amenities');

        // Location filter
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function($q) use ($location) {
                $q->where('city', 'like', "%{$location}%")
                  ->orWhere('province', 'like', "%{$location}%")
                  ->orWhere('address', 'like', "%{$location}%");
            });
        }

        // Price filter
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $minPrice = $request->min_price ?? 0;
            $maxPrice = $request->max_price ?? 9999;
            
            $query->whereHas('rooms', function($q) use ($minPrice, $maxPrice) {
                $q->whereBetween('price_per_night', [$minPrice, $maxPrice]);
            });
        }

        // Rating filter
        if ($request->filled('rating')) {
            $ratings = is_array($request->rating) ? $request->rating : [$request->rating];
            $query->whereIn(DB::raw('FLOOR(rating)'), $ratings);
        }

        // Amenities filter
        if ($request->filled('amenities')) {
            $amenities = is_array($request->amenities) ? $request->amenities : [$request->amenities];
            $query->whereHas('amenities', function($q) use ($amenities) {
                $q->whereIn('amenities.id', $amenities);
            });
        }

        // Sort
        $sortBy = $request->get('sort', 'rating-desc');
        switch ($sortBy) {
            case 'price-asc':
                $query->with(['rooms' => function($q) {
                    $q->orderBy('price_per_night', 'asc');
                }]);
                break;
            case 'price-desc':
                $query->with(['rooms' => function($q) {
                    $q->orderBy('price_per_night', 'desc');
                }]);
                break;
            case 'rating-desc':
            default:
                $query->orderBy('rating', 'desc');
                break;
        }

        $hotels = $query->paginate(12);

        $amenities = \App\Models\Amenity::all();

        return view('hotels.search', compact('hotels', 'amenities'));
    }

    /**
     * Display the specified hotel.
     */
    public function show(Hotel $hotel)
    {
        $hotel->load(['rooms' => function($query) {
            $query->active();
        }, 'amenities', 'reviews' => function($query) {
            $query->published()->latest()->take(10);
        }]);

        // Get available rooms for default dates (tomorrow to day after)
        $checkIn = request('checkin', now()->addDay()->format('Y-m-d'));
        $checkOut = request('checkout', now()->addDays(2)->format('Y-m-d'));

        $availableRooms = $hotel->rooms->filter(function($room) use ($checkIn, $checkOut) {
            return $room->isAvailable($checkIn, $checkOut);
        });

        return view('hotels.detail', compact('hotel', 'availableRooms'));
    }
}



