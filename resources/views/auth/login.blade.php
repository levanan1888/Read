@extends('layouts.app')

@section('title', 'Đăng Nhập Quản Trị | Hana Chan')

@section('content')
<div class="max-w-md mx-auto py-12">
    <div class="cozy-card p-8 bg-white dark:bg-muted-900 space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-1.5">
            <h1 class="font-display font-black text-2xl text-muted-800 dark:text-muted-100">
                Đăng Nhập Quản Trị
            </h1>
            <p class="text-xs text-muted-500 leading-relaxed">
                Dành cho Admin để viết bài mới và quản lý ý kiến bạn đọc.
            </p>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 text-xs text-red-600 rounded">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <!-- Form -->
        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Địa chỉ Email</label>
                <input type="email" name="email" autocomplete="username" required value="{{ old('email') }}" placeholder="Nhập email của bạn..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Mật khẩu</label>
                </div>
                <input type="password" name="password" autocomplete="current-password" required placeholder="Nhập mật khẩu..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-peach-600 border-peach-300 rounded focus:ring-peach-550">
                <label for="remember" class="ml-2 text-2xs text-muted-600 dark:text-muted-300">Ghi nhớ đăng nhập</label>
            </div>

            <button type="submit" class="cozy-btn w-full font-display font-bold text-xs py-3 flex items-center justify-center">
                <span>Đăng Nhập</span>
            </button>
        </form>

        <div class="text-center pt-4 border-t border-peach-100 dark:border-muted-800 text-2xs text-muted-500">
            Chưa có tài khoản quản trị? 
            <a href="{{ route('register') }}" class="text-peach-600 font-bold hover:underline">Đăng ký tại đây</a>
        </div>

    </div>
</div>
@endsection
