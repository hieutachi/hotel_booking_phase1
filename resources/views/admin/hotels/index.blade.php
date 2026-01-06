@extends('admin.layouts.app')

@section('title', 'Quản Lý Khách Sạn - Admin')
@section('page-title', 'Quản Lý Khách Sạn')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h3 class="text-xl font-semibold">Danh Sách Khách Sạn</h3>
    <a href="{{ route('admin.hotels.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700">
        + Thêm Khách Sạn
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Địa điểm</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đánh giá</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($hotels as $hotel)
                <tr>
                    <td class="px-6 py-4 text-sm">{{ $hotel->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-semibold">{{ $hotel->name }}</div>
                        <div class="text-xs text-gray-500">{{ $hotel->city }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $hotel->address }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="text-yellow-500">⭐ {{ $hotel->rating }}</span>
                        <span class="text-gray-500 text-xs">({{ $hotel->review_count }})</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($hotel->is_active)
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Hoạt động</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded">Tạm dừng</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.hotels.show', $hotel) }}" class="text-blue-600 hover:underline text-sm">Xem</a>
                            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="text-yellow-600 hover:underline text-sm">Sửa</a>
                            <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa khách sạn này?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Chưa có khách sạn nào</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $hotels->links() }}
</div>
@endsection


