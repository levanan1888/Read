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

    $postsCount = Post::count();
    $categoriesCount = Category::count();
    $tagsCount = Tag::count();
    $usersCount = $usersCount ?? 0;
    $totalViews = $totalViews ?? 0;
    $todayViews = $todayViews ?? 0;
    $weekViews = $weekViews ?? 0;
    $monthViews = $monthViews ?? 0;
    $uniqueIps = $uniqueIps ?? 0;
    $pendingCommentsCount = Comment::where('approved', false)->count();
    $approvedComments = Comment::where('approved', true)->count();
    $contactsCount = Contact::count();

    $postsPerMonth = Post::select(
        DB::raw("DATE_FORMAT(created_at, '%m') as month"),
        DB::raw("DATE_FORMAT(created_at, '%Y') as year"),
        DB::raw('COUNT(*) as total')
    )
    ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
    ->groupBy('year', 'month')
    ->orderBy('year')
    ->orderBy('month')
    ->get();

    $commentsPerMonth = Comment::select(
        DB::raw("DATE_FORMAT(created_at, '%m') as month"),
        DB::raw("DATE_FORMAT(created_at, '%Y') as year"),
        DB::raw('COUNT(*) as total')
    )
    ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
    ->groupBy('year', 'month')
    ->orderBy('year')
    ->orderBy('month')
    ->get();

    $viMonths = ['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12'];
    $monthLabels = [];
    $monthData = [];
    for ($i = 11; $i >= 0; $i--) {
        $d = now()->subMonths($i);
        $m = $d->format('m');
        $y = $d->format('Y');
        $monthLabels[] = $viMonths[(int)$m - 1] . '/' . $d->format('y');
        $row = $postsPerMonth->first(fn ($item) => $item->month === $m && $item->year === $y);
        $monthData[] = $row ? (int) $row->total : 0;
    }

    $commentLabels = [];
    $commentData = [];
    for ($i = 5; $i >= 0; $i--) {
        $d = now()->subMonths($i);
        $m = $d->format('m');
        $y = $d->format('Y');
        $commentLabels[] = $viMonths[(int)$m - 1] . '/' . $d->format('y');
        $row = $commentsPerMonth->first(fn ($item) => $item->month === $m && $item->year === $y);
        $commentData[] = $row ? (int) $row->total : 0;
    }

    $categoryStats = Category::withCount('posts')->orderByDesc('posts_count')->take(6)->get();
    $catLabels = $categoryStats->pluck('name')->toArray();
    $catData = $categoryStats->pluck('posts_count')->toArray();
    $recentPosts = Post::with('category')->latest()->take(8)->get();
    $recentComments = Comment::with('post')->latest()->take(5)->get();
    $trendingTags = Tag::withCount('posts')->orderByDesc('posts_count')->take(10)->get();
    $topPages = \App\Models\PageView::select('path', DB::raw('COUNT(*) as total'))
        ->groupBy('path')
        ->orderByDesc('total')
        ->take(5)
        ->get();
@endphp

<div style="display:flex;flex-direction:column;gap:20px;">
    <div class="page-header" style="margin-bottom:0;">
        <h1 class="page-title">Bảng điều khiển</h1>
        <p class="page-desc">Tổng quan hệ thống · Cập nhật theo thời gian thực từ cơ sở dữ liệu</p>
    </div>

    <div class="grid grid-cols-4 gap-4">
        <div class="stat-card"><div style="display:flex;align-items:center;justify-content:space-between;"><span class="stat-label">Bài viết</span></div><div class="stat-value">{{ $postsCount }}</div><div class="stat-sub">{{ $categoriesCount }} danh mục · {{ $tagsCount }} thẻ tag</div></div>
        <div class="stat-card"><div style="display:flex;align-items:center;justify-content:space-between;"><span class="stat-label">Bình luận</span></div><div class="stat-value">{{ $approvedComments + $pendingCommentsCount }}</div><div class="stat-sub">{{ $approvedComments }} đã duyệt · {{ $pendingCommentsCount }} chờ duyệt</div></div>
        <div class="stat-card"><div style="display:flex;align-items:center;justify-content:space-between;"><span class="stat-label">Thư liên hệ</span></div><div class="stat-value">{{ $contactsCount }}</div><div class="stat-sub">Tổng thư đã nhận</div></div>
        <div class="stat-card"><div style="display:flex;align-items:center;justify-content:space-between;"><span class="stat-label">Người dùng</span></div><div class="stat-value">{{ $usersCount }}</div><div class="stat-sub">Tài khoản quản trị và thành viên</div></div>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="stat-card"><div class="stat-label">Lượt xem</div><div class="stat-value">{{ number_format($totalViews) }}</div><div class="stat-sub">{{ number_format($todayViews) }} hôm nay · {{ number_format($uniqueIps) }} IP</div></div>
        <div class="stat-card"><div class="stat-label">7 ngày qua</div><div class="stat-value">{{ number_format($weekViews) }}</div><div class="stat-sub">lượt xem tuần này</div></div>
        <div class="stat-card"><div class="stat-label">30 ngày qua</div><div class="stat-value">{{ number_format($monthViews) }}</div><div class="stat-sub">lượt xem tháng này</div></div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Biểu đồ tổng quan KPI</span></div>
        <div class="card-body"><div class="chart-container" style="height:240px;"><canvas id="kpiOverviewChart"></canvas></div></div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="card">
            <div class="card-header"><span class="card-title">Bài viết xuất bản theo tháng</span></div>
            <div class="card-body"><div class="chart-container" style="height:220px;"><canvas id="postsMonthChart"></canvas></div></div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Phân bố theo danh mục</span></div>
            <div class="card-body"><div class="chart-container" style="height:220px;"><canvas id="categoryDonutChart"></canvas></div></div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="card">
            <div class="card-header"><span class="card-title">Bình luận theo tháng</span></div>
            <div class="card-body"><div class="chart-container" style="height:200px;"><canvas id="commentsBarChart"></canvas></div></div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Thẻ tag phổ biến</span></div>
            <div class="card-body">
                @foreach($trendingTags as $tag)
                    <div style="display:flex;justify-content:space-between;gap:8px;margin-bottom:8px;">
                        <span># {{ $tag->name }}</span>
                        <span class="badge badge-gray">{{ $tag->posts_count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="card">
            <div class="card-header"><span class="card-title">Bài viết gần đây</span></div>
            <table class="data-table">
                <tbody>
                    @foreach($recentPosts as $post)
                    <tr>
                        <td>{{ \Illuminate\Support\Str::limit($post->title, 40) }}</td>
                        <td style="text-align:right;">{{ optional($post->category)->name ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Bình luận gần đây</span></div>
            <table class="data-table">
                <tbody>
                    @foreach($recentComments as $comment)
                    <tr>
                        <td>{{ \Illuminate\Support\Str::limit($comment->content, 40) }}</td>
                        <td style="text-align:right;">{{ $comment->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Top trang được xem nhiều nhất</span></div>
        <table class="data-table">
            <tbody>
                @foreach($topPages as $page)
                <tr>
                    <td>/{{ $page->path ?: '(trang chủ)' }}</td>
                    <td style="text-align:right;"><span class="badge badge-blue">{{ number_format($page->total) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartColors = { blue:'#3B82F6', green:'#22C55E', yellow:'#F59E0B', red:'#EF4444', purple:'#A78BFA', pink:'#EC4899' };

new Chart(document.getElementById('kpiOverviewChart'), {
    type: 'bar',
    data: {
        labels: ['Bài viết', 'Người dùng', 'Lượt xem', 'Bình luận'],
        datasets: [{
            data: [{{ $postsCount }}, {{ $usersCount }}, {{ $totalViews }}, {{ $approvedComments + $pendingCommentsCount }}],
            backgroundColor: ['#3B82F6', '#EC4899', '#0EA5E9', '#22C55E'],
            borderRadius: 6
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('postsMonthChart'), {
    type: 'line',
    data: { labels: {!! json_encode($monthLabels) !!}, datasets: [{ data: {!! json_encode($monthData) !!}, borderColor: chartColors.blue, backgroundColor: 'rgba(59,130,246,0.12)', fill: true, tension: 0.4 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('categoryDonutChart'), {
    type: 'doughnut',
    data: { labels: {!! json_encode($catLabels) !!}, datasets: [{ data: {!! json_encode($catData) !!}, backgroundColor: [chartColors.blue, chartColors.green, chartColors.yellow, chartColors.red, chartColors.purple, chartColors.pink], borderWidth: 0 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, cutout: '68%' }
});

new Chart(document.getElementById('commentsBarChart'), {
    type: 'bar',
    data: { labels: {!! json_encode($commentLabels) !!}, datasets: [{ data: {!! json_encode($commentData) !!}, backgroundColor: 'rgba(34,197,94,0.25)', borderColor: chartColors.green, borderWidth: 1.5, borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
@endpush
