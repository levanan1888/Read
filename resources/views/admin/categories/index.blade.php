@extends('layouts.admin')

@section('title', 'Danh mục')
@section('breadcrumb')<span class="current">Danh mục</span>@endsection

@section('admin_content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

    <!-- Categories list -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="page-header" style="margin-bottom:0;">
            <h1 class="page-title">Quản lý danh mục</h1>
            <p class="page-desc">{{ $categories->count() }} danh mục · {{ $categories->sum('posts_count') }} bài viết tổng cộng</p>
        </div>

        <div class="card" style="overflow:hidden;">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Mô tả</th>
                            <th>Số bài</th>
                            <th style="text-align:right;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:10px;height:10px;border-radius:50%;background:{{ $category->raw_color ?? '#3B82F6' }};flex-shrink:0;"></div>
                                    <span style="font-weight:500;">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td>
                                <code style="font-size:11px;color:var(--text-muted);background:rgba(255,255,255,0.04);padding:2px 6px;border-radius:4px;">{{ $category->slug }}</code>
                            </td>
                            <td style="font-size:12px;color:var(--text-muted);max-width:200px;">
                                {{ $category->description ? Str::limit($category->description, 60) : '—' }}
                            </td>
                            <td>
                                <span class="badge badge-blue">{{ $category->posts_count }} bài</span>
                            </td>
                            <td>
                                <div style="display:flex;justify-content:flex-end;gap:6px;">
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" data-confirm="Xóa danh mục '{{ $category->name }}'? Các bài viết trong danh mục này sẽ không còn danh mục.">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>
                                    <p>Chưa có danh mục nào. Tạo danh mục đầu tiên →</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create form -->
    <div>
        <div class="card" style="position:sticky;top:24px;">
            <div class="card-header"><span class="card-title">Thêm danh mục mới</span></div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tên danh mục <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Ví dụ: Anime, Lập trình..." value="{{ old('name') }}" required>
                            @error('name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mô tả</label>
                            <textarea name="description" class="form-control" placeholder="Mô tả ngắn về danh mục này..." rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Màu đại diện</label>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <input type="color" name="raw_color" id="color-picker" value="{{ old('raw_color', '#3B82F6') }}" style="width:40px;height:34px;padding:2px;background:none;border:1px solid var(--border);border-radius:6px;cursor:pointer;">
                                <input type="text" name="color" id="color-class" class="form-control" placeholder="CSS class (tùy chọn)" value="{{ old('color') }}" style="flex:1;">
                            </div>
                            <span style="font-size:11px;color:var(--text-muted);">Chọn màu để phân biệt danh mục</span>
                        </div>

                        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Thêm danh mục
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
