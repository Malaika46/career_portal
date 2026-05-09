@extends('layouts.app')
@section('title', 'Booking Confirmed — CareerPath')

@push('styles')
<style>
    .confirm-hero{min-height:90vh;display:flex;align-items:center;justify-content:center;padding:60px 5%;text-align:center;background:radial-gradient(ellipse 70% 60% at 50% 30%,rgba(0,212,161,.1) 0%,transparent 70%)}
    .confirm-card{background:var(--card);border:1px solid rgba(0,212,161,.25);border-radius:24px;padding:50px;max-width:580px;width:100%;position:relative;overflow:hidden}
    .confirm-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#00D4A1,#6C3FE8)}
    .check-circle{width:80px;height:80px;border-radius:50%;background:rgba(0,212,161,.15);border:2px solid rgba(0,212,161,.4);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:2rem;animation:popIn .6s ease}
    @keyframes popIn{0%{transform:scale(0)}70%{transform:scale(1.1)}100%{transform:scale(1)}}
    .booking-details{background:var(--dark-3);border-radius:14px;padding:20px;margin:24px 0;text-align:left}
    .detail-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);font-size:.875rem}
    .detail-row:last-child{border-bottom:none}
    .detail-label{color:var(--text-muted)}
    .detail-value{font-weight:600}
</style>
@endpush

@section('content')
<div class="confirm-hero">
    <div class="confirm-card">
        <div class="check-circle">✅</div>
        <h1 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:10px">Booking Confirmed!</h1>
        <p style="color:var(--text-muted);line-height:1.7;margin-bottom:4px">
            Your session with <strong style="color:var(--text)">{{ $booking->counselor->user->name ?? 'the counselor' }}</strong> has been successfully booked.
        </p>
        <div style="display:inline-block;padding:6px 16px;background:rgba(255,107,53,.12);border:1px solid rgba(255,107,53,.25);border-radius:50px;font-size:.78rem;color:#FF6B35;font-weight:600;margin:12px 0">
            ⏳ Awaiting counselor confirmation
        </div>

        <div class="booking-details">
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-user-tie fa-sm"></i> Counselor</span>
                <span class="detail-value">{{ $booking->counselor->user->name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-calendar fa-sm"></i> Date</span>
                <span class="detail-value">{{ optional($booking->booking_date)->format('D, d M Y') ?? 'TBD' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-clock fa-sm"></i> Time</span>
                <span class="detail-value">{{ $booking->booking_time ?? 'TBD' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-video fa-sm"></i> Type</span>
                <span class="detail-value">{{ ucfirst($booking->meeting_type ?? 'Online') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-money-bill fa-sm"></i> Fee</span>
                <span class="detail-value" style="color:var(--accent)">PKR {{ number_format($booking->fee ?? 0) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-hashtag fa-sm"></i> Booking ID</span>
                <span class="detail-value" style="font-family:monospace">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="badge badge-warning">{{ ucfirst($booking->status) }}</span>
            </div>
        </div>

        <div style="background:rgba(0,212,161,.08);border:1px solid rgba(0,212,161,.15);border-radius:12px;padding:16px;margin-bottom:24px;font-size:.83rem;color:var(--text-muted);text-align:left">
            <i class="fas fa-envelope" style="color:#00D4A1;margin-right:8px"></i>
            A confirmation email has been sent to <strong style="color:var(--text)">{{ auth()->user()->email ?? '' }}</strong>. The counselor will confirm your booking shortly.
        </div>

        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
            <a href="{{ url('/dashboard') }}" class="btn btn-primary"><i class="fas fa-gauge"></i> My Dashboard</a>
            <a href="{{ route('careers.index') }}" class="btn btn-outline"><i class="fas fa-compass"></i> Explore Careers</a>
        </div>
    </div>
</div>
@endsection
