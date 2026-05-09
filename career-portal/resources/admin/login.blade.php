<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — CareerPath</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--primary:#6C3FE8;--gradient:linear-gradient(135deg,#6C3FE8,#A855F7,#FF6B35);--dark:#0D0D1A;--dark-2:#13131F;--dark-3:#1A1A2E;--card:#1E1E30;--border:rgba(255,255,255,.08);--text:#E8E8F0;--text-muted:#8888A8}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--dark);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;position:relative;overflow:hidden}
        body::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 50% 40%,rgba(108,63,232,.15) 0%,transparent 70%)}
        .grid-bg{position:absolute;inset:0;background-image:linear-gradient(rgba(108,63,232,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(108,63,232,.06) 1px,transparent 1px);background-size:60px 60px}
        .auth-box{position:relative;background:var(--dark-2);border:1px solid var(--border);border-radius:24px;padding:48px 44px;width:100%;max-width:420px;box-shadow:0 40px 80px rgba(0,0,0,.5)}
        .auth-box::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gradient);border-radius:24px 24px 0 0}
        .brand{display:flex;align-items:center;gap:10px;justify-content:center;margin-bottom:32px}
        .logo-icon{width:44px;height:44px;background:var(--gradient);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px}
        .logo-text{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .admin-badge{display:flex;align-items:center;justify-content:center;gap:6px;padding:6px 14px;background:rgba(108,63,232,.15);border:1px solid rgba(108,63,232,.3);border-radius:50px;font-size:.75rem;font-weight:700;color:#A78BFA;text-transform:uppercase;letter-spacing:1px;margin-bottom:28px}
        h1{font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800;text-align:center;margin-bottom:6px}
        .subtitle{color:var(--text-muted);font-size:.875rem;text-align:center;margin-bottom:30px}
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:.8rem;font-weight:700;color:var(--text-muted);margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px}
        .input-wrap{position:relative}
        .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.9rem}
        .form-control{width:100%;padding:13px 14px 13px 42px;background:var(--dark-3);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:.9rem;font-family:inherit;transition:all .2s;outline:none}
        .form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,.15)}
        .form-control::placeholder{color:var(--text-muted)}
        .btn{padding:14px;border-radius:10px;font-size:.95rem;font-weight:700;cursor:pointer;border:none;display:flex;align-items:center;justify-content:center;gap:10px;transition:all .25s;font-family:inherit;width:100%;background:var(--gradient);color:white;box-shadow:0 4px 20px rgba(108,63,232,.4)}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(108,63,232,.5)}
        .error-msg{padding:12px 16px;background:rgba(229,62,62,.15);border:1px solid rgba(229,62,62,.3);border-radius:10px;color:#FC8181;font-size:.875rem;margin-bottom:18px;display:flex;align-items:center;gap:10px}
        .back-link{display:flex;align-items:center;justify-content:center;gap:8px;color:var(--text-muted);font-size:.85rem;text-decoration:none;margin-top:22px;transition:color .2s}
        .back-link:hover{color:var(--text)}
    </style>
</head>
<body>
<div class="grid-bg"></div>
<div class="auth-box">
    <div class="brand">
        <div class="logo-icon">🎓</div>
        <span class="logo-text">CareerPath</span>
    </div>
    <div class="admin-badge"><i class="fas fa-shield-halved"></i> Admin Portal</div>
    <h1>Admin Login</h1>
    <p class="subtitle">Sign in with your administrator credentials</p>

    @if($errors->any())
    <div class="error-msg"><i class="fas fa-circle-xmark"></i> {{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="admin@careerpath.pk" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="form-group" style="margin-bottom:24px">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn">
            <i class="fas fa-shield-halved"></i> Sign In as Admin
        </button>
    </form>

    <a href="{{ url('/') }}" class="back-link">
        <i class="fas fa-arrow-left fa-sm"></i> Back to Website
    </a>
</div>
</body>
</html>
