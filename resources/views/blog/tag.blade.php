@extends('layouts.app')

@section('title', 'Từ khóa: #' . $tag['name'] . ' | Hana Chan')
@section('meta_description', 'Danh sách bài viết được gắn thẻ #' . $tag['name'] . ' trên blog cá nhân của Hana.')

@section('content')
<div class="space-y-10">
    
    <!-- Tag Header banner -->
    <div class="cozy-card p-6 md:p-8 relative overflow-hidden bg-white dark:bg-muted-900 border-2 border-muted-800 dark:border-muted-700 text-center space-y-3">
        <span class="inline-block text-3xl animate-bounce-soft">🏷️</span>
        <h1 class="font-display font-extrabold text-xl md:text-2xl text-muted-800 dark:text-muted-100">
            Từ khóa: <span class="text-peach-600 dark:text-peach-400">#{{ $tag['name'] }}</span>
        </h1>
        <p class="text-xs text-muted-500 max-w-sm mx-auto">
            Hiển thị các bài viết liên quan đến từ khóa #{{ $tag['name'] }}.
        </p>
        <span class="inline-block text-2xs font-bold text-muted-500 bg-peach-50 dark:bg-muted-950 px-2.5 py-0.5 rounded-full border border-peach-200 dark:border-muted-800">
            {{ $posts->count() }} bài viết
        </span>
    </div>

    <!-- Posts list -->
    @if($posts->isEmpty())
    <div class="text-center p-12 cozy-card bg-white dark:bg-muted-900 max-w-md mx-auto space-y-4">
        <span class="text-5xl select-none animate-bounce-soft">🍃</span>
        <h2 class="font-display font-bold text-lg text-muted-800 dark:text-muted-200">Không tìm thấy bài viết nào</h2>
        <p class="text-xs text-muted-500">Từ khóa này chưa gắn cho bài viết nào cả.</p>
        <a href="{{ route('blog.tags') }}" class="cozy-btn bg-peach-300 dark:bg-peach-600 text-muted-800 dark:text-white text-xs px-5 py-2 inline-block">Xem tất cả Tags</a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($posts as $post)
        <article class="cozy-card flex flex-col h-full group overflow-hidden bg-white dark:bg-muted-900">
            <div class="h-48 overflow-hidden border-b-2 border-muted-800 dark:border-muted-700 relative">
                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1 rounded-full border border-muted-800 dark:border-muted-700 shadow {{ $post->category['color'] }}">
                    {{ $post->category['name'] }}
                </span>
            </div>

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
