@extends('layouts.app')

@section('title', 'Tìm Kiếm Bài Viết | Hana Chan')
@section('meta_description', 'Tìm kiếm và lọc bài viết trên blog của Hana. Nhập từ khóa của bạn để bắt đầu khám phá!')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Left Column: Search & Filter Panel (1/4 width) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Page Title (No icons) -->
            <div class="space-y-2">
                <h1 class="font-display font-black text-2xl md:text-3xl text-muted-800 dark:text-muted-100">
                    Tìm Kiếm
                </h1>
                <p class="text-xs text-muted-500 leading-relaxed">
                    Tìm kiếm bài viết trên blog bằng từ khóa hoặc sử dụng bộ lọc nhanh.
                </p>
            </div>

            <!-- Search Form -->
            <form action="{{ route('blog.search') }}" method="GET" class="relative">
                <input type="text" name="q" value="{{ $query }}" placeholder="Nhập từ khóa tìm kiếm..." class="w-full text-xs px-4 py-2.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all shadow-sm">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-peach-500 hover:text-peach-600">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>

                <!-- Keep filters if selected -->
                @if($cat) <input type="hidden" name="category" value="{{ $cat }}"> @endif
                @if($tag) <input type="hidden" name="tag" value="{{ $tag }}"> @endif
            </form>

            <!-- Vertical Category Filter tabs (No icons) -->
            <div class="space-y-2">
                <span class="text-xs text-muted-400 font-bold uppercase tracking-wider block">Chuyên mục</span>
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('blog.search', request()->merge(['category' => null])->all()) }}" 
                       class="font-display font-bold text-xs px-4 py-2.5 rounded-lg border transition-all duration-300 flex items-center justify-between shadow-sm 
                       {{ !$cat 
                          ? 'bg-peach-100 border-peach-300 text-peach-700 dark:bg-peach-900/35 dark:border-peach-800 dark:text-peach-300' 
                          : 'bg-white border-peach-100 text-muted-600 dark:bg-muted-950 dark:border-muted-850 hover:bg-peach-50' }}">
                        <span>Tất cả</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-60"></i>
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('blog.search', request()->merge(['category' => $category['slug']])->all()) }}" 
                       class="font-display font-bold text-xs px-4 py-2.5 rounded-lg border transition-all duration-300 flex items-center justify-between shadow-sm 
                       {{ $cat === $category['slug'] 
                          ? 'bg-peach-100 border-peach-300 text-peach-700 dark:bg-peach-900/35 dark:border-peach-800 dark:text-peach-300' 
                          : 'bg-white border-peach-100 text-muted-600 dark:bg-muted-950 dark:border-muted-850 hover:bg-peach-50' }}">
                        <span>{{ $category['name'] }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-peach-50 dark:bg-muted-900 text-muted-400 border border-peach-100 dark:border-muted-800 font-bold">
                            {{ $category['posts_count'] }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Tags Filter cloud inside left sidebar -->
            <div class="space-y-2 bg-peach-50/20 dark:bg-muted-950/20 p-4 rounded-lg border border-peach-100 dark:border-muted-850">
                <span class="text-xs text-muted-450 font-bold uppercase tracking-wider block mb-1">Lọc theo Tags</span>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('blog.search', request()->merge(['tag' => null])->all()) }}" 
                       class="text-2xs px-2.5 py-1 rounded-md border transition-all 
                       {{ !$tag 
                          ? 'bg-sakura-100 border-sakura-300 text-sakura-600 font-bold' 
                          : 'bg-white dark:bg-muted-950 border-peach-100 text-muted-500' }}">
                        Tất cả
                    </a>
                    @foreach($tags as $t)
                    <a href="{{ route('blog.search', request()->merge(['tag' => $t['slug']])->all()) }}" 
                       class="text-2xs px-2.5 py-1 rounded-md border transition-all 
                       {{ $tag === $t['slug'] 
                          ? 'bg-sakura-100 border-sakura-300 text-sakura-600 font-bold' 
                          : 'bg-white dark:bg-muted-950 border-peach-100 text-muted-500' }}">
                        #{{ $t['name'] }}
                    </a>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Right Column: Results list (3/4 width) -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Active Filters feedback list -->
            @if($cat || $tag || $query)
            <div class="flex flex-wrap items-center gap-2.5 text-xs p-3.5 bg-peach-50/40 border border-peach-100 rounded-lg">
                <span class="text-muted-500 font-bold">Đang lọc theo:</span>
                
                @if($query)
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-peach-100 text-peach-700 border border-peach-200">
                    <span>Từ khóa: "{{ $query }}"</span>
                    <a href="{{ route('blog.search', request()->except('q')) }}" class="hover:text-red-500 font-bold">&times;</a>
                </span>
                @endif

                @if($cat)
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-sakura-100 text-sakura-700 border border-sakura-200">
                    <span>Chuyên mục: {{ $cat }}</span>
                    <a href="{{ route('blog.search', request()->except('category')) }}" class="hover:text-red-500 font-bold">&times;</a>
                </span>
                @endif

                @if($tag)
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-honey-100 text-honey-850 border border-honey-200">
                    <span>Tag: #{{ $tag }}</span>
                    <a href="{{ route('blog.search', request()->except('tag')) }}" class="hover:text-red-500 font-bold">&times;</a>
                </span>
                @endif

                <a href="{{ route('blog.search') }}" class="text-muted-400 hover:text-peach-600 underline font-bold ml-auto">Xóa tất cả</a>
            </div>
            @endif

            @if($posts->isEmpty())
            <!-- Empty state with cute illustration -->
            <div class="cozy-card p-12 text-center bg-white dark:bg-muted-900 space-y-6 max-w-lg mx-auto shadow-sm">
                <div class="w-32 h-32 mx-auto animate-float">
                    <svg viewBox="0 0 100 100" class="w-full h-full">
                        <!-- Head -->
                        <circle cx="50" cy="50" r="32" fill="#FFFBF5" stroke="#4A3E3D" stroke-width="1.8"/>
                        <!-- Tears crying chibi eyes -->
                        <path d="M 38,45 L 43,45" fill="none" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
                        <path d="M 62,45 L 57,45" fill="none" stroke="#4A3E3D" stroke-width="2" stroke-linecap="round"/>
                        <!-- Crying water drops -->
                        <circle cx="36" cy="54" r="2" fill="#93C5FD"/>
                        <circle cx="64" cy="54" r="2" fill="#93C5FD"/>
                        <!-- Blushing cheeks -->
                        <circle cx="28" cy="58" r="4" fill="#FDA4AF" opacity="0.6"/>
                        <circle cx="72" cy="58" r="4" fill="#FDA4AF" opacity="0.6"/>
                        <!-- Sad mouth -->
                        <path d="M 46,62 Q 50,57 54,62" fill="none" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                        <!-- Sad drooping ears -->
                        <ellipse cx="20" cy="40" rx="6" ry="12" fill="#FFFBF5" transform="rotate(-30 20 40)" stroke="#4A3E3D" stroke-width="1.5"/>
                        <ellipse cx="80" cy="40" rx="6" ry="12" fill="#FFFBF5" transform="rotate(30 80 40)" stroke="#4A3E3D" stroke-width="1.5"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h2 class="font-display font-extrabold text-lg text-muted-800 dark:text-muted-200">Ôi, không tìm thấy kết quả...</h2>
                    <p class="text-xs text-muted-500 leading-relaxed max-w-sm mx-auto">
                        Hana đã lùng sục khắp xó xỉnh mà không thấy bài viết nào phù hợp. Hãy thử gõ từ khóa khác xem sao nhé!
                    </p>
                </div>
                <a href="{{ route('blog.search') }}" class="cozy-btn text-xs px-6 py-2.5 inline-block">
                    Đặt lại kết quả
                </a>
            </div>
            @else
            <!-- Full-Width Row Card Listing -->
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
            @endif
        </div>

    </div>
</div>
@endsection
