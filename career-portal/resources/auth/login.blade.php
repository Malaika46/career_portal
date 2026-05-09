<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CareerPath Pakistan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #6C3FE8;
            --gradient: linear-gradient(135deg, #6C3FE8 0%, #A855F7 50%, #FF6B35 100%);
            --dark: #0D0D1A;
            --dark-2: #13131F;
            --dark-3: #1A1A2E;
            --card: #1E1E30;
            --border: rgba(255,255,255,0.08);
            --text: #E8E8F0;
            --text-muted: #8888A8;
        }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif;background:var(--dark);color:var(--text);min-height:100vh;display:flex; }

        .auth-left {
            flex: 1;
            background:
                radial-gradient(ellipse 70% 60% at 50% 50%, rgba(108,63,232,0.3) 0%, transparent 70%),
                var(--dark-2);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content:'';
            position:absolute;inset:0;
            background-image:linear-gradient(rgba(108,63,232,0.07) 1px,transparent 1px),
                             linear-gradient(90deg,rgba(108,63,232,0.07) 1px,transparent 1px);
            background-size:50px 50px;
        }
        .auth-left-content { position:relative;text-align:center;max-width:420px; }
        .auth-logo { display:inline-flex;align-items:center;gap:10px;margin-bottom:50px;text-decoration:none; }
        .logo-icon { width:42px;height:42px;background:var(--gradient);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px; }
        .logo-text { font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text; }

        .auth-illustration { font-size:6rem;margin-bottom:30px;display:block;animation:float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }

        .auth-left h2 { font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:14px; }
        .auth-left p { color:var(--text-muted);line-height:1.7;font-size:0.95rem; }

        .features { margin-top:36px;display:flex;flex-direction:column;gap:14px;text-align:left; }
        .feature-item { display:flex;align-items:center;gap:12px;font-size:0.875rem; }
        .feature-icon { width:32px;height:32px;border-radius:8px;background:rgba(108,63,232,0.2);border:1px solid rgba(108,63,232,0.3);display:flex;align-items:center;justify-content:center;color:#A78BFA;flex-shrink:0; }

        .auth-right {
            width: 480px;
            background: var(--dark-2);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }

        .auth-card { width:100%; }
        .auth-card h1 { font-family:'Syne',sans-serif;font-size:1.7rem;font-weight:800;margin-bottom:6px; }
        .auth-card .subtitle { color:var(--text-muted);font-size:0.9rem;margin-bottom:36px; }

        .form-group { margin-bottom:18px; }
        .form-label { display:block;font-size:0.82rem;font-weight:600;color:var(--text-muted);margin-bottom:7px;text-transform:uppercase;letter-spacing:0.5px; }
        .input-wrap { position:relative; }
        .input-icon { position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.9rem; }
        .form-control { width:100%;padding:12px 14px 12px 40px;background:var(--dark-3);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:0.9rem;font-family:inherit;transition:all 0.2s;outline:none; }
        .form-control:focus { border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,0.15); }
        .form-control::placeholder { color:var(--text-muted); }

        .form-footer { display:flex;justify-content:space-between;align-items:center;margin-bottom:22px; }
        .remember { display:flex;align-items:center;gap:8px;font-size:0.875rem;color:var(--text-muted);cursor:pointer; }
        .forgot { font-size:0.875rem;color:#A78BFA;text-decoration:none; }
        .forgot:hover { color:var(--primary); }

        .btn { padding:13px 24px;border-radius:10px;font-size:0.9rem;font-weight:700;cursor:pointer;border:none;display:flex;align-items:center;justify-content:center;gap:10px;transition:all 0.25s;font-family:inherit;width:100%; }
        .btn-primary { background:var(--gradient);color:white;box-shadow:0 4px 20px rgba(108,63,232,0.4); }
        .btn-primary:hover { transform:translateY(-2px);box-shadow:0 8px 30px rgba(108,63,232,0.5); }

        .divider { display:flex;align-items:center;gap:14px;margin:22px 0; }
        .divider::before,.divider::after { content:'';flex:1;height:1px;background:var(--border); }
        .divider span { font-size:0.8rem;color:var(--text-muted); }

        .social-btn { width:100%;padding:11px;background:var(--card);border:1px solid var(--border);border-radius:10px;color:var(--text);display:flex;align-items:center;justify-content:center;gap:10px;font-size:0.875rem;font-weight:500;cursor:pointer;font-family:inherit;transition:all 0.2s;margin-bottom:10px;text-decoration:none; }
        .social-btn:hover { background:var(--dark-3);border-color:var(--primary); }

        .auth-switch { text-align:center;margin-top:24px;font-size:0.875rem;color:var(--text-muted); }
        .auth-switch a { color:#A78BFA;text-decoration:none;font-weight:600; }

        .error-msg { padding:12px 16px;background:rgba(229,62,62,0.15);border:1px solid rgba(229,62,62,0.3);border-radius:10px;color:#FC8181;font-size:0.875rem;margin-bottom:18px;display:flex;align-items:center;gap:10px; }

        @media (max-width:900px) { .auth-left { display:none; } .auth-right { width:100%; } }
        @media (max-width:480px) { .auth-right { padding:40px 24px; } }
    </style>
</head>
<body>
<div class="auth-left">
    <div class="auth-left-content">
        <a href="{{ url('/') }}" class="auth-logo">
            <div class="logo-icon">🎓</div>
            <span class="logo-text">CareerPath</span>
        </a>
        <span class="auth-illustration">🚀</span>
        <h2>Start Your Career Journey</h2>
        <p>Pakistan's most comprehensive platform to discover, explore and plan your perfect career path.</p>
        <div class="features">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-clipboard-question fa-sm"></i></div>
                <span>AI-powered career personality quiz</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-map fa-sm"></i></div>
                <span>Step-by-step career roadmaps</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-user-tie fa-sm"></i></div>
                <span>Book sessions with expert counselors</span>
            </div>
        </div>
    </div>
</div>

<div class="auth-right">
    <div class="auth-card">
        <h1>Welcome back 👋</h1>
        <p class="subtitle">Login to continue your career journey</p>

        @if($errors->any())
        <div class="error-msg">
            <i class="fas fa-circle-xmark"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <div class="form-footer">
                <label class="remember">
                    <input type="checkbox" name="remember" style="accent-color:var(--primary)"> Remember me
                </label>
                <a href="#" class="forgot">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-right-to-bracket"></i> Sign In
            </button>
        </form>

        <div class="auth-switch">
            Don't have an account? <a href="{{ route('register') }}">Create one free</a>
        </div>
    </div>
</div>
</body>
</html>
