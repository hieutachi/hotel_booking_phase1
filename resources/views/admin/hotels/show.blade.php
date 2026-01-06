@extends('admin.layouts.app')

@section('title', $hotel->name . ' - Admin')
@section('page-title', 'Chi Tiết Khách Sạn: ' . $hotel->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Hotel Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold">{{ $hotel->name }}</h2>
                    <p class="text-gray-600">📍 {{ $hotel->address }}, {{ $hotel->city }}</p>
                </div>
                <a href="{{ route('admin.hotels.edit', $hotel) }}" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700">
                    Sửa
                </a>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <p class="text-sm text-gray-600">Điện thoại</p>
                    <p class="font-semibold">{{ $hotel->phone ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold">{{ $hotel->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Website</p>
                    <p class="font-semibold">{{ $hotel->website ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Đánh giá</p>
                    <p class="font-semibold">⭐ {{ $hotel->rating }} ({{ $hotel->review_count }} reviews)</p>
                </div>
            </div>
        </div>

        <!-- Rooms -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold mb-4">Phòng ({{ $hotel->rooms->count() }})</h3>
            <div class="space-y-4">
                @forelse($hotel->rooms as $room)
                    <div class="border rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold">{{ $room->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $room->room_type }} • {{ $room->max_guests }} khách</p>
                                <p class="text-lg font-bold text-teal-600 mt-2">${{ $room->price_per_night }}/đêm</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">
                                {{ $room->total_rooms }} phòng
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Chưa có phòng nào</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Stats -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Thống Kê</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Tổng đặt phòng</p>
                    <p class="text-2xl font-bold">{{ $hotel->bookings->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tổng đánh giá</p>
                    <p class="text-2xl font-bold">{{ $hotel->review_count }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Số phòng</p>
                    <p class="text-2xl font-bold">{{ $hotel->rooms->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


