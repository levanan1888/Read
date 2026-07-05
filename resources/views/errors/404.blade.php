@extends('layouts.app')

@section('title', 'Cánh Rừng Hoang Dại (404 Not Found) | Hana Chan')

@section('content')
<div class="max-w-md mx-auto py-12 text-center space-y-6">
    
    <!-- Animated Mascot 404 SVG -->
    <div class="relative w-48 h-48 mx-auto animate-float">
        
        <svg viewBox="0 0 100 100" class="w-full h-full">
            <!-- Bunny Ears dropping -->
            <ellipse cx="30" cy="35" rx="8" ry="18" fill="#FDA4AF" transform="rotate(-65 30 35)" stroke="#4A3E3D" stroke-width="1.5"/>
            <ellipse cx="30" cy="37" rx="4" ry="12" fill="#FFE4E6" transform="rotate(-65 30 35)"/>
            <ellipse cx="70" cy="35" rx="8" ry="18" fill="#FDA4AF" transform="rotate(65 70 35)" stroke="#4A3E3D" stroke-width="1.5"/>
            <ellipse cx="70" cy="37" rx="4" ry="12" fill="#FFE4E6" transform="rotate(65 70 35)"/>

            <!-- Head -->
            <circle cx="50" cy="58" r="28" fill="#FFFBF5" stroke="#4A3E3D" stroke-width="1.8"/>
            
            <!-- Cheeks -->
            <circle cx="34" cy="65" r="4.5" fill="#FECDD3" opacity="0.8"/>
            <circle cx="66" cy="65" r="4.5" fill="#FECDD3" opacity="0.8"/>
            
            <!-- Dizzy Eyes (Spiral / X eyes) -->
            <!-- Left Eye (X) -->
            <path d="M 36,52 L 42,58 M 42,52 L 36,58" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
            <!-- Right Eye (X) -->
            <path d="M 58,52 L 64,58 M 64,52 L 58,58" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
            
            <!-- Sad Mouth -->
            <path d="M 46,68 Q 50,64 54,68" fill="none" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
            
            <!-- Tear drop -->
            <circle cx="30" cy="58" r="2" fill="#60A5FA"/>
            <path d="M 30,58 Q 28,62 31,64 Q 33,62 30,58 Z" fill="#60A5FA"/>
        </svg>
    </div>

    <!-- Cozy and cheerful error description -->
    <div class="space-y-3">
        <h1 class="font-display font-extrabold text-3xl text-peach-600 dark:text-peach-400">
            Lạc Đường Mất Rồi!
        </h1>
        <p class="text-xs text-muted-500 leading-relaxed max-w-sm mx-auto">
            Úi! Đường dẫn bạn truy cập không tồn tại hoặc đã được Hana chuyển sang bậu cửa sổ khác mất rồi. Không sao đâu, để chú thỏ dắt bạn về nhà nhé!
        </p>
    </div>

    <!-- Redirect Button -->
    <div class="pt-2">
        <a href="{{ route('blog.home') }}" class="cozy-btn font-display font-bold text-xs px-8 py-3 inline-flex items-center justify-center">
            <span>Dắt mình về Trang chủ</span>
        </a>
    </div>

</div>
@endsection
