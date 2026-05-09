<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — CareerPath Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366F1; /* Indigo 500 */
            --primary-dark: #4F46E5; /* Indigo 600 */
            --secondary: #A855F7; /* Purple 500 */
            --accent: #14B8A6; /* Teal 500 */
            --dark: #1E293B; /* Medium Slate 800 - Not too dark */
            --dark-2: #0F172A; /* Slate 900 */
            --dark-3: #334155; /* Slate 700 */
            --card: rgba(30, 41, 59, 0.65); /* Glassy Slate 800 */
            --card-2: rgba(51, 65, 85, 0.8); 
            --border: rgba(255, 255, 255, 0.1); /* Light border */
            --text: #F8FAFC; /* Light Text */
            --text-muted: #94A3B8; /* Muted Light Text */
            --gradient: linear-gradient(135deg, #6366F1 0%, #A855F7 100%);
            --sidebar-width: 260px;
            --radius: 16px;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--dark); color:var(--text); display:flex; min-height:100vh; letter-spacing: -0.01em; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top:0; left:0; bottom:0;
            z-index: 100;
            transition: transform 0.3s ease;
        }
        .sidebar-header {
            padding: 20px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-icon { width:36px;height:36px;background:var(--gradient);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;color:white;flex-shrink:0; }
        .logo-text { font-family:'Outfit',sans-serif;font-size:1.2rem;font-weight:800;letter-spacing:-0.02em;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text; }

        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }
        .nav-section { margin-bottom:24px; }
        .nav-section-label { font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);padding:0 10px;margin-bottom:8px; }
        .nav-item {
            display:flex;align-items:center;gap:12px;
            padding:11px 12px;border-radius:10px;
            color:var(--text-muted);text-decoration:none;
            font-size:0.875rem;font-weight:500;
            transition:all 0.2s;margin-bottom:2px;
        }
        .nav-item:hover { background:rgba(108,63,232,0.1);color:var(--text); }
        .nav-item.active { background:rgba(108,63,232,0.15);color:#A78BFA; border:1px solid rgba(108,63,232,0.25); }
        .nav-item .nav-icon { width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.85rem;background:var(--card);flex-shrink:0; }
        .nav-item.active .nav-icon { background:rgba(108,63,232,0.2);color:#A78BFA; }

        .sidebar-footer {
            padding:16px 12px;
            border-top:1px solid var(--border);
        }
        .admin-profile { display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:var(--card); }
        .avatar { width:36px;height:36px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;color:white;flex-shrink:0; }
        .admin-info .name { font-size:0.875rem;font-weight:600; }
        .admin-info .role { font-size:0.75rem;color:var(--text-muted); }

        /* MAIN CONTENT */
        .main-wrapper { margin-left:var(--sidebar-width); flex:1; display:flex; flex-direction:column; min-height:100vh; }

        /* TOP BAR */
        .topbar {
            height:65px;background:var(--dark-2);border-bottom:1px solid var(--border);
            display:flex;align-items:center;justify-content:space-between;
            padding:0 28px;position:sticky;top:0;z-index:99;
        }
        .topbar-left { display:flex;align-items:center;gap:16px; }
        .menu-toggle { display:none;cursor:pointer;padding:8px;border-radius:8px;background:var(--card);border:none;color:var(--text);font-size:1rem; }
        .page-title { font-size:1.1rem;font-weight:700; }
        .breadcrumb { font-size:0.8rem;color:var(--text-muted); }

        .topbar-right { display:flex;align-items:center;gap:12px; }
        .icon-btn { width:38px;height:38px;background:var(--card);border:1px solid var(--border);border-radius:9px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-muted);transition:all 0.2s;text-decoration:none;position:relative; }
        .icon-btn:hover { border-color:var(--primary);color:#A78BFA; }
        .notif-dot { position:absolute;top:7px;right:7px;width:7px;height:7px;background:#FF6B35;border-radius:50%;border:1px solid var(--dark-2); }

        /* PAGE CONTENT */
        .page-content { flex:1;padding:28px; }

        /* SHARED STYLES */
        .btn { padding:9px 20px;border-radius:10px;font-size:0.875rem;font-weight:600;cursor:pointer;border:none;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all 0.25s;font-family:inherit; }
        .btn-primary { background:var(--gradient);color:white;box-shadow:0 4px 15px rgba(108,63,232,0.4); }
        .btn-primary:hover { transform:translateY(-2px); }
        .btn-outline { background:transparent;color:var(--text);border:1px solid var(--border); }
        .btn-outline:hover { background:var(--card);border-color:var(--primary); }
        .btn-ghost { background:var(--card);color:var(--text); }
        .btn-danger { background:linear-gradient(135deg,#e53e3e,#c53030);color:white; }
        .btn-success { background:linear-gradient(135deg,#38a169,#276749);color:white; }
        .btn-warning { background:linear-gradient(135deg,#d69e2e,#b7791f);color:white; }
        .btn-sm { padding:6px 14px;font-size:0.8rem; }
        .btn-lg { padding:14px 28px;font-size:1rem; }
        .btn-block { width:100%;justify-content:center; }

        .card { background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);transition:all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        .stat-card { background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px;position:relative;overflow:hidden;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);transition:all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card::before { content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gradient); }
        .stat-card:hover { transform:translateY(-4px);box-shadow:var(--shadow);border-color:rgba(79, 70, 229, 0.4); }
        .stat-icon { width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px; }
        .stat-value { font-family:'Outfit',sans-serif;font-size:2rem;font-weight:700;letter-spacing:-0.02em; }
        .stat-label { color:var(--text-muted);font-size:0.83rem;margin-top:4px; }
        .stat-change { font-size:0.78rem;margin-top:8px; }
        .stat-change.up { color:var(--accent); }
        .stat-change.down { color:#FC8181; }

        .grid-4 { display:grid;grid-template-columns:repeat(4,1fr);gap:20px; }
        .grid-3 { display:grid;grid-template-columns:repeat(3,1fr);gap:20px; }
        .grid-2 { display:grid;grid-template-columns:repeat(2,1fr);gap:20px; }

        .table-container { overflow-x:auto;border-radius:12px;border:1px solid var(--border); }
        table { width:100%;border-collapse:collapse; }
        th { background:var(--dark-3);padding:12px 16px;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);text-align:left; }
        td { padding:14px 16px;border-top:1px solid var(--border);font-size:0.875rem;vertical-align:middle; }
        tr:hover td { background:rgba(255,255,255,0.02); }

        .badge { padding:4px 10px;border-radius:6px;font-size:0.75rem;font-weight:600;display:inline-flex;align-items:center;gap:4px; }
        .badge-primary { background:rgba(108,63,232,0.2);color:#A78BFA;border:1px solid rgba(108,63,232,0.3); }
        .badge-success { background:rgba(0,212,161,0.15);color:#00D4A1;border:1px solid rgba(0,212,161,0.3); }
        .badge-warning { background:rgba(255,107,53,0.15);color:#FF6B35;border:1px solid rgba(255,107,53,0.3); }
        .badge-danger  { background:rgba(229,62,62,0.15);color:#FC8181;border:1px solid rgba(229,62,62,0.3); }
        .badge-info    { background:rgba(0,212,255,0.15);color:#67E8F9;border:1px solid rgba(0,212,255,0.3); }

        .form-group { margin-bottom:18px; }
        .form-label { display:block;font-size:0.82rem;font-weight:600;color:var(--text-muted);margin-bottom:7px;text-transform:uppercase;letter-spacing:0.5px; }
        .form-control { width:100%;padding:11px 15px;background:var(--dark-3);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:0.9rem;font-family:inherit;transition:all 0.2s;outline:none; }
        .form-control:focus { border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,0.15); }
        .form-control::placeholder { color:var(--text-muted); }
        textarea.form-control { resize:vertical;min-height:100px; }
        select.form-control option { background:var(--dark-3); }

        .alert { padding:13px 18px;border-radius:10px;margin-bottom:18px;display:flex;align-items:center;gap:12px;font-size:0.875rem;font-weight:500; }
        .alert-success { background:rgba(0,212,161,0.15);border:1px solid rgba(0,212,161,0.3);color:#00D4A1; }
        .alert-danger  { background:rgba(229,62,62,0.15);border:1px solid rgba(229,62,62,0.3);color:#FC8181; }

        /* MODAL */
        .modal-overlay { position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(4px);z-index:1000;display:none;align-items:center;justify-content:center;padding:20px; }
        .modal-overlay.open { display:flex; }
        .modal { background:var(--card-2);border:1px solid var(--border);border-radius:20px;padding:32px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;animation:fadeInUp 0.3s ease; }
        .modal-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:24px; }
        .modal-title { font-family:'Outfit',sans-serif;font-size:1.3rem;font-weight:700;letter-spacing:-0.02em; }
        .modal-close { background:var(--card);border:1px solid var(--border);border-radius:8px;width:32px;height:32px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.9rem;transition:all 0.2s; }
        .modal-close:hover { border-color:var(--primary);color:var(--text); }

        ::-webkit-scrollbar { width:5px;height:5px; }
        ::-webkit-scrollbar-track { background:var(--dark); }
        ::-webkit-scrollbar-thumb { background:var(--card-2);border-radius:3px; }

        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        @media (max-width:1024px) {
            .grid-4 { grid-template-columns:repeat(2,1fr); }
        }
        @media (max-width:768px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .main-wrapper { margin-left:0; }
            .menu-toggle { display:flex; }
            .grid-2,.grid-3,.grid-4 { grid-template-columns:1fr; }
            .page-content { padding:16px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR OVERLAY (mobile) -->
<div id="sidebarOverlay" onclick="closeSidebar()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:99"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">🎓</div>
        <span class="logo-text">CareerPath</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-gauge-high"></i></div>
                Dashboard
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-label">Management</div>
            <a href="{{ url('/admin/users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-users"></i></div>
                Users
            </a>
            <a href="{{ route('admin.counselors.index') }}" class="nav-item {{ request()->routeIs('admin.counselors*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
                Counselors
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-item {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-calendar-check"></i></div>
                Bookings
                <span class="badge badge-warning" style="margin-left:auto;font-size:0.7rem">{{ \App\Models\Booking::where('status','pending')->count() }}</span>
            </a>
            <a href="{{ route('admin.careers.index') }}" class="nav-item {{ request()->routeIs('admin.careers*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-briefcase"></i></div>
                Careers
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="nav-item {{ request()->routeIs('admin.blogs*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-newspaper"></i></div>
                Blog Posts
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-label">System</div>
            <a href="{{ url('/') }}" target="_blank" class="nav-item">
                <div class="nav-icon"><i class="fas fa-globe"></i></div>
                View Website
                <i class="fas fa-arrow-up-right-from-square" style="font-size:0.7rem;color:var(--text-muted);margin-left:auto"></i>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
            <div class="admin-info">
                <div class="name">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="role">Administrator</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin-left:auto">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:0.85rem;padding:4px" title="Logout">
                    <i class="fas fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="breadcrumb">Admin / @yield('page-title', 'Dashboard')</div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="{{ route('admin.bookings.index') }}" class="icon-btn" title="Pending Bookings">
                <i class="fas fa-bell fa-sm"></i>
                <div class="notif-dot"></div>
            </a>
            <a href="{{ url('/') }}" target="_blank" class="icon-btn" title="View Site">
                <i class="fas fa-globe fa-sm"></i>
            </a>
        </div>
    </header>

    <!-- PAGE -->
    <main class="page-content">
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-circle-xmark"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>

<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').style.display = 'block';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').style.display = 'none';
}
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
</script>
@stack('scripts')
</body>
</html>
