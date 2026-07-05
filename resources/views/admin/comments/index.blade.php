@extends('layouts.admin')

@section('title', 'Bình luận')
@section('breadcrumb')<span class="current">Bình luận</span>@endsection

@section('admin_content')
<div style="display:flex;flex-direction:column;gap:16px;">

    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0;">
        <div>
            <h1 class="page-title">Kiểm duyệt bình luận</h1>
            <p class="page-desc">
                {{ $comments->count() }} tổng · 
                <span style="color:var(--warning);">{{ $comments->where('approved', false)->count() }} chờ duyệt</span> · 
                <span style="color:var(--success);">{{ $comments->where('approved', true)->count() }} đã duyệt</span>
            </p>
        </div>
        <div style="display:flex;gap:8px;">
            <button class="btn" id="filter-all" onclick="filterComments('all')">Tất cả</button>
            <button class="btn" id="filter-pending" onclick="filterComments('pending')">Chờ duyệt</button>
            <button class="btn" id="filter-approved" onclick="filterComments('approved')">Đã duyệt</button>
        </div>
    </div>

    <div class="card" style="overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Người bình luận</th>
                        <th>Nội dung</th>
                        <th>Bài viết</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th style="text-align:right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                    <tr class="comment-row" data-status="{{ $comment->approved ? 'approved' : 'pending' }}">
                        <td>
                            <div>
                                <div style="font-size:13px;font-weight:500;">{{ $comment->name }}</div>
                                <div style="font-size:11px;color:var(--text-muted);">{{ $comment->email }}</div>
                            </div>
                        </td>
                        <td style="max-width:280px;">
                            <p style="font-size:13px;margin:0;color:var(--text);">{{ Str::limit($comment->content, 100) }}</p>
                        </td>
                        <td style="max-width:160px;">
                            @if($comment->post)
                                <a href="{{ route('admin.posts.edit', $comment->post->id) }}" style="font-size:12px;color:var(--primary);text-decoration:none;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $comment->post->title }}">
                                    {{ Str::limit($comment->post->title, 40) }}
                                </a>
                            @else
                                <span style="font-size:12px;color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td>
                            @if($comment->approved)
                                <span class="badge badge-green">✓ Đã duyệt</span>
                            @else
                                <span class="badge badge-yellow">⏳ Chờ duyệt</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">
                            {{ $comment->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                                @if(!$comment->approved)
                                    <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Duyệt bình luận">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                                            Duyệt
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Xóa bình luận này?">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                                <p>Chưa có bình luận nào</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterComments(status) {
    const rows = document.querySelectorAll('.comment-row');
    rows.forEach(row => {
        if (status === 'all') {
            row.style.display = '';
        } else if (status === 'pending') {
            row.style.display = row.dataset.status === 'pending' ? '' : 'none';
        } else if (status === 'approved') {
            row.style.display = row.dataset.status === 'approved' ? '' : 'none';
        }
    });

    // Update button styles
    ['filter-all', 'filter-pending', 'filter-approved'].forEach(id => {
        document.getElementById(id).style.background = '';
        document.getElementById(id).style.color = '';
        document.getElementById(id).style.borderColor = '';
    });
    const activeId = { all: 'filter-all', pending: 'filter-pending', approved: 'filter-approved' }[status];
    const activeBtn = document.getElementById(activeId);
    activeBtn.style.background = 'rgba(59,130,246,0.12)';
    activeBtn.style.color = 'var(--primary)';
    activeBtn.style.borderColor = 'rgba(59,130,246,0.3)';
}

// Default: show all
filterComments('all');

// Auto-highlight pending if there are pending comments
@php $hasPending = $comments->where('approved', false)->count() > 0; @endphp
@if($hasPending) filterComments('pending'); @endif
</script>
@endsection
