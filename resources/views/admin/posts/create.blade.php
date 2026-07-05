@extends('layouts.admin')

@section('title', 'Đăng bài mới')
@section('breadcrumb')
    <a href="{{ route('admin.posts.index') }}" style="color:var(--text-muted);text-decoration:none;">Bài viết</a>
    <span class="sep">/</span>
    <span class="current">Đăng bài mới</span>
@endsection

@section('admin_content')
<div style="max-width:none;width:100%;">
    <div class="page-header" style="margin-bottom:20px;">
        <h1 class="page-title">Đăng bài viết mới</h1>
        <p class="page-desc">Điền đầy đủ thông tin để xuất bản bài viết lên website</p>
    </div>

    <form action="{{ route('admin.posts.store') }}" method="POST">
        @csrf

        @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:20px;align-items:start;">
            <!-- Main column -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><span class="card-title">Nội dung bài viết</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tiêu đề bài viết <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tiêu đề bài viết..." value="{{ old('title') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tóm tắt <span style="color:var(--danger);">*</span></label>
                            <textarea name="summary" class="form-control" placeholder="Mô tả ngắn gọn về bài viết (tối đa 500 ký tự)..." rows="3" maxlength="500" required>{{ old('summary') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nội dung <span style="color:var(--danger);">*</span></label>
                            <textarea name="content" id="post-content" class="form-control" placeholder="Viết nội dung bài viết tại đây... (hỗ trợ HTML)" rows="20" required>{{ old('content') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar column -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><span class="card-title">Xuất bản</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Ngày đăng <span style="color:var(--danger);">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tác giả <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="author" class="form-control" placeholder="Tên tác giả" value="{{ old('author', Auth::user()->name ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thời gian đọc <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="read_time" class="form-control" placeholder="Ví dụ: 5 phút đọc" value="{{ old('read_time', '5 phút đọc') }}" required>
                        </div>
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);border-radius:6px;">
                            <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }} style="width:16px;height:16px;accent-color:var(--warning);">
                            <div>
                                <div style="font-size:13px;font-weight:600;color:var(--text);">Bài viết nổi bật</div>
                                <div style="font-size:11px;color:var(--text-muted);">Hiển thị ở vị trí đặc biệt trên trang chủ</div>
                            </div>
                        </label>
                        <div style="display:flex;gap:8px;padding-top:4px;">
                            <a href="{{ route('admin.posts.index') }}" class="btn" style="flex:1;justify-content:center;">Hủy</a>
                            <button type="submit" class="btn-primary" style="flex:1;justify-content:center;">Đăng bài</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Phân loại</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Danh mục <span style="color:var(--danger);">*</span></label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Chọn danh mục...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thẻ tag</label>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:6px;max-height:160px;overflow-y:auto;">
                                @foreach($tags as $tag)
                                <label style="display:flex;align-items:center;gap:5px;cursor:pointer;">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                    <span style="font-size:12px;color:var(--text);"># {{ $tag->name }}</span>
                                </label>
                                @endforeach
                                @if($tags->isEmpty())
                                    <span style="font-size:12px;color:var(--text-muted);">Chưa có thẻ tag nào. <a href="{{ route('admin.tags.index') }}" style="color:var(--primary);">Tạo thẻ →</a></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Ảnh đại diện</span></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">URL ảnh</label>
                            <input type="url" name="image" class="form-control" placeholder="https://..." value="{{ old('image') }}" id="image-url-input">
                            <span style="font-size:11px;color:var(--text-muted);margin-top:4px;">Nhập URL ảnh từ internet (Unsplash, v.v.)</span>
                        </div>
                        <div id="img-preview" style="margin-top:10px;display:none;">
                            <img id="img-preview-el" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:6px;border:1px solid var(--border);" alt="Xem trước ảnh">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.ClassicEditor && document.querySelector('#post-content')) {
        ClassicEditor.create(document.querySelector('#post-content'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'blockQuote', 'insertTable', '|',
                'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                'undo', 'redo'
            ]
        }).then(function (editor) {
            const editable = editor.ui.view.editable.element;
            const root = editor.sourceElement && editor.sourceElement.parentElement;
            if (root) {
                root.style.width = '100%';
                root.style.maxWidth = 'none';
            }
            const container = editable.closest('.ck-editor');
            if (container) {
                container.style.width = '100%';
                container.style.maxWidth = 'none';
            }
            const toolbar = document.querySelector('.ck-toolbar');
            if (toolbar) {
                toolbar.style.width = '100%';
                toolbar.style.maxWidth = 'none';
            }
            if (editable.parentElement) {
                editable.parentElement.style.width = '100%';
                editable.parentElement.style.maxWidth = 'none';
            }
            editable.style.minHeight = '520px';
            editable.style.maxHeight = '75vh';
            editable.style.width = '100%';
            editable.style.maxWidth = 'none';
            editable.style.overflowY = 'auto';
        }).catch(function (error) {
            console.error(error);
        });
    }
});

// Image URL preview
document.getElementById('image-url-input').addEventListener('input', function() {
    const url = this.value.trim();
    const preview = document.getElementById('img-preview');
    const img = document.getElementById('img-preview-el');
    if (url) {
        img.src = url;
        preview.style.display = 'block';
        img.onerror = () => { preview.style.display = 'none'; };
    } else {
        preview.style.display = 'none';
    }
});
</script>
@endsection

