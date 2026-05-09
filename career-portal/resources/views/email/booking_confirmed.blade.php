<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed — CareerGuide.pk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f8; color: #1a1a2e; }
        .wrapper { max-width: 600px; margin: 32px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #6C3FE8 0%, #A855F7 100%); padding: 36px 40px; text-align: center; }
        .header .logo { font-size: 1.5rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; }
        .header .logo span { color: #00D4A1; }
        .header h1 { color: #fff; font-size: 1.3rem; font-weight: 700; margin-top: 16px; }
        .header .check { width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 12px; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 1rem; color: #444; margin-bottom: 20px; line-height: 1.6; }
        .detail-card { background: #f8f7ff; border: 1px solid #e8e4ff; border-radius: 12px; padding: 24px; margin: 24px 0; }
        .detail-card h3 { font-size: .85rem; font-weight: 700; color: #6C3FE8; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 16px; }
        .detail-row { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-icon { width: 32px; height: 32px; background: #ede9ff; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; flex-shrink: 0; }
        .detail-label { font-size: .75rem; color: #888; margin-bottom: 2px; }
        .detail-value { font-size: .95rem; font-weight: 600; color: #1a1a2e; }
        .status-badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: .8rem; font-weight: 700; background: #d1fae5; color: #065f46; margin: 8px 0; }
        .btn { display: inline-block; background: linear-gradient(135deg, #6C3FE8, #A855F7); color: #fff; text-decoration: none; padding: 14px 32px; border-radius: 10px; font-weight: 700; font-size: .95rem; margin: 24px 0 8px; }
        .note { background: #fff8f0; border-left: 3px solid #FF6B35; border-radius: 0 8px 8px 0; padding: 14px 16px; margin: 20px 0; font-size: .875rem; color: #555; line-height: 1.6; }
        .footer { background: #f8f7ff; padding: 24px 40px; text-align: center; border-top: 1px solid #eee; }
        .footer p { font-size: .8rem; color: #999; line-height: 1.7; }
        .footer a { color: #6C3FE8; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Header --}}
    <div class="header">
        <div class="logo">Career<span>Guide</span>.pk</div>
        <div style="margin-top:20px">
            <div class="check">✅</div>
            <h1>Your Booking is Confirmed!</h1>
        </div>
    </div>

    {{-- Body --}}
    <div class="body">
        <p class="greeting">
            Hi <strong>{{ $booking->user->name ?? 'there' }}</strong>,<br><br>
            Great news! Your counseling session has been <strong>confirmed</strong>.
            Here are your booking details:
        </p>

        {{-- Booking Details Card --}}
        <div class="detail-card">
            <h3>📋 Booking Details</h3>

            <div class="detail-row">
                <div class="detail-icon">👤</div>
                <div>
                    <div class="detail-label">Counselor</div>
                    <div class="detail-value">{{ $booking->counselor->user->name ?? 'Your Counselor' }}</div>
                    @if($booking->counselor->title ?? false)
                        <div style="font-size:.8rem;color:#888;margin-top:2px">{{ $booking->counselor->title }}</div>
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">📅</div>
                <div>
                    <div class="detail-label">Date</div>
                    <div class="detail-value">
                        {{ $booking->booking_date instanceof \Carbon\Carbon
                            ? $booking->booking_date->format('l, d F Y')
                            : \Carbon\Carbon::parse($booking->booking_date)->format('l, d F Y') }}
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">🕐</div>
                <div>
                    <div class="detail-label">Time</div>
                    <div class="detail-value">
                        {{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">💻</div>
                <div>
                    <div class="detail-label">Meeting Type</div>
                    <div class="detail-value">{{ ucfirst($booking->meeting_type ?? 'Online') }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">💰</div>
                <div>
                    <div class="detail-label">Session Fee</div>
                    <div class="detail-value">PKR {{ number_format($booking->fee ?? 0) }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">🔖</div>
                <div>
                    <div class="detail-label">Status</div>
                    <span class="status-badge">✅ Confirmed</span>
                </div>
            </div>

            @if($booking->meeting_link ?? false)
            <div class="detail-row">
                <div class="detail-icon">🔗</div>
                <div>
                    <div class="detail-label">Meeting Link</div>
                    <div class="detail-value">
                        <a href="{{ $booking->meeting_link }}" style="color:#6C3FE8">
                            {{ $booking->meeting_link }}
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        @if($booking->student_message ?? false)
        <div class="note">
            <strong>Your message to counselor:</strong><br>
            "{{ $booking->student_message }}"
        </div>
        @endif

        <div style="text-align:center">
            <a href="{{ url('/dashboard') }}" class="btn">View My Dashboard</a>
        </div>

        <div class="note" style="margin-top:16px">
            <strong>📌 Reminder:</strong> Please be available 5 minutes before your session time.
            If you need to cancel or reschedule, please do so at least 24 hours in advance from your dashboard.
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>
            This email was sent by <strong>CareerGuide.pk</strong><br>
            Need help? <a href="mailto:support@careerguide.pk">support@careerguide.pk</a><br><br>
            <span style="color:#ccc">© {{ date('Y') }} CareerGuide.pk — All rights reserved</span>
        </p>
    </div>

</div>
</body>
</html>