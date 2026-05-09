@extends('layouts.app')
@section('title', 'CareerPath Pakistan — Find Your Perfect Career')

@push('styles')
<style>
    /* HERO */
    .hero {
        min-height: 92vh;
        display: flex;
        align-items: center;
        padding: 80px 5%;
        position: relative;
        overflow: hidden;
    }
    .hero-bg {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 70% 50%, rgba(108,63,232,0.2) 0%, transparent 70%),
            radial-gradient(ellipse 40% 40% at 20% 80%, rgba(255,107,53,0.12) 0%, transparent 60%),
            radial-gradient(ellipse 30% 30% at 80% 20%, rgba(0,212,161,0.1) 0%, transparent 50%);
    }
    .hero-grid {
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(108,63,232,0.06) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(108,63,232,0.06) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
    }
    .hero-content { position: relative; max-width: 620px; }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(108,63,232,0.15);
        border: 1px solid rgba(108,63,232,0.35);
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #A78BFA;
        margin-bottom: 24px;
    }
    .hero-badge span { width:8px;height:8px;background:#A78BFA;border-radius:50%;animation:pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

    .hero h1 {
        font-family: 'Syne', sans-serif;
        font-size: clamp(2.4rem, 5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 22px;
    }
    .hero h1 .gradient-text {
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero p {
        font-size: 1.05rem;
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 36px;
        max-width: 480px;
    }
    .hero-actions { display:flex;flex-wrap:wrap;gap:14px; }
    .hero-visual {
        position: absolute;
        right: 5%;
        top: 50%;
        transform: translateY(-50%);
        width: 420px;
    }
    /* Floating cards around hero */
    .float-card {
        position: absolute;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.82rem;
        font-weight: 500;
        animation: float 4s ease-in-out infinite;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }
    .float-card:nth-child(2) { animation-delay: -2s; }
    .float-card:nth-child(3) { animation-delay: -1s; }

    .stats-bar {
        display: flex;
        gap: 40px;
        margin-top: 50px;
        padding-top: 40px;
        border-top: 1px solid var(--border);
    }
    .stat-item .num { font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800; }
    .stat-item .lbl { font-size:0.82rem;color:var(--text-muted);margin-top:2px; }

    /* SEARCH */
    .search-section {
        padding: 0 5% 80px;
    }
    .search-box {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 20px;
        display: flex;
        gap: 12px;
        align-items: center;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .search-input {
        flex: 1;
        background: none;
        border: none;
        outline: none;
        font-size: 1rem;
        color: var(--text);
        font-family: inherit;
        padding: 4px 0;
    }
    .search-input::placeholder { color: var(--text-muted); }
    .search-divider { width:1px;height:30px;background:var(--border); }

    /* CATEGORIES */
    .cat-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:16px; }
    .cat-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s;
        cursor: pointer;
    }
    .cat-card:hover { transform:translateY(-6px);border-color:rgba(108,63,232,0.4);box-shadow:0 20px 40px rgba(108,63,232,0.15); }
    .cat-icon { font-size: 2.2rem; margin-bottom: 12px; display:block; }
    .cat-name { font-weight:700;font-size:0.95rem;color:var(--text); }
    .cat-count { font-size:0.78rem;color:var(--text-muted);margin-top:4px; }

    /* CAREER CARDS */
    .career-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 24px;
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .career-card:hover { transform:translateY(-6px);border-color:rgba(108,63,232,0.4);box-shadow:var(--shadow); }
    .career-icon { font-size:2.2rem; }
    .career-name { font-weight:700;font-size:1rem;color:var(--text); }
    .career-cat { font-size:0.78rem;color:var(--text-muted);margin-top:2px; }
    .career-meta { display:flex;gap:8px;flex-wrap:wrap;margin-top:4px; }
    .salary-tag { font-size:0.8rem;color:var(--accent);font-weight:600; background:rgba(0,212,161,0.1);padding:3px 10px;border-radius:6px; }

    /* COUNSELOR CARDS */
    .counselor-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 28px;
        text-align: center;
        transition: all 0.3s;
    }
    .counselor-card:hover { transform:translateY(-6px);border-color:rgba(108,63,232,0.3);box-shadow:var(--shadow); }
    .counselor-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 700;
        color: white;
        margin: 0 auto 14px;
        border: 3px solid rgba(108,63,232,0.3);
    }
    .stars { color: #FBBF24;font-size:0.85rem;margin:6px 0; }
    .counselor-fee { font-weight:700;color:var(--accent);font-size:0.95rem;margin-top:8px; }

    /* BLOG CARDS */
    .blog-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
    }
    .blog-card:hover { transform:translateY(-6px);border-color:rgba(108,63,232,0.3);box-shadow:var(--shadow); }
    .blog-thumb {
        height: 160px;
        background: linear-gradient(135deg, var(--primary), #A855F7);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }
    .blog-body { padding:20px; }
    .blog-cat { font-size:0.75rem;font-weight:700;color:#A78BFA;text-transform:uppercase;letter-spacing:0.5px; }
    .blog-title { font-weight:700;font-size:0.95rem;margin:8px 0;color:var(--text);line-height:1.5; }
    .blog-date { font-size:0.78rem;color:var(--text-muted); }

    /* CTA */
    .cta-section {
        margin: 0 5% 80px;
        background: linear-gradient(135deg, rgba(108,63,232,0.2), rgba(168,85,247,0.1));
        border: 1px solid rgba(108,63,232,0.3);
        border-radius: 24px;
        padding: 70px 5%;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(108,63,232,0.2) 0%, transparent 70%);
    }

    @media (max-width: 1024px) {
        .hero-visual { display:none; }
        .cat-grid { grid-template-columns:repeat(3,1fr); }
        .stats-bar { gap:24px; }
    }
    @media (max-width: 768px) {
        .hero { min-height:auto;padding:60px 5%; }
        .cat-grid { grid-template-columns:repeat(2,1fr); }
        .stats-bar { flex-wrap:wrap;gap:20px; }
        .search-box { flex-direction:column;gap:10px; }
        .search-divider { display:none; }
    }
    @media (max-width: 480px) {
        .cat-grid { grid-template-columns:1fr 1fr; }
    }
</style>
@endpush

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-content animate__animated animate__fadeInUp">
        <div class="hero-badge">
            <span></span>
            Pakistan's #1 Career Guidance Platform
        </div>
        <h1>
            Discover Your<br>
            <span class="gradient-text">Perfect Career</span><br>
            Path Today
        </h1>
        <p>
            Take our AI-powered career quiz, explore 50+ career fields, and connect with expert counselors to build your future with confidence.
        </p>
        <div class="hero-actions">
            <a href="{{ route('quiz.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-wand-magic-sparkles"></i>
                Take Career Quiz
            </a>
            <a href="{{ route('careers.index') }}" class="btn btn-outline btn-lg">
                <i class="fas fa-compass"></i>
                Explore Careers
            </a>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="num" style="background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">{{ $stats['careers'] }}+</div>
                <div class="lbl">Career Fields</div>
            </div>
            <div class="stat-item">
                <div class="num" style="color:var(--accent)">{{ $stats['counselors'] }}+</div>
                <div class="lbl">Expert Counselors</div>
            </div>
            <div class="stat-item">
                <div class="num" style="color:#FBBF24">{{ $stats['students'] }}</div>
                <div class="lbl">Students Guided</div>
            </div>
            <div class="stat-item">
                <div class="num" style="color:#FF6B35">{{ $stats['sessions'] }}</div>
                <div class="lbl">Sessions Done</div>
            </div>
        </div>
    </div>
</section>

<!-- SEARCH -->
<section class="search-section">
    <form action="{{ route('careers.index') }}" method="GET">
        <div class="search-box">
            <i class="fas fa-search" style="color:var(--text-muted);font-size:1.1rem;flex-shrink:0"></i>
            <input type="text" name="search" class="search-input" placeholder="Search careers, skills, or fields..." value="{{ request('search') }}">
            <div class="search-divider"></div>
            <select name="category" class="search-input" style="cursor:pointer;max-width:160px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary" style="flex-shrink:0">
                <i class="fas fa-arrow-right"></i> Search
            </button>
        </div>
    </form>
</section>

<!-- CATEGORIES -->
<section class="section-sm" style="padding-top:0">
    <div class="container">
        <div style="text-align:center;margin-bottom:50px">
            <p style="color:var(--primary);font-weight:700;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px">Explore By Field</p>
            <h2 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800">Browse Career Categories</h2>
        </div>
        <div class="cat-grid">
            @php
            $catIcons = ['Engineering'=>'⚙️','Medical'=>'🏥','Information Technology'=>'💻','Business'=>'📈','Law'=>'⚖️','Arts & Design'=>'🎨','Education'=>'📚','Media'=>'📡'];
            $catCounts = [6,5,8,7,4,6,5,4];
            $i = 0;
            @endphp
            @foreach($categories as $cat)
            <a href="{{ route('careers.index', ['category'=>$cat]) }}" class="cat-card">
                <span class="cat-icon">{{ $catIcons[$cat] ?? '🎯' }}</span>
                <div class="cat-name">{{ $cat }}</div>
                <div class="cat-count">{{ $catCounts[$i++] ?? 5 }}+ careers</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED CAREERS -->
@if($featuredCareers->count())
<section class="section">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:40px">
            <div>
                <p style="color:var(--primary);font-weight:700;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Top Picks</p>
                <h2 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800">Featured Careers</h2>
            </div>
            <a href="{{ route('careers.index') }}" class="btn btn-outline">View All <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid-3">
            @foreach($featuredCareers as $career)
            <a href="{{ route('careers.show', $career->slug) }}" class="career-card">
                <div class="career-icon">{{ $career->icon ?? '💼' }}</div>
                <div>
                    <div class="career-name">{{ $career->name }}</div>
                    <div class="career-cat">{{ $career->category }}</div>
                </div>
                <p style="font-size:0.83rem;color:var(--text-muted);line-height:1.6">{{ Str::limit($career->description, 100) }}</p>
                <div class="career-meta">
                    <span class="salary-tag">💰 {{ $career->min_salary_pkr ?? '50k' }}–{{ $career->max_salary_pkr ?? '150k' }}/mo</span>
                    <span class="badge badge-info">{{ $career->difficulty ?? 'Moderate' }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- QUIZ BANNER -->
<section style="padding: 0 5% 80px">
    <div style="background:linear-gradient(135deg,rgba(108,63,232,0.25),rgba(0,212,161,0.1));border:1px solid rgba(108,63,232,0.25);border-radius:24px;padding:50px;display:flex;align-items:center;justify-content:space-between;gap:30px;flex-wrap:wrap">
        <div>
            <h2 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:12px">🤔 Not sure which career suits you?</h2>
            <p style="color:var(--text-muted);max-width:500px;line-height:1.7">Take our 10-minute career personality quiz and get personalized career recommendations based on your interests, skills, and goals.</p>
        </div>
        <a href="{{ route('quiz.index') }}" class="btn btn-primary btn-lg" style="flex-shrink:0">
            <i class="fas fa-wand-magic-sparkles"></i>
            Start Free Quiz
        </a>
    </div>
</section>

<!-- TOP COUNSELORS -->
@if($topCounselors->count())
<section class="section" style="padding-top:0">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:40px">
            <div>
                <p style="color:var(--primary);font-weight:700;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Expert Guidance</p>
                <h2 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800">Top Counselors</h2>
            </div>
            <a href="{{ route('counselors.index') }}" class="btn btn-outline">All Counselors <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid-4">
            @foreach($topCounselors as $counselor)
            <div class="counselor-card">
                <div class="counselor-avatar">{{ substr($counselor->user->name ?? 'C', 0, 1) }}</div>
                <div style="font-weight:700;font-size:0.95rem">{{ $counselor->user->name ?? 'Counselor' }}</div>
                <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px">{{ Str::limit($counselor->specialization, 35) }}</div>
                <div class="stars">
                    @for($s=0;$s<5;$s++) {{ $s < round($counselor->rating ?? 4) ? '★' : '☆' }} @endfor
                    <span style="color:var(--text-muted);font-size:0.75rem">({{ $counselor->rating ?? '4.5' }})</span>
                </div>
                <div class="counselor-fee">PKR {{ number_format($counselor->session_fee ?? 2000) }}/session</div>
                <a href="{{ url('/bookings/create/'.$counselor->id) }}" class="btn btn-primary btn-sm btn-block" style="margin-top:14px">Book Session</a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- BLOG POSTS -->
@if($latestPosts->count())
<section class="section" style="padding-top:0;padding-bottom:80px">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:40px">
            <div>
                <p style="color:var(--primary);font-weight:700;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Latest Insights</p>
                <h2 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800">Career Tips & Articles</h2>
            </div>
            <a href="{{ url('/blog') }}" class="btn btn-outline">All Articles <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid-3">
            @foreach($latestPosts as $post)
            @php $emojis = ['💡','🚀','📊','🎯','🌟','💪']; @endphp
            <a href="{{ url('/blog/'.$post->slug) }}" class="blog-card">
                <div class="blog-thumb" style="background:linear-gradient(135deg,{{ ['#6C3FE8','#FF6B35','#00D4A1'][rand(0,2)] }},{{ ['#A855F7','#FF8C00','#0EA5E9'][rand(0,2)] }})">
                    {{ $emojis[array_rand($emojis)] }}
                </div>
                <div class="blog-body">
                    <div class="blog-cat">{{ $post->category ?? 'Career Tips' }}</div>
                    <div class="blog-title">{{ $post->title }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted);line-height:1.5;margin:8px 0">{{ Str::limit($post->excerpt ?? $post->content, 90) }}</div>
                    <div class="blog-date"><i class="fas fa-calendar-alt fa-xs"></i> {{ optional($post->published_at)->format('M d, Y') ?? 'Recently' }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="cta-section">
    <div style="position:relative">
        <div style="font-size:3rem;margin-bottom:16px">🚀</div>
        <h2 style="font-family:'Syne',sans-serif;font-size:2.2rem;font-weight:800;margin-bottom:16px">Ready to Shape Your Future?</h2>
        <p style="color:var(--text-muted);font-size:1rem;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;line-height:1.7">
            Join 10,000+ students who have found their career direction with CareerPath Pakistan. It's free to get started.
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg"><i class="fas fa-user-plus"></i> Create Free Account</a>
            <a href="{{ route('quiz.index') }}" class="btn btn-outline btn-lg"><i class="fas fa-clipboard-question"></i> Try Career Quiz</a>
        </div>
    </div>
</section>

@endsection
