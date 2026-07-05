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

            <form id="crawler-form" action="{{ route('admin.crawler.fetch') }}" method="POST">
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

    <div id="ajax-preview" class="card" style="margin-top:20px;display:none;">
        <div class="card-header">
            <span class="card-title">Xem trước nhanh</span>
            <span id="ajax-status" style="font-size:12px;color:var(--text-muted);">Đang xử lý...</span>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
            <div id="ajax-error" style="display:none;background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);border-radius:8px;padding:10px 12px;color:#FCA5A5;font-size:12px;"></div>
            <div id="ajax-meta" style="display:none;gap:8px;flex-wrap:wrap;align-items:center;"></div>
            <div id="ajax-title" style="font-size:18px;font-weight:700;"></div>
            <div id="ajax-summary" style="font-size:13px;color:var(--text-muted);line-height:1.6;"></div>
            <div id="ajax-source-url" style="font-size:12px;color:var(--text-muted);display:none;"></div>
            <img id="ajax-image" src="" alt="" style="display:none;width:100%;max-height:280px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
            <div id="ajax-content" style="font-size:13px;line-height:1.8;max-height:420px;overflow:auto;"></div>
            <form id="ajax-import-form" action="{{ route('admin.crawler.import') }}" method="POST" style="display:none;">
                @csrf
                <input type="hidden" name="source_url" id="import-source-url">
                <input type="hidden" name="content" id="import-content">
                <input type="hidden" name="title" id="import-title">
                <input type="hidden" name="summary" id="import-summary">
                <input type="hidden" name="image" id="import-image">
                <input type="hidden" name="read_time" id="import-read-time">
                <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                <input type="hidden" name="author" value="{{ Auth::user()->name ?? '' }}">
                <input type="hidden" name="category_id" id="import-category-id">
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($categories as $cat)
                        <button type="button" class="btn btn-sm btn-blue category-pick" data-category-id="{{ $cat->id }}">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="form-group" style="margin-top:12px;">
                    <label class="form-label">Tags</label>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach($tags as $tag)
                            <label style="display:flex;align-items:center;gap:4px;">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                                <span style="font-size:11px;">#{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;justify-content:center;margin-top:12px;">Nhập bài vào blog</button>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('[data-crawl-url]').forEach(function(button) {
    button.addEventListener('click', function() {
        const input = document.getElementById('crawl-url');
        input.value = this.getAttribute('data-crawl-url');
        input.focus();
    });
});

document.getElementById('crawler-form').addEventListener('submit', async function(event) {
    event.preventDefault();

    const form = event.currentTarget;
    const btn = document.getElementById('fetch-btn');
    const text = document.getElementById('fetch-btn-text');
    const preview = document.getElementById('ajax-preview');
    const errorBox = document.getElementById('ajax-error');
    const statusText = document.getElementById('ajax-status');

    btn.disabled = true;
    btn.style.opacity = '0.7';
    text.textContent = 'Đang crawl...';
    preview.style.display = 'block';
    preview.querySelectorAll('.ajax-moderation-reason').forEach(function(node) { node.remove(); });
    errorBox.style.display = 'none';
    statusText.textContent = 'Đang lấy dữ liệu và dịch...';

    const response = await fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        },
        body: new URLSearchParams(new FormData(form)).toString(),
    });

    const payload = await response.json();
    if (!response.ok || !payload.success) {
        errorBox.textContent = payload.message || 'Có lỗi xảy ra khi crawl.';
        errorBox.style.display = 'block';
        statusText.textContent = 'Thất bại';
    } else {
        const data = payload.data;
        document.getElementById('ajax-title').textContent = data.title || '';
        document.getElementById('ajax-summary').textContent = data.summary || '';
        document.getElementById('ajax-content').innerHTML = data.content || '';
        document.getElementById('ajax-meta').style.display = 'flex';
        document.getElementById('ajax-meta').innerHTML = `
            <span class="badge badge-gray">${data.word_count ?? 0} từ</span>
            <span class="badge badge-gray">${data.read_time || ''}</span>
        `;
        document.getElementById('ajax-source-url').textContent = data.url || '';
        document.getElementById('ajax-source-url').style.display = data.url ? 'block' : 'none';
        document.getElementById('import-source-url').value = data.url || '';
        document.getElementById('import-title').value = data.title || '';
        document.getElementById('import-summary').value = data.summary || '';
        document.getElementById('import-content').value = data.content || '';
        document.getElementById('import-image').value = data.image || '';
        document.getElementById('import-read-time').value = data.read_time || '';
        document.getElementById('ajax-import-form').style.display = 'block';
        if (data.image) {
            const img = document.getElementById('ajax-image');
            img.src = data.image;
            img.style.display = 'block';
        }
        statusText.textContent = 'Sẵn sàng nhập bài';
        if (data.moderation_reason) {
            const reason = document.createElement('div');
            reason.className = 'ajax-moderation-reason';
            reason.style.cssText = 'font-size:12px;color:#4ADE80;background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);border-radius:8px;padding:8px 10px;';
            reason.textContent = 'OpenAI: ' + data.moderation_reason;
            preview.appendChild(reason);
        }
    }

    btn.disabled = false;
    btn.style.opacity = '1';
    text.textContent = 'Tải và phân tích bài viết';
});

document.querySelectorAll('.category-pick').forEach(function(button) {
    button.addEventListener('click', function() {
        document.getElementById('import-category-id').value = this.getAttribute('data-category-id');
    });
});
</script>
@endsection
