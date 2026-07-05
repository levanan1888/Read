@extends('layouts.admin')

@section('title', 'Thống kê truy cập')
@section('breadcrumb')<span class="current">Thống kê truy cập</span>@endsection

@section('admin_content')
<div style="display:flex;flex-direction:column;gap:20px;">

    <div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:0;">
        <div>
            <h1 class="page-title">Thống kê truy cập</h1>
            <p class="page-desc">Dữ liệu thực từ hệ thống theo dõi nội bộ · Tự động ghi nhận từng lượt xem</p>
        </div>
        @if($totalViews === 0)
        <div style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.25);border-radius:8px;padding:10px 14px;font-size:12px;color:#FCD34D;display:flex;align-items:center;gap:8px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Chưa có dữ liệu — hãy truy cập trang blog để bắt đầu ghi nhận
        </div>
        @endif
    </div>

    <!-- Summary cards -->
    <div class="grid grid-cols-4 gap-4">
        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Hôm nay</span>
                <div class="stat-icon" style="background:rgba(59,130,246,0.12);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ number_format($todayViews) }}</div>
            <div class="stat-sub">lượt xem trong ngày</div>
        </div>
        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">7 ngày qua</span>
                <div class="stat-icon" style="background:rgba(34,197,94,0.12);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ number_format($weekViews) }}</div>
            <div class="stat-sub">lượt xem tuần này</div>
        </div>
        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">30 ngày qua</span>
                <div class="stat-icon" style="background:rgba(245,158,11,0.12);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ number_format($monthViews) }}</div>
            <div class="stat-sub">lượt xem tháng này</div>
        </div>
        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Tổng IP duy nhất</span>
                <div class="stat-icon" style="background:rgba(139,92,246,0.12);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#A78BFA" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ number_format($uniqueIps) }}</div>
            <div class="stat-sub">địa chỉ IP khác nhau · tổng {{ number_format($totalViews) }} views</div>
        </div>
    </div>

    <!-- Daily views — Area chart -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Lượt truy cập theo ngày</span>
            <span style="font-size:11px;color:var(--text-muted);">30 ngày gần nhất</span>
        </div>
        <div class="card-body">
            <div class="chart-container" style="height:240px;">
                <canvas id="dailyViewsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Hourly + Device + Browser -->
    <div class="grid grid-cols-3 gap-4">
        <!-- Hourly today -->
        <div class="card" style="grid-column: span 2;">
            <div class="card-header">
                <span class="card-title">Lượt xem theo giờ hôm nay</span>
                <span style="font-size:11px;color:var(--text-muted);">{{ now()->format('d/m/Y') }}</span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height:200px;">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Device donut -->
        <div class="card">
            <div class="card-header"><span class="card-title">Thiết bị</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:16px;">
                <div style="height:160px;width:160px;">
                    <canvas id="deviceChart"></canvas>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;width:100%;">
                    @php
                        $deviceIcons = ['desktop' => '🖥️', 'mobile' => '📱', 'tablet' => '📋'];
                        $deviceColors = ['desktop' => '#3B82F6', 'mobile' => '#22C55E', 'tablet' => '#F59E0B'];
                        $deviceLabels = ['desktop' => 'Máy tính', 'mobile' => 'Điện thoại', 'tablet' => 'Máy tính bảng'];
                        $totalDevice = $deviceStats->sum('total') ?: 1;
                    @endphp
                    @foreach($deviceStats as $d)
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $deviceColors[$d->device] ?? '#94A3B8' }};flex-shrink:0;"></span>
                            <span style="font-size:12px;">{{ $deviceLabels[$d->device] ?? $d->device }}</span>
                        </div>
                        <span style="font-size:12px;color:var(--text-muted);">{{ round($d->total / $totalDevice * 100) }}%</span>
                    </div>
                    @endforeach
                    @if($deviceStats->isEmpty())
                        <p style="font-size:12px;color:var(--text-muted);text-align:center;">Chưa có dữ liệu</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Browser + Top pages + Referers -->
    <div class="grid grid-cols-3 gap-4">
        <!-- Browser bar chart -->
        <div class="card">
            <div class="card-header"><span class="card-title">Trình duyệt</span></div>
            <div class="card-body">
                @if($browserStats->isNotEmpty())
                    @php $maxB = $browserStats->max('total') ?: 1; @endphp
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        @foreach($browserStats as $b)
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:12px;min-width:70px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $b->browser ?? 'Khác' }}</span>
                            <div style="flex:1;height:6px;background:rgba(255,255,255,0.06);border-radius:99px;overflow:hidden;">
                                <div style="height:100%;background:var(--primary);border-radius:99px;width:{{ ($b->total / $maxB) * 100 }}%;"></div>
                            </div>
                            <span style="font-size:11px;color:var(--text-muted);min-width:30px;text-align:right;">{{ $b->total }}</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:13px;color:var(--text-muted);text-align:center;padding:20px 0;">Chưa có dữ liệu</p>
                @endif
            </div>
        </div>

        <!-- Top pages -->
        <div class="card">
            <div class="card-header"><span class="card-title">Trang xem nhiều nhất</span></div>
            <div style="overflow:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Đường dẫn</th>
                            <th style="text-align:right;">Lượt xem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topPages as $page)
                        <tr>
                            <td style="font-size:12px;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <a href="/{{ $page->path }}" target="_blank" style="color:var(--primary);text-decoration:none;">/{{ $page->path ?: '(trang chủ)' }}</a>
                            </td>
                            <td style="text-align:right;">
                                <span class="badge badge-blue">{{ number_format($page->total) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" style="text-align:center;color:var(--text-muted);font-size:12px;padding:20px;">Chưa có dữ liệu</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top referers -->
        <div class="card">
            <div class="card-header"><span class="card-title">Nguồn truy cập</span></div>
            <div style="overflow:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nguồn</th>
                            <th style="text-align:right;">Lượt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topReferers as $ref)
                        <tr>
                            <td style="font-size:12px;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <a href="{{ $ref->referer }}" target="_blank" style="color:var(--text-muted);text-decoration:none;" title="{{ $ref->referer }}">
                                    {{ parse_url($ref->referer, PHP_URL_HOST) ?: $ref->referer }}
                                </a>
                            </td>
                            <td style="text-align:right;">
                                <span class="badge badge-gray">{{ $ref->total }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" style="text-align:center;color:var(--text-muted);font-size:12px;padding:20px;">Không có nguồn truy cập bên ngoài</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Daily views area chart
new Chart(document.getElementById('dailyViewsChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($dailyLabels) !!},
        datasets: [{
            label: 'Lượt xem',
            data: {!! json_encode($dailyData) !!},
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 2,
            pointBackgroundColor: '#3B82F6',
            pointHoverRadius: 5,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        scales: {
            x: { grid: { display: false }, ticks: { maxTicksLimit: 10, maxRotation: 0 } },
            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
        },
        interaction: { mode: 'index', intersect: false }
    }
});

// Hourly bar chart
new Chart(document.getElementById('hourlyChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($hourLabels) !!},
        datasets: [{
            label: 'Lượt xem',
            data: {!! json_encode($hourData) !!},
            backgroundColor: 'rgba(34,197,94,0.25)',
            borderColor: '#22C55E',
            borderWidth: 1.5,
            borderRadius: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { maxTicksLimit: 12, maxRotation: 0 } },
            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
        }
    }
});

// Device donut
@php
    $dLabels = $deviceStats->map(fn($d) => ['desktop'=>'Máy tính','mobile'=>'Điện thoại','tablet'=>'Tablet'][$d->device] ?? $d->device)->toArray();
    $dData = $deviceStats->pluck('total')->toArray();
@endphp
@if($deviceStats->isNotEmpty())
new Chart(document.getElementById('deviceChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($dLabels) !!},
        datasets: [{
            data: {!! json_encode($dData) !!},
            backgroundColor: ['#3B82F6', '#22C55E', '#F59E0B'],
            borderWidth: 0,
            hoverOffset: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        cutout: '65%',
    }
});
@endif
</script>
@endpush
