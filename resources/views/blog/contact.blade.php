@extends('layouts.app')

@section('title', 'Gửi Tin Nhắn Cho Hana | Hana Chan')
@section('meta_description', 'Gửi thư liên hệ, câu hỏi, đề xuất hợp tác hoặc đơn giản là chia sẻ những mẩu chuyện dễ thương cùng Hana nhé.')

@section('content')
<div class="space-y-12 max-w-4xl mx-auto">
    
    <!-- Title Page Header -->
    <div class="text-center space-y-3">
        <h1 class="font-display font-black text-2xl md:text-3xl text-muted-800 dark:text-muted-100">
            Hộp Thư Đào Ngọt
        </h1>
        <p class="text-sm text-muted-500 dark:text-muted-400 max-w-md mx-auto leading-relaxed">
            Bạn có câu hỏi lập trình, muốn thảo luận anime hay đơn giản là chia sẻ tách trà ngon? Hãy gửi tin nhắn cho Hana nhé!
        </p>
    </div>

    <!-- Alert Success Notification if redirected -->
    @if(session('success'))
    <div class="cozy-card p-5 bg-sakura-100 dark:bg-sakura-900/30 text-sakura-700 dark:text-sakura-300 border border-sakura-200/50 flex items-start max-w-2xl mx-auto shadow-sm">
        <p class="text-xs font-semibold leading-relaxed">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Main Grid: Form & Info Card -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
        
        <!-- Left: Form pane -->
        <div class="md:col-span-3 cozy-card p-6 md:p-8 bg-white dark:bg-muted-900 space-y-6">
            <h2 class="font-display font-extrabold text-lg text-muted-800 dark:text-muted-200">
                Gửi Tin Nhắn Xinh Xắn
            </h2>

            <form action="{{ route('blog.contact.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Tên của bạn</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Tên dễ thương của bạn..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
                    @error('name') <span class="text-3xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Địa chỉ Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" placeholder="Email để Hana phản hồi..." class="w-full text-xs px-3.5 py-3 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">
                    @error('email') <span class="text-3xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-muted-700 dark:text-muted-300">Tin nhắn muốn gửi</label>
                    <textarea name="message" rows="5" required placeholder="Gõ tin nhắn ấm áp của bạn tại đây nha..." class="w-full text-xs p-3.5 rounded-lg border border-peach-200 dark:border-muted-800 bg-white dark:bg-muted-950 focus:outline-none focus:ring-2 focus:ring-peach-300 transition-all">{{ old('message') }}</textarea>
                    @error('message') <span class="text-3xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="cozy-btn w-full font-display font-bold text-xs py-3 flex items-center justify-center">
                    <span>Gửi tin nhắn thư</span>
                </button>
            </form>
        </div>

        <!-- Right: Information & FAQ -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Contact Card -->
            <div class="cozy-card p-6 bg-white dark:bg-muted-900 space-y-4">
                <h3 class="font-display font-extrabold text-md text-muted-800 dark:text-muted-200">Thông Tin Liên Hệ</h3>
                <p class="text-xs text-muted-600 dark:text-muted-400 leading-relaxed">
                    Hana thường trực tuyến vào các buổi tối muộn (vừa nghe nhạc lofi vừa viết code). Bạn cũng có thể nhắn tin qua các mạng xã hội nha!
                </p>
                <div class="space-y-2.5 text-xs">
                    <div class="flex items-center space-x-2 text-muted-600 dark:text-muted-300">
                        <i data-lucide="mail" class="w-4 h-4 text-peach-500 flex-shrink-0"></i>
                        <span>hello@hanachan.me</span>
                    </div>
                    <div class="flex items-center space-x-2 text-muted-600 dark:text-muted-300">
                        <i data-lucide="map-pin" class="w-4 h-4 text-peach-500 flex-shrink-0"></i>
                        <span>Tokyo, Nhật Bản 🇯🇵</span>
                    </div>
                </div>
            </div>

            <!-- FAQ Mini Accordion -->
            <div class="cozy-card p-6 bg-white dark:bg-muted-900 space-y-4">
                <h3 class="font-display font-extrabold text-md text-muted-800 dark:text-muted-200">Giải Đáp Nho Nhỏ</h3>
                
                <div class="space-y-3.5">
                    
                    <!-- FAQ 1 -->
                    <div class="space-y-1">
                        <button onclick="toggleFaq(1)" class="w-full text-left font-display font-bold text-xs text-muted-800 dark:text-muted-200 flex items-center justify-between hover:text-peach-600">
                            <span>Hana có nhận vẽ commission không?</span>
                            <i id="faq-icon-1" data-lucide="chevron-down" class="w-3.5 h-3.5 text-muted-400"></i>
                        </button>
                        <p id="faq-ans-1" class="hidden text-3xs text-muted-500 leading-relaxed pt-1 pl-1 border-l-2 border-peach-100">
                            Hiện tại mình chỉ vẽ vui vẽ linh tinh cho bạn bè thôi nè, chưa có mở commission chuyên nghiệp đâu nha!
                        </p>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="space-y-1">
                        <button onclick="toggleFaq(2)" class="w-full text-left font-display font-bold text-xs text-muted-800 dark:text-muted-200 flex items-center justify-between hover:text-peach-600">
                            <span>Blog này được code bằng gì thế?</span>
                            <i id="faq-icon-2" data-lucide="chevron-down" class="w-3.5 h-3.5 text-muted-400"></i>
                        </button>
                        <p id="faq-ans-2" class="hidden text-3xs text-muted-500 leading-relaxed pt-1 pl-1 border-l-2 border-peach-100">
                            Blog này sử dụng Laravel làm backend kết hợp Blade templates, được tạo kiểu xinh xắn bằng Tailwind CSS v4 cực kỳ nhanh nhẹn!
                        </p>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="space-y-1">
                        <button onclick="toggleFaq(3)" class="w-full text-left font-display font-bold text-xs text-muted-800 dark:text-muted-200 flex items-center justify-between hover:text-peach-600">
                            <span>Thời gian phản hồi mail là bao lâu?</span>
                            <i id="faq-icon-3" data-lucide="chevron-down" class="w-3.5 h-3.5 text-muted-400"></i>
                        </button>
                        <p id="faq-ans-3" class="hidden text-3xs text-muted-500 leading-relaxed pt-1 pl-1 border-l-2 border-peach-100">
                            Mình cố gắng check hộp thư mỗi ngày và phản hồi các bạn trong vòng 24 - 48 giờ làm việc nhé!
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<script>
    function toggleFaq(id) {
        const ans = document.getElementById(`faq-ans-${id}`);
        const icon = document.getElementById(`faq-icon-${id}`);
        
        ans.classList.toggle('hidden');
        if (ans.classList.contains('hidden')) {
            icon.style.transform = 'rotate(0deg)';
        } else {
            icon.style.transform = 'rotate(180deg)';
        }
    }
</script>
@endsection
