@extends('layouts.app')
@section('title', 'Blog — CareerPath Pakistan')

@push('styles')
<style>
:root{--primary:#6C3FE8;--secondary:#FF6B35;--accent:#00D4A1;--dark:#0D0D1A;--dark-2:#13131F;--dark-3:#1A1A2E;--card:#1E1E30;--card-2:#252538;--border:rgba(255,255,255,0.08);--text:#E8E8F0;--text-muted:#8888A8;--gradient:linear-gradient(135deg,#6C3FE8 0%,#A855F7 50%,#FF6B35 100%)}

/* HERO */
.blog-hero{background:linear-gradient(135deg,rgba(108,63,232,.18) 0%,rgba(255,107,53,.08) 100%),var(--dark-2);border-bottom:1px solid var(--border);padding:60px 5% 50px;text-align:center}
.blog-hero h1{font-family:'Syne',sans-serif;font-size:2.4rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:12px}
.blog-hero p{color:var(--text-muted);font-size:1rem;max-width:560px;margin:0 auto 28px}

/* SEARCH BAR */
.search-wrap{max-width:500px;margin:0 auto;position:relative}
.search-wrap input{width:100%;padding:14px 50px 14px 18px;background:var(--card);border:1px solid var(--border);border-radius:12px;color:var(--text);font-size:.9rem;font-family:inherit;outline:none;transition:all .2s}
.search-wrap input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,.15)}
.search-wrap input::placeholder{color:var(--text-muted)}
.search-wrap i{position:absolute;right:16px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none}

/* BODY */
.blog-body{max-width:1280px;margin:0 auto;padding:40px 5%}

/* CATEGORY PILLS */
.category-pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:32px}
.cpill{padding:7px 16px;border-radius:50px;font-size:.8rem;font-weight:600;cursor:pointer;border:1px solid var(--border);background:var(--card);color:var(--text-muted);text-decoration:none;transition:all .2s}
.cpill:hover,.cpill.active{background:rgba(108,63,232,.2);border-color:rgba(108,63,232,.4);color:#A78BFA}

/* FEATURED POST */
.featured-card{background:var(--card);border:1px solid var(--border);border-radius:20px;overflow:hidden;display:grid;grid-template-columns:1fr 1fr;margin-bottom:40px;transition:all .3s;text-decoration:none}
.featured-card:hover{border-color:rgba(108,63,232,.35);box-shadow:0 16px 40px rgba(108,63,232,.15);transform:translateY(-3px)}
.featured-img{background:linear-gradient(135deg,rgba(108,63,232,.4),rgba(255,107,53,.2));min-height:260px;display:flex;align-items:center;justify-content:center;font-size:5rem}
.featured-body{padding:32px}
.featured-body .cat-tag{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#A78BFA;margin-bottom:10px;display:block}
.featured-body h2{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;line-height:1.35;color:var(--text);margin-bottom:10px}
.featured-body p{color:var(--text-muted);font-size:.875rem;line-height:1.7;margin-bottom:20px}
.post-meta{display:flex;align-items:center;gap:16px;font-size:.78rem;color:var(--text-muted)}
.post-meta span{display:flex;align-items:center;gap:5px}

/* POSTS GRID */
.posts-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.post-card{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden;text-decoration:none;transition:all .3s;display:flex;flex-direction:column}
.post-card:hover{border-color:rgba(108,63,232,.3);box-shadow:0 12px 30px rgba(108,63,232,.12);transform:translateY(-4px)}
.post-thumb{height:150px;display:flex;align-items:center;justify-content:center;font-size:3.5rem;background:linear-gradient(135deg,rgba(108,63,232,.15),rgba(0,212,161,.08))}
.post-body{padding:18px;flex:1;display:flex;flex-direction:column}
.post-body .cat-tag{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#A78BFA;margin-bottom:8px;display:block}
.post-body h3{font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;line-height:1.4;color:var(--text);margin-bottom:8px;flex:1}
.post-body p{color:var(--text-muted);font-size:.8rem;line-height:1.65;margin-bottom:14px}
.post-footer{display:flex;align-items:center;justify-content:space-between;font-size:.75rem;color:var(--text-muted);padding-top:12px;border-top:1px solid var(--border);margin-top:auto}

/* SIDEBAR */
.blog-layout{display:grid;grid-template-columns:1fr 300px;gap:32px;align-items:start}
.sidebar-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:20px;margin-bottom:20px}
.sidebar-card:last-child{margin-bottom:0}
.sidebar-title{font-weight:700;font-size:.9rem;margin-bottom:14px;display:flex;align-items:center;gap:8px}
.trend-item{display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid var(--border);text-decoration:none;transition:all .2s}
.trend-item:last-child{border-bottom:none;padding-bottom:0}
.trend-item:hover .trend-title{color:#A78BFA}
.trend-num{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:800;color:rgba(108,63,232,.35);line-height:1;min-width:28px}
.trend-title{font-size:.83rem;font-weight:600;color:var(--text);line-height:1.4}
.trend-cat{font-size:.72rem;color:var(--text-muted);margin-top:3px}

/* EMPTY STATE */
.empty-state{text-align:center;padding:60px 20px}
.empty-state .es-icon{font-size:4rem;margin-bottom:16px}
.empty-state h3{font-size:1.1rem;font-weight:700;margin-bottom:8px}
.empty-state p{color:var(--text-muted);font-size:.875rem}

/* PAGINATION */
.pagination-wrap{margin-top:36px;display:flex;justify-content:center}
.pagination-wrap .pagination{display:flex;gap:6px;list-style:none}
.pagination-wrap .page-item .page-link{padding:8px 14px;border-radius:8px;background:var(--card);border:1px solid var(--border);color:var(--text-muted);text-decoration:none;font-size:.85rem;transition:all .2s}
.pagination-wrap .page-item.active .page-link,.pagination-wrap .page-item .page-link:hover{background:rgba(108,63,232,.2);border-color:rgba(108,63,232,.4);color:#A78BFA}

/* NEWSLETTER */
.newsletter-box{background:linear-gradient(135deg,rgba(108,63,232,.2),rgba(0,212,161,.08));border:1px solid rgba(108,63,232,.25);border-radius:16px;padding:24px;text-align:center;margin-top:8px}
.newsletter-box h4{font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;margin-bottom:6px}
.newsletter-box p{font-size:.8rem;color:var(--text-muted);margin-bottom:14px;line-height:1.5}
.newsletter-input{display:flex;gap:8px}
.newsletter-input input{flex:1;padding:10px 14px;background:var(--dark-3);border:1px solid var(--border);border-radius:8px;color:var(--text);font-size:.83rem;font-family:inherit;outline:none}
.newsletter-input input:focus{border-color:var(--primary)}
.newsletter-input input::placeholder{color:var(--text-muted)}

@media(max-width:1024px){
    .posts-grid{grid-template-columns:repeat(2,1fr)}
    .blog-layout{grid-template-columns:1fr}
    .featured-card{grid-template-columns:1fr}
    .featured-img{min-height:160px}
}
@media(max-width:600px){
    .posts-grid{grid-template-columns:1fr}
    .blog-hero h1{font-size:1.7rem}
    .blog-body{padding:28px 4%}
    .featured-body{padding:20px}
    .featured-body h2{font-size:1.2rem}
}
</style>
@endpush

@section('content')

{{-- HERO --}}
<div class="blog-hero">
    <h1>📰 Career Insights &amp; Tips</h1>
    <p>Stay ahead with the latest career advice, industry insights, and success stories from Pakistan's top professionals.</p>
    <div class="search-wrap">
        <form action="{{ route('blog.index') }}" method="GET">
            <input type="text" name="search" placeholder="Search articles…" value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </form>
    </div>
</div>

<div class="blog-body">

    {{-- CATEGORY PILLS --}}
    <div class="category-pills">
        <a href="{{ route('blog.index') }}" class="cpill {{ !request('category') ? 'active' : '' }}">
            All Posts
        </a>
        @foreach(['Career Tips','Industry Insights','Success Stories','Education','Mental Health','Pakistan Jobs'] as $cat)
        <a href="{{ route('blog.index', ['category' => $cat]) }}" class="cpill {{ request('category')==$cat ? 'active' : '' }}">
            {{ $cat }}
        </a>
        @endforeach
    </div>

    <div class="blog-layout">

        {{-- MAIN CONTENT --}}
        <div>

            {{-- FEATURED / LATEST POST --}}
            @if(isset($featuredPost) && $featuredPost)
            <a href="{{ route('blog.show', $featuredPost->slug) }}" class="featured-card">
                <div class="featured-img">
                    {{ match($featuredPost->category) {
                        'Career Tips'        => '💡',
                        'Industry Insights'  => '📊',
                        'Success Stories'    => '🏆',
                        'Education'          => '📚',
                        'Mental Health'      => '🧠',
                        'Pakistan Jobs'      => '🇵🇰',
                        default              => '📰'
                    } }}
                </div>
                <div class="featured-body">
                    <span class="cat-tag">⭐ Featured &nbsp;·&nbsp; {{ $featuredPost->category ?? 'General' }}</span>
                    <h2>{{ $featuredPost->title }}</h2>
                    <p>{{ Str::limit($featuredPost->excerpt ?? $featuredPost->content, 150) }}</p>
                    <div class="post-meta">
                        <span><i class="fas fa-user"></i> {{ $featuredPost->author->name ?? 'CareerPath Team' }}</span>
                        <span><i class="fas fa-calendar"></i> {{ optional($featuredPost->published_at)->format('d M Y') }}</span>
                        <span><i class="fas fa-clock"></i> {{ ceil(str_word_count(strip_tags($featuredPost->content ?? '')) / 200) }} min read</span>
                    </div>
                </div>
            </a>
            @endif

            {{-- POSTS GRID --}}
            @if($posts->count() > 0)
            <div class="posts-grid">
                @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
                    <div class="post-thumb">
                        {{ match($post->category) {
                            'Career Tips'        => '💡',
                            'Industry Insights'  => '📊',
                            'Success Stories'    => '🏆',
                            'Education'          => '📚',
                            'Mental Health'      => '🧠',
                            'Pakistan Jobs'      => '🇵🇰',
                            default              => '📰'
                        } }}
                    </div>
                    <div class="post-body">
                        <span class="cat-tag">{{ $post->category ?? 'General' }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ Str::limit($post->excerpt ?? $post->content, 100) }}</p>
                        <div class="post-footer">
                            <span><i class="fas fa-user fa-xs"></i> {{ $post->author->name ?? 'CareerPath' }}</span>
                            <span><i class="fas fa-calendar fa-xs"></i> {{ optional($post->published_at)->format('d M Y') }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            @if($posts->hasPages())
            <div class="pagination-wrap">
                {{ $posts->appends(request()->query())->links() }}
            </div>
            @endif

            @else
            <div class="empty-state">
                <div class="es-icon">📭</div>
                <h3>No articles found</h3>
                <p>
                    @if(request('search'))
                        No results for "{{ request('search') }}". Try a different keyword.
                    @elseif(request('category'))
                        No posts in "{{ request('category') }}" yet. Check back soon!
                    @else
                        No blog posts published yet. Check back soon!
                    @endif
                </p>
                @if(request('search') || request('category'))
                <a href="{{ route('blog.index') }}" class="btn btn-outline btn-sm" style="margin-top:16px">
                    <i class="fas fa-arrow-left"></i> View All Posts
                </a>
                @endif
            </div>
            @endif

        </div>

        {{-- SIDEBAR --}}
        <div>

            {{-- TRENDING --}}
            <div class="sidebar-card">
                <div class="sidebar-title"><i class="fas fa-fire" style="color:#FF6B35"></i> Trending Posts</div>
                @forelse($trendingPosts ?? [] as $i => $tp)
                <a href="{{ route('blog.show', $tp->slug) }}" class="trend-item">
                    <div class="trend-num">{{ $i + 1 }}</div>
                    <div>
                        <div class="trend-title">{{ $tp->title }}</div>
                        <div class="trend-cat">{{ $tp->category ?? 'General' }}</div>
                    </div>
                </a>
                @empty
                <p style="font-size:.82rem;color:var(--text-muted);text-align:center;padding:12px 0">No trending posts yet.</p>
                @endforelse
            </div>

            {{-- CATEGORIES --}}
            <div class="sidebar-card">
                <div class="sidebar-title"><i class="fas fa-tags" style="color:#A78BFA"></i> Categories</div>
                @foreach(['Career Tips','Industry Insights','Success Stories','Education','Mental Health','Pakistan Jobs'] as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}"
                   style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border);text-decoration:none;color:var(--text-muted);font-size:.85rem;transition:color .2s"
                   onmouseover="this.style.color='#A78BFA'" onmouseout="this.style.color='var(--text-muted)'">
                    <span>{{ $cat }}</span>
                    @if(isset($categoryCounts[$cat]))
                    <span class="badge badge-primary" style="font-size:.7rem">{{ $categoryCounts[$cat] }}</span>
                    @endif
                </a>
                @endforeach
            </div>

            {{-- NEWSLETTER --}}
            <div class="sidebar-card">
                <div class="newsletter-box">
                    <h4>📬 Career Newsletter</h4>
                    <p>Get weekly career tips & job updates delivered to your inbox.</p>
                    <div class="newsletter-input">
                        <input type="email" placeholder="your@email.com">
                        <button class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>

            {{-- QUICK LINKS --}}
            <div class="sidebar-card">
                <div class="sidebar-title"><i class="fas fa-bolt" style="color:#FBBF24"></i> Explore More</div>
                <a href="{{ route('careers.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--dark-3);border-radius:10px;text-decoration:none;color:var(--text);font-size:.85rem;font-weight:500;margin-bottom:8px;transition:all .2s" onmouseover="this.style.background='rgba(108,63,232,.1)'" onmouseout="this.style.background='var(--dark-3)'">
                    <i class="fas fa-briefcase" style="color:var(--text-muted);width:16px;text-align:center"></i> Browse Careers
                </a>
                <a href="{{ route('quiz.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--dark-3);border-radius:10px;text-decoration:none;color:var(--text);font-size:.85rem;font-weight:500;margin-bottom:8px;transition:all .2s" onmouseover="this.style.background='rgba(108,63,232,.1)'" onmouseout="this.style.background='var(--dark-3)'">
                    <i class="fas fa-wand-magic-sparkles" style="color:var(--text-muted);width:16px;text-align:center"></i> Career Quiz
                </a>
                <a href="{{ route('counselors.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--dark-3);border-radius:10px;text-decoration:none;color:var(--text);font-size:.85rem;font-weight:500;transition:all .2s" onmouseover="this.style.background='rgba(108,63,232,.1)'" onmouseout="this.style.background='var(--dark-3)'">
                    <i class="fas fa-user-tie" style="color:var(--text-muted);width:16px;text-align:center"></i> Find Counselors
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
