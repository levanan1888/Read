@extends('layouts.admin')

@section('title', 'Crawl bài viết')
@section('breadcrumb')<span class="current">Crawl bài viết</span>@endsection

@section('admin_content')
<div style="max-width:700px;">
    <div class="page-header" style="margin-bottom:20px;">
        <h1 class="page-title">Crawl bài viết từ web</h1>
        <p class="page-desc">Nhập URL của bài viết từ trang khác — hệ thống sẽ tự động trích xuất nội dung để nhập vào blog</p>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Nhập URL bài viết</span>
        </div>
        <div class="card-body">
            @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:16px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
            @endif

            <form action="{{ route('admin.crawler.fetch') }}" method="POST">
                @csrf
                <div style="display:flex;flex-direction:column;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">URL bài viết <span style="color:var(--danger);">*</span></label>
                        <input type="url" name="url" id="crawl-url" class="form-control" 
                               placeholder="https://example.com/bai-viet-hay" 
                               value="{{ old('url') }}"
                               required autofocus>
                        <span style="font-size:11px;color:var(--text-muted);">Hỗ trợ hầu hết các trang tin tức, blog, Medium, Viblo, v.v.</span>
                    </div>

                    <div style="background:rgba(59,130,246,0.06);border:1px solid rgba(59,130,246,0.15);border-radius:8px;padding:14px;">
                        <div style="font-size:12px;font-weight:600;color:#60A5FA;margin-bottom:8px;">Hệ thống sẽ tự động trích xuất:</div>
                        <ul style="margin:0;padding:0 0 0 20px;display:flex;flex-direction:column;gap:4px;">
                            <li style="font-size:12px;color:var(--text-muted);">Tiêu đề bài viết (từ og:title hoặc h1)</li>
                            <li style="font-size:12px;color:var(--text-muted);">Mô tả tóm tắt (từ og:description hoặc meta description)</li>
                            <li style="font-size:12px;color:var(--text-muted);">Ảnh đại diện (từ og:image)</li>
                            <li style="font-size:12px;color:var(--text-muted);">Nội dung chính của bài (từ article, main, hoặc các thẻ nội dung)</li>
                            <li style="font-size:12px;color:var(--text-muted);">Thời gian đọc ước tính</li>
                            <li style="font-size:12px;color:var(--text-muted);">Kiểm duyệt nội dung qua OpenAI trước khi cho nhập bài</li>
                        </ul>
                    </div>

                    <div style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);border-radius:8px;padding:12px;font-size:12px;color:#FCD34D;">
                        ⚠️ <strong>Lưu ý bản quyền:</strong> Chỉ sử dụng tính năng này cho nội dung bạn được phép đăng lại, hoặc trích dẫn với ghi nguồn đầy đủ.
                    </div>

                    <button type="submit" id="fetch-btn" class="btn-primary" style="width:100%;justify-content:center;gap:8px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                        <span id="fetch-btn-text">Tải và phân tích bài viết</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick examples -->
    <div style="margin-top:16px;">
        <p style="font-size:11px;color:var(--text-muted);margin-bottom:8px;">Thử với các nguồn phổ biến:</p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @foreach(['viblo.asia', 'dev.to', 'medium.com', 'vnexpress.net', 'toidicodedao.com'] as $site)
            <span style="font-size:11px;background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:4px;padding:3px 8px;color:var(--text-muted);">{{ $site }}</span>
            @endforeach
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <div class="card-header">
            <span class="card-title">Nguồn đề xuất mới nhất</span>
        </div>
        <div class="card-body">
            @php
                $groupedSources = collect($sources)->groupBy('topic');
            @endphp
            @foreach($groupedSources as $topic => $items)
                <div style="margin-bottom:16px;">
                    <div style="font-size:12px;font-weight:600;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.04em;">
                        {{ $topic === 'tech' ? 'Công nghệ' : 'Anime' }}
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($items as $item)
                            <button type="button" class="btn btn-sm btn-blue" style="justify-content:flex-start;text-align:left;white-space:normal;" data-crawl-url="{{ $item['url'] }}">
                                <span style="display:block;">
                                    <strong>{{ $item['title'] }}</strong><br>
                                    <span style="font-size:11px;opacity:.8;">{{ $item['source'] }} · {{ $item['url'] }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('fetch-btn');
    const text = document.getElementById('fetch-btn-text');
    btn.disabled = true;
    btn.style.opacity = '0.7';
    text.textContent = 'Đang tải trang...';
});

document.querySelectorAll('[data-crawl-url]').forEach(function(button) {
    button.addEventListener('click', function() {
        const input = document.getElementById('crawl-url');
        input.value = this.getAttribute('data-crawl-url');
        input.focus();
    });
});
</script>
@endsection
