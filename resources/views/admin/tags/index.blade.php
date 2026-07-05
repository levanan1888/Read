@extends('layouts.admin')

@section('title', 'Thẻ tag')
@section('breadcrumb')<span class="current">Thẻ tag</span>@endsection

@section('admin_content')
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">

    <!-- Tags list -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="page-header" style="margin-bottom:0;">
            <h1 class="page-title">Quản lý thẻ tag</h1>
            <p class="page-desc">{{ $tags->count() }} thẻ tag trong hệ thống</p>
        </div>

        <div class="card" style="overflow:hidden;">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tên thẻ</th>
                            <th>Slug</th>
                            <th>Số bài viết</th>
                            <th style="text-align:right;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                        @php $postCount = $tag->posts()->count(); @endphp
                        <tr>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:4px;font-size:13px;font-weight:500;">
                                    <span style="color:var(--text-muted);">#</span> {{ $tag->name }}
                                </span>
                            </td>
                            <td>
                                <code style="font-size:11px;color:var(--text-muted);background:rgba(255,255,255,0.04);padding:2px 6px;border-radius:4px;">{{ $tag->slug }}</code>
                            </td>
                            <td>
                                <span class="badge {{ $postCount > 0 ? 'badge-blue' : 'badge-gray' }}">{{ $postCount }} bài</span>
                            </td>
                            <td>
                                <div style="display:flex;justify-content:flex-end;">
                                    <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" data-confirm="Xóa thẻ tag '#{{ $tag->name }}'?">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/></svg>
                                    <p>Chưa có thẻ tag nào</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tag cloud visualization -->
        @if($tags->isNotEmpty())
        <div class="card">
            <div class="card-header"><span class="card-title">Cloud thẻ tag</span></div>
            <div class="card-body" style="display:flex;flex-wrap:wrap;gap:8px;">
                @foreach($tags as $tag)
                <span style="
                    display:inline-flex;align-items:center;gap:4px;
                    padding:5px 12px;
                    background:rgba(59,130,246,{{ min(0.08 + ($tag->posts()->count() * 0.06), 0.3) }});
                    border:1px solid rgba(59,130,246,0.2);
                    border-radius:20px;
                    font-size:{{ 11 + min($tag->posts()->count() * 1, 6) }}px;
                    color:#93C5FD;
                    font-weight:500;
                ">
                    # {{ $tag->name }}
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Create form -->
    <div>
        <div class="card" style="position:sticky;top:24px;">
            <div class="card-header"><span class="card-title">Thêm thẻ tag mới</span></div>
            <div class="card-body">
                <form action="{{ route('admin.tags.store') }}" method="POST">
                    @csrf
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tên thẻ tag <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Ví dụ: One Piece, Laravel..." value="{{ old('name') }}" required>
                            @error('name')<span class="form-error">{{ $message }}</span>@enderror
                            <span style="font-size:11px;color:var(--text-muted);">Slug sẽ được tạo tự động</span>
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Thêm thẻ tag
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
