@extends('layouts.app')

@section('title', $post->title . ' | Hana Chan')
@section('meta_description', $post->summary)
@section('og_image', $post->image)

@section('content')
<!-- Reading Progress Bar -->
<div class="fixed top-18 left-0 right-0 h-1 z-49 bg-peach-100 dark:bg-muted-800">
    <div id="reading-progress" class="h-full bg-sakura-400 w-0 transition-all duration-75"></div>
</div>

<div class="space-y-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex items-center space-x-2 text-xs text-muted-500 dark:text-muted-400 font-medium">
        <a href="{{ route('blog.home') }}" class="hover:text-peach-600">Trang chủ</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
        <a href="{{ route('blog.category', $post->category['slug']) }}" class="hover:text-peach-600">{{ $post->category['name'] }}</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
        <span class="text-muted-800 dark:text-muted-300 truncate max-w-xs">{{ $post->title }}</span>
    </nav>

    <!-- Main Grid: Content & Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Post Content -->
        <article class="lg:col-span-2 space-y-8">
            
            <div class="cozy-card overflow-hidden bg-white dark:bg-muted-900">
                <!-- Cover Image -->
                <div class="h-64 md:h-96 overflow-hidden relative">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-xs font-bold px-3 py-1 rounded-full border border-peach-200/50 dark:border-muted-800 shadow-sm {{ $post->category['color'] }}">
                        {{ $post->category['name'] }}
                    </span>
                </div>

                <!-- Shared padding body for title + metadata + content + next/prev nav -->
                <div class="p-6 md:p-8 space-y-6">
                    
                    <!-- Metadata info -->
                    <div class="flex flex-wrap items-center gap-4 text-xs text-muted-500 dark:text-muted-400 border-b border-peach-100 dark:border-muted-800 pb-4">
                        <span class="flex items-center space-x-1.5">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>{{ date('d/m/Y', strtotime($post->date)) }}</span>
                        </span>
                        <span class="flex items-center space-x-1.5">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                            <span>Thời gian đọc: {{ $post->read_time }}</span>
                        </span>
                        <span class="flex items-center space-x-1.5">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Bởi {{ $post->author }}</span>
                        </span>
                    </div>

                    <!-- Post Title -->
                    <h1 class="font-display font-extrabold text-2xl md:text-3xl lg:text-4xl text-muted-800 dark:text-muted-100 leading-snug">
                        {{ $post->title }}
                    </h1>

                    @if(!empty($post->source_url))
                    <div class="rounded-lg border border-peach-100 dark:border-muted-800 bg-peach-50/70 dark:bg-muted-950/40 p-4">
                        <div class="text-xs font-bold text-muted-600 dark:text-muted-300 mb-1">Nguồn bài viết</div>
                        <a href="{{ $post->source_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-peach-600 dark:text-peach-400 hover:underline break-all">
                            {{ $post->source_url }}
                        </a>
                    </div>
                    @endif

                    <!-- Table of Contents -->
                    @if(count($headings) > 0)
                    <div class="p-4 rounded-lg bg-peach-50 dark:bg-muted-950 border border-peach-100/70 dark:border-muted-850 space-y-3">
                        <span class="font-display font-bold text-sm text-peach-700 dark:text-peach-400 flex items-center space-x-1.5">
                            <i data-lucide="list" class="w-4 h-4"></i>
                            <span>Mục lục bài viết</span>
                        </span>
                        <ul class="space-y-1.5 text-xs text-muted-600 dark:text-muted-300">
                            @foreach($headings as $index => $heading)
                            <li>
                                <a href="#heading-{{ $index + 1 }}" class="hover:text-peach-600 hover:underline flex items-start space-x-1">
                                    <span class="text-peach-500">🌸</span>
                                    <span>{{ $heading }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Post Content Area -->
                    <div class="prose prose-peach max-w-none dark:prose-invert prose-headings:font-display prose-headings:font-extrabold prose-h3:text-peach-600 dark:prose-h3:text-peach-400 prose-blockquote:border-l-4 prose-blockquote:border-sakura-300 dark:prose-blockquote:border-sakura-800 prose-blockquote:bg-sakura-50/50 dark:prose-blockquote:bg-sakura-900/10 prose-blockquote:p-4 prose-blockquote:rounded-r-xl prose-blockquote:italic prose-a:text-peach-500 hover:prose-a:underline font-normal text-muted-800 dark:text-muted-200 leading-relaxed text-base space-y-6">
                        {!! $post->content !!}
                    </div>

                    <!-- Post Tags -->
                    <div class="flex flex-wrap gap-2 pt-6 border-t border-peach-100 dark:border-muted-800">
                        @foreach($post->tags as $tag)
                        <a href="{{ route('blog.tag', $tag) }}" class="text-xs bg-peach-50 dark:bg-muted-950 text-muted-600 dark:text-muted-400 px-3 py-1 rounded-md border border-peach-100 dark:border-muted-850 hover:bg-peach-100 dark:hover:bg-muted-900 transition-all animate-wiggle-hover">
                            #{{ $tag }}
                        </a>
                        @endforeach
                    </div>

                    <!-- Sharing Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-peach-100 dark:border-muted-800 text-xs pb-2">
                        <span class="font-bold text-muted-500 dark:text-muted-400">Chia sẻ bài viết:</span>
                        <div class="flex space-x-2 text-muted-500">
                            <button onclick="alert('Đã sao chép liên kết vào Clipboard 🌸!')" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850" title="Copy Link"><i data-lucide="copy" class="w-3.5 h-3.5"></i></button>
                            <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="facebook" class="w-3.5 h-3.5"></i></a>
                            <a href="#" class="p-2 rounded-lg bg-peach-50 dark:bg-muted-950 hover:text-peach-600 transition-colors border border-peach-100/50 dark:border-muted-850"><i data-lucide="twitter" class="w-3.5 h-3.5"></i></a>
                        </div>
                    </div>

                    <!-- Next & Previous Posts (Integrated navigation with thumbnails) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 border-t border-peach-100 dark:border-muted-800 pt-6 mt-6">
                        <!-- Previous Post Link -->
                        <div class="pr-0 sm:pr-4 pb-4 sm:pb-0 flex items-center justify-start">
                            @if($prevPost)
                            <a href="{{ route('blog.post', $prevPost->slug) }}" class="flex items-center space-x-3 group w-full text-left">
                                <!-- Thumbnail -->
                                <img src="{{ $prevPost->image }}" alt="{{ $prevPost->title }}" class="w-14 h-11 object-cover rounded border border-peach-100/70 group-hover:border-peach-300 transition-colors flex-shrink-0">
                                <div class="overflow-hidden">
                                    <span class="text-3xs text-muted-400 font-bold block tracking-wider uppercase">← BÀI TRƯỚC</span>
                                    <span class="text-xs font-bold text-muted-700 dark:text-muted-300 line-clamp-1 group-hover:text-peach-600 transition-colors">{{ $prevPost->title }}</span>
                                </div>
                            </a>
                            @endif
                        </div>

                        <!-- Next Post Link -->
                        <div class="pl-0 sm:pl-4 pt-4 sm:pt-0 border-t sm:border-t-0 sm:border-l border-peach-100 dark:border-muted-800 flex items-center justify-end">
                            @if($nextPost)
                            <a href="{{ route('blog.post', $nextPost->slug) }}" class="flex items-center justify-between space-x-3 group w-full text-right">
                                <div class="overflow-hidden flex-1">
                                    <span class="text-3xs text-muted-400 font-bold block tracking-wider uppercase">BÀI TIẾP THEO →</span>
                                    <span class="text-xs font-bold text-muted-700 dark:text-muted-300 line-clamp-1 group-hover:text-peach-600 transition-colors">{{ $nextPost->title }}</span>
                                </div>
                                <!-- Thumbnail -->
                                <img src="{{ $nextPost->image }}" alt="{{ $nextPost->title }}" class="w-14 h-11 object-cover rounded border border-peach-100/70 group-hover:border-peach-300 transition-colors flex-shrink-0">
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="cozy-card p-6 md:p-8 bg-white dark:bg-muted-900 space-y-6">
                <h3 class="font-display font-extrabold text-xl text-muted-800 dark:text-muted-200 flex items-center space-x-2">
                    <span>💬</span>
                    <span>Bình luận ({{ count($comments) }})</span>
                </h3>

                <!-- Comments List -->
                <div class="space-y-6">
                    @foreach($comments as $comment)
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3 p-3 rounded-lg bg-peach-50/50 dark:bg-muted-950/30 border border-peach-100 dark:border-muted-800/40">
                            <!-- Mascot Character Avatar symbol -->
                            <span class="w-9 h-9 rounded-full bg-white dark:bg-muted-900 border border-peach-100 dark:border-muted-850 flex items-center justify-center text-lg select-none">
                                {{ $comment->avatar }}
                            </span>
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-display font-bold text-sm text-muted-800 dark:text-muted-200">{{ $comment->name }}</span>
                                    <span class="text-2xs text-muted-400">{{ $comment->date }}</span>
                                </div>
                                <p class="text-xs text-muted-600 dark:text-muted-300 leading-relaxed">{{ $comment->content }}</p>
                            </div>
                        </div>

                        <!-- Replies -->
                        @foreach($comment->replies as $reply)
                        <div class="flex items-start space-x-3 pl-8">
                            <span class="w-8 h-8 rounded-full bg-white dark:bg-muted-900 border border-peach-100 dark:border-muted-850 flex items-center justify-center text-md select-none">
                                {{ $reply->avatar }}
                            </span>
                            <div class="flex-grow p-3 rounded-lg bg-sakura-50/50 dark:bg-sakura-900/10 border border-sakura-100 dark:border-sakura-800/40 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-display font-bold text-xs text-sakura-600 dark:text-sakura-400">{{ $reply->name }} <span class="text-2xs font-normal text-muted-400 bg-sakura-100 dark:bg-sakura-900/40 px-1.5 py-0.5 rounded ml-1">Admin</span></span>
                                    <span class="text-2xs text-muted-400">{{ $reply->date }}</span>
                                </div>
                                <p class="text-xs text-muted-600 dark:text-muted-300 leading-relaxed">{{ $reply->content }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>

                <!-- Comment Form -->
                <div class="pt-6 border-t border-peach-100 dark:border-muted-800 space-y-4">
                    <span class="font-display font-bold text-sm text-muted-800 dark:text-muted-200 block">Viết Bình Luận Của Bạn</span>
                    
                    @if(\App\Models\Setting::get('enable_comments', '1') == '1')
                        @if(session('comment_success'))
                        <div class="p-4 rounded-lg bg-sakura-50 border border-sakura-100 text-xs text-sakura-700">
                            {{ session('comment_success') }}
                        </div>
                        @endif

                        <div id="comment-success" class="hidden p-4 rounded-lg bg-sakura-50 border border-sakura-100 text-xs text-sakura-700"></div>
                        <form id="comment-form" action="{{ route('blog.comment.submit', $post->slug) }}" method="POST" class="space-y-3.5">
                            @csrf
                            <div id="comment-error" class="hidden p-4 rounded-lg bg-rose-50 border border-rose-100 text-xs text-rose-700"></div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <input type="text" name="name" placeholder="Tên của bạn..." required class="text-xs px-3.5 py-2.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
                                <input type="email" name="email" placeholder="Email (không công khai)..." required class="text-xs px-3.5 py-2.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
                            </div>
                            <textarea name="content" rows="4" placeholder="Nội dung bình luận dễ thương của bạn ở đây nha..." required class="w-full text-xs p-3.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all"></textarea>
                            <button type="submit" id="comment-submit" class="cozy-btn font-display font-bold text-xs px-6 py-2.5">
                                <span>Gửi Bình Luận</span>
                            </button>
                        </form>
                    @else
                        <div class="p-4 rounded-lg bg-peach-50 border border-peach-100 text-xs text-muted-500 italic text-center">
                            Chức năng bình luận hiện đã tạm khóa bởi quản trị viên.
                        </div>
                    @endif
                </div>
            </div>

        </article>

        <!-- Right: Post Sidebar -->
        <aside class="space-y-8">
            
            <!-- Mini Profile Card -->
            <div class="cozy-card p-6 text-center space-y-4">
                <div class="relative w-20 h-20 mx-auto">
                    <div class="w-full h-full rounded-full overflow-hidden border border-peach-200 dark:border-muted-850 bg-white shadow-sm">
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
                            <ellipse cx="60" cy="52" rx="4.5" ry="6" fill="#4A3E3D" class="animate-blink origin-[60px_52px]"/>
                            <!-- Mouth -->
                            <path d="M 46,65 Q 50,70 54,65" fill="#FDA4AF" stroke="#4A3E3D" stroke-width="1.5" stroke-linecap="round"/>
                            <!-- Hair front bangs -->
                            <path d="M 20,40 Q 30,22 45,28 Q 50,15 55,28 Q 70,22 80,40 Q 82,50 78,55" fill="#F97316" stroke="#4A3E3D" stroke-width="1.8"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="font-display font-extrabold text-md text-muted-800 dark:text-muted-200">Hana Chan</h4>
                    <p class="text-2xs text-muted-500">Frontend Dev & Blogger</p>
                </div>
                <p class="text-xs text-muted-600 dark:text-muted-300 leading-relaxed">
                    Chào bạn! Mình viết blog này để chia sẻ những điều nhỏ bé lấp lánh trong cuộc sống. Cảm ơn bạn vì đã ghé đọc nhé!
                </p>
            </div>

            <!-- Related Posts -->
            <div class="cozy-card p-6 space-y-4">
                <h4 class="font-display font-extrabold text-sm text-muted-800 dark:text-muted-200 border-b border-peach-100 dark:border-muted-800 pb-2.5">
                    📖 Bài viết liên quan
                </h4>
                <div class="flex flex-col space-y-3.5">
                    @forelse($related as $p)
                    <a href="{{ route('blog.post', $p->slug) }}" class="flex items-center space-x-2.5 group">
                        <img src="{{ $p->image }}" alt="{{ $p->title }}" class="w-14 h-12 rounded-lg object-cover border border-peach-100 dark:border-muted-850 flex-shrink-0">
                        <div class="overflow-hidden">
                            <span class="font-display font-bold text-xs text-muted-700 dark:text-muted-300 group-hover:text-peach-600 line-clamp-2 transition-colors">{{ $p->title }}</span>
                            <span class="text-3xs text-muted-400 block mt-0.5">{{ date('d/m/Y', strtotime($p->date)) }}</span>
                        </div>
                    </a>
                    @empty
                    <p class="text-xs text-muted-400">Không có bài viết liên quan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Cute Quote Box -->
            <div class="p-6 rounded-2xl bg-sakura-50 dark:bg-sakura-950/20 border-2 border-dashed border-sakura-300 dark:border-sakura-800/50 text-center space-y-3">
                <p class="italic text-xs text-muted-700 dark:text-muted-300 leading-relaxed">
                    "{{ $quote }}"
                </p>
                <div class="text-3xs text-sakura-400 font-bold">- Hana Chan</div>
            </div>

        </aside>
    </div>
</div>

<script>
    // Reading progress calculation
    window.addEventListener('scroll', () => {
        const bar = document.getElementById('reading-progress');
        if (!bar) return;
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (totalHeight <= 0) return;
        const progress = (window.scrollY / totalHeight) * 100;
        bar.style.width = `${progress}%`;
    });

    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            const submitButton = document.getElementById('comment-submit');
            const successBox = document.getElementById('comment-success');
            const errorBox = document.getElementById('comment-error');

            successBox.classList.add('hidden');
            errorBox.classList.add('hidden');
            submitButton.disabled = true;
            submitButton.style.opacity = '0.7';

            try {
                const response = await fetch(commentForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': commentForm.querySelector('input[name="_token"]').value,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: new FormData(commentForm),
                });

                const payload = await response.json();

                if (!response.ok) {
                    const errors = payload.errors ? Object.values(payload.errors).flat() : [];
                    errorBox.textContent = errors.length ? errors.join(' ') : (payload.message || 'Gửi bình luận thất bại.');
                    errorBox.classList.remove('hidden');
                    return;
                }

                commentForm.reset();
                successBox.textContent = payload.message || 'Bình luận đã được gửi và đang chờ duyệt.';
                successBox.classList.remove('hidden');
            } catch (error) {
                errorBox.textContent = 'Có lỗi khi gửi bình luận. Vui lòng thử lại.';
                errorBox.classList.remove('hidden');
            } finally {
                submitButton.disabled = false;
                submitButton.style.opacity = '1';
            }
        });
    }
</script>
@endsection
