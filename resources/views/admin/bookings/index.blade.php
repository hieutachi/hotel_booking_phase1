@extends('admin.layouts.app')

@section('title', 'Quản Lý Đặt Phòng - Admin')
@section('page-title', 'Quản Lý Đặt Phòng')

@section('content')
<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Mã đặt phòng, tên khách..."
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">Tất cả</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Từ ngày</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 text-sm">
                Lọc
            </button>
        </div>
    </form>
</div>

<!-- Bookings Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã đặt phòng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Khách sạn</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Khách hàng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tổng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="text-teal-600 hover:underline font-mono">
                            {{ $booking->booking_reference }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $booking->hotel->name }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div>{{ $booking->guest_name }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->guest_email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->number_of_nights }} đêm</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded
                            @if($booking->status == 'confirmed') bg-green-100 text-green-800
                            @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold">${{ number_format($booking->total_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:underline text-sm">Chi tiết</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Không tìm thấy đặt phòng nào</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $bookings->links() }}
</div>
@endsection


