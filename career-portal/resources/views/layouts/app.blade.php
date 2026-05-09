<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CareerPath Pakistan')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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
            --gradient-2: linear-gradient(135deg, #14B8A6 0%, #6366F1 100%);
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            letter-spacing: -0.01em;
        }

        /* === NAVBAR === */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(30, 41, 59, 0.85); /* Medium dark glass */
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 5%;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: var(--gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }

        .logo-text {
            font-family: 'Outfit', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--text);
            background: rgba(108,63,232,0.15);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 9px 20px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(108,63,232,0.4);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(108,63,232,0.5); }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { background: var(--card); border-color: var(--primary); }

        .btn-ghost {
            background: var(--card);
            color: var(--text);
        }
        .btn-ghost:hover { background: var(--card-2); }

        .btn-danger {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            color: white;
        }
        .btn-success {
            background: linear-gradient(135deg, #38a169, #276749);
            color: white;
        }

        .btn-sm { padding: 6px 14px; font-size: 0.8rem; }
        .btn-lg { padding: 14px 28px; font-size: 1rem; }
        .btn-block { width: 100%; justify-content: center; }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
        }
        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* === ALERTS === */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-success { background: rgba(0,212,161,0.15); border: 1px solid rgba(0,212,161,0.3); color: #00D4A1; }
        .alert-danger  { background: rgba(229,62,62,0.15);  border: 1px solid rgba(229,62,62,0.3);  color: #FC8181; }
        .alert-warning { background: rgba(255,107,53,0.15); border: 1px solid rgba(255,107,53,0.3); color: #FF6B35; }
        .alert-info    { background: rgba(108,63,232,0.15); border: 1px solid rgba(108,63,232,0.3); color: #A78BFA; }

        /* === CARDS === */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card:hover { border-color: rgba(79, 70, 229, 0.4); box-shadow: var(--shadow); transform: translateY(-3px); }

        /* === FORM ELEMENTS === */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: var(--dark-3);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 0.9rem;
            font-family: inherit;
            transition: all 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108,63,232,0.15);
        }
        .form-control::placeholder { color: var(--text-muted); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control option { background: var(--dark-3); }

        /* === BADGE === */
        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-primary { background: rgba(108,63,232,0.2); color: #A78BFA; border: 1px solid rgba(108,63,232,0.3); }
        .badge-success { background: rgba(0,212,161,0.15); color: #00D4A1; border: 1px solid rgba(0,212,161,0.3); }
        .badge-warning { background: rgba(255,107,53,0.15); color: #FF6B35; border: 1px solid rgba(255,107,53,0.3); }
        .badge-danger  { background: rgba(229,62,62,0.15);  color: #FC8181; border: 1px solid rgba(229,62,62,0.3);  }
        .badge-info    { background: rgba(0,212,255,0.15);  color: #67E8F9; border: 1px solid rgba(0,212,255,0.3);  }

        /* === TABLE === */
        .table-container { overflow-x: auto; border-radius: var(--radius); border: 1px solid var(--border); }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: var(--dark-3);
            padding: 12px 16px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            text-align: left;
        }
        td {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
            font-size: 0.875rem;
            color: var(--text);
            vertical-align: middle;
        }
        tr:hover td { background: rgba(255,255,255,0.02); }

        /* === SECTION === */
        .section { padding: 80px 5%; }
        .section-sm { padding: 40px 5%; }
        .container { max-width: 1280px; margin: 0 auto; }

        /* === GRID === */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }

        /* === AVATAR === */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            flex-shrink: 0;
        }

        /* === STATS CARD === */
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--gradient);
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow); border-color: rgba(79, 70, 229, 0.3); }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 16px;
        }
        .stat-value { font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 700; letter-spacing: -0.02em; }
        .stat-label { color: var(--text-muted); font-size: 0.85rem; margin-top: 4px; }

        /* === DROPDOWN === */
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: var(--card-2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 8px;
            min-width: 180px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            z-index: 100;
            display: none;
        }
        .dropdown.open .dropdown-menu { display: block; animation: fadeInDown 0.2s ease; }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.15s;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }
        .dropdown-item:hover { background: rgba(108,63,232,0.1); color: #A78BFA; }
        .dropdown-divider { height: 1px; background: var(--border); margin: 6px 0; }

        /* === FOOTER === */
        .footer {
            background: var(--dark-2);
            border-top: 1px solid var(--border);
            padding: 60px 5% 30px;
        }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 50px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a { color: var(--text-muted); text-decoration: none; font-size: 0.875rem; transition: color 0.2s; }
        .footer-links a:hover { color: var(--text); }
        .footer-heading { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); margin-bottom: 16px; }
        .footer-bottom { border-top: 1px solid var(--border); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; color: var(--text-muted); font-size: 0.8rem; }

        /* === MOBILE NAV === */
        .mobile-nav {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--dark-2);
            z-index: 999;
            padding: 30px 5%;
            flex-direction: column;
            gap: 8px;
            overflow-y: auto;
        }
        .mobile-nav.open { display: flex; }
        .mobile-nav a {
            color: var(--text);
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .mobile-nav a:hover { background: var(--card); border-color: var(--border); }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(108,63,232,0.3); }
            50% { box-shadow: 0 0 40px rgba(108,63,232,0.6); }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--card-2); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        /* === RESPONSIVE === */
        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .nav-links, .nav-actions { display: none; }
            .hamburger { display: flex; }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .section { padding: 60px 5%; }
            .footer-grid { grid-template-columns: 1fr; gap: 30px; }
            .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
        }

        @media (max-width: 480px) {
            .section { padding: 40px 4%; }
            .navbar { padding: 0 4%; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="{{ url('/') }}" class="navbar-brand">
        <div class="logo-icon">🎓</div>
        <span class="logo-text">CareerPath</span>
    </a>

    <ul class="nav-links">
        <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('careers.index') }}" class="{{ request()->is('careers*') ? 'active' : '' }}">Explore Careers</a></li>
        <li><a href="{{ route('quiz.index') }}" class="{{ request()->is('quiz*') ? 'active' : '' }}">Career Quiz</a></li>
        <li><a href="{{ route('counselors.index') }}" class="{{ request()->is('counselors*') ? 'active' : '' }}">Counselors</a></li>
        <li><a href="{{ route('blog.index') }}" class="{{ request()->is('blog*') ? 'active' : '' }}">Blog</a></li>
    </ul>

    <div class="nav-actions">
        @auth
            <div class="dropdown" id="userDropdown">
                <button class="btn btn-ghost" onclick="toggleDropdown()">
                    <div class="avatar" style="width:30px;height:30px;font-size:0.75rem">{{ substr(auth()->user()->name,0,1) }}</div>
                    {{ auth()->user()->name }}
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;color:var(--text-muted)"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('dashboard.index') }}" class="dropdown-item"><i class="fas fa-gauge"></i> Dashboard</a>
                    <a href="{{ url('/profile') }}" class="dropdown-item"><i class="fas fa-user"></i> Profile</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item" style="color:#FC8181">
                            <i class="fas fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
        @endauth
    </div>

    <div class="hamburger" onclick="toggleMobileNav()" id="hamburger">
        <span></span><span></span><span></span>
    </div>
</nav>

<!-- MOBILE NAV -->
<div class="mobile-nav" id="mobileNav">
    <a href="{{ url('/') }}"><i class="fas fa-house"></i> Home</a>
    <a href="{{ route('careers.index') }}"><i class="fas fa-briefcase"></i> Explore Careers</a>
    <a href="{{ route('quiz.index') }}"><i class="fas fa-clipboard-question"></i> Career Quiz</a>
    <a href="{{ route('counselors.index') }}"><i class="fas fa-user-tie"></i> Counselors</a>
    <a href="{{ route('blog.index') }}"><i class="fas fa-newspaper"></i> Blog</a>
    @auth
        <a href="{{ route('dashboard.index') }}"><i class="fas fa-gauge"></i> Dashboard</a>
        <form action="{{ route('logout') }}" method="POST" style="display:contents">
            @csrf
            <button type="submit" style="all:unset;cursor:pointer">
                <a style="color:#FC8181"><i class="fas fa-right-from-bracket"></i> Logout</a>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}"><i class="fas fa-right-to-bracket"></i> Login</a>
        <a href="{{ route('register') }}" style="background:var(--gradient);color:white;border-radius:10px;padding:14px 18px"><i class="fas fa-star"></i> Get Started Free</a>
    @endauth
</div>

{{-- GLOBAL TOAST NOTIFICATION --}}
<div id="globalToast" style="position:fixed;bottom:28px;right:28px;z-index:99999;min-width:260px;max-width:380px;border-radius:14px;padding:14px 20px;font-size:.875rem;font-weight:600;display:flex;align-items:center;gap:12px;box-shadow:0 12px 40px rgba(0,0,0,.45);transform:translateY(120px);opacity:0;transition:all .45s cubic-bezier(.34,1.56,.64,1);pointer-events:none"></div>

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded',function(){showGlobalToast(@json(session('success')),false);});</script>
@endif
@if(session('error'))
<script>document.addEventListener('DOMContentLoaded',function(){showGlobalToast(@json(session('error')),true);});</script>
@endif

<!-- PAGE CONTENT -->
@yield('content')

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ url('/') }}" class="navbar-brand" style="margin-bottom:16px;display:inline-flex">
                    <div class="logo-icon">🎓</div>
                    <span class="logo-text">CareerPath</span>
                </a>
                <p style="color:var(--text-muted);font-size:0.875rem;line-height:1.7;margin-top:16px;max-width:280px">
                    Pakistan's most comprehensive career guidance platform. Helping students find their perfect career path.
                </p>
                <div style="display:flex;gap:10px;margin-top:20px">
                    <a href="#" style="width:36px;height:36px;background:var(--card-2);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);text-decoration:none;transition:all 0.2s" onmouseover="this.style.color='#A78BFA';this.style.borderColor='var(--primary)'" onmouseout="this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'"><i class="fab fa-facebook-f fa-sm"></i></a>
                    <a href="#" style="width:36px;height:36px;background:var(--card-2);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);text-decoration:none;transition:all 0.2s" onmouseover="this.style.color='#A78BFA';this.style.borderColor='var(--primary)'" onmouseout="this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'"><i class="fab fa-twitter fa-sm"></i></a>
                    <a href="#" style="width:36px;height:36px;background:var(--card-2);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);text-decoration:none;transition:all 0.2s" onmouseover="this.style.color='#A78BFA';this.style.borderColor='var(--primary)'" onmouseout="this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'"><i class="fab fa-linkedin-in fa-sm"></i></a>
                    <a href="#" style="width:36px;height:36px;background:var(--card-2);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);text-decoration:none;transition:all 0.2s" onmouseover="this.style.color='#A78BFA';this.style.borderColor='var(--primary)'" onmouseout="this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'"><i class="fab fa-instagram fa-sm"></i></a>
                </div>
            </div>
            <div>
                <p class="footer-heading">Explore</p>
                <ul class="footer-links">
                    <li><a href="{{ route('careers.index') }}">Browse Careers</a></li>
                    <li><a href="{{ route('quiz.index') }}">Career Quiz</a></li>
                    <li><a href="{{ route('counselors.index') }}">Find Counselors</a></li>
                    <li><a href="{{ url('/roadmaps') }}">Roadmaps</a></li>
                    <li><a href="{{ url('/compare') }}">Compare Careers</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Company</p>
                <ul class="footer-links">
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ url('/terms') }}">Terms of Service</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Account</p>
                <ul class="footer-links">
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                    <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                    <li><a href="{{ url('/profile') }}">My Profile</a></li>
                    <li><a href="{{ url('/bookings') }}">My Bookings</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} CareerPath Pakistan. All rights reserved.</span>
            <span>Made with ❤️ for Pakistani Students</span>
        </div>
    </div>
</footer>

<script>
function showGlobalToast(msg, isError) {
    var t = document.getElementById('globalToast');
    if (!t) return;
    t.style.background = isError ? '#2e1a1a' : '#1a2e1a';
    t.style.border = isError ? '1px solid rgba(252,129,129,.4)' : '1px solid rgba(0,212,161,.4)';
    t.style.color = isError ? '#FC8181' : '#00D4A1';
    t.innerHTML = (isError ? '<i class="fas fa-circle-xmark"></i>' : '<i class="fas fa-circle-check"></i>') + ' <span>' + msg + '</span>';
    t.style.pointerEvents = 'auto';
    t.style.transform = 'translateY(0)';
    t.style.opacity = '1';
    setTimeout(function(){ t.style.transform='translateY(120px)'; t.style.opacity='0'; }, 4000);
}
function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('open');
}
document.addEventListener('click', (e) => {
    const dd = document.getElementById('userDropdown');
    if (dd && !dd.contains(e.target)) dd.classList.remove('open');
});

function toggleMobileNav() {
    const nav = document.getElementById('mobileNav');
    const ham = document.getElementById('hamburger');
    nav.classList.toggle('open');
    ham.classList.toggle('open');
}

// Animate on scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.style.animation = 'fadeInUp 0.6s ease forwards';
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.card, .stat-card').forEach(el => {
    el.style.opacity = '0';
    observer.observe(el);
});
</script>
@stack('scripts')
</body>
</html>
