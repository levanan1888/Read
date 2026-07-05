@extends('layouts.admin')

@section('title', 'Bài viết')
@section('breadcrumb')<span class="current">Quản lý bài viết</span>@endsection

@section('admin_content')
<div style="display:flex;flex-direction:column;gap:16px;">

    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0;">
        <div>
            <h1 class="page-title">Quản lý bài viết</h1>
            <p class="page-desc">{{ $posts->count() }} bài viết trong hệ thống</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Đăng bài mới
        </a>
    </div>

    <!-- Filters bar -->
    <div class="card" style="padding:12px 16px;">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:6px;padding:0 12px;height:34px;flex:1;min-width:200px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="post-search" placeholder="Tìm theo tiêu đề, tác giả..." style="background:none;border:none;outline:none;color:var(--text);font-size:13px;width:100%;">
            </div>
            <select id="filter-category" style="background:var(--card);border:1px solid var(--border);border-radius:6px;padding:7px 12px;color:var(--text);font-size:13px;outline:none;cursor:pointer;">
                <option value="">Tất cả danh mục</option>
                @foreach(\App\Models\Category::all() as $cat)
                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select id="filter-featured" style="background:var(--card);border:1px solid var(--border);border-radius:6px;padding:7px 12px;color:var(--text);font-size:13px;outline:none;cursor:pointer;">
                <option value="">Tất cả loại</option>
                <option value="featured">Bài nổi bật</option>
                <option value="normal">Bài thường</option>
            </select>
        </div>
    </div>

    <!-- Posts table -->
    <div class="card" style="overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="data-table" id="posts-table">
                <thead>
                    <tr>
                        <th style="width:40px;"></th>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Tác giả</th>
                        <th>Thời gian đọc</th>
                        <th>Nổi bật</th>
                        <th>Ngày đăng</th>
                        <th style="text-align:right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="posts-tbody">
                    @forelse($posts as $post)
                    <tr class="post-row" 
                        data-title="{{ strtolower($post->title) }}" 
                        data-author="{{ strtolower($post->author) }}"
                        data-category="{{ $post->category->name ?? '' }}"
                        data-featured="{{ $post->featured ? 'featured' : 'normal' }}">
                        <td>
                            @if($post->image)
                                <img src="{{ $post->image }}" alt="" style="width:36px;height:36px;object-fit:cover;border-radius:4px;border:1px solid var(--border);">
                            @else
                                <div style="width:36px;height:36px;background:var(--surface);border-radius:4px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="max-width:280px;">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" style="color:var(--text);text-decoration:none;font-weight:500;font-size:13px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $post->title }}">
                                    {{ $post->title }}
                                </a>
                                <span style="font-size:11px;color:var(--text-muted);">{{ Str::limit($post->summary, 60) }}</span>
                            </div>
                        </td>
                        <td>
                            @if($post->category)
                                <span class="badge badge-blue">{{ $post->category->name }}</span>
                            @else
                                <span style="color:var(--text-muted);font-size:12px;">—</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--text-muted);">{{ $post->author }}</td>
                        <td style="font-size:12px;color:var(--text-muted);">{{ $post->read_time }}</td>
                        <td>
                            @if($post->featured)
                                <span class="badge badge-yellow">⭐ Nổi bật</span>
                            @else
                                <span style="color:var(--text-muted);font-size:12px;">Thường</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($post->date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('blog.post', $post->slug) }}" target="_blank" class="btn btn-sm" title="Xem trước">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-blue" title="Chỉnh sửa">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Sửa
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Xóa bài viết '{{ $post->title }}'? Thao tác này không thể hoàn tác." title="Xóa">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/></svg>
                                <p>Chưa có bài viết nào. <a href="{{ route('admin.posts.create') }}" style="color:var(--primary);">Đăng bài đầu tiên →</a></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No results row (hidden by default) -->
        <div id="no-results" style="display:none;padding:40px;text-align:center;color:var(--text-muted);font-size:13px;">
            Không tìm thấy bài viết nào phù hợp với bộ lọc.
        </div>
    </div>
</div>

<script>
function filterPosts() {
    const searchVal = document.getElementById('post-search').value.toLowerCase().trim();
    const catVal = document.getElementById('filter-category').value;
    const featuredVal = document.getElementById('filter-featured').value;
    const rows = document.querySelectorAll('.post-row');
    let visible = 0;

    rows.forEach(row => {
        const matchSearch = !searchVal || row.dataset.title.includes(searchVal) || row.dataset.author.includes(searchVal);
        const matchCat = !catVal || row.dataset.category === catVal;
        const matchFeatured = !featuredVal || row.dataset.featured === featuredVal;
        const show = matchSearch && matchCat && matchFeatured;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
}

document.getElementById('post-search').addEventListener('input', filterPosts);
document.getElementById('filter-category').addEventListener('change', filterPosts);
document.getElementById('filter-featured').addEventListener('change', filterPosts);
</script>
@endsection
