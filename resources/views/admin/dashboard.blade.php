@extends('layouts.admin')

@section('title', 'Bảng điều khiển')

@section('admin_content')
@php
    use App\Models\Post;
    use App\Models\Category;
    use App\Models\Tag;
    use App\Models\Comment;
    use App\Models\Contact;
    use Illuminate\Support\Facades\DB;

    // Real data
    $postsCount = Post::count();
    $categoriesCount = Category::count();
    $tagsCount = Tag::count();
    $pendingCommentsCount = Comment::where('approved', false)->count();
    $contactsCount = Contact::count();
    $approvedComments = Comment::where('approved', true)->count();

    // Posts per month (last 12 months) — MySQL-compatible DATE_FORMAT
    $postsPerMonth = Post::select(
        DB::raw("DATE_FORMAT(created_at, '%m') as month"),
        DB::raw("DATE_FORMAT(created_at, '%Y') as year"),
        DB::raw('COUNT(*) as total')
    )
    ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
    ->groupBy('year', 'month')
    ->orderBy('year')->orderBy('month')
    ->get();

    $monthLabels = [];
    $monthData = [];
    $viMonths = ['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12'];
    for ($i = 11; $i >= 0; $i--) {
        $d = now()->subMonths($i);
        $m = $d->format('m'); // zero-padded string e.g. "07"
        $y = $d->format('Y');
        $monthLabels[] = $viMonths[(int)$m - 1] . '/' . $d->format('y');
        $row = $postsPerMonth->first(fn($r) => $r->month === $m && $r->year === $y);
        $monthData[] = $row ? (int)$row->total : 0;
    }

    // Comments per month (last 6 months) — MySQL-compatible DATE_FORMAT
    $commentsPerMonth = Comment::select(
        DB::raw("DATE_FORMAT(created_at, '%m') as month"),
        DB::raw("DATE_FORMAT(created_at, '%Y') as year"),
        DB::raw('COUNT(*) as total')
    )
    ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
    ->groupBy('year', 'month')
    ->orderBy('year')->orderBy('month')
    ->get();

    $commentLabels = [];
    $commentData = [];
    for ($i = 5; $i >= 0; $i--) {
        $d = now()->subMonths($i);
        $m = $d->format('m');
        $y = $d->format('Y');
        $commentLabels[] = $viMonths[(int)$m - 1] . '/' . $d->format('y');
        $row = $commentsPerMonth->first(fn($r) => $r->month === $m && $r->year === $y);
        $commentData[] = $row ? (int)$row->total : 0;
    }

    // Category distribution
    $categoryStats = Category::withCount('posts')->orderByDesc('posts_count')->take(6)->get();
    $catLabels = $categoryStats->pluck('name')->toArray();
    $catData = $categoryStats->pluck('posts_count')->toArray();

    // Recent posts
    $recentPosts = Post::with('category')->latest()->take(8)->get();

    // Recent comments
    $recentComments = Comment::with('post')->latest()->take(5)->get();

    // Trending tags (by post count via pivot)
    $trendingTags = Tag::withCount('posts')->orderByDesc('posts_count')->take(10)->get();
@endphp

<div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Page header -->
    <div class="page-header" style="margin-bottom:0;">
        <h1 class="page-title">Bảng điều khiển</h1>
        <p class="page-desc">Tổng quan hệ thống · Cập nhật theo thời gian thực từ cơ sở dữ liệu</p>
    </div>

    <!-- Stat cards row -->
    <div class="grid grid-cols-4 gap-4">
        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Bài viết</span>
                <div class="stat-icon" style="background:rgba(59,130,246,0.12);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $postsCount }}</div>
            <div class="stat-sub">{{ $categoriesCount }} danh mục · {{ $tagsCount }} thẻ tag</div>
        </div>

        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Bình luận</span>
                <div class="stat-icon" style="background:rgba(34,197,94,0.12);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $approvedComments + $pendingCommentsCount }}</div>
            <div class="stat-sub">{{ $approvedComments }} đã duyệt · <span style="color:var(--warning);">{{ $pendingCommentsCount }} chờ duyệt</span></div>
        </div>

        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Thư liên hệ</span>
                <div class="stat-icon" style="background:rgba(245,158,11,0.12);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $contactsCount }}</div>
            <div class="stat-sub">Tổng thư đã nhận</div>
        </div>

        <div class="stat-card">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span class="stat-label">Thẻ tag</span>
                <div class="stat-icon" style="background:rgba(139,92,246,0.12);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#A78BFA" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $tagsCount }}</div>
            <div class="stat-sub">Tổng thẻ tag đang dùng</div>
        </div>
    </div>

    <!-- Charts row 1: Posts per month + Category distribution -->
    <div class="grid grid-cols-2 gap-4">
        <!-- Posts per month - Area chart -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Bài viết xuất bản theo tháng</span>
                <span style="font-size:11px;color:var(--text-muted);">12 tháng gần nhất</span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height:220px;">
                    <canvas id="postsMonthChart"></canvas>
                </div>
                <div style="margin-top:12px;text-align:center;font-size:12px;color:var(--text-muted);">
                    Tổng: <strong style="color:var(--text);">{{ $postsCount }}</strong> bài viết
                </div>
            </div>
        </div>

        <!-- Category distribution - Donut chart -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Phân bố theo danh mục</span>
                <span style="font-size:11px;color:var(--text-muted);">Tỷ lệ bài viết</span>
            </div>
            <div class="card-body" style="display:flex;align-items:center;gap:20px;">
                <div class="chart-container" style="height:200px;width:200px;flex-shrink:0;">
                    <canvas id="categoryDonutChart"></canvas>
                </div>
                <div style="flex:1;display:flex;flex-direction:column;gap:8px;">
                    @foreach($categoryStats as $i => $cat)
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                            <span style="width:8px;height:8px;border-radius:50%;flex-shrink:0;background:{{ ['#3B82F6','#22C55E','#F59E0B','#EF4444','#A78BFA','#EC4899'][$i % 6] }};"></span>
                            <span style="font-size:12px;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $cat->name }}</span>
                        </div>
                        <span class="badge badge-gray" style="flex-shrink:0;">{{ $cat->posts_count }}</span>
                    </div>
                    @endforeach
                    @if($categoryStats->isEmpty())
                        <p style="font-size:12px;color:var(--text-muted);">Chưa có danh mục nào.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Charts row 2: Comments timeline + Pending actions -->
    <div class="grid grid-cols-2 gap-4">
        <!-- Comments per month - Bar chart -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Bình luận theo tháng</span>
                <span style="font-size:11px;color:var(--text-muted);">6 tháng gần nhất</span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height:200px;">
                    <canvas id="commentsBarChart"></canvas>
                </div>
                <div style="margin-top:12px;display:flex;gap:20px;justify-content:center;">
                    <div style="text-align:center;">
                        <div style="font-size:18px;font-weight:700;color:var(--success);">{{ $approvedComments }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">Đã duyệt</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:18px;font-weight:700;color:var(--warning);">{{ $pendingCommentsCount }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">Chờ duyệt</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trending tags + Quick actions -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Thẻ tag phổ biến</span>
                <a href="{{ route('admin.tags.index') }}" style="font-size:11px;color:var(--primary);text-decoration:none;">Xem tất cả</a>
            </div>
            <div class="card-body">
                @if($trendingTags->isNotEmpty())
                    @php $maxCount = $trendingTags->first()->posts_count ?: 1; @endphp
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        @foreach($trendingTags as $tag)
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:12px;color:var(--text);min-width:80px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"># {{ $tag->name }}</span>
                            <div style="flex:1;height:6px;background:rgba(255,255,255,0.06);border-radius:99px;overflow:hidden;">
                                <div style="height:100%;background:var(--primary);border-radius:99px;width:{{ min(100, ($tag->posts_count / $maxCount) * 100) }}%;"></div>
                            </div>
                            <span style="font-size:11px;color:var(--text-muted);min-width:24px;text-align:right;">{{ $tag->posts_count }}</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:13px;color:var(--text-muted);text-align:center;padding:20px 0;">Chưa có thẻ tag nào.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent posts table + Recent comments -->
    <div class="grid grid-cols-2 gap-4">
        <!-- Recent posts -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Bài viết gần đây</span>
                <a href="{{ route('admin.posts.index') }}" style="font-size:11px;color:var(--primary);text-decoration:none;">Xem tất cả</a>
            </div>
            @if($recentPosts->isNotEmpty())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentPosts as $post)
                    <tr>
                        <td>
                            <a href="{{ route('admin.posts.edit', $post->id) }}" style="color:var(--text);text-decoration:none;font-weight:500;font-size:12px;" class="hover-text">
                                {{ Str::limit($post->title, 40) }}
                            </a>
                        </td>
                        <td>
                            @if($post->category)
                                <span class="badge badge-blue">{{ $post->category->name }}</span>
                            @else
                                <span style="color:var(--text-muted);font-size:11px;">—</span>
                            @endif
                        </td>
                        <td style="font-size:11px;color:var(--text-muted);white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($post->date)->format('d/m/Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/></svg>
                <p>Chưa có bài viết nào</p>
                <a href="{{ route('admin.posts.create') }}" class="btn-primary" style="display:inline-flex;margin-top:12px;">Đăng bài đầu tiên</a>
            </div>
            @endif
        </div>

        <!-- Recent comments -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Bình luận gần đây</span>
                <a href="{{ route('admin.comments.index') }}" style="font-size:11px;color:var(--primary);text-decoration:none;">Xem tất cả</a>
            </div>
            @if($recentComments->isNotEmpty())
            <div style="display:flex;flex-direction:column;">
                @foreach($recentComments as $comment)
                <div style="padding:12px 18px;border-bottom:1px solid var(--border);display:flex;flex-direction:column;gap:4px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <span style="font-size:12px;font-weight:600;color:var(--text);">{{ $comment->name }}</span>
                        <div style="display:flex;align-items:center;gap:6px;">
                            @if($comment->approved)
                                <span class="badge badge-green" style="font-size:10px;">Đã duyệt</span>
                            @else
                                <span class="badge badge-yellow" style="font-size:10px;">Chờ duyệt</span>
                            @endif
                            <span style="font-size:10px;color:var(--text-muted);">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <p style="font-size:12px;color:var(--text-muted);margin:0;">{{ Str::limit($comment->content, 80) }}</p>
                    @if($comment->post)
                        <span style="font-size:10px;color:var(--text-muted);">Trên: {{ Str::limit($comment->post->title, 50) }}</span>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                <p>Chưa có bình luận nào</p>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const chartColors = {
    blue: '#3B82F6',
    green: '#22C55E',
    yellow: '#F59E0B',
    red: '#EF4444',
    purple: '#A78BFA',
    pink: '#EC4899',
};

// ── Posts per month – Area chart ─────────────────────────────────────
new Chart(document.getElementById('postsMonthChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($monthLabels) !!},
        datasets: [{
            label: 'Bài viết',
            data: {!! json_encode($monthData) !!},
            borderColor: chartColors.blue,
            backgroundColor: 'rgba(59,130,246,0.12)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: chartColors.blue,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        scales: {
            x: { grid: { display: false }, ticks: { maxRotation: 0 } },
            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
        },
        interaction: { mode: 'index', intersect: false }
    }
});

// ── Category donut ────────────────────────────────────────────────────
const catLabels = {!! json_encode($catLabels) !!};
const catData = {!! json_encode($catData) !!};
if (catData.length > 0) {
    new Chart(document.getElementById('categoryDonutChart'), {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catData,
                backgroundColor: [chartColors.blue, chartColors.green, chartColors.yellow, chartColors.red, chartColors.purple, chartColors.pink],
                borderWidth: 0,
                hoverOffset: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.parsed} bài` } }
            },
            cutout: '68%',
        }
    });
}

// ── Comments bar ──────────────────────────────────────────────────────
new Chart(document.getElementById('commentsBarChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($commentLabels) !!},
        datasets: [{
            label: 'Bình luận',
            data: {!! json_encode($commentData) !!},
            backgroundColor: 'rgba(34,197,94,0.25)',
            borderColor: chartColors.green,
            borderWidth: 1.5,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
        }
    }
});
</script>
@endpush
