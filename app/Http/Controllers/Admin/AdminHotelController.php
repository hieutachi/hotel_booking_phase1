<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Amenity;
use Illuminate\Http\Request;

class AdminHotelController extends Controller
{
    /**
     * Check if user is admin.
     */
    private function checkAdmin()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (!auth()->user()->is_admin) {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    /**
     * Display a listing of hotels.
     */
    public function index()
    {
        $this->checkAdmin();
        $hotels = Hotel::with('user')->latest()->paginate(15);
        return view('admin.hotels.index', compact('hotels'));
    }

    /**
     * Show the form for creating a new hotel.
     */
    public function create()
    {
        $this->checkAdmin();
        $amenities = Amenity::all();
        return view('admin.hotels.create', compact('amenities'));
    }

    /**
     * Store a newly created hotel.
     */
    public function store(Request $request)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'country' => 'nullable|string|default:Vietnam',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'main_image' => 'nullable|url',
            'is_active' => 'boolean',
            'amenities' => 'nullable|array',
        ]);

        $hotel = Hotel::create($validated);

        if ($request->has('amenities')) {
            $hotel->amenities()->sync($request->amenities);
        }

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Đã tạo khách sạn thành công!');
    }

    /**
     * Display the specified hotel.
     */
    public function show(Hotel $hotel)
    {
        $this->checkAdmin();
        $hotel->load(['rooms', 'amenities', 'reviews', 'bookings']);
        return view('admin.hotels.show', compact('hotel'));
    }

    /**
     * Show the form for editing the specified hotel.
     */
    public function edit(Hotel $hotel)
    {
        $this->checkAdmin();
        $amenities = Amenity::all();
        $hotel->load('amenities');
        return view('admin.hotels.edit', compact('hotel', 'amenities'));
    }

    /**
     * Update the specified hotel.
     */
    public function update(Request $request, Hotel $hotel)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'main_image' => 'nullable|url',
            'is_active' => 'boolean',
            'amenities' => 'nullable|array',
        ]);

        $hotel->update($validated);

        if ($request->has('amenities')) {
            $hotel->amenities()->sync($request->amenities);
        } else {
            $hotel->amenities()->detach();
        }

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Đã cập nhật khách sạn thành công!');
    }

    /**
     * Remove the specified hotel.
     */
    public function destroy(Hotel $hotel)
    {
        $this->checkAdmin();
        $hotel->delete();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Đã xóa khách sạn thành công!');
    }
}
