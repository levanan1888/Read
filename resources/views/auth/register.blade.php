@extends('layouts.app')

@section('title', 'Đăng Ký Thành Viên | Hana Chan')

@section('content')
<div class="max-w-md mx-auto py-12">
    <div class="cozy-card p-8 bg-white dark:bg-muted-900 space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-1.5">
            <h1 class="font-display font-black text-2xl text-muted-800 dark:text-muted-100">
                Đăng Ký Tài Khoản
            </h1>
            <p class="text-xs text-muted-500 leading-relaxed">
                Tự tay tạo tài khoản biên tập viên để bắt đầu viết lách.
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
        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Tên hiển thị</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ví dụ: Antores, Hana..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Địa chỉ Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="Nhập email đăng ký..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input type="password" name="password" required placeholder="Tạo mật khẩu..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required placeholder="Nhập lại mật khẩu..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
            </div>

            <button type="submit" class="cozy-btn w-full font-display font-bold text-xs py-3 flex items-center justify-center">
                <span>Đăng Ký Ngay</span>
            </button>
        </form>

        <div class="text-center pt-4 border-t border-peach-100 dark:border-muted-800 text-2xs text-muted-500">
            Đã có tài khoản? 
            <a href="{{ route('login') }}" class="text-peach-600 font-bold hover:underline">Đăng nhập tại đây</a>
        </div>

    </div>
</div>
@endsection
