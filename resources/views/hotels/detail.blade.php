@extends('layouts.app')

@section('title', $hotel->name . ' - HotelHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Image Gallery -->
    <div class="mb-8">
        <img src="{{ $hotel->main_image }}" alt="{{ $hotel->name }}" 
             class="w-full h-96 object-cover rounded-lg shadow-lg">
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Hotel Info -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $hotel->name }}</h1>
                <p class="text-gray-600 mb-4">📍 {{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->province }}</p>
                
                <div class="flex items-center mb-4">
                    <span class="text-yellow-500 text-2xl">⭐ {{ $hotel->rating }}</span>
                    <span class="text-gray-600 ml-2">({{ $hotel->review_count }} đánh giá)</span>
                </div>
                
                <div class="flex gap-4">
                    <button class="px-4 py-2 border border-teal-600 text-teal-600 rounded-lg hover:bg-teal-50">
                        ❤️ Lưu vào danh sách
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        🔗 Chia sẻ
                    </button>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-2xl font-bold mb-4">Mô tả</h2>
                <p class="text-gray-700 leading-relaxed">
                    {{ $hotel->description ?? 'Khách sạn hiện đại và tiện nghi, tọa lạc tại vị trí đắc địa. Với ' . $hotel->rating . ' sao đánh giá, chúng tôi cam kết mang đến cho bạn trải nghiệm nghỉ dưỡng tuyệt vời nhất.' }}
                </p>
            </div>

            <!-- Amenities -->
            @if($hotel->amenities->count() > 0)
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h2 class="text-2xl font-bold mb-4">Tiện ích</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($hotel->amenities as $amenity)
                            <div class="flex items-center">
                                <span class="text-2xl mr-2">{{ $amenity->icon ?? '•' }}</span>
                                <span>{{ $amenity->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Available Rooms -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-2xl font-bold mb-4">Phòng có sẵn</h2>
                <div class="space-y-4">
                    @forelse($availableRooms ?? [] as $room)
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-teal-500 transition">
                            <div class="flex flex-col md:flex-row gap-4">
                                @if($room->image)
                                    <img src="{{ $room->image }}" alt="{{ $room->name }}" 
                                         class="w-full md:w-48 h-32 object-cover rounded-lg">
                                @endif
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold mb-2">{{ $room->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $room->description }}</p>
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                        <span>🛏️ {{ $room->bed_type }}</span>
                                        <span>👥 Tối đa {{ $room->max_guests }} khách</span>
                                        @if($room->size_sqm)
                                            <span>📐 {{ $room->size_sqm }} m²</span>
                                        @endif
                                    </div>
                                    @if($room->amenities)
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            @foreach($room->amenities as $amenity)
                                                <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $amenity }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <span class="text-2xl font-bold text-teal-600">${{ $room->price_per_night }}</span>
                                            <span class="text-gray-500 text-sm">/đêm</span>
                                            <p class="text-green-600 text-sm mt-1">
                                                {{ $room->total_rooms }} phòng có sẵn
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600">Không có phòng nào khả dụng trong khoảng thời gian này.</p>
                    @endforelse
                </div>
            </div>

            <!-- Reviews -->
            @if($hotel->reviews->count() > 0)
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-2xl font-bold mb-4">Đánh giá ({{ $hotel->review_count }})</h2>
                    <div class="space-y-4">
                        @foreach($hotel->reviews as $review)
                            <div class="border-b pb-4 last:border-b-0">
                                <div class="flex justify-between mb-2">
                                    <div>
                                        <span class="font-semibold">{{ $review->user->name ?? 'Khách' }}</span>
                                        <span class="text-yellow-500 ml-2">{{ str_repeat('⭐', $review->rating) }}</span>
                                    </div>
                                    <span class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                @if($review->comment)
                                    <p class="text-gray-700">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Booking Card -->
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow sticky top-4">
                <h2 class="text-2xl font-bold mb-4">Đặt phòng</h2>
                
                @if($availableRooms && $availableRooms->count() > 0)
                    @php
                        $minPrice = $availableRooms->min('price_per_night');
                        $checkIn = request('checkin', now()->addDay()->format('Y-m-d'));
                        $checkOut = request('checkout', now()->addDays(2)->format('Y-m-d'));
                        $checkInDate = \Carbon\Carbon::parse($checkIn);
                        $checkOutDate = \Carbon\Carbon::parse($checkOut);
                        $nights = $checkInDate->diffInDays($checkOutDate);
                    @endphp

                    <div class="mb-4">
                        <div class="text-3xl font-bold text-teal-600 mb-1">${{ $minPrice }}</div>
                        <div class="text-gray-600">mỗi đêm</div>
                    </div>

                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                        <input type="hidden" name="room_id" value="{{ $availableRooms->first()->id }}">
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nhận phòng</label>
                                <input type="date" name="check_in_date" value="{{ $checkIn }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Trả phòng</label>
                                <input type="date" name="check_out_date" value="{{ $checkOut }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Khách</label>
                                <input type="number" name="number_of_guests" value="{{ request('guests', 2) }}" 
                                       min="1" max="10" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            </div>

                            <div class="pt-4 border-t">
                                <div class="flex justify-between mb-2">
                                    <span>${{ $minPrice }} × <span id="nights">{{ $nights }}</span> đêm</span>
                                    <span id="roomTotal">${{ $minPrice * $nights }}</span>
                                </div>
                                <div class="flex justify-between mb-2 text-gray-600">
                                    <span>Thuế và phí</span>
                                    <span id="taxes">${{ ($minPrice * $nights) * 0.1 }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-xl pt-2 border-t">
                                    <span>Tổng cộng</span>
                                    <span id="total" class="text-teal-600">${{ ($minPrice * $nights) + (($minPrice * $nights) * 0.1) + 15 }}</span>
                                </div>
                            </div>
                        </div>

                        @auth
                            <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg font-semibold hover:bg-teal-700 mt-4">
                                Đặt ngay
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="block w-full bg-teal-600 text-white py-3 rounded-lg font-semibold hover:bg-teal-700 mt-4 text-center">
                                Đăng nhập để đặt phòng
                            </a>
                        @endauth
                    </form>
                @else
                    <p class="text-gray-600">Không có phòng nào khả dụng trong khoảng thời gian này.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Calculate price when dates change
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('change', updatePrice);
    });

    function updatePrice() {
        const checkIn = new Date(document.querySelector('input[name="check_in_date"]').value);
        const checkOut = new Date(document.querySelector('input[name="check_out_date"]').value);
        const price = {{ $minPrice ?? 0 }};
        const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
        
        if (nights > 0) {
            const roomTotal = price * nights;
            const taxes = roomTotal * 0.1;
            const serviceFee = 15;
            const total = roomTotal + taxes + serviceFee;
            
            document.getElementById('nights').textContent = nights;
            document.getElementById('roomTotal').textContent = '$' + roomTotal;
            document.getElementById('taxes').textContent = '$' + taxes.toFixed(0);
            document.getElementById('total').textContent = '$' + total.toFixed(0);
        }
    }
</script>
@endpush
@endsection



