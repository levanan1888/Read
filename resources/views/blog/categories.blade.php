@extends('layouts.app')

@section('title', 'Danh Mục Bài Viết | Hana Chan')
@section('meta_description', 'Khám phá các bài viết trên blog của Hana lọc theo từng chuyên mục yêu thích: lập trình frontend, review anime và cuộc sống cozy.')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Left Column: Search & Filter Panel (1/4 width) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Page Title (No icons) -->
            <div class="space-y-2">
                <h1 class="font-display font-black text-2xl md:text-3xl text-muted-800 dark:text-muted-100">
                    Chuyên Mục
                </h1>
                <p class="text-xs text-muted-500 leading-relaxed">
                    Lọc bài viết theo chuyên mục hoặc tìm kiếm từ khóa bên dưới.
                </p>
            </div>

            <!-- Integrated Search Input -->
            <form action="{{ route('blog.categories') }}" method="GET" class="relative">
                @if($selectedCategory && $selectedCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Tìm kiếm bài viết..." class="w-full text-xs px-4 py-2.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all shadow-sm">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-peach-500 hover:text-peach-600">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Filter Tabs (Vertical list, no icons) -->
            <div class="space-y-2">
                <span class="text-xs text-muted-400 font-bold uppercase tracking-wider block">Bộ lọc chuyên mục</span>
                <div class="flex flex-col space-y-2">
                    <!-- Tab All -->
                    <a href="{{ route('blog.categories', array_filter(['category' => 'all', 'search' => $searchQuery])) }}" 
                       class="font-display font-bold text-xs px-4 py-2.5 rounded-lg border transition-all duration-300 flex items-center justify-between shadow-sm 
                       {{ $selectedCategory === 'all' || !$selectedCategory 
                          ? 'bg-peach-100 border-peach-300 text-peach-700 dark:bg-peach-900/40 dark:border-peach-800 dark:text-peach-300' 
                          : 'bg-white border-peach-100 text-muted-600 dark:bg-muted-950 dark:border-muted-850 hover:bg-peach-50 dark:hover:bg-muted-900' }}">
                        <span>Tất cả bài viết</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-60"></i>
                    </a>

                    @foreach($categories as $cat)
                    <a href="{{ route('blog.categories', array_filter(['category' => $cat['slug'], 'search' => $searchQuery])) }}" 
                       class="font-display font-bold text-xs px-4 py-2.5 rounded-lg border transition-all duration-300 flex items-center justify-between shadow-sm 
                       {{ $selectedCategory === $cat['slug'] 
                          ? 'bg-peach-100 border-peach-300 text-peach-700 dark:bg-peach-900/40 dark:border-peach-800 dark:text-peach-300' 
                          : 'bg-white border-peach-100 text-muted-600 dark:bg-muted-950 dark:border-muted-850 hover:bg-peach-50 dark:hover:bg-muted-900' }}">
                        <span>{{ $cat['name'] }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-peach-50 dark:bg-muted-900 text-muted-400 border border-peach-100 dark:border-muted-800 font-bold">
                            {{ $cat['posts_count'] }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Active Category Banner Info inside left sidebar -->
            @if($selectedCategory && $selectedCategory !== 'all')
                @php
                    $activeCat = collect($categories)->firstWhere('slug', $selectedCategory);
                @endphp
                @if($activeCat)
                <div class="p-4 rounded-lg bg-peach-50/40 dark:bg-muted-900/30 border border-peach-100 dark:border-muted-850 space-y-1">
                    <h3 class="font-display font-extrabold text-xs text-peach-750 dark:text-peach-400 uppercase tracking-wider">Mô tả mục</h3>
                    <p class="text-3xs text-muted-500 dark:text-muted-400 leading-relaxed">{{ $activeCat['description'] }}</p>
                </div>
                @endif
            @endif

        </div>

        <!-- Right Column: Posts Directory (3/4 width) -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Search feedback header if active query -->
            @if($searchQuery)
            <div class="p-3.5 bg-peach-50/40 border border-peach-100/70 rounded-lg text-xs text-muted-650 flex justify-between items-center">
                <span>Đang hiển thị kết quả cho từ khóa: <strong>"{{ $searchQuery }}"</strong></span>
                <a href="{{ route('blog.categories', ['category' => $selectedCategory]) }}" class="text-peach-600 hover:underline font-bold">Xóa tìm kiếm</a>
            </div>
            @endif

            @if(count($posts) > 0)
            <div class="space-y-8">
                @foreach($posts as $post)
                <article class="cozy-card bg-white dark:bg-muted-900 overflow-hidden flex flex-col md:flex-row group h-full shadow-sm hover:shadow-md transition-shadow">
                    <!-- Large Cover Image container with camera viewfinder brackets -->
                    <div class="w-full md:w-80 h-56 md:h-auto overflow-hidden viewfinder-container relative bg-muted-100 flex-shrink-0">
                        <span class="viewfinder-bracket bracket-tl"></span>
                        <span class="viewfinder-bracket bracket-tr"></span>
                        <span class="viewfinder-bracket bracket-bl"></span>
                        <span class="viewfinder-bracket bracket-br"></span>
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-103" loading="lazy">
                        <span class="absolute bottom-3 left-4 text-3xs font-bold px-2.5 py-0.5 rounded-full border border-peach-200/50 dark:border-muted-800 shadow-sm {{ $post->category['color'] }}">
                            {{ $post->category['name'] }}
                        </span>
                    </div>

                    <!-- Content Body -->
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-6">
                        <div class="space-y-3">
                            <!-- Date metadata -->
                            <div class="flex items-center text-xs text-muted-400 font-bold uppercase tracking-wider space-x-1.5">
                                <span>{{ date('d/m/Y', strtotime($post->date)) }}</span>
                                <span>•</span>
                                <span>{{ $post->read_time }}</span>
                            </div>
                            <!-- Title (Large and Bold) -->
                            <h2 class="font-display font-black text-xl md:text-2xl text-muted-800 dark:text-muted-100 leading-snug group-hover:text-peach-600 transition-colors">
                                <a href="{{ route('blog.post', $post->slug) }}">{{ $post->title }}</a>
                            </h2>
                            <!-- Summary (Large and clear) -->
                            <p class="text-sm text-muted-600 dark:text-muted-300 leading-relaxed pt-1">
                                {{ $post->summary }}
                            </p>
                        </div>

                        <!-- Tags list and Read Button -->
                        <div class="pt-4 border-t border-peach-100 dark:border-muted-800/80 flex items-center justify-between">
                            <div class="flex space-x-2 overflow-hidden max-w-[70%]">
                                @foreach($post->tags as $tag)
                                <span class="text-xs text-muted-400">#{{ $tag }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('blog.post', $post->slug) }}" class="cozy-btn font-display font-bold text-xs px-5 py-2 flex items-center space-x-1.5">
                                <span>Đọc bài viết</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <!-- No posts found layout with custom hand-drawn crying chibi character -->
            <div class="text-center py-16 bg-white dark:bg-muted-900 border border-peach-100 dark:border-muted-850 rounded-xl max-w-xl mx-auto space-y-4 shadow-sm">
                <svg viewBox="0 0 100 100" class="w-24 h-24 mx-auto drop-shadow-sm opacity-80">
                    <!-- Head -->
                    <circle cx="50" cy="50" r="38" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="2"/>
                    <!-- Tears streaming -->
                    <path d="M 38,55 C 38,65 34,75 34,75" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M 62,55 C 62,65 66,75 66,75" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
                    <!-- Crying Eyes -->
                    <path d="M 32,45 C 36,42 40,45 40,45" fill="none" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
                    <path d="M 68,45 C 64,42 60,45 60,45" fill="none" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
                    <!-- Sad Mouth -->
                    <path d="M 45,62 Q 50,56 55,62" fill="none" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
                    <!-- Blushing cheeks -->
                    <ellipse cx="28" cy="52" rx="4" ry="2" fill="#FDA4AF" opacity="0.6"/>
                    <ellipse cx="72" cy="52" rx="4" ry="2" fill="#FDA4AF" opacity="0.6"/>
                </svg>
                <div class="space-y-1.5 p-4">
                    <p class="font-display font-extrabold text-base text-muted-800 dark:text-muted-200">Không tìm thấy bài viết nào...</p>
                    <p class="text-xs text-muted-500">Hãy thử nhập từ khóa khác hoặc chuyển sang chuyên mục khác nhé! 🌸</p>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection
