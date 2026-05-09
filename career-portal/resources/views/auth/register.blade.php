<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — CareerPath Pakistan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--primary:#6C3FE8;--gradient:linear-gradient(135deg,#6C3FE8 0%,#A855F7 50%,#FF6B35 100%);--dark:#0D0D1A;--dark-2:#13131F;--dark-3:#1A1A2E;--card:#1E1E30;--border:rgba(255,255,255,0.08);--text:#E8E8F0;--text-muted:#8888A8}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--dark);color:var(--text);min-height:100vh;display:flex}
        .auth-left{flex:1;background:radial-gradient(ellipse 70% 60% at 50% 50%,rgba(108,63,232,.3) 0%,transparent 70%),var(--dark-2);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:60px;position:relative;overflow:hidden}
        .auth-left::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(108,63,232,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(108,63,232,.07) 1px,transparent 1px);background-size:50px 50px}
        .auth-left-content{position:relative;text-align:center;max-width:420px}
        .auth-logo{display:inline-flex;align-items:center;gap:10px;margin-bottom:40px;text-decoration:none}
        .logo-icon{width:42px;height:42px;background:var(--gradient);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
        .logo-text{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .auth-illustration{font-size:5rem;margin-bottom:24px;display:block;animation:float 3s ease-in-out infinite}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
        .auth-left h2{font-family:'Syne',sans-serif;font-size:1.7rem;font-weight:800;margin-bottom:12px}
        .auth-left p{color:var(--text-muted);line-height:1.7;font-size:.9rem}
        .steps{margin-top:32px;display:flex;flex-direction:column;gap:12px;text-align:left}
        .step{display:flex;align-items:center;gap:12px;font-size:.875rem}
        .step-num{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;color:white}
        .step-num.done{background:var(--gradient)}
        .step-num.active{background:var(--gradient);box-shadow:0 0 15px rgba(108,63,232,.5)}
        .step-num.todo{background:var(--card);border:1px solid var(--border);color:var(--text-muted)}
        .auth-right{width:520px;background:var(--dark-2);border-left:1px solid var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:50px;overflow-y:auto}
        .auth-card{width:100%}
        .auth-card h1{font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800;margin-bottom:6px}
        .subtitle{color:var(--text-muted);font-size:.875rem;margin-bottom:28px}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:.8rem;font-weight:600;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.5px}
        .input-wrap{position:relative;display:flex;gap:8px}
        .input-wrap.solo{display:block}
        .input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem}
        .form-control{width:100%;padding:12px 13px 12px 38px;background:var(--dark-3);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:.88rem;font-family:inherit;transition:all .2s;outline:none}
        .form-control.no-icon{padding-left:13px}
        .form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,.15)}
        .form-control::placeholder{color:var(--text-muted)}
        select.form-control option{background:var(--dark-3)}
        .btn{padding:12px 20px;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;border:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:all .25s;font-family:inherit}
        .btn-primary{background:var(--gradient);color:white;box-shadow:0 4px 15px rgba(108,63,232,.4);width:100%}
        .btn-primary:hover{transform:translateY(-2px)}
        .btn-send{background:rgba(108,63,232,.2);border:1px solid rgba(108,63,232,.4);color:#A78BFA;white-space:nowrap;flex-shrink:0;padding:12px 16px;border-radius:10px;font-size:.82rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s}
        .btn-send:hover{background:rgba(108,63,232,.35)}
        .btn-send:disabled{opacity:.5;cursor:not-allowed}
        .terms{font-size:.78rem;color:var(--text-muted);text-align:center;margin-top:12px}
        .terms a{color:#A78BFA;text-decoration:none}
        .auth-switch{text-align:center;margin-top:20px;font-size:.875rem;color:var(--text-muted)}
        .auth-switch a{color:#A78BFA;text-decoration:none;font-weight:600}
        .alert{padding:12px 16px;border-radius:10px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:.875rem;font-weight:500}
        .alert-danger{background:rgba(229,62,62,.15);border:1px solid rgba(229,62,62,.3);color:#FC8181}
        .alert-success{background:rgba(0,212,161,.15);border:1px solid rgba(0,212,161,.3);color:#00D4A1}

        /* OTP steps indicator */
        .otp-step-bar{display:flex;align-items:center;gap:8px;margin-bottom:28px}
        .otp-step-item{display:flex;align-items:center;gap:8px;font-size:.8rem;font-weight:600}
        .otp-step-item .num{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700}
        .otp-step-item.active .num{background:var(--gradient);color:white}
        .otp-step-item.done .num{background:rgba(0,212,161,.2);color:#00D4A1;border:1px solid rgba(0,212,161,.4)}
        .otp-step-item.todo .num{background:var(--card);border:1px solid var(--border);color:var(--text-muted)}
        .otp-step-item.active span{color:var(--text)}
        .otp-step-item.todo span{color:var(--text-muted)}
        .otp-step-item.done span{color:#00D4A1}
        .step-line{flex:1;height:2px;background:var(--border);border-radius:2px}
        .step-line.done{background:rgba(0,212,161,.4)}

        /* OTP boxes */
        .otp-boxes{display:flex;gap:10px;justify-content:center;margin:8px 0}
        .otp-box{width:50px;height:54px;border-radius:10px;background:var(--dark-3);border:2px solid var(--border);color:var(--text);font-size:1.4rem;font-weight:700;text-align:center;font-family:inherit;outline:none;transition:all .2s}
        .otp-box:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,63,232,.15)}

        /* Timer */
        .otp-timer{text-align:center;font-size:.8rem;color:var(--text-muted);margin-top:8px}
        .otp-timer span{color:#A78BFA;font-weight:600}

        /* Panel visibility */
        #panelStep1{display:block}
        #panelStep2{display:none}
        #panelStep3{display:none}

        @media(max-width:900px){.auth-left{display:none}.auth-right{width:100%}}
        @media(max-width:480px){.auth-right{padding:30px 20px}.grid-2{grid-template-columns:1fr}}
    </style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="auth-left">
    <div class="auth-left-content">
        <a href="{{ url('/') }}" class="auth-logo">
            <div class="logo-icon">🎓</div>
            <span class="logo-text">CareerPath</span>
        </a>
        <span class="auth-illustration">🎯</span>
        <h2>Join CareerPath Pakistan</h2>
        <p>Discover your ideal career with AI-powered guidance and expert counselors.</p>
        <div class="steps">
            <div class="step"><div class="step-num done">1</div><span>Enter your email</span></div>
            <div class="step"><div class="step-num done">2</div><span>Verify with OTP sent to email</span></div>
            <div class="step"><div class="step-num active">3</div><span>Fill details & register</span></div>
        </div>
    </div>
</div>

<!-- RIGHT PANEL -->
<div class="auth-right">
    <div class="auth-card">

        @if($errors->any())
        <div class="alert alert-danger"><i class="fas fa-circle-xmark"></i> {{ $errors->first() }}</div>
        @endif
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif

        <!-- ===== STEP 1: EMAIL + SEND OTP ===== -->
        <div id="panelStep1">
            <h1>Create Account ✨</h1>
            <p class="subtitle">Enter your email to receive a verification code</p>

            <div class="otp-step-bar">
                <div class="otp-step-item active"><div class="num">1</div><span>Email</span></div>
                <div class="step-line"></div>
                <div class="otp-step-item todo"><div class="num">2</div><span>Verify OTP</span></div>
                <div class="step-line"></div>
                <div class="otp-step-item todo"><div class="num">3</div><span>Details</span></div>
            </div>

            <div class="form-group">
                <label class="form-label">Your Email Address</label>
                <div style="position:relative">
                    <i class="fas fa-envelope" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                    <input type="email" id="emailInput" class="form-control" placeholder="your@email.com" value="{{ old('email') }}">
                </div>
            </div>

            <button type="button" class="btn btn-primary" onclick="sendOtp()">
                <i class="fas fa-paper-plane"></i> Send OTP to Email
            </button>

            <div class="auth-switch" style="margin-top:20px">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>

        <!-- ===== STEP 2: OTP VERIFY ===== -->
        <div id="panelStep2">
            <h1>Verify Email 📧</h1>
            <p class="subtitle">Enter the 6-digit code sent to <strong id="showEmail" style="color:var(--text)"></strong></p>

            <div class="otp-step-bar">
                <div class="otp-step-item done"><div class="num">✓</div><span>Email</span></div>
                <div class="step-line done"></div>
                <div class="otp-step-item active"><div class="num">2</div><span>Verify OTP</span></div>
                <div class="step-line"></div>
                <div class="otp-step-item todo"><div class="num">3</div><span>Details</span></div>
            </div>

            <div class="form-group">
                <label class="form-label" style="text-align:center;display:block;margin-bottom:14px">Enter 6-Digit OTP</label>
                <div class="otp-boxes">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,0)">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,1)">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,2)">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,3)">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,4)">
                    <input type="text" class="otp-box" maxlength="1" oninput="otpNext(this,5)">
                </div>
                <div class="otp-timer">Code expires in <span id="timerDisplay">02:00</span></div>
            </div>

            <button type="button" class="btn btn-primary" onclick="verifyOtp()">
                <i class="fas fa-shield-check"></i> Verify OTP
            </button>

            <div style="text-align:center;margin-top:14px;font-size:.83rem;color:var(--text-muted)">
                Didn't receive? <button type="button" onclick="resendOtp()" id="resendBtn" style="background:none;border:none;color:#A78BFA;cursor:pointer;font-size:.83rem;font-family:inherit;font-weight:600" disabled>Resend OTP</button>
            </div>
        </div>

        <!-- ===== STEP 3: REGISTER FORM ===== -->
        <div id="panelStep3">
            <h1>Almost Done! 🚀</h1>
            <p class="subtitle">Fill in your details to complete registration</p>

            <div class="otp-step-bar">
                <div class="otp-step-item done"><div class="num">✓</div><span>Email</span></div>
                <div class="step-line done"></div>
                <div class="otp-step-item done"><div class="num">✓</div><span>Verified</span></div>
                <div class="step-line done"></div>
                <div class="otp-step-item active"><div class="num">3</div><span>Details</span></div>
            </div>

            <form action="{{ route('register.post') }}" method="POST" id="registerForm">
                @csrf
                <input type="hidden" name="email" id="hiddenEmail">
                <input type="hidden" name="otp" id="hiddenOtp">

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <div style="position:relative">
                            <i class="fas fa-user" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                            <input type="text" name="name" class="form-control" placeholder="Your name" value="{{ old('name') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Age</label>
                        <div style="position:relative">
                            <i class="fas fa-calendar" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                            <input type="number" name="age" class="form-control" placeholder="18" min="10" max="60" value="{{ old('age') }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Education Level</label>
                    <div style="position:relative">
                        <i class="fas fa-graduation-cap" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                        <select name="education_level" class="form-control">
                            <option value="">Select level...</option>
                            <option value="matric" {{ old('education_level')=='matric'?'selected':'' }}>Matric (10th)</option>
                            <option value="intermediate" {{ old('education_level')=='intermediate'?'selected':'' }}>Intermediate (12th)</option>
                            <option value="bachelor" {{ old('education_level')=='bachelor'?'selected':'' }}>Bachelor's</option>
                            <option value="master" {{ old('education_level')=='master'?'selected':'' }}>Master's</option>
                            <option value="other" {{ old('education_level')=='other'?'selected':'' }}>Other</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div style="position:relative">
                            <i class="fas fa-lock" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm</label>
                        <div style="position:relative">
                            <i class="fas fa-lock" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem"></i>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create My Account
                </button>
                <p class="terms">By registering you agree to our <a href="#">Terms</a> & <a href="#">Privacy Policy</a></p>
            </form>

            <div class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
        </div>

    </div>
</div>

<script>
let otpSent = false;
let timerInterval = null;
let timerSeconds = 120;

// ── STEP 1: Send OTP ──
function sendOtp() {
    const email = document.getElementById('emailInput').value.trim();
    if (!email || !email.includes('@')) {
        alert('Please enter a valid email address');
        return;
    }

    const btn = event.target;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

    fetch('{{ route("otp.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success || data.message) {
            document.getElementById('showEmail').textContent = email;
            document.getElementById('hiddenEmail').value = email;
            document.getElementById('panelStep1').style.display = 'none';
            document.getElementById('panelStep2').style.display = 'block';
            startTimer();
            document.querySelectorAll('.otp-box')[0].focus();
        } else {
            alert(data.error || data.message || 'Failed to send OTP. Try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP to Email';
        }
    })
    .catch(() => {
        alert('Something went wrong. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP to Email';
    });
}

// ── OTP Box navigation ──
function otpNext(el, idx) {
    el.value = el.value.replace(/[^0-9]/g, '');
    const boxes = document.querySelectorAll('.otp-box');
    if (el.value && idx < 5) boxes[idx + 1].focus();
}

// ── STEP 2: Verify OTP ──
function verifyOtp() {
    const boxes = document.querySelectorAll('.otp-box');
    const otp = Array.from(boxes).map(b => b.value).join('');

    if (otp.length < 6) {
        alert('Please enter the complete 6-digit OTP');
        return;
    }

    document.getElementById('hiddenOtp').value = otp;
    document.getElementById('panelStep2').style.display = 'none';
    document.getElementById('panelStep3').style.display = 'block';
    clearInterval(timerInterval);
}

// ── Timer ──
function startTimer() {
    timerSeconds = 120;
    document.getElementById('resendBtn').disabled = true;
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timerSeconds--;
        updateTimerDisplay();
        if (timerSeconds <= 0) {
            clearInterval(timerInterval);
            document.getElementById('timerDisplay').textContent = '00:00';
            document.getElementById('resendBtn').disabled = false;
        }
    }, 1000);
}

function updateTimerDisplay() {
    const m = String(Math.floor(timerSeconds / 60)).padStart(2, '0');
    const s = String(timerSeconds % 60).padStart(2, '0');
    document.getElementById('timerDisplay').textContent = m + ':' + s;
}

function resendOtp() {
    document.querySelectorAll('.otp-box').forEach(b => b.value = '');
    const email = document.getElementById('hiddenEmail').value;
    fetch('{{ route("otp.send") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({ email: email })
    }).then(() => startTimer());
}

// OTP box backspace support
document.addEventListener('keydown', function(e) {
    if (e.key === 'Backspace') {
        const boxes = Array.from(document.querySelectorAll('.otp-box'));
        const idx = boxes.indexOf(document.activeElement);
        if (idx > 0 && !boxes[idx].value) boxes[idx - 1].focus();
    }
});

// If errors from server — jump to step 3
@if($errors->any())
document.getElementById('panelStep1').style.display = 'none';
document.getElementById('panelStep3').style.display = 'block';
@endif
</script>
</body>
</html>
