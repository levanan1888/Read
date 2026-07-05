<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Primary SEO Metadata -->
    <title>@yield('title', \App\Models\Setting::get('site_title', 'Hana Chan | Anime Cozy Blog'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('site_description', 'Chào mừng bạn đến với góc nhỏ của Hana - Nơi chia sẻ về lập trình frontend, cảm nhận anime chữa lành và những mẩu chuyện cozy life ngọt ngào.'))">
    <meta name="keywords" content="blog cá nhân, anime cozy, frontend developer, ghibli review, thiết kế UI, chibi art, laravel blog">
    <meta name="author" content="{{ \App\Models\Setting::get('author_name', 'Hana Chan') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ request()->url() }}">
    @if($ga4 = \App\Models\Setting::get('ga4_measurement_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $ga4 }}');
    </script>
    @endif
    @if($gtm = \App\Models\Setting::get('gtm_id'))
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
    </script>
    <script async src="https://www.googletagmanager.com/gtm.js?id={{ $gtm }}"></script>
    @endif
    @if($verification = \App\Models\Setting::get('meta_verification'))
    <meta name="google-site-verification" content="{{ $verification }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', \App\Models\Setting::get('site_title', 'Hana Chan | Anime Cozy Blog'))">
    <meta property="og:description" content="@yield('meta_description', \App\Models\Setting::get('site_description', 'Chào mừng bạn đến với góc nhỏ của Hana - Nơi chia sẻ về lập trình frontend, cảm nhận anime chữa lành và những mẩu chuyện cozy life ngọt ngào.'))">
    <meta property="og:image" content="@yield('og_image', url('/images/og_default.webp'))">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="{{ \App\Models\Setting::get('site_name', 'Hana Chan') }}'s Cozy Blog">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Hana Chan | Anime Cozy Blog')">
    <meta name="twitter:description" content="@yield('meta_description', 'Chào mừng bạn đến với góc nhỏ của Hana - Nơi chia sẻ về lập trình frontend, cảm nhận anime chữa lành và những mẩu chuyện cozy life ngọt ngào.')">
    <meta name="twitter:image" content="@yield('og_image', url('/images/og_default.webp'))">

    <!-- Feed & Sitemap links -->
    <link rel="alternate" type="application/rss+xml" title="Hana's Cozy Blog RSS Feed" href="{{ route('blog.feed') }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('blog.sitemap') }}">

    <!-- Google Fonts Inter & Plus Jakarta Sans preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..900&family=Plus+Jakarta+Sans:wght@400..855&display=swap" rel="stylesheet">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Clear any previously saved dark theme preference -->
    <script>
        document.documentElement.classList.remove('dark');
        localStorage.removeItem('theme');
    </script>
</head>
<body class="min-full flex flex-col antialiased bg-peach-50 text-muted-800 font-sans selection:bg-sakura-200">

    <!-- Loading Mascot Overlay -->
    <div id="loader" class="fixed inset-0 z-100 flex flex-col items-center justify-center bg-peach-50 dark:bg-muted-950 transition-opacity duration-500">
        <div class="relative flex flex-col items-center">
            <!-- Animated Custom Cute Chibi Mascot SVG -->
            <div class="w-32 h-32 animate-float">
                <svg viewBox="0 0 100 100" class="w-full h-full">
                    <!-- Bunny Ears -->
                    <ellipse cx="35" cy="20" rx="8" ry="20" fill="#FDA4AF" transform="rotate(-15 35 20)" stroke="#4A3E3D" stroke-width="1.8"/>
                    <ellipse cx="35" cy="22" rx="4" ry="14" fill="#FFE4E6" transform="rotate(-15 35 20)"/>
                    <ellipse cx="65" cy="20" rx="8" ry="20" fill="#FDA4AF" transform="rotate(15 65 20)" stroke="#4A3E3D" stroke-width="1.8"/>
                    <ellipse cx="65" cy="22" rx="4" ry="14" fill="#FFE4E6" transform="rotate(15 65 20)"/>
                    
                    <!-- Head -->
                    <circle cx="50" cy="55" r="28" fill="#FFFBF5" stroke="#4A3E3D" stroke-width="1.8"/>
                    
                    <!-- Cheeks -->
                    <circle cx="33" cy="62" r="5" fill="#FECDD3" opacity="0.8"/>
                    <circle cx="67" cy="62" r="5" fill="#FECDD3" opacity="0.8"/>
                    
                    <!-- Eyes (Blinking animation built-in via CSS) -->
                    <ellipse cx="40" cy="55" rx="3" ry="4" fill="#4A3E3D" class="animate-blink origin-[40px_55px]"/>
                    <ellipse cx="60" cy="55" rx="3" ry="4" fill="#4A3E3D" class="animate-blink origin-[60px_55px]"/>
                    
                    <!-- Mouth -->
                    <path d="M 47,60 Q 50,63 53,60" fill="none" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                    
                    <!-- Sakura Flower on Head -->
                    <path d="M 68,40 Q 72,36 74,40 Q 78,41 74,45 Q 73,49 69,46 Q 65,47 67,42 Q 64,38 68,40 Z" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1"/>
                    <circle cx="70" cy="42" r="1.5" fill="#FACC15"/>
                </svg>
            </div>
            <!-- Loading Text -->
            <p class="mt-4 font-display font-bold text-lg text-peach-600 dark:text-peach-400 tracking-wider animate-pulse-soft">
                Đang pha trà lofi...
            </p>
        </div>
    </div>

    <!-- Sakura Petals Container -->
    <div class="sakura-container"></div>



    <!-- Japanese wind chime (Furin) decoration -->
    <div class="fixed right-6 top-20 z-40 w-10 h-28 hidden lg:block select-none pointer-events-none">
        <svg viewBox="0 0 40 100" class="w-full h-full drop-shadow-sm">
            <!-- Chime String -->
            <line x1="20" y1="0" x2="20" y2="30" stroke="#4A3E3D" stroke-width="1.2"/>
            <!-- Glass Bowl -->
            <g class="animate-furin">
                <path d="M 10,35 A 10,10 0 0,1 30,35 L 32,45 A 2,2 0 0,1 30,47 L 10,47 A 2,2 0 0,1 8,45 Z" fill="#FFE4E6" fill-opacity="0.85" stroke="#4A3E3D" stroke-width="1.5"/>
                <!-- Striker -->
                <circle cx="20" cy="45" r="2.5" fill="#FACC15" stroke="#4A3E3D" stroke-width="1"/>
                <line x1="20" y1="47" x2="20" y2="60" stroke="#4A3E3D" stroke-width="1"/>
                <!-- Tanzaku Paper strip -->
                <g class="animate-furin-strip" style="transform-origin: 20px 60px;">
                    <rect x="17" y="60" width="6" height="30" rx="1" fill="#FFFDF9" stroke="#4A3E3D" stroke-width="1"/>
                    <circle cx="20" cy="70" r="1.5" fill="#FDA4AF"/>
                    <line x1="20" y1="90" x2="20" y2="95" stroke="#4A3E3D" stroke-width="0.8"/>
                </g>
            </g>
        </svg>
    </div>

    <!-- Header Section -->
    <header class="sticky top-0 z-45 bg-[#FFFDF9] dark:bg-muted-950 border-b border-peach-100 dark:border-muted-900 transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            
            <!-- Train Ticket Deco Sticker (Japanese Metro style) stuck diagonally -->
            <div class="absolute -bottom-2 right-40 w-24 h-12 hidden lg:block rotate-12 z-30 select-none opacity-85 shadow hover:-rotate-12 transition-transform duration-500 pointer-events-auto">
                <svg viewBox="0 0 100 50" class="w-full h-full bg-[#FFE4E6] border border-[#FDA4AF] rounded">
                    <!-- Dashed ticket boundary -->
                    <rect x="2" y="2" width="96" height="46" fill="none" stroke="#FB7185" stroke-width="0.8" stroke-dasharray="2 1.5"/>
                    <!-- Train icon / Ticket punch circle -->
                    <circle cx="6" cy="25" r="3" fill="#FFE4E6" stroke="#FB7185" stroke-width="0.8"/>
                    <circle cx="94" cy="25" r="3" fill="#FFE4E6" stroke="#FB7185" stroke-width="0.8"/>
                    <!-- Japanese Metro text -->
                    <text x="14" y="16" font-family="'Figtree', sans-serif" font-size="6" font-weight="900" fill="#E11D48">TOKYO METRO</text>
                    <text x="14" y="28" font-family="'Figtree', sans-serif" font-size="8" font-weight="900" fill="#4A3E3D">片道 160円</text>
                    <text x="14" y="38" font-family="'Figtree', sans-serif" font-size="5" fill="#FDA4AF">HANA LINE COZY</text>
                    <!-- Barcode drawing -->
                    <line x1="72" y1="12" x2="72" y2="38" stroke="#3B2F2F" stroke-width="1"/>
                    <line x1="75" y1="12" x2="75" y2="38" stroke="#3B2F2F" stroke-width="0.5"/>
                    <line x1="78" y1="12" x2="78" y2="38" stroke="#3B2F2F" stroke-width="1.5"/>
                    <line x1="81" y1="12" x2="81" y2="38" stroke="#3B2F2F" stroke-width="0.8"/>
                    <line x1="84" y1="12" x2="84" y2="38" stroke="#3B2F2F" stroke-width="1.2"/>
                </svg>
            </div>

            <div class="flex items-center justify-between h-18">
                
                <!-- Logo -->
                <a href="{{ route('blog.home') }}" class="flex items-center space-x-2.5 group">
                    <span class="text-3xl animate-bounce-soft">🌸</span>
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-xl text-peach-600 dark:text-peach-400 tracking-wide group-hover:text-sakura-500 transition-colors">
                            {{ \App\Models\Setting::get('site_name', 'Hana') }}'s Corner
                        </span>
                        <span class="text-xs font-medium text-muted-500 dark:text-muted-400">Cozy Anime Developer</span>
                    </div>
                </a>

                <!-- Desktop Nav Navigation -->
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('blog.home') }}" class="font-display font-bold text-muted-700 dark:text-muted-200 hover:text-peach-600 dark:hover:text-peach-400 nav-link-animated {{ request()->routeIs('blog.home') ? 'text-peach-600 dark:text-peach-400' : '' }}">Trang Chủ</a>
                    <a href="{{ route('blog.categories') }}" class="font-display font-bold text-muted-700 dark:text-muted-200 hover:text-peach-600 dark:hover:text-peach-400 nav-link-animated {{ request()->routeIs('blog.categories') || request()->routeIs('blog.category') ? 'text-peach-600 dark:text-peach-400' : '' }}">Danh Mục</a>
                    <a href="{{ route('blog.contact') }}" class="font-display font-bold text-muted-700 dark:text-muted-200 hover:text-peach-600 dark:hover:text-peach-400 nav-link-animated {{ request()->routeIs('blog.contact') ? 'text-peach-600 dark:text-peach-400' : '' }}">Liên Hệ</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="font-display font-bold text-peach-650 dark:text-peach-400 nav-link-animated">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="font-display font-bold text-muted-450 hover:text-red-500 transition-colors text-xs cursor-pointer">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-display font-bold text-muted-600 hover:text-peach-600 nav-link-animated">Đăng nhập</a>
                    @endauth
                </nav>

                <!-- Tools & Interactive buttons (Theme toggle, Search, Mobile menu trigger) -->
                <div class="flex items-center space-x-3">
                    
                    <!-- Search Icon Trigger -->
                    <a href="{{ route('blog.search') }}" class="p-2 rounded-xl text-muted-600 dark:text-muted-300 hover:bg-peach-100 dark:hover:bg-muted-900 transition-colors" title="Tìm kiếm bài viết">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </a>

                    <!-- Mobile Menu Trigger Button -->
                    <button id="mobile-menu-btn" class="md:hidden p-2 rounded-xl text-muted-600 hover:bg-peach-100 transition-colors">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-cream-50 dark:bg-muted-900 border-b border-peach-100 dark:border-muted-800 transition-all duration-300">
            <div class="px-4 pt-2 pb-4 space-y-2">
                <a href="{{ route('blog.home') }}" class="block px-3 py-2.5 rounded-xl font-display font-bold text-muted-700 dark:text-muted-200 hover:bg-peach-100 dark:hover:bg-muted-800 {{ request()->routeIs('blog.home') ? 'bg-peach-100 text-peach-600 dark:bg-muted-800 dark:text-peach-400' : '' }}">Trang Chủ</a>
                <a href="{{ route('blog.categories') }}" class="block px-3 py-2.5 rounded-xl font-display font-bold text-muted-700 dark:text-muted-200 hover:bg-peach-100 dark:hover:bg-muted-800 {{ request()->routeIs('blog.categories') ? 'bg-peach-100 text-peach-600 dark:bg-muted-800 dark:text-peach-400' : '' }}">Danh Mục</a>
                <a href="{{ route('blog.contact') }}" class="block px-3 py-2.5 rounded-xl font-display font-bold text-muted-700 dark:text-muted-200 hover:bg-peach-100 dark:hover:bg-muted-800 {{ request()->routeIs('blog.contact') ? 'bg-peach-100 text-peach-600 dark:bg-muted-800 dark:text-peach-400' : '' }}">Liên Hệ</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl font-display font-bold text-peach-600 dark:text-peach-400 hover:bg-peach-100">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="block w-full">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2.5 rounded-xl font-display font-bold text-muted-500 hover:bg-red-50">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2.5 rounded-xl font-display font-bold text-muted-600 hover:bg-peach-100">Đăng nhập</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content wrapper -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto bg-cream-100 dark:bg-muted-900 border-t-4 border-dashed border-peach-200 dark:border-muted-800 py-10 transition-colors">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8 text-center md:text-left">
                
                <!-- Brand details -->
                <div class="flex flex-col space-y-3">
                    <div class="flex items-center justify-center md:justify-start space-x-2">
                        <span class="text-2xl">🧸</span>
                        <span class="font-display font-extrabold text-lg text-peach-700 dark:text-peach-400">Hana's Cozy Corner</span>
                    </div>
                    <p class="text-sm text-muted-500 dark:text-muted-400 leading-relaxed">
                        Nơi nhâm nhi tách trà ấm, lắng nghe nhạc lofi và cùng đắm chìm vào thế giới anime, code dạo lung linh sắc màu.
                    </p>
                </div>

                <!-- Navigation Links quick list -->
                <div class="flex flex-col space-y-2">
                    <span class="font-display font-bold text-muted-800 dark:text-muted-200 text-md">Góc Lối Tắt</span>
                    <div class="flex flex-col space-y-1.5 text-sm text-muted-500 dark:text-muted-400">
                        <a href="{{ route('blog.home') }}" class="hover:text-peach-600 dark:hover:text-peach-400">Trang chủ</a>
                        <a href="{{ route('blog.categories') }}" class="hover:text-peach-600 dark:hover:text-peach-400">Danh mục</a>
                        <a href="{{ route('blog.contact') }}" class="hover:text-peach-600 dark:hover:text-peach-400">Liên hệ</a>
                    </div>
                </div>

                <!-- Small details & feed links -->
                <div class="flex flex-col space-y-3">
                    <span class="font-display font-bold text-muted-800 dark:text-muted-200 text-md">Kết Nối & Cập Nhật</span>
                    <p class="text-xs text-muted-500 dark:text-muted-400 leading-relaxed">
                        Đăng ký theo dõi RSS để nhận bài viết mới nhất ngay trên trình đọc tin của bạn!
                    </p>
                    <div class="flex items-center justify-center md:justify-start space-x-3 text-sm">
                        <a href="{{ route('blog.feed') }}" class="flex items-center space-x-1.5 text-peach-600 dark:text-peach-400 hover:underline">
                            <i data-lucide="rss" class="w-4 h-4"></i>
                            <span>RSS Feed</span>
                        </a>
                        <span class="text-muted-300 dark:text-muted-700">|</span>
                        <a href="{{ route('blog.sitemap') }}" class="flex items-center space-x-1.5 text-peach-600 dark:text-peach-400 hover:underline">
                            <i data-lucide="map" class="w-4 h-4"></i>
                            <span>Sitemap.xml</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Heart Note & Copyright details -->
            <div class="border-t border-peach-200/55 dark:border-muted-800 pt-6 text-center text-xs text-muted-500 dark:text-muted-400">
                <p class="flex items-center justify-center space-x-1.5">
                    <span>Được thêu dệt bằng</span>
                    <span class="text-sakura-500 animate-pulse text-sm">❤️</span>
                    <span>và Laravel bởi {{ \App\Models\Setting::get('footer_credit', 'Hana Chan & Antores') }}. © 2026.</span>
                </p>
                <p class="mt-1 font-display opacity-75">Cầu chúc thế giới của bạn luôn lấp lánh ánh sao ấm áp! 🌟</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-6 right-6 z-40 w-11 h-11 bg-sakura-300 hover:bg-sakura-400 text-white flex items-center justify-center rounded-full border border-peach-200 shadow-md transform translate-y-24 opacity-0 transition-all duration-300 hover:scale-110 active:scale-95 animate-bounce-soft" title="Lên trên cùng">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Init Lucide Icons
        lucide.createIcons();

        // Loader Fading
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.classList.add('opacity-0');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        });



        // Mobile Menu Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Back to top behavior
        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTop.classList.remove('translate-y-24', 'opacity-0');
                backToTop.classList.add('translate-y-0', 'opacity-100');
            } else {
                backToTop.classList.remove('translate-y-0', 'opacity-100');
                backToTop.classList.add('translate-y-24', 'opacity-0');
            }
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Sakura Petal Spawner Script
        function createSakuras() {
            const container = document.querySelector('.sakura-container');
            if (!container) return;
            const maxPetals = 16;
            for (let i = 0; i < maxPetals; i++) {
                const petal = document.createElement('div');
                petal.classList.add('sakura-petal');
                
                const size = Math.random() * 10 + 6; // 6px to 16px
                const left = Math.random() * 100; // 0% to 100%
                const delay = Math.random() * 12; // 0s to 12s
                const duration = Math.random() * 8 + 8; // 8s to 16s
                
                petal.style.width = `${size}px`;
                petal.style.height = `${size}px`;
                petal.style.left = `${left}%`;
                petal.style.top = `-${size}px`;
                petal.style.animationDelay = `${delay}s`;
                petal.style.animationDuration = `${duration}s`;
                petal.style.opacity = Math.random() * 0.5 + 0.3;
                
                // Add soft rotation
                petal.style.transform = `rotate(${Math.random() * 360}deg)`;
                
                container.appendChild(petal);
            }
        }
        createSakuras();

        // Shinkai-style Zen Water Ripple Click effect
        document.addEventListener('click', (e) => {
            const ripple = document.createElement('div');
            ripple.classList.add('water-ripple');
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            document.body.appendChild(ripple);
            
            // Clean up ripple element after animation finishes
            setTimeout(() => {
                ripple.remove();
            }, 800);
        });


    </script>
</body>
</html>
