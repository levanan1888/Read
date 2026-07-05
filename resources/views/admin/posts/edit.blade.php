@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')
@section('breadcrumb')
    <a href="{{ route('admin.posts.index') }}" style="color:var(--text-muted);text-decoration:none;">Bài viết</a>
    <span class="sep">/</span>
    <span class="current">Chỉnh sửa</span>
@endsection

@section('admin_content')
<div style="max-width:none;width:100%;">
    <div class="page-header" style="margin-bottom:20px;">
        <h1 class="page-title">Chỉnh sửa bài viết</h1>
        <p class="page-desc" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:600px;">{{ $post->title }}</p>
    </div>

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST">
        @csrf

        @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:20px;align-items:start;">
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><span class="card-title">Nội dung bài viết</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tiêu đề <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tóm tắt <span style="color:var(--danger);">*</span></label>
                            <textarea name="summary" class="form-control" rows="3" maxlength="500" required>{{ old('summary', $post->summary) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nội dung <span style="color:var(--danger);">*</span></label>
                            <textarea name="content" id="post-content" class="form-control" rows="20" required>{{ old('content', $post->content) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><span class="card-title">Xuất bản</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Ngày đăng <span style="color:var(--danger);">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $post->date) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tác giả <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="author" class="form-control" value="{{ old('author', $post->author) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thời gian đọc <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="read_time" class="form-control" value="{{ old('read_time', $post->read_time) }}" required>
                        </div>
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);border-radius:6px;">
                            <input type="checkbox" name="featured" value="1" {{ old('featured', $post->featured) ? 'checked' : '' }} style="width:16px;height:16px;accent-color:var(--warning);">
                            <div>
                                <div style="font-size:13px;font-weight:600;">Bài nổi bật</div>
                                <div style="font-size:11px;color:var(--text-muted);">Hiển thị đặc biệt trên trang chủ</div>
                            </div>
                        </label>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('admin.posts.index') }}" class="btn" style="flex:1;justify-content:center;">Hủy</a>
                            <button type="submit" class="btn-primary" style="flex:1;justify-content:center;">Lưu thay đổi</button>
                        </div>
                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;" data-confirm="Xóa vĩnh viễn bài '{{ $post->title }}'?">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                Xóa bài viết này
                            </button>
                        </form>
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
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thẻ tag</label>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:6px;max-height:160px;overflow-y:auto;">
                                @foreach($tags as $tag)
                                <label style="display:flex;align-items:center;gap:5px;cursor:pointer;">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $postTagIds)) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                    <span style="font-size:12px;"># {{ $tag->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Ảnh đại diện</span></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">URL ảnh</label>
                            <input type="url" name="image" id="image-url-input" class="form-control" placeholder="https://..." value="{{ old('image', $post->image) }}">
                        </div>
                        <div id="img-preview" style="margin-top:10px;{{ $post->image ? '' : 'display:none;' }}">
                            <img id="img-preview-el" src="{{ $post->image }}" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:6px;border:1px solid var(--border);" alt="">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Thông tin</span></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:8px;">
                        <div style="display:flex;justify-content:space-between;font-size:12px;">
                            <span style="color:var(--text-muted);">Tạo lúc</span>
                            <span>{{ $post->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:12px;">
                            <span style="color:var(--text-muted);">Cập nhật</span>
                            <span>{{ $post->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:12px;">
                            <span style="color:var(--text-muted);">Slug</span>
                            <span style="font-family:monospace;font-size:11px;color:var(--text-muted);">{{ $post->slug }}</span>
                        </div>
                        <a href="{{ route('blog.post', $post->slug) }}" target="_blank" class="btn btn-sm btn-blue" style="width:100%;justify-content:center;margin-top:4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            Xem bài viết trên web
                        </a>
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
