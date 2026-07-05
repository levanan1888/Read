<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Quản Trị | Blog')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        
        :root {
            --bg: #0F172A;
            --sidebar: #111827;
            --surface: #1E293B;
            --card: #1F2937;
            --primary: #3B82F6;
            --primary-hover: #2563EB;
            --success: #22C55E;
            --warning: #F59E0B;
            --danger: #EF4444;
            --text: #F8FAFC;
            --text-muted: #94A3B8;
            --border: rgba(255,255,255,0.08);
            --sidebar-w: 240px;
            --sidebar-collapsed-w: 60px;
        }

        html, body { height: 100%; margin: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            height: 100vh;
            overflow: hidden;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

        /* =============== SIDEBAR =============== */
        #sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            z-index: 50;
        }
        #sidebar.collapsed { width: var(--sidebar-collapsed-w); }

        .sidebar-logo { 
            height: 56px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-logo .logo-text {
            font-weight: 700;
            font-size: 13px;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s, width 0.2s;
        }
        #sidebar.collapsed .logo-text { opacity: 0; width: 0; }

        .sidebar-toggle-btn {
            width: 28px; height: 28px;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar-toggle-btn:hover { background: rgba(255,255,255,0.06); color: var(--text); }

        .sidebar-nav { 
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            padding: 8px 8px 4px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s;
        }
        #sidebar.collapsed .nav-label { opacity: 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 6px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.15s, color 0.15s;
            position: relative;
        }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: var(--text); }
        .nav-item.active { background: rgba(59,130,246,0.12); color: var(--primary); font-weight: 600; }
        .nav-item svg { flex-shrink: 0; width: 16px; height: 16px; }
        .nav-item .nav-text { 
            overflow: hidden;
            transition: opacity 0.2s, width 0.2s, max-width 0.2s;
            max-width: 180px;
        }
        #sidebar.collapsed .nav-text { opacity: 0; max-width: 0; }
        .nav-badge { 
            margin-left: auto;
            background: var(--danger);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 99px;
            flex-shrink: 0;
            transition: opacity 0.2s;
        }
        #sidebar.collapsed .nav-badge { opacity: 0; }

        /* Tooltip on collapsed */
        #sidebar.collapsed .nav-item[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(100% + 8px);
            top: 50%; transform: translateY(-50%);
            background: var(--card);
            color: var(--text);
            font-size: 12px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid var(--border);
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s;
            z-index: 100;
        }
        #sidebar.collapsed .nav-item[data-tooltip]:hover::after { opacity: 1; }

        .sidebar-user {
            padding: 12px 12px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            overflow: hidden;
        }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: 6px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
            color: #fff;
            flex-shrink: 0;
        }
        .user-info { overflow: hidden; transition: opacity 0.2s, max-width 0.2s; max-width: 160px; }
        #sidebar.collapsed .user-info { opacity: 0; max-width: 0; }
        .user-name { font-size: 12px; font-weight: 600; white-space: nowrap; }
        .user-role { font-size: 10px; color: var(--text-muted); white-space: nowrap; }

        .logout-btn {
            margin-left: auto;
            padding: 0;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            width: 28px; height: 28px;
            border-radius: 6px;
            flex-shrink: 0;
            transition: background 0.15s, color 0.15s;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.1); color: var(--danger); }
        #sidebar.collapsed .logout-btn { display: none; }

        /* =============== MAIN AREA =============== */
        #main-area { flex: 1; display: flex; flex-direction: column; min-width: 0; overflow: hidden; }

        /* HEADER */
        #topbar {
            height: 56px;
            background: var(--sidebar);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            flex-shrink: 0;
            gap: 16px;
        }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; }
        .breadcrumb a { color: var(--text-muted); text-decoration: none; }
        .breadcrumb a:hover { color: var(--text); }
        .breadcrumb .sep { color: var(--text-muted); }
        .breadcrumb .current { font-weight: 600; color: var(--text); }

        .topbar-right { display: flex; align-items: center; gap: 8px; }
        
        .topbar-btn {
            width: 34px; height: 34px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.15s, color 0.15s;
            position: relative;
        }
        .topbar-btn:hover { background: rgba(255,255,255,0.05); color: var(--text); }
        .topbar-btn svg { width: 15px; height: 15px; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-primary svg { width: 14px; height: 14px; }

        .search-bar {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0 12px;
            height: 34px;
            cursor: text;
        }
        .search-bar input {
            background: none; border: none; outline: none;
            color: var(--text); font-size: 13px; width: 180px;
        }
        .search-bar input::placeholder { color: var(--text-muted); }
        .search-bar svg { color: var(--text-muted); width: 14px; height: 14px; }

        /* CONTENT */
        #content { flex: 1; overflow-y: auto; padding: 24px; }

        /* =============== COMPONENTS =============== */
        .page-header { margin-bottom: 20px; }
        .page-title { font-size: 18px; font-weight: 700; color: var(--text); }
        .page-desc { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
        }
        .card-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 13px; font-weight: 600; color: var(--text); }
        .card-body { padding: 18px; }

        /* Stats Row */
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--text); line-height: 1; }
        .stat-sub { font-size: 11px; color: var(--text-muted); }
        .stat-icon { width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; }

        /* TABLE */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table td {
            padding: 12px 14px;
            font-size: 13px;
            color: var(--text);
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: rgba(255,255,255,0.02); }

        /* BADGE */
        .badge {
            display: inline-flex; align-items: center;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-blue { background: rgba(59,130,246,0.15); color: #60A5FA; }
        .badge-green { background: rgba(34,197,94,0.15); color: #4ADE80; }
        .badge-yellow { background: rgba(245,158,11,0.15); color: #FCD34D; }
        .badge-red { background: rgba(239,68,68,0.15); color: #F87171; }
        .badge-gray { background: rgba(148,163,184,0.1); color: var(--text-muted); }

        /* FORM */
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-label { font-size: 12px; font-weight: 600; color: var(--text-muted); }
        .form-control {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 8px 12px;
            color: var(--text);
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s;
            font-family: inherit;
        }
        .form-control:focus { border-color: var(--primary); }
        .form-control::placeholder { color: var(--text-muted); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control { cursor: pointer; }
        .form-error { font-size: 11px; color: var(--danger); }

        /* ALERT */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.2); color: #4ADE80; }
        .alert-danger { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #F87171; }

        /* BUTTON GROUP */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.04);
            color: var(--text);
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn:hover { background: rgba(255,255,255,0.08); }
        .btn-sm { padding: 4px 10px; font-size: 11px; }
        .btn-danger { border-color: rgba(239,68,68,0.3); color: var(--danger); }
        .btn-danger:hover { background: rgba(239,68,68,0.1); }
        .btn-success { border-color: rgba(34,197,94,0.3); color: var(--success); }
        .btn-success:hover { background: rgba(34,197,94,0.1); }
        .btn-blue { border-color: rgba(59,130,246,0.3); color: var(--primary); }
        .btn-blue:hover { background: rgba(59,130,246,0.1); }

        /* PAGINATION */
        .pagination { display: flex; align-items: center; gap: 4px; }
        .pagination a, .pagination span {
            display: flex; align-items: center; justify-content: center;
            width: 30px; height: 30px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-muted);
            text-decoration: none;
            transition: background 0.15s;
        }
        .pagination a:hover { background: rgba(255,255,255,0.06); color: var(--text); }
        .pagination .active { background: var(--primary); border-color: var(--primary); color: #fff; }

        /* MODAL */
        .modal-backdrop {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            display: flex; align-items: center; justify-content: center;
            z-index: 100;
            opacity: 0;
            transition: opacity 0.2s;
            pointer-events: none;
        }
        .modal-backdrop.show { opacity: 1; pointer-events: all; }
        .modal {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 24px;
            width: 100%;
            max-width: 480px;
            transform: translateY(10px);
            transition: transform 0.2s;
        }
        .modal-backdrop.show .modal { transform: translateY(0); }
        .modal-title { font-size: 15px; font-weight: 700; margin-bottom: 4px; }
        .modal-desc { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
        .modal-actions { display: flex; gap: 8px; justify-content: flex-end; margin-top: 20px; }

        /* NOTIFICATION TOAST */
        #toast-container {
            position: fixed; bottom: 20px; right: 20px;
            display: flex; flex-direction: column; gap: 8px;
            z-index: 200;
        }
        .toast {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            display: flex; align-items: center; gap: 10px;
            min-width: 280px;
            animation: slideIn 0.25s ease;
        }
        .toast.success { border-left: 3px solid var(--success); }
        .toast.error { border-left: 3px solid var(--danger); }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state svg { width: 40px; height: 40px; margin: 0 auto 12px; opacity: 0.3; }
        .empty-state p { font-size: 13px; margin-top: 4px; }

        /* GRID */
        .grid { display: grid; }
        .grid-cols-1 { grid-template-columns: repeat(1, 1fr); }
        .grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-cols-4 { grid-template-columns: repeat(4, 1fr); }
        .gap-4 { gap: 16px; }
        .gap-6 { gap: 24px; }
        @media (max-width: 768px) {
            .grid-cols-2, .grid-cols-3, .grid-cols-4 { grid-template-columns: 1fr; }
            #sidebar { position: fixed; height: 100vh; z-index: 100; transform: translateX(-100%); width: var(--sidebar-w); transition: transform 0.25s ease; }
            #sidebar.mobile-open { transform: translateX(0); }
            .search-bar { display: none; }
        }
        @media (min-width: 769px) and (max-width: 1024px) {
            .grid-cols-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-cols-3 { grid-template-columns: repeat(2, 1fr); }
        }

        /* Dropdown */
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; top: calc(100% + 8px); right: 0;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 4px;
            min-width: 180px;
            z-index: 50;
            display: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
        }
        .dropdown.open .dropdown-menu { display: block; }
        .dropdown-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 13px;
            color: var(--text);
            text-decoration: none;
            cursor: pointer;
            transition: background 0.1s;
        }
        .dropdown-item:hover { background: rgba(255,255,255,0.05); }
        .dropdown-item svg { width: 14px; height: 14px; color: var(--text-muted); }
        .dropdown-sep { height: 1px; background: var(--border); margin: 4px 0; }

        /* Chart container */
        .chart-container { position: relative; }
    </style>
</head>
<body>

    <!-- ============ SIDEBAR ============ -->
    <aside id="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-text" style="display:flex;align-items:center;gap:8px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Blog CMS</span>
            </div>
            <button class="sidebar-toggle-btn" id="sidebar-toggle" title="Thu gọn / Mở rộng">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-label">Tổng quan</div>

            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-tooltip="Bảng điều khiển">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span class="nav-text">Bảng điều khiển</span>
            </a>

            <div class="nav-label">Nội dung</div>

            <a href="{{ route('admin.posts.index') }}" class="nav-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" data-tooltip="Bài viết">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span class="nav-text">Bài viết</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" data-tooltip="Danh mục">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>
                <span class="nav-text">Danh mục</span>
            </a>

            <a href="{{ route('admin.tags.index') }}" class="nav-item {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}" data-tooltip="Thẻ tag">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                <span class="nav-text">Thẻ tag</span>
            </a>

            <div class="nav-label">Tương tác</div>

            <a href="{{ route('admin.comments.index') }}" class="nav-item {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}" data-tooltip="Bình luận">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                <span class="nav-text">Bình luận</span>
                @php $pendingCount = \App\Models\Comment::where('approved', false)->count(); @endphp
                @if($pendingCount > 0)
                    <span class="nav-badge">{{ $pendingCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.contacts.index') }}" class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" data-tooltip="Liên hệ">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span class="nav-text">Thư liên hệ</span>
            </a>

            <div class="nav-label">Hệ thống</div>

            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" data-tooltip="Cài đặt">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                <span class="nav-text">Cài đặt website</span>
            </a>

            <a href="{{ route('admin.analytics') }}" class="nav-item {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" data-tooltip="Thống kê truy cập">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                <span class="nav-text">Thống kê truy cập</span>
            </a>

            <a href="{{ route('admin.crawler.index') }}" class="nav-item {{ request()->routeIs('admin.crawler.*') ? 'active' : '' }}" data-tooltip="Crawl bài viết">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                <span class="nav-text">Crawl bài viết</span>
            </a>

            <a href="{{ route('blog.home') }}" target="_blank" class="nav-item" data-tooltip="Xem website">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                <span class="nav-text">Xem website</span>
            </a>
        </nav>

        <!-- User footer -->
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="user-role">Quản trị viên</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin-left:auto">
                @csrf
                <button type="submit" class="logout-btn" title="Đăng xuất">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile overlay -->
    <div id="mobile-overlay" onclick="closeMobileSidebar()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:90;"></div>

    <!-- ============ MAIN AREA ============ -->
    <div id="main-area">
        <!-- Topbar -->
        <header id="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <!-- Mobile toggle -->
                <button class="topbar-btn" id="mobile-sidebar-btn" style="display:none;" onclick="openMobileSidebar()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div class="breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a>
                    @hasSection('breadcrumb')
                        <span class="sep">/</span>
                        @yield('breadcrumb')
                    @endif
                </div>
            </div>

            <div class="topbar-right">
                <div class="search-bar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Tìm kiếm..." id="global-search" autocomplete="off">
                </div>

                <div class="dropdown" id="notif-dropdown">
                    <button class="topbar-btn" onclick="toggleDropdown('notif-dropdown')" title="Thông báo" style="position:relative;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                        @if($pendingCount > 0)
                            <span style="position:absolute;top:6px;right:6px;width:7px;height:7px;background:var(--danger);border-radius:50%;"></span>
                        @endif
                    </button>
                    <div class="dropdown-menu" style="min-width:260px;">
                        <div style="padding:10px 12px;border-bottom:1px solid var(--border);font-size:12px;font-weight:600;color:var(--text-muted);">Thông báo</div>
                        @if($pendingCount > 0)
                            <a href="{{ route('admin.comments.index') }}" class="dropdown-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="var(--warning)" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                                {{ $pendingCount }} bình luận chờ duyệt
                            </a>
                        @else
                            <div style="padding:20px;text-align:center;font-size:13px;color:var(--text-muted);">Không có thông báo mới</div>
                        @endif
                    </div>
                </div>

                <a href="{{ route('admin.posts.create') }}" class="btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tạo mới
                </a>
            </div>
        </header>

        <!-- Content -->
        <main id="content">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success" id="flash-alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" id="flash-alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('admin_content')
        </main>
    </div>

    <!-- Toast container -->
    <div id="toast-container"></div>

    <script>
        // ── Sidebar collapse ──────────────────────────────────────────
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');

        // Restore state
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        });

        // ── Mobile sidebar ───────────────────────────────────────────
        const mobileSidebarBtn = document.getElementById('mobile-sidebar-btn');
        const mobileOverlay = document.getElementById('mobile-overlay');

        function openMobileSidebar() {
            sidebar.classList.add('mobile-open');
            mobileOverlay.style.display = 'block';
        }
        function closeMobileSidebar() {
            sidebar.classList.remove('mobile-open');
            mobileOverlay.style.display = 'none';
        }

        // Show/hide mobile btn based on width
        function checkMobile() {
            if (window.innerWidth <= 768) {
                mobileSidebarBtn.style.display = 'flex';
                // Remove collapsed on mobile so it shows full when opened
            }
        }
        checkMobile();
        window.addEventListener('resize', checkMobile);

        // ── Dropdown ─────────────────────────────────────────────────
        function toggleDropdown(id) {
            const el = document.getElementById(id);
            el.classList.toggle('open');
        }
        document.addEventListener('click', (e) => {
            document.querySelectorAll('.dropdown.open').forEach(d => {
                if (!d.contains(e.target)) d.classList.remove('open');
            });
        });

        // ── Auto dismiss flash ───────────────────────────────────────
        const flashAlert = document.getElementById('flash-alert');
        if (flashAlert) {
            setTimeout(() => {
                flashAlert.style.transition = 'opacity 0.4s';
                flashAlert.style.opacity = '0';
                setTimeout(() => flashAlert.remove(), 400);
            }, 4000);
        }

        // ── Toast utility ────────────────────────────────────────────
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'opacity 0.3s';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // ── Delete confirmation ──────────────────────────────────────
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-confirm]');
            if (btn) {
                e.preventDefault();
                const msg = btn.dataset.confirm || 'Bạn có chắc chắn muốn xóa không?';
                if (confirm(msg)) {
                    const form = btn.closest('form') || document.querySelector(btn.dataset.form);
                    if (form) form.submit();
                    else if (btn.href) window.location.href = btn.href;
                }
            }
        });

        // ── Chart.js defaults ────────────────────────────────────────
        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = '#94A3B8';
            Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
            Chart.defaults.font.family = 'Inter';
            Chart.defaults.font.size = 12;
        }
    </script>
    @stack('scripts')
</body>
</html>
