@extends('layouts.app')

@section('title', 'Chuyên mục: ' . $category['name'] . ' | Hana Chan')
@section('meta_description', $category['description'])

@section('content')
<div class="space-y-12">
    
    <!-- Category Header Banner -->
    <div class="cozy-card p-8 md:p-12 relative overflow-hidden bg-white dark:bg-muted-900 border-2 border-muted-800 dark:border-muted-700 text-center space-y-4">
        <!-- Background decorative blob -->
        <div class="absolute -right-16 -top-16 w-48 h-48 rounded-full blur-3xl opacity-20" style="background-color: {{ $category['raw_color'] }}"></div>
        <div class="absolute -left-16 -bottom-16 w-48 h-48 rounded-full blur-3xl opacity-20" style="background-color: {{ $category['raw_color'] }}"></div>

        <div class="relative space-y-3">
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl text-3xl shadow-sm {{ $category['color'] }} animate-float">
                <i data-lucide="{{ $category['icon'] }}" class="w-7 h-7"></i>
            </span>
            <h1 class="font-display font-extrabold text-2xl md:text-3xl text-muted-800 dark:text-muted-100">
                Chuyên mục: {{ $category['name'] }}
            </h1>
            <p class="text-sm text-muted-600 dark:text-muted-300 max-w-xl mx-auto leading-relaxed">
                {{ $category['description'] }}
            </p>
            <span class="inline-block text-xs font-bold text-muted-500 bg-peach-50 dark:bg-muted-950 px-3 py-1 rounded-full border border-peach-200 dark:border-muted-800">
                {{ $allPosts->count() }} bài viết liên quan
            </span>
        </div>
    </div>

    <!-- Posts Grid -->
    @if($allPosts->isEmpty())
    <div class="text-center p-12 cozy-card bg-white dark:bg-muted-900 max-w-md mx-auto space-y-4">
        <span class="text-5xl select-none animate-bounce-soft">🍃</span>
        <h2 class="font-display font-bold text-lg text-muted-800 dark:text-muted-200">Không tìm thấy bài viết nào</h2>
        <p class="text-xs text-muted-500">Chuyên mục này hiện chưa có bài viết. Hana sẽ cập nhật sớm nhé!</p>
        <a href="{{ route('blog.home') }}" class="cozy-btn bg-peach-300 dark:bg-peach-600 text-muted-800 dark:text-white text-xs px-5 py-2 inline-block">Quay lại Trang chủ</a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($allPosts as $post)
        <article class="cozy-card flex flex-col h-full group overflow-hidden bg-white dark:bg-muted-900">
            <!-- Thumbnail -->
            <div class="h-48 overflow-hidden border-b-2 border-muted-800 dark:border-muted-700 relative">
                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
            </div>

            <!-- Content -->
            <div class="p-6 flex flex-col justify-between flex-grow space-y-4">
                <div class="space-y-2">
                    <div class="flex items-center space-x-2 text-3xs text-muted-500 dark:text-muted-400">
                        <i data-lucide="calendar" class="w-3 h-3"></i>
                        <span>{{ date('d/m/Y', strtotime($post->date)) }}</span>
                        <span>•</span>
                        <i data-lucide="clock" class="w-3 h-3"></i>
                        <span>{{ $post->read_time }}</span>
                    </div>

                    <h3 class="font-display font-bold text-base md:text-lg text-muted-800 dark:text-muted-200 hover:text-peach-600 transition-colors group-hover:underline">
                        <a href="{{ route('blog.post', $post->slug) }}">{{ $post->title }}</a>
                    </h3>

                    <p class="text-xs text-muted-600 dark:text-muted-400 line-clamp-3 leading-relaxed">
                        {{ $post->summary }}
                    </p>
                </div>

                <!-- Footer details -->
                <div class="pt-3 border-t border-peach-100 dark:border-muted-800 flex justify-between items-center text-xs">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-4 h-4 rounded-full bg-peach-100 flex items-center justify-center text-3xs">🌸</span>
                        <span class="font-medium text-muted-600 dark:text-muted-300">{{ $post->author }}</span>
                    </div>
                    <a href="{{ route('blog.post', $post->slug) }}" class="font-display font-bold text-peach-600 dark:text-peach-400 hover:underline flex items-center space-x-1">
                        <span>Đọc tiếp</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
    @endif

</div>
@endsection
