@extends('layouts.app')
@section('title', ($counselor->user->name ?? 'Counselor') . ' — CareerPath')

@push('styles')
<style>
.profile-hero{padding:60px 5%;background:linear-gradient(180deg,rgba(108,63,232,.15) 0%,transparent 100%);border-bottom:1px solid var(--border)}
.profile-layout{display:grid;grid-template-columns:1fr 320px;gap:32px;padding:60px 5%;max-width:1100px;margin:0 auto;align-items:start}
.info-row{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);font-size:.875rem}
.info-row:last-child{border-bottom:none}
@media(max-width:1024px){.profile-layout{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="profile-hero">
    <div style="max-width:1100px;margin:0 auto">
        <div style="display:flex;gap:6px;font-size:.82rem;color:var(--text-muted);margin-bottom:24px;align-items:center">
            <a href="{{ route('counselors.index') }}" style="color:var(--text-muted);text-decoration:none">Counselors</a>
            <i class="fas fa-chevron-right fa-xs"></i>
            <span style="color:var(--primary)">{{ $counselor->user->name ?? 'Profile' }}</span>
        </div>
        <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap">
            <div style="width:80px;height:80px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;border:3px solid rgba(108,63,232,.35);flex-shrink:0">
                {{ substr($counselor->user->name ?? 'C', 0, 1) }}
            </div>
            <div>
                <h1 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:4px">{{ $counselor->user->name ?? 'Counselor' }}</h1>
                <div style="color:var(--text-muted);font-size:.9rem">{{ $counselor->title ?? $counselor->specialization }}</div>
                <div style="color:#FBBF24;font-size:.9rem;margin-top:6px">
                    @for($s=0;$s<5;$s++){{ $s < round($counselor->rating ?? 4) ? '★' : '☆' }}@endfor
                    <span style="color:var(--text-muted);font-size:.8rem">({{ number_format($counselor->rating ?? 4.5, 1) }})</span>
                </div>
            </div>
            <div style="margin-left:auto">
                @if($counselor->is_active)
                <a href="{{ route('dashboard.book.create', $counselor->id) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-check"></i> Book Session — PKR {{ number_format($counselor->session_fee) }}
                </a>
                @else
                <span class="badge badge-danger" style="padding:10px 16px;font-size:.85rem">Currently Unavailable</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="profile-layout">
    <div>
        @if($counselor->bio)
        <div class="card" style="margin-bottom:24px">
            <h3 style="font-weight:700;font-size:1rem;margin-bottom:12px"><i class="fas fa-user" style="color:var(--primary);margin-right:8px"></i>About</h3>
            <p style="font-size:.9rem;color:var(--text-muted);line-height:1.8">{{ $counselor->bio }}</p>
        </div>
        @endif

        @if($counselor->expertise_areas)
        <div class="card" style="margin-bottom:24px">
            <h3 style="font-weight:700;font-size:1rem;margin-bottom:14px"><i class="fas fa-star" style="color:#FBBF24;margin-right:8px"></i>Expertise Areas</h3>
            <div style="display:flex;flex-wrap:wrap;gap:8px">
                @php $areas = is_array($counselor->expertise_areas) ? $counselor->expertise_areas : json_decode($counselor->expertise_areas, true) ?? []; @endphp
                @foreach($areas as $area)
                <span style="padding:6px 14px;background:rgba(108,63,232,.12);border:1px solid rgba(108,63,232,.25);border-radius:50px;font-size:.82rem;font-weight:600;color:#A78BFA">{{ $area }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="card">
            <h3 style="font-weight:700;font-size:1rem;margin-bottom:14px"><i class="fas fa-calendar-check" style="color:var(--accent);margin-right:8px"></i>Book a Session</h3>
            <p style="font-size:.875rem;color:var(--text-muted);margin-bottom:16px;line-height:1.7">
                Ready to get expert career guidance? Book a 60-minute session with {{ $counselor->user->name ?? 'this counselor' }}.
            </p>
            @if($counselor->is_active)
            <a href="{{ route('dashboard.book.create', $counselor->id) }}" class="btn btn-primary btn-block">
                <i class="fas fa-calendar-plus"></i> Book Now — PKR {{ number_format($counselor->session_fee) }}/session
            </a>
            @else
            <p style="text-align:center;color:var(--text-muted);font-size:.875rem">This counselor is currently unavailable for bookings.</p>
            @endif
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:20px">
            <h3 style="font-weight:700;font-size:.95rem;margin-bottom:16px">Quick Info</h3>
            <div class="info-row">
                <span style="color:var(--text-muted)">Specialization</span>
                <span style="font-weight:600;text-align:right;max-width:55%">{{ $counselor->specialization }}</span>
            </div>
            <div class="info-row">
                <span style="color:var(--text-muted)">Experience</span>
                <span style="font-weight:600">{{ $counselor->experience_years }} years</span>
            </div>
            <div class="info-row">
                <span style="color:var(--text-muted)">Session Fee</span>
                <span style="font-weight:700;color:var(--accent)">PKR {{ number_format($counselor->session_fee) }}</span>
            </div>
            <div class="info-row">
                <span style="color:var(--text-muted)">Duration</span>
                <span style="font-weight:600">60 minutes</span>
            </div>
            <div class="info-row">
                <span style="color:var(--text-muted)">Status</span>
                <span class="badge {{ $counselor->is_active ? 'badge-success' : 'badge-danger' }}">{{ $counselor->is_active ? '● Available' : '○ Unavailable' }}</span>
            </div>
        </div>

        <div style="background:rgba(0,212,161,.08);border:1px solid rgba(0,212,161,.2);border-radius:14px;padding:18px">
            <h4 style="font-weight:700;font-size:.9rem;margin-bottom:10px;color:#00D4A1"><i class="fas fa-shield-check"></i> Session Includes</h4>
            <ul style="list-style:none;display:flex;flex-direction:column;gap:8px;font-size:.83rem;color:var(--text-muted)">
                <li><i class="fas fa-check fa-xs" style="color:#00D4A1;margin-right:8px"></i>60-minute video/in-person session</li>
                <li><i class="fas fa-check fa-xs" style="color:#00D4A1;margin-right:8px"></i>Personalized career advice</li>
                <li><i class="fas fa-check fa-xs" style="color:#00D4A1;margin-right:8px"></i>Written session summary</li>
                <li><i class="fas fa-check fa-xs" style="color:#00D4A1;margin-right:8px"></i>Follow-up Q&A support</li>
            </ul>
        </div>
    </div>
</div>
@endsection
