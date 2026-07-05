@extends('layouts.admin')

@section('title', 'Xem trước bài crawl')
@section('breadcrumb')
    <a href="{{ route('admin.crawler.index') }}" style="color:var(--text-muted);text-decoration:none;">Crawl bài viết</a>
    <span class="sep">/</span>
    <span class="current">Xem trước</span>
@endsection

@section('admin_content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

    <!-- Preview column -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="page-header" style="margin-bottom:0;">
            <h1 class="page-title">Xem trước bài viết đã trích xuất</h1>
            <p class="page-desc" style="word-break:break-all;">Nguồn: <a href="{{ $url }}" target="_blank" style="color:var(--primary);">{{ $url }}</a></p>
        </div>

        @if(!empty($parsed['moderation_reason']))
            <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);border-radius:6px;padding:10px 12px;font-size:12px;color:#4ADE80;">
                Kiểm duyệt OpenAI: {{ $parsed['moderation_reason'] }}
            </div>
        @endif

        <!-- Stats bar -->
        <div style="display:flex;gap:12px;">
            <div style="background:rgba(59,130,246,0.08);border:1px solid rgba(59,130,246,0.15);border-radius:6px;padding:8px 14px;font-size:12px;color:#60A5FA;">
                📝 {{ number_format($parsed['word_count']) }} từ · {{ $parsed['read_time'] }}
            </div>
            @if($parsed['image'])
            <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.15);border-radius:6px;padding:8px 14px;font-size:12px;color:#4ADE80;">
                🖼️ Tìm thấy ảnh đại diện
            </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Nội dung đã trích xuất</span>
                <div style="display:flex;gap:8px;">
                    <button onclick="copyContent()" class="btn btn-sm btn-blue">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                        Sao chép
                    </button>
                    <a href="{{ route('admin.crawler.index') }}" class="btn btn-sm">↩ Crawl URL khác</a>
                </div>
            </div>
            <div class="card-body">
                <!-- Title preview -->
                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em;">Tiêu đề</div>
                    <div style="font-size:18px;font-weight:700;color:var(--text);">{{ $parsed['title'] }}</div>
                </div>

                @if($parsed['summary'])
                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em;">Tóm tắt</div>
                    <div style="font-size:13px;color:var(--text-muted);line-height:1.6;">{{ $parsed['summary'] }}</div>
                </div>
                @endif

                @if($parsed['image'])
                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em;">Ảnh đại diện</div>
                    <img src="{{ $parsed['image'] }}" alt="Ảnh bài viết" style="width:100%;max-height:250px;object-fit:cover;border-radius:6px;border:1px solid var(--border);" onerror="this.style.display='none'">
                </div>
                @endif

                <!-- Content preview -->
                <div>
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.05em;">Nội dung</div>
                    <div id="content-preview" style="font-size:13px;color:var(--text);line-height:1.8;max-height:400px;overflow-y:auto;padding-right:8px;">
                        {!! $parsed['content'] !!}
                    </div>
                    <button onclick="toggleFullContent()" id="expand-btn" style="margin-top:10px;background:none;border:none;color:var(--primary);font-size:12px;cursor:pointer;padding:0;">
                        Xem toàn bộ nội dung ↓
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Import form sidebar -->
    <div>
        <div class="card" style="position:sticky;top:24px;">
            <div class="card-header"><span class="card-title">Nhập bài vào blog</span></div>
            <div class="card-body">
                <form action="{{ route('admin.crawler.import') }}" method="POST">
                    @csrf
                    <input type="hidden" name="source_url" value="{{ $url }}">
                    <input type="hidden" name="content" id="import-content" value="{{ htmlspecialchars($parsed['content']) }}">

                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tiêu đề <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ $parsed['title'] }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tóm tắt <span style="color:var(--danger);">*</span></label>
                            <textarea name="summary" class="form-control" rows="3" maxlength="500" required>{{ Str::limit($parsed['summary'] ?: strip_tags($parsed['content']), 300) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">URL ảnh</label>
                            <input type="url" name="image" class="form-control" value="{{ $parsed['image'] }}" placeholder="https://...">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Danh mục <span style="color:var(--danger);">*</span></label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Chọn danh mục...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Thẻ tag</label>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;padding:8px;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:6px;max-height:120px;overflow-y:auto;">
                                @foreach($tags as $tag)
                                <label style="display:flex;align-items:center;gap:4px;cursor:pointer;">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" style="accent-color:var(--primary);">
                                    <span style="font-size:11px;"># {{ $tag->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tác giả <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="author" class="form-control" value="{{ Auth::user()->name ?? '' }}" required>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="form-group">
                                <label class="form-label">Ngày đăng</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Thời gian đọc</label>
                                <input type="text" name="read_time" class="form-control" value="{{ $parsed['read_time'] }}" required>
                            </div>
                        </div>

                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:12px;">
                            <input type="checkbox" name="featured" value="1" style="accent-color:var(--warning);">
                            <span>Đánh dấu là bài nổi bật</span>
                        </label>

                        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Nhập bài vào blog
                        </button>

                        <p style="font-size:10px;color:var(--text-muted);text-align:center;margin:0;">Ghi nguồn sẽ được tự động thêm vào cuối bài</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let expanded = false;
function toggleFullContent() {
    const el = document.getElementById('content-preview');
    const btn = document.getElementById('expand-btn');
    if (!expanded) {
        el.style.maxHeight = 'none';
        btn.textContent = 'Thu gọn ↑';
        expanded = true;
    } else {
        el.style.maxHeight = '400px';
        btn.textContent = 'Xem toàn bộ nội dung ↓';
        expanded = false;
    }
}

function copyContent() {
    const content = document.getElementById('content-preview').innerText;
    navigator.clipboard.writeText(content).then(() => {
        const btn = event.target.closest('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '✓ Đã sao chép';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}
</script>
@endsection
