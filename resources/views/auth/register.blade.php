@extends('layouts.app')

@section('title', 'Đăng Ký - HotelHub')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-gray-50">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="text-3xl font-bold text-teal-600 inline-block">🏨 HotelHub</a>
            <h2 class="text-2xl font-bold mt-4 text-gray-800">Đăng ký tài khoản</h2>
        </div>
        
        <div class="bg-white p-8 rounded-lg shadow-lg">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                    <input type="text" id="name" name="name" required 
                           value="{{ old('name') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="{{ old('email') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                    <input type="password" id="password" name="password" required minlength="8"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Tối thiểu 8 ký tự</p>
                </div>
                
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="flex items-start">
                        <input type="checkbox" required class="mt-1 mr-2 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-sm text-gray-600">Tôi đồng ý với 
                            <a href="#" class="text-teal-600 hover:underline">Điều khoản sử dụng</a> và 
                            <a href="#" class="text-teal-600 hover:underline">Chính sách bảo mật</a>
                        </span>
                    </label>
                </div>
                
                <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg font-semibold hover:bg-teal-700 transition">
                    Đăng ký
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">Đã có tài khoản? 
                    <a href="{{ route('login') }}" class="text-teal-600 hover:underline font-semibold">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


