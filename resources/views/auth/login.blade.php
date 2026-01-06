@extends('layouts.app')

@section('title', 'Đăng Nhập - HotelHub')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-gray-50">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="text-3xl font-bold text-teal-600 inline-block">🏨 HotelHub</a>
            <h2 class="text-2xl font-bold mt-4 text-gray-800">Đăng nhập</h2>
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

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="{{ old('email') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-sm text-gray-600">Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="#" class="text-sm text-teal-600 hover:underline">Quên mật khẩu?</a>
                </div>
                
                <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg font-semibold hover:bg-teal-700 transition">
                    Đăng nhập
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">Chưa có tài khoản? 
                    <a href="{{ route('register') }}" class="text-teal-600 hover:underline font-semibold">Đăng ký ngay</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


