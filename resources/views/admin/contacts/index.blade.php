@extends('layouts.admin')

@section('title', 'Thư liên hệ')
@section('breadcrumb')<span class="current">Thư liên hệ</span>@endsection

@section('admin_content')
<div style="display:flex;flex-direction:column;gap:16px;">

    <div class="page-header" style="margin-bottom:0;">
        <h1 class="page-title">Thư liên hệ</h1>
        <p class="page-desc">{{ $contacts->count() }} thư liên hệ đã nhận</p>
    </div>

    @if($contacts->isNotEmpty())
    <div class="card" style="overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Người gửi</th>
                        <th>Email</th>
                        <th>Nội dung</th>
                        <th>Thời gian nhận</th>
                        <th style="text-align:right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr>
                        <td style="font-weight:500;">{{ $contact->name }}</td>
                        <td>
                            <a href="mailto:{{ $contact->email }}" style="color:var(--primary);text-decoration:none;font-size:13px;">{{ $contact->email }}</a>
                        </td>
                        <td style="max-width:320px;">
                            <p style="font-size:13px;margin:0;color:var(--text);">{{ Str::limit($contact->message, 120) }}</p>
                        </td>
                        <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">
                            {{ $contact->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                <a href="mailto:{{ $contact->email }}" class="btn btn-sm btn-blue">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    Trả lời
                                </a>
                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Xóa thư từ {{ $contact->name }}?">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <p>Chưa có thư liên hệ nào</p>
        </div>
    </div>
    @endif
</div>
@endsection
