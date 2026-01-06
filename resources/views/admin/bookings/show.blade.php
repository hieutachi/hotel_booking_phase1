@extends('admin.layouts.app')

@section('title', 'Chi Tiết Đặt Phòng - Admin')
@section('page-title', 'Chi Tiết Đặt Phòng: ' . $booking->booking_reference)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Booking Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold">Đặt Phòng #{{ $booking->booking_reference }}</h2>
                    <p class="text-gray-600">Ngày đặt: {{ $booking->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="px-3 py-1 rounded text-sm font-medium
                    @if($booking->status == 'confirmed') bg-green-100 text-green-800
                    @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Khách sạn</p>
                    <p class="font-semibold">{{ $booking->hotel->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Phòng</p>
                    <p class="font-semibold">{{ $booking->room->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Nhận phòng</p>
                    <p class="font-semibold">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Trả phòng</p>
                    <p class="font-semibold">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Số đêm</p>
                    <p class="font-semibold">{{ $booking->number_of_nights }} đêm</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Số khách</p>
                    <p class="font-semibold">{{ $booking->number_of_guests }} người</p>
                </div>
            </div>
        </div>

        <!-- Guest Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Thông Tin Khách Hàng</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Họ và tên</p>
                    <p class="font-semibold">{{ $booking->guest_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold">{{ $booking->guest_email }}</p>
                </div>
                @if($booking->guest_phone)
                    <div>
                        <p class="text-sm text-gray-600">Số điện thoại</p>
                        <p class="font-semibold">{{ $booking->guest_phone }}</p>
                    </div>
                @endif
                @if($booking->user)
                    <div>
                        <p class="text-sm text-gray-600">Tài khoản</p>
                        <p class="font-semibold">{{ $booking->user->name }} ({{ $booking->user->email }})</p>
                    </div>
                @endif
            </div>
            @if($booking->special_requests)
                <div class="mt-4">
                    <p class="text-sm text-gray-600">Ghi chú đặc biệt</p>
                    <p class="font-semibold">{{ $booking->special_requests }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Price Summary -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Tóm Tắt Giá</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>${{ number_format($booking->room_price_per_night, 2) }} × {{ $booking->number_of_nights }} đêm</span>
                    <span>${{ number_format($booking->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Thuế và phí</span>
                    <span>${{ number_format($booking->taxes, 2) }}</span>
                </div>
                @if($booking->service_fee > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Phí dịch vụ</span>
                        <span>${{ number_format($booking->service_fee, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between font-bold text-xl pt-4 border-t">
                    <span>Tổng cộng</span>
                    <span class="text-teal-600">${{ number_format($booking->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Cập Nhật Trạng Thái</h3>
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                </select>
                <button type="submit" class="w-full bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700">
                    Cập nhật
                </button>
            </form>
        </div>
    </div>
</div>
@endsection


