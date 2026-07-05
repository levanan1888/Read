@extends('layouts.app')

@section('title', 'Hana Chan | Anime Cozy Blog')

@section('content')
<!-- Decorative Peeking Anime Mascots on Gutter Sides (Visible on large screens) -->
<div class="fixed left-0 top-1/4 z-40 w-24 h-36 hidden xl:block select-none pointer-events-none origin-left hover:scale-105 transition-transform duration-300 animate-float">
    <svg viewBox="0 0 80 120" class="w-full h-full drop-shadow-sm">
        <!-- Left peeking Cat -->
        <!-- Hair/Body base -->
        <path d="M 0,35 Q 18,12 35,22 Q 52,32 46,55 Q 40,78 18,78 Q 0,78 0,55" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.8"/>
        <!-- Inner Ears -->
        <path d="M 10,25 Q 16,10 22,20" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1.2"/>
        <path d="M 32,25 Q 38,12 36,24" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1.2"/>
        <!-- Eyes -->
        <ellipse cx="25" cy="42" rx="2" ry="3" fill="#4A3E3D"/>
        <ellipse cx="40" cy="44" rx="2" ry="3" fill="#4A3E3D"/>
        <!-- Cheeks -->
        <circle cx="21" cy="48" r="3.5" fill="#FECDD3" opacity="0.8"/>
        <circle cx="43" cy="50" r="3.5" fill="#FECDD3" opacity="0.8"/>
        <!-- Nose/Mouth -->
        <path d="M 31,47 Q 33,49 35,47" fill="none" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
        <!-- Paws on the edge of the screen -->
        <rect x="0" y="55" width="10" height="7" rx="3.5" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.5"/>
        <rect x="0" y="66" width="10" height="7" rx="3.5" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.5"/>
    </svg>
</div>

<div class="fixed right-0 top-1/3 z-40 w-24 h-36 hidden xl:block select-none pointer-events-none origin-right hover:scale-105 transition-transform duration-300 animate-float-delayed">
    <svg viewBox="0 0 80 120" class="w-full h-full drop-shadow-sm">
        <!-- Right peeking Bunny -->
        <!-- Head -->
        <path d="M 80,35 Q 62,12 45,22 Q 28,32 34,55 Q 40,78 62,78 Q 80,78 80,55" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.8"/>
        <!-- Bunny Ears dropping -->
        <ellipse cx="50" cy="18" rx="5" ry="14" fill="#FDA4AF" transform="rotate(-15 50 18)" stroke="#4A3E3D" stroke-width="1.2"/>
        <ellipse cx="50" cy="20" rx="2.5" ry="10" fill="#FFE4E6" transform="rotate(-15 50 18)"/>
        <!-- Eyes -->
        <ellipse cx="55" cy="42" rx="2" ry="3" fill="#4A3E3D"/>
        <ellipse cx="40" cy="44" rx="2" ry="3" fill="#4A3E3D"/>
        <!-- Cheeks -->
        <circle cx="59" cy="48" r="3.5" fill="#FECDD3" opacity="0.8"/>
        <circle cx="37" cy="50" r="3.5" fill="#FECDD3" opacity="0.8"/>
        <!-- Mouth -->
        <path d="M 46,47 Q 48,49 50,47" fill="none" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
        <!-- Paws on the edge -->
        <rect x="70" y="55" width="10" height="7" rx="3.5" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.5"/>
        <rect x="70" y="66" width="10" height="7" rx="3.5" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.5"/>
    </svg>
</div>

<div class="space-y-16">
    
    <!-- Hero Section: Cozy Ring-Bound Diary / Scrapbook Design -->
    <section class="diary-notebook p-4 md:p-6 select-none relative overflow-hidden">
        <!-- Floating tape on notebook cover corner -->
        <div class="absolute top-2 left-6 w-16 h-5 bg-sakura-150/40 border-l border-r border-sakura-300/30 rotate-[-12deg] z-20 pointer-events-none"></div>
        <div class="absolute bottom-3 right-6 w-20 h-6 bg-peach-150/40 border-l border-r border-peach-300/30 rotate-[15deg] z-20 pointer-events-none"></div>

        <div class="relative grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
            
            <!-- Left Page: The Profile Sticker & Cute Polaroid illustration -->
            <div class="diary-page diary-grid-paper p-6 md:p-8 flex flex-col items-center justify-center text-center space-y-6 min-h-[300px]">
                
                <!-- Chibi Waving Avatar inside a Polar-styled card -->
                <div class="polaroid-frame bg-white border border-peach-100 p-4 shadow-sm rotate-[-2.5deg] max-w-[210px] mx-auto relative group hover:rotate-[1deg] transition-transform duration-300">
                    <!-- Pink Washi Tape holding the polaroid -->
                    <div class="washi-tape -top-3.5 left-1/2 -translate-x-1/2 rotate-[-5deg]"></div>
                    
                    <div class="w-40 h-40 overflow-hidden bg-peach-100 rounded-sm relative flex items-center justify-center">
                        @if(\App\Models\Setting::get('mascot_image'))
                            <img src="{{ \App\Models\Setting::get('mascot_image') }}" alt="Mascot" class="w-full h-full object-cover">
                        @else
                            <!-- Custom Cute Chibi Waving Avatar SVG -->
                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                <!-- Background glow -->
                                <circle cx="50" cy="50" r="45" fill="#FFE4E6" opacity="0.6"/>
                                <!-- Steaming cup illustration on the side -->
                                <path d="M 12,78 L 24,78 L 22,86 L 14,86 Z" fill="#FDBA74" stroke="#4A3E3D" stroke-width="1"/>
                                <path d="M 24,80 A 2,3 0 0,1 24,84" fill="none" stroke="#4A3E3D" stroke-width="1"/>
                                <!-- Steam curls -->
                                <path d="M 15,74 Q 17,70 15,66 M 21,74 Q 23,70 21,66" fill="none" stroke="#FDA4AF" stroke-width="0.8" stroke-linecap="round"/>
                                <!-- Hair back -->
                                <path d="M 20,60 Q 15,35 35,20 Q 50,15 65,20 Q 85,35 80,60" fill="#F97316" stroke="#4A3E3D" stroke-width="1.8"/>
                                <!-- Ears -->
                                <circle cx="23" cy="53" r="6" fill="#FEEBC8" stroke="#4A3E3D" stroke-width="1.5"/>
                                <circle cx="77" cy="53" r="6" fill="#FEEBC8" stroke="#4A3E3D" stroke-width="1.5"/>
                                <!-- Face -->
                                <path d="M 25,50 Q 25,80 50,80 Q 75,80 75,50 Z" fill="#FFF8EB" stroke="#4A3E3D" stroke-width="1.8"/>
                                <!-- Blushing cheeks -->
                                <circle cx="34" cy="62" r="5" fill="#FDA4AF" opacity="0.7"/>
                                <circle cx="66" cy="62" r="5" fill="#FDA4AF" opacity="0.7"/>
                                <!-- Eyes (Blinking) -->
                                <ellipse cx="40" cy="52" rx="4.5" ry="6" fill="#4A3E3D" class="animate-blink origin-[40px_52px]"/>
                                <circle cx="42" cy="50" r="1.5" fill="#FFFFFF"/>
                                <ellipse cx="60" cy="52" rx="4.5" ry="6" fill="#4A3E3D" class="animate-blink origin-[60px_52px]"/>
                                <circle cx="62" cy="50" r="1.5" fill="#FFFFFF"/>
                                <!-- Happy Mouth -->
                                <path d="M 45,63 Q 50,68 55,63" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                                <!-- Waving Arm/Hand -->
                                <path d="M 76,55 Q 88,42 90,44 Q 92,46 80,62" fill="#F97316" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                                <!-- Hair front bangs -->
                                <path d="M 20,40 Q 30,22 45,28 Q 50,15 55,28 Q 70,22 80,40 Q 82,50 78,55 Q 73,43 68,43 Q 63,40 50,42 Q 37,40 32,43 Q 27,43 22,55" fill="#F97316" stroke="#4A3E3D" stroke-width="1.8"/>
                                <!-- Cute Ribbon headband -->
                                <path d="M 32,23 Q 50,15 68,23" fill="none" stroke="#FB7185" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </div>
                    <div class="pt-2 text-center font-display font-bold text-2xs text-muted-500 rotate-[-1.5deg]">
                        {{ \App\Models\Setting::get('author_name', 'Hana Chan') }} (Coder)
                    </div>
                </div>

                <!-- Starry details and caption -->
                <div class="space-y-1.5 max-w-[240px]">
                    <div class="flex items-center justify-center space-x-1.5 text-2xs font-bold text-peach-600 dark:text-peach-400">
                        <span>✨</span>
                        <span>Frontend & Cozy Life</span>
                        <span>✨</span>
                    </div>
                    <p class="text-3xs text-muted-400 leading-relaxed italic">
                        "{{ \App\Models\Setting::get('home_sticky_note', 'Lắng nghe tiếng mưa rơi, nhâm nhi cốc trà lofi và gõ từng dòng code lấp lánh.') }}"
                    </p>
                </div>
            </div>

            <!-- Central Metal Rings Binding (visible on desktop) -->
            <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-8 hidden md:flex flex-col justify-around py-6 z-30 pointer-events-none">
                @php
                    $rings = (int)\App\Models\Setting::get('diary_rings_count', 5);
                @endphp
                @for($i = 0; $i < $rings; $i++)
                    <div class="diary-ring-loop"></div>
                @endfor
            </div>

            <!-- Right Page: The Greeting Note & Diary Post -->
            <div class="diary-page diary-grid-paper p-6 md:p-8 flex flex-col justify-between space-y-6">
                
                <!-- Greeting Header Sticker -->
                <div class="relative inline-self-start z-10">
                    <!-- Tape sticker -->
                    <div class="absolute -top-3 left-4 w-12 h-3.5 bg-sakura-200/50 rotate-[6deg]"></div>
                    <span class="inline-block px-3.5 py-1 bg-sakura-50 text-sakura-600 dark:bg-muted-950 border border-sakura-200 dark:border-muted-855 rounded text-3xs font-bold rotate-[-1.5deg]">
                        Welcome to my blog
                    </span>
                </div>

                <!-- Main intro text -->
                <div class="space-y-4">
                    <h2 class="font-display font-black text-2xl md:text-3xl text-muted-800 dark:text-muted-100 leading-tight">
                        Mình là <span class="text-peach-600 dark:text-peach-400 underline decoration-wavy decoration-sakura-350">{{ \App\Models\Setting::get('author_name', 'Hana Chan') }}</span>, {{ \App\Models\Setting::get('home_featured_title', 'yêu code & lofi') }}.
                    </h2>
                    
                    <p class="text-xs md:text-sm text-muted-600 dark:text-muted-300 leading-relaxed">
                        {{ \App\Models\Setting::get('home_featured_subtitle', 'Chào mừng bạn ghé thăm tiệm trà nhỏ của mình! Đây là góc nhỏ bình yên nơi mình lưu giữ những dòng mã nguồn đầy cảm hứng, các bài review anime chữa lành tâm hồn, và nhật ký về một cuộc sống cozy mỗi ngày.') }}
                    </p>
                </div>

                <!-- Call to action tabs/buttons -->
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('blog.categories') }}" class="cozy-btn bg-peach-400 dark:bg-peach-600 text-white px-6 py-2.5">
                        <span>Khám phá bài viết</span>
                    </a>
                    <a href="{{ route('blog.contact') }}" class="cozy-btn-outline px-6 py-2.5">
                        <span>Nói chuyện cùng mình</span>
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- Featured Posts Carousel/Grid -->
    <section class="space-y-6">
        <div class="flex items-center space-x-3">
            <span class="text-2xl animate-float">⭐</span>
            <h2 class="font-display font-extrabold text-2xl text-muted-800 dark:text-muted-200">
                Bài Viết Nổi Bật
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featured as $post)
            <article class="cozy-card flex flex-col h-full group overflow-hidden">
                <!-- Cover Image -->
                <div class="h-48 overflow-hidden border-b border-peach-100 dark:border-muted-800 relative">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    <!-- Category Badge -->
                    <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1 rounded-full border border-peach-200/50 dark:border-muted-800 shadow-sm {{ $post->category['color'] }}">
                        {{ $post->category['name'] }}
                    </span>
                </div>

                <!-- Post details -->
                <div class="p-6 flex flex-col flex-grow space-y-3">
                    <div class="flex items-center space-x-2 text-xs text-muted-500 dark:text-muted-400">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        <span>{{ date('d/m/Y', strtotime($post->date)) }}</span>
                        <span>•</span>
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>{{ $post->read_time }}</span>
                    </div>

                    <h3 class="font-display font-bold text-lg text-muted-800 dark:text-muted-100 hover:text-peach-600 transition-colors group-hover:underline">
                        <a href="{{ route('blog.post', $post->slug) }}">{{ $post->title }}</a>
                    </h3>

                    <p class="text-sm text-muted-600 dark:text-muted-300 line-clamp-3 leading-relaxed flex-grow">
                        {{ $post->summary }}
                    </p>

                    <!-- Tags list -->
                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-peach-100 dark:border-muted-800">
                        @foreach($post->tags as $tag)
                        <span class="text-xs bg-peach-50 dark:bg-muted-950 px-2 py-0.5 rounded text-muted-500 hover:text-peach-600 dark:hover:text-peach-400 animate-wiggle-hover cursor-pointer">
                            #{{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </section>

    <!-- Main Content: Latest Posts & Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Latest Posts list -->
        <section class="lg:col-span-2 space-y-6">
            <div class="flex items-center space-x-3">
                <span class="text-2xl animate-float-delayed">🍵</span>
                <h2 class="font-display font-extrabold text-2xl text-muted-800 dark:text-muted-200">
                    Bài Viết Mới Nhất
                </h2>
            </div>

            <div class="space-y-6">
                @foreach($posts as $post)
                <article class="cozy-card flex flex-col sm:flex-row overflow-hidden group">
                    <!-- Thumbnail -->
                    <div class="sm:w-56 h-48 sm:h-auto overflow-hidden border-b sm:border-b-0 sm:border-r border-peach-100 dark:border-muted-800 relative flex-shrink-0">
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    </div>

                    <!-- Content Details -->
                    <div class="p-6 flex flex-col justify-between flex-grow space-y-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-muted-500 dark:text-muted-400">
                                <span class="font-bold px-2 py-0.5 rounded border border-peach-200/55 dark:border-muted-800 {{ $post->category['color'] }}">
                                    {{ $post->category['name'] }}
                                </span>
                                <span class="flex items-center space-x-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    <span>{{ date('d/m/Y', strtotime($post->date)) }}</span>
                                </span>
                                <span>•</span>
                                <span class="flex items-center space-x-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                    <span>{{ $post->read_time }}</span>
                                </span>
                            </div>

                            <h3 class="font-display font-bold text-lg md:text-xl text-muted-800 dark:text-muted-100 hover:text-peach-600 transition-colors group-hover:underline">
                                <a href="{{ route('blog.post', $post->slug) }}">{{ $post->title }}</a>
                            </h3>

                            <p class="text-sm text-muted-600 dark:text-muted-300 line-clamp-2 leading-relaxed">
                                {{ $post->summary }}
                            </p>
                        </div>

                        <!-- Footer elements -->
                        <div class="flex items-center justify-between pt-3 border-t border-peach-100 dark:border-muted-800 text-xs">
                            <div class="flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-full bg-peach-100 flex items-center justify-center border border-peach-200/50 dark:border-muted-800">🌸</span>
                                <span class="font-medium text-muted-700 dark:text-muted-300">{{ $post->author }}</span></span>
                            </div>
                            <a href="{{ route('blog.post', $post->slug) }}" class="font-display font-bold text-peach-600 dark:text-peach-400 hover:underline flex items-center space-x-1">
                                <span>Đọc bài</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- View More Button -->
            <div class="text-center pt-4">
                <a href="{{ route('blog.search') }}" class="cozy-btn-outline px-8 py-3 inline-block font-display font-bold">
                    Xem Tất Cả Bài Viết
                </a>
            </div>
        </section>

        <!-- Right: Cozy Sidebar -->
        <aside class="space-y-8">
            
            <!-- Profile Card -->
            <div class="cozy-card p-6 text-center space-y-4">
                <div class="relative w-24 h-24 mx-auto">
                    <span class="absolute -top-1 -right-1 text-xl animate-sparkle">⭐</span>
                    <div class="w-full h-full rounded-full overflow-hidden border border-peach-200 dark:border-muted-800 bg-white">
                        <svg viewBox="0 0 100 100" class="w-full h-full bg-peach-100">
                            <!-- Background Glow -->
                            <circle cx="50" cy="50" r="45" fill="#FFE4E6" opacity="0.6"/>
                            <!-- Hair back -->
                            <path d="M 20,60 Q 15,35 35,20 Q 50,15 65,20 Q 85,35 80,60" fill="#F97316" stroke="#4A3E3D" stroke-width="1.8"/>
                            <!-- Ears -->
                            <circle cx="23" cy="53" r="6" fill="#FEEBC8" stroke="#4A3E3D" stroke-width="1.5"/>
                            <circle cx="77" cy="53" r="6" fill="#FEEBC8" stroke="#4A3E3D" stroke-width="1.5"/>
                            <!-- Face -->
                            <path d="M 25,50 Q 25,80 50,80 Q 75,80 75,50 Z" fill="#FFF8EB" stroke="#4A3E3D" stroke-width="1.8"/>
                            <!-- Blushing cheeks -->
                            <circle cx="34" cy="62" r="5" fill="#FDA4AF" opacity="0.7"/>
                            <circle cx="66" cy="62" r="5" fill="#FDA4AF" opacity="0.7"/>
                            <!-- Eyes (Blinking animation built-in via CSS) -->
                            <ellipse cx="40" cy="52" rx="4.5" ry="6" fill="#4A3E3D" class="animate-blink origin-[40px_52px]"/>
                            <circle cx="42" cy="50" r="1.5" fill="#FFFFFF"/>
                            <ellipse cx="60" cy="52" rx="4.5" ry="6" fill="#4A3E3D" class="animate-blink origin-[60px_52px]"/>
                            <circle cx="62" cy="50" r="1.5" fill="#FFFFFF"/>
                            <!-- Mouth -->
                            <path d="M 46,65 Q 50,70 54,65" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                            <!-- Hair front bangs -->
                            <path d="M 20,40 Q 30,22 45,28 Q 50,15 55,28 Q 70,22 80,40 Q 82,50 78,55 Q 73,43 68,43 Q 63,40 50,42 Q 37,40 32,43 Q 27,43 22,55" fill="#F97316" stroke="#4A3E3D" stroke-width="1.8"/>
                            <!-- Headband Ribbon -->
                            <path d="M 32,23 Q 50,15 68,23" fill="none" stroke="#FB7185" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="font-display font-extrabold text-lg text-muted-800 dark:text-muted-200">Hana Chan</h4>
                    <p class="text-xs text-muted-500 dark:text-muted-400">Tác giả & Nhà thiết kế</p>
                </div>
                <p class="text-sm text-muted-600 dark:text-muted-300 leading-relaxed">
                    Một chú sâu nhỏ gõ phím yêu màu nước, cây cỏ và những bộ anime bình yên. Hy vọng bạn tìm thấy sự ấm áp tại đây!
                </p>
                <!-- Social links -->
                <div class="flex justify-center space-x-3 text-muted-500">
                    <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="github" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="twitter" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                </div>
            </div>

            <!-- Cute Categories List -->
            <div class="cozy-card p-6 space-y-4">
                <h4 class="font-display font-extrabold text-md text-muted-800 dark:text-muted-200 border-b border-peach-100 dark:border-muted-800 pb-2.5 flex items-center space-x-2">
                    <span>📂</span>
                    <span>Chuyên Mục Cute</span>
                </h4>
                <div class="flex flex-col space-y-2.5">
                    @foreach($categories as $cat)
                    <a href="{{ route('blog.category', $cat['slug']) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-peach-50 dark:hover:bg-muted-950 border border-transparent hover:border-peach-100 dark:hover:border-muted-850 transition-all group">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-sm shadow-sm group-hover:scale-110 transition-transform {{ $cat['color'] }}">
                                <i data-lucide="{{ $cat['icon'] }}" class="w-3.5 h-3.5"></i>
                            </span>
                            <span class="font-medium text-sm text-muted-700 dark:text-muted-300 group-hover:text-peach-600 transition-colors">
                                {{ $cat['name'] }}
                            </span>
                        </div>
                        <span class="text-xs font-bold text-muted-400 bg-peach-100 dark:bg-muted-800 px-2 py-0.5 rounded-full border border-peach-100 dark:border-muted-800">
                            {{ App\Services\BlogService::getPostsByCategory($cat['slug'])->count() }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Popular Tag Cloud -->
            <div class="cozy-card p-6 space-y-4">
                <h4 class="font-display font-extrabold text-md text-muted-800 dark:text-muted-200 border-b border-peach-100 dark:border-muted-800 pb-2.5 flex items-center space-x-2">
                    <span>🏷️</span>
                    <span>Tag Wiggle Cloud</span>
                </h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $t)
                    <a href="{{ route('blog.tag', $t['slug']) }}" class="text-xs bg-white dark:bg-muted-950 hover:bg-sakura-100 dark:hover:bg-sakura-900/30 text-muted-700 dark:text-muted-300 px-3 py-1.5 rounded-md border border-peach-100 dark:border-muted-850 shadow-sm transition-all animate-wiggle-hover">
                        #{{ $t['name'] }}
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Cozy Anime Clock & Weather Widget -->
            <div class="cozy-card p-6 space-y-4 relative overflow-hidden">
                <div class="flex items-center justify-between border-b border-peach-100 dark:border-muted-850 pb-3">
                    <h4 class="font-display font-extrabold text-sm text-muted-800 flex items-center space-x-2">
                        <span>🕰️</span>
                        <span>Góc Trà & Chill</span>
                    </h4>
                    <!-- Steaming tea cup drawing -->
                    <svg viewBox="0 0 60 50" class="w-12 h-10 flex-shrink-0 drop-shadow-sm">
                        <!-- Steam waves -->
                        <path d="M 22,18 Q 20,10 24,5 T 20,0" fill="none" stroke="#FB7185" stroke-width="1.5" stroke-linecap="round" class="steam-path-1"/>
                        <path d="M 30,18 Q 28,12 32,7 T 28,2" fill="none" stroke="#FACC15" stroke-width="1.5" stroke-linecap="round" class="steam-path-2"/>
                        <path d="M 38,18 Q 36,11 40,6 T 36,1" fill="none" stroke="#FDA4AF" stroke-width="1.5" stroke-linecap="round" class="steam-path-3"/>
                        <!-- Cup body -->
                        <path d="M 15,20 L 45,20 C 45,35 38,42 30,42 C 22,42 15,35 15,20 Z" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1.8"/>
                        <!-- Handle -->
                        <path d="M 15,23 C 8,23 8,33 15,33" fill="none" stroke="#4A3E3D" stroke-width="1.8"/>
                        <!-- Saucer plate -->
                        <path d="M 10,44 L 50,44" stroke="#4A3E3D" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>

                <!-- Clock details -->
                <div class="py-2.5 text-center bg-peach-50/50 rounded-lg border border-peach-100/50">
                    <div id="cozy-time" class="font-display font-black text-2xl text-peach-600 tracking-wider">00:00:00</div>
                    <div id="cozy-date" class="text-3xs text-muted-500 font-bold uppercase tracking-widest mt-0.5">ĐANG TẢI...</div>
                </div>

                <!-- Weather details -->
                <div class="flex items-center space-x-3 text-xs">
                    <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center text-xl bg-amber-100 rounded-lg">☀️</div>
                    <div class="flex-grow">
                        <p class="font-bold text-muted-700">Nắng ấm dịu dàng • 24°C</p>
                        <p class="text-3xs text-muted-500 mt-0.5">Thời tiết lý tưởng để thưởng trà & học code.</p>
                    </div>
                </div>
            </div>

            <!-- Cute Quote Box -->
            <div class="relative p-6 rounded-lg bg-sakura-50 dark:bg-sakura-950/20 border-2 border-dashed border-sakura-300 dark:border-sakura-800/50 text-center space-y-3">
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-peach-50 dark:bg-muted-950 px-3 font-display font-extrabold text-xs text-sakura-500">
                    Quote của Ngày 🌸
                </div>
                <p class="italic text-sm text-muted-700 dark:text-muted-300 leading-relaxed pt-2">
                    "{{ $quote }}"
                </p>
                <div class="text-xs text-sakura-400 font-bold">Hana Chan</div>
            </div>

            <!-- Cozy Handwritten Sticky Note Widget -->
            <div class="sticky-note p-6 space-y-3 transform rotate-[-2.5deg] select-none">
                <div class="absolute -top-3 left-1/3 washi-tape washi-tape-peach"></div>
                <div class="font-display font-extrabold text-xs text-amber-800 border-b border-amber-300/60 pb-1.5 flex items-center justify-between">
                    <span>📝 Note từ Hana</span>
                    <span class="text-3xs opacity-80">05 July</span>
                </div>
                <p class="text-xs text-amber-900 leading-relaxed font-medium italic">
                    "Chào bạn! Cảm ơn bạn đã ghé qua góc nhỏ của mình. Nơi đây không có các khuôn mẫu cứng nhắc, chỉ có những dòng code tự do và những mẩu chuyện anime ấm áp. Chúc bạn một ngày ngập tràn niềm vui nhé! 🌸"
                </p>
                <div class="text-right font-display font-extrabold text-2xs text-amber-800">— Hana Chan 🧸</div>
            </div>
        </aside>
    </div>

    <!-- Anime Cozy Gallery (Asymmetric Scrapbook style) -->
    <section class="space-y-6 pt-4">
        <div class="flex items-center space-x-3">
            <span class="text-2xl animate-bounce-soft">🖼️</span>
            <h2 class="font-display font-extrabold text-2xl text-muted-800 dark:text-muted-200">
                Góc Ảnh Ghibli & Chill (Scrapbook)
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 pt-4">
            @foreach($gallery as $index => $g)
            @php
                // Handcrafted tilts and tape offsets
                $tilt = ['rotate-[-2.5deg]', 'rotate-[1.8deg]', 'rotate-[-1.5deg]'][$index % 3];
                $tapeColor = ($index % 2 === 0) ? '' : 'washi-tape-peach';
                $tapePos = ($index % 3 === 0) ? '-top-3 -left-2 rotate-[-12deg]' : (($index % 3 === 1) ? '-top-3.5 -right-2.5 rotate-[15deg]' : '-top-3.5 left-1/3 rotate-[-5deg]');
            @endphp
            <div class="polaroid-frame group relative flex flex-col {{ $tilt }}">
                <!-- Decorative Washi Tape -->
                <div class="washi-tape {{ $tapeColor }} {{ $tapePos }}"></div>
                
                <!-- Polaroid Photo with Viewfinder hover brackets -->
                <div class="h-52 overflow-hidden viewfinder-container relative bg-muted-100 rounded-sm">
                    <!-- Brackets -->
                    <span class="viewfinder-bracket bracket-tl"></span>
                    <span class="viewfinder-bracket bracket-tr"></span>
                    <span class="viewfinder-bracket bracket-bl"></span>
                    <span class="viewfinder-bracket bracket-br"></span>
                    
                    <img src="{{ $g['url'] }}" alt="{{ $g['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-103" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <p class="text-3xs text-white leading-relaxed">{{ $g['desc'] }}</p>
                    </div>
                </div>
                
                <!-- Polaroid handwritten caption -->
                <div class="pt-3 pb-1 text-center">
                    <h4 class="font-display font-bold text-xs text-muted-600 dark:text-muted-400 rotate-[-1deg] tracking-wide">{{ $g['title'] }}</h4>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <script>
        function updateCozyTime() {
            const timeEl = document.getElementById('cozy-time');
            const dateEl = document.getElementById('cozy-date');
            if (!timeEl) return;

            const now = new Date();
            
            // Formatted Time
            const hrs = String(now.getHours()).padStart(2, '0');
            const mins = String(now.getMinutes()).padStart(2, '0');
            const secs = String(now.getSeconds()).padStart(2, '0');
            timeEl.textContent = `${hrs}:${mins}:${secs}`;
            
            // Formatted Date (Vietnamese)
            const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            if (dateEl) {
                dateEl.textContent = `${dayName}, ${day}/${month}/${year}`;
            }
        }
        setInterval(updateCozyTime, 1000);
        updateCozyTime(); // first call
    </script>
</div>
@endsection
