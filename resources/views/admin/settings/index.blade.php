@extends('layouts.admin')

@section('title', 'Cài đặt website')
@section('breadcrumb')<span class="current">Cài đặt website</span>@endsection

@section('admin_content')
<div style="max-width:800px;">
    <div class="page-header" style="margin-bottom:20px;">
        <h1 class="page-title">Cài đặt website</h1>
        <p class="page-desc">Cấu hình toàn bộ thông tin và giao diện hiển thị trên website</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <div style="display:flex;flex-direction:column;gap:16px;">

            <!-- Basic info -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Thông tin cơ bản</span>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">Tên website</label>
                            <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] }}" placeholder="Hana Chan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tiêu đề website</label>
                            <input type="text" name="site_title" class="form-control" value="{{ $settings['site_title'] }}" placeholder="Hana Chan's Cozy Space">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mô tả website (SEO)</label>
                        <textarea name="site_description" class="form-control" rows="3" placeholder="Mô tả ngắn hiển thị trên Google...">{{ $settings['site_description'] }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên tác giả mặc định</label>
                        <input type="text" name="author_name" class="form-control" value="{{ $settings['author_name'] }}" placeholder="Tên của bạn">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div class="form-group">
                            <label class="form-label">GA4 Measurement ID</label>
                            <input type="text" name="ga4_measurement_id" class="form-control" value="{{ $settings['ga4_measurement_id'] }}" placeholder="G-XXXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Google Tag Manager ID</label>
                            <input type="text" name="gtm_id" class="form-control" value="{{ $settings['gtm_id'] }}" placeholder="GTM-XXXXXXX">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta verification</label>
                        <input type="text" name="meta_verification" class="form-control" value="{{ $settings['meta_verification'] }}" placeholder="Google/Bing verification code">
                    </div>
                    </div>
                </div>
            </div>

            <!-- Social & Links -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Mạng xã hội & Liên kết</span>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">URL LinkedIn</label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="color:var(--text-muted);flex-shrink:0;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                            </span>
                            <input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] }}" placeholder="https://linkedin.com/in/...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL ảnh mascot</label>
                        <input type="url" name="mascot_image" class="form-control" value="{{ $settings['mascot_image'] }}" placeholder="https://...">
                        <span style="font-size:11px;color:var(--text-muted);">Ảnh avatar/mascot hiển thị trên trang chủ</span>
                    </div>
                </div>
            </div>

            <!-- Homepage settings -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Cài đặt trang chủ</span>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Tiêu đề banner nổi bật</label>
                        <input type="text" name="home_featured_title" class="form-control" value="{{ $settings['home_featured_title'] }}" placeholder="Bài viết nổi bật của tháng...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phụ đề banner nổi bật</label>
                        <input type="text" name="home_featured_subtitle" class="form-control" value="{{ $settings['home_featured_subtitle'] }}" placeholder="Mô tả banner...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sticky note trang chủ</label>
                        <textarea name="home_sticky_note" class="form-control" rows="3" placeholder="Ghi chú nhỏ xuất hiện trên trang chủ...">{{ $settings['home_sticky_note'] }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số lượng diary rings</label>
                        <input type="number" name="diary_rings_count" class="form-control" value="{{ $settings['diary_rings_count'] }}" min="1" max="20" style="max-width:120px;">
                    </div>
                </div>
            </div>

            <!-- Footer & Comments -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Footer & Tính năng</span>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Ghi chú footer</label>
                        <input type="text" name="footer_credit" class="form-control" value="{{ $settings['footer_credit'] }}" placeholder="Made with ❤ by...">
                    </div>
                    <label style="display:flex;align-items:center;gap:12px;cursor:pointer;padding:12px;background:rgba(34,197,94,0.06);border:1px solid rgba(34,197,94,0.15);border-radius:6px;">
                        <input type="checkbox" name="enable_comments" value="1" {{ $settings['enable_comments'] === '1' ? 'checked' : '' }} style="width:16px;height:16px;accent-color:var(--success);">
                        <div>
                            <div style="font-size:13px;font-weight:600;">Bật tính năng bình luận</div>
                            <div style="font-size:11px;color:var(--text-muted);">Cho phép độc giả để lại bình luận trên các bài viết</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit -->
            <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:4px;">
                <a href="{{ route('admin.dashboard') }}" class="btn">Hủy bỏ</a>
                <button type="submit" class="btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Lưu cài đặt
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
