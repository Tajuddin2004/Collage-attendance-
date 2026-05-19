<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - College Attendance System</title>
    <meta name="description" content="Register your student account using your college email ID">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5; --primary-light: #818cf8;
            --success: #10b981; --warning: #f59e0b; --danger: #ef4444;
            --bg: #0f0f1a; --surface: #1a1a2e; --surface2: #16213e;
            --border: rgba(255,255,255,0.09); --text: #e2e8f0;
            --text-muted: #94a3b8; --text-dim: #64748b;
            --radius: 20px; --radius-sm: 12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 20%, rgba(99,102,241,0.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 80%, rgba(167,139,250,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 50% at 50% 50%, rgba(16,185,129,0.05) 0%, transparent 70%);
            pointer-events: none;
            animation: bgShift 8s ease-in-out infinite alternate;
        }
        @keyframes bgShift {
            0% { opacity: 0.8; }
            100% { opacity: 1; transform: scale(1.05); }
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            width: 100%; max-width: 480px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--primary), #a78bfa, var(--success));
        }

        /* Header */
        .card-header {
            padding: 32px 32px 0;
            text-align: center;
        }
        .logo {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 22px; font-weight: 800;
            background: linear-gradient(135deg, var(--primary-light), #a78bfa);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }
        .card-header p {
            font-size: 13px; color: var(--text-muted);
        }

        /* Progress Steps */
        .progress-steps {
            display: flex; align-items: center; justify-content: center;
            gap: 0; padding: 28px 32px 0;
        }
        .step {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            flex: 1; position: relative;
        }
        .step:not(:last-child)::after {
            content: '';
            position: absolute; top: 16px; left: calc(50% + 18px);
            right: calc(-50% + 18px);
            height: 2px;
            background: var(--border);
            transition: background 0.4s;
        }
        .step.done:not(:last-child)::after { background: var(--success); }
        .step.active:not(:last-child)::after { background: linear-gradient(90deg, var(--primary), var(--border)); }
        .step-dot {
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
            border: 2px solid var(--border);
            background: var(--surface2);
            color: var(--text-dim);
            transition: all 0.3s;
            z-index: 1;
        }
        .step.active .step-dot {
            border-color: var(--primary); background: rgba(99,102,241,0.15);
            color: var(--primary-light);
            box-shadow: 0 0 20px rgba(99,102,241,0.3);
        }
        .step.done .step-dot {
            border-color: var(--success); background: rgba(16,185,129,0.15);
            color: var(--success);
        }
        .step-label {
            font-size: 10px; font-weight: 600; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 0.5px;
            transition: color 0.3s;
        }
        .step.active .step-label { color: var(--primary-light); }
        .step.done .step-label { color: var(--success); }

        /* Form body */
        .card-body { padding: 28px 32px 32px; }
        .step-content { display: none; }
        .step-content.active {
            display: block;
            animation: slideIn 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .step-title {
            font-size: 20px; font-weight: 700; margin-bottom: 6px;
        }
        .step-desc {
            font-size: 13px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.6;
        }

        /* Form elements */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 12px; font-weight: 600;
            color: var(--text-muted); margin-bottom: 7px; letter-spacing: 0.3px;
        }
        .form-control {
            width: 100%; padding: 13px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-size: 14px; font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--primary);
            background: rgba(99,102,241,0.06);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .form-control.error { border-color: var(--danger); background: rgba(239,68,68,0.05); }
        .form-control.success { border-color: var(--success); background: rgba(16,185,129,0.05); }
        .form-hint { font-size: 11px; color: var(--text-dim); margin-top: 5px; }
        .form-error { font-size: 11px; color: var(--danger); margin-top: 5px; display: none; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Email domain badge */
        .email-wrap { position: relative; }
        .domain-badge {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            font-size: 11px; font-weight: 600; color: var(--primary-light);
            background: rgba(99,102,241,0.12); padding: 3px 8px; border-radius: 6px;
            pointer-events: none;
        }
        .email-wrap .form-control { padding-right: 120px; }

        /* OTP input */
        .otp-grid {
            display: flex; gap: 10px; justify-content: center; margin: 4px 0 8px;
        }
        .otp-input {
            width: 52px; height: 60px;
            text-align: center; font-size: 22px; font-weight: 700;
            background: rgba(255,255,255,0.04);
            border: 2px solid var(--border);
            border-radius: 12px; color: var(--text);
            font-family: 'Inter', monospace;
            transition: all 0.2s; outline: none;
        }
        .otp-input:focus {
            border-color: var(--primary);
            background: rgba(99,102,241,0.08);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            transform: scale(1.05);
        }
        .otp-input.filled { border-color: var(--primary); }
        .otp-input.error { border-color: var(--danger); animation: shake 0.4s; }
        @keyframes shake {
            0%,100%{transform:translateX(0)}25%{transform:translateX(-6px)}75%{transform:translateX(6px)}
        }

        /* Timer */
        .otp-timer {
            text-align: center; font-size: 13px; color: var(--text-muted);
            margin-top: 12px;
        }
        .otp-timer span { color: var(--primary-light); font-weight: 600; font-variant-numeric: tabular-nums; }
        .resend-link {
            color: var(--primary-light); cursor: pointer; font-weight: 600;
            background: none; border: none; font-size: 13px; text-decoration: underline;
            display: none;
        }
        .resend-link:hover { color: var(--primary); }

        /* Password strength */
        .strength-bar {
            height: 4px; background: rgba(255,255,255,0.06);
            border-radius: 100px; margin-top: 8px; overflow: hidden;
        }
        .strength-fill {
            height: 100%; border-radius: 100px; width: 0%;
            transition: all 0.4s; background: var(--danger);
        }
        .strength-text { font-size: 11px; color: var(--text-dim); margin-top: 4px; }

        /* Buttons */
        .btn {
            width: 100%; padding: 14px 20px;
            border-radius: var(--radius-sm); border: none;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Inter', sans-serif; transition: all 0.25s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #a78bfa);
            color: white;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4);
        }
        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99,102,241,0.5);
        }
        .btn-primary:disabled {
            opacity: 0.5; cursor: not-allowed; transform: none;
        }
        .btn-ghost {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 14px;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); color: var(--text); }

        /* Success screen */
        .success-screen {
            text-align: center; padding: 20px 0 8px;
        }
        .success-icon {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, var(--success), #34d399);
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; margin: 0 auto 20px;
            box-shadow: 0 8px 32px rgba(16,185,129,0.4);
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .success-screen h2 { font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        .success-screen p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

        /* Info box */
        .info-box {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .info-box p { font-size: 13px; color: var(--text-muted); line-height: 1.5; }
        .info-box strong { color: var(--primary-light); }

        /* Alert */
        .alert {
            border-radius: var(--radius-sm); padding: 12px 16px;
            font-size: 13px; margin-bottom: 16px; display: none;
            line-height: 1.5;
        }
        .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #fca5a5; }
        .alert-success { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #6ee7b7; }
        .alert.show { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:translateY(0)} }

        /* Spinner */
        .spinner {
            width: 18px; height: 18px; border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white; border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Login link */
        .login-link {
            text-align: center; margin-top: 20px;
            font-size: 13px; color: var(--text-muted);
        }
        .login-link a { color: var(--primary-light); font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        /* Semester pills */
        .sem-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
        }
        .sem-pill {
            padding: 10px 4px; text-align: center; border-radius: 10px;
            border: 1px solid var(--border); background: rgba(255,255,255,0.03);
            font-size: 13px; font-weight: 600; color: var(--text-muted);
            cursor: pointer; transition: all 0.2s;
        }
        .sem-pill:hover { border-color: var(--primary); color: var(--primary-light); }
        .sem-pill.selected {
            background: rgba(99,102,241,0.15); border-color: var(--primary);
            color: var(--primary-light);
            box-shadow: 0 0 12px rgba(99,102,241,0.2);
        }
        .sem-pill small { display: block; font-size: 9px; font-weight: 500; color: var(--text-dim); margin-top: 2px; }

        @media (max-width: 520px) {
            body { padding: 16px; }
            .card-header, .card-body { padding-left: 20px; padding-right: 20px; }
            .progress-steps { padding-left: 20px; padding-right: 20px; }
            .form-row { grid-template-columns: 1fr; }
            .otp-input { width: 44px; height: 54px; font-size: 20px; }
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <div class="logo">🎓 College Attendance</div>
        <p>Create your student account</p>
    </div>

    <!-- Progress Steps -->
    <div class="progress-steps">
        <div class="step active" id="prog-1">
            <div class="step-dot">1</div>
            <div class="step-label">Email</div>
        </div>
        <div class="step" id="prog-2">
            <div class="step-dot">2</div>
            <div class="step-label">Verify</div>
        </div>
        <div class="step" id="prog-3">
            <div class="step-dot">✓</div>
            <div class="step-label">Details</div>
        </div>
    </div>

    <div class="card-body">
        <!-- Global Alert -->
        <div class="alert alert-error" id="globalAlert"></div>

        <!-- ── STEP 1: EMAIL ───────────────────────────────────────── -->
        <div class="step-content active" id="step-1">
            <h2 class="step-title">Enter your college email</h2>
            <p class="step-desc">
                We'll send a 6-digit OTP to verify you're a <strong style="color:var(--text)">GNU student</strong>.
            </p>

            <div class="info-box">
                <p>Only <strong>@gnu.ac.in</strong> email addresses are accepted for student registration.</p>
            </div>

            <div class="form-group">
                <label class="form-label">College Email Address</label>
                <div class="email-wrap">
                    <input type="email" class="form-control" id="emailInput"
                        placeholder="yourname" autocomplete="email" autofocus>
                    <span class="domain-badge">@gnu.ac.in</span>
                </div>
                <div class="form-hint">Enter only the part before @gnu.ac.in</div>
                <div class="form-error" id="emailError"></div>
            </div>

            <button class="btn btn-primary" id="sendOtpBtn" onclick="sendOtp()">
                Send OTP →
            </button>

            <div class="login-link">
                Already registered? <a href="/login">Login here</a>
            </div>
        </div>

        <!-- ── STEP 2: OTP VERIFICATION ───────────────────────────── -->
        <div class="step-content" id="step-2">
            <h2 class="step-title">Check your inbox</h2>
            <p class="step-desc" id="otpDesc">
                We've sent a 6-digit OTP to <strong id="otpEmailDisplay"></strong>.
                Enter it below to verify your email.
            </p>

            <div class="otp-grid" id="otpGrid">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="0">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="1">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="2">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="3">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="4">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" data-idx="5">
            </div>

            <div class="otp-timer" id="otpTimer">
                OTP expires in <span id="countdown">10:00</span>
            </div>
            <div style="text-align:center; margin-top:8px;">
                <button class="resend-link" id="resendBtn" onclick="resendOtp()">Resend OTP</button>
            </div>

            <br>
            <button class="btn btn-primary" id="verifyOtpBtn" onclick="verifyOtp()" disabled>
                Verify Email →
            </button>
            <button class="btn btn-ghost" style="margin-top:10px;" onclick="goStep(1)">
                ← Change Email
            </button>
        </div>

        <!-- ── STEP 3: DETAILS ─────────────────────────────────────── -->
        <div class="step-content" id="step-3">
            <h2 class="step-title">Set your password</h2>
            <p class="step-desc">
                Enter your <strong style="color:var(--text)">enrollment number</strong> exactly as given by your college,
                then choose a password for your account.
            </p>

            <div class="info-box" style="border-color:rgba(16,185,129,0.25);background:rgba(16,185,129,0.06);">
                <p>🔒 Your name and class details are already stored by your administrator. They will appear on your dashboard after you log in.</p>
            </div>

            <div class="form-group">
                <label class="form-label">Enrollment Number</label>
                <input type="text" class="form-control" id="enrollmentNo"
                    placeholder="e.g. 22BECE001" autocomplete="off"
                    style="font-size:16px;font-weight:700;letter-spacing:1px;text-transform:uppercase;"
                    oninput="this.value=this.value.toUpperCase()">
                <div class="form-hint">Enter the enrollment number provided by your college</div>
                <div class="form-error" id="enrollError"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="password"
                    placeholder="Min 8 characters" oninput="checkStrength()">
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                <div class="strength-text" id="strengthText"></div>
                <div class="form-error" id="passError"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmPassword"
                    placeholder="Re-enter password">
                <div class="form-error" id="confirmError"></div>
            </div>

            <button class="btn btn-primary" id="completeBtn" onclick="completeRegistration()">
                🎓 Create Account
            </button>
        </div>

        <!-- ── SUCCESS ────────────────────────────────────────────── -->
        <div class="step-content" id="step-success">
            <div class="success-screen">
                <div class="success-icon">✓</div>
                <h2>Welcome aboard! 🎉</h2>
                <p id="successMsg" style="margin-bottom:24px;">
                    Your account has been created successfully.
                    Redirecting to your dashboard…
                </p>
                <div style="display:flex;gap:8px;justify-content:center;">
                    <div class="spinner" style="border-color:rgba(16,185,129,0.3);border-top-color:var(--success);"></div>
                    <span style="font-size:14px;color:var(--text-muted);">Logging you in…</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API = '/api';
const DOMAIN = '@gnu.ac.in';
let currentEmail = '';
let verificationToken = '';
let selectedSem = null;
let countdownInterval = null;

// ── Helpers ───────────────────────────────────────────────────────────────
async function apiFetch(url, body) {
    const res = await fetch(API + url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(body),
    });
    return res.json();
}

function showAlert(msg, type = 'error') {
    const el = document.getElementById('globalAlert');
    el.textContent = msg;
    el.className = `alert alert-${type} show`;
    setTimeout(() => el.classList.remove('show'), 6000);
}

function setLoading(btnId, loading, text = '') {
    const btn = document.getElementById(btnId);
    if (loading) {
        btn.disabled = true;
        btn.innerHTML = '<div class="spinner"></div>';
    } else {
        btn.disabled = false;
        btn.innerHTML = text;
    }
}

function goStep(n) {
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.getElementById(`step-${n}`)?.classList.add('active');

    // Update progress indicators
    [1, 2, 3].forEach(i => {
        const prog = document.getElementById(`prog-${i}`);
        prog.classList.remove('active', 'done');
        if (i < n) prog.classList.add('done');
        else if (i === n) prog.classList.add('active');
    });
}

// ── STEP 1: Send OTP ─────────────────────────────────────────────────────
async function sendOtp() {
    const input = document.getElementById('emailInput').value.trim();
    const errEl = document.getElementById('emailError');

    // Allow full email OR just the username part
    let email = input;
    if (!email.includes('@')) {
        email = email + DOMAIN;
    }

    if (!email) {
        errEl.textContent = 'Please enter your email username.';
        errEl.style.display = 'block';
        return;
    }

    errEl.style.display = 'none';
    setLoading('sendOtpBtn', true);

    const res = await apiFetch('/auth/register/send-otp', { email });
    setLoading('sendOtpBtn', false, 'Send OTP →');

    if (res.success) {
        currentEmail = email;
        document.getElementById('otpEmailDisplay').textContent = email;
        goStep(2);
        startCountdown(600);
        // Focus first OTP box
        document.querySelector('.otp-input').focus();
    } else {
        errEl.textContent = res.message;
        errEl.style.display = 'block';
    }
}

// ── OTP Input Logic ───────────────────────────────────────────────────────
document.querySelectorAll('.otp-input').forEach((input, idx, all) => {
    input.addEventListener('input', (e) => {
        const val = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = val ? val[val.length - 1] : '';
        if (val && idx < 5) all[idx + 1].focus();
        updateVerifyBtn();
        e.target.classList.toggle('filled', !!val);
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !input.value && idx > 0) {
            all[idx - 1].focus();
            all[idx - 1].value = '';
            all[idx - 1].classList.remove('filled');
        }
        if (e.key === 'ArrowLeft' && idx > 0) all[idx - 1].focus();
        if (e.key === 'ArrowRight' && idx < 5) all[idx + 1].focus();
    });

    input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
        pasted.split('').forEach((ch, i) => {
            if (all[i]) { all[i].value = ch; all[i].classList.add('filled'); }
        });
        all[Math.min(pasted.length, 5)].focus();
        updateVerifyBtn();
    });
});

function updateVerifyBtn() {
    const otp = getOtpValue();
    document.getElementById('verifyOtpBtn').disabled = otp.length < 6;
}

function getOtpValue() {
    return Array.from(document.querySelectorAll('.otp-input')).map(i => i.value).join('');
}

function clearOtp() {
    document.querySelectorAll('.otp-input').forEach(i => {
        i.value = ''; i.classList.remove('filled', 'error');
    });
    document.getElementById('verifyOtpBtn').disabled = true;
}

// ── Countdown timer ───────────────────────────────────────────────────────
function startCountdown(seconds) {
    clearInterval(countdownInterval);
    document.getElementById('resendBtn').style.display = 'none';
    document.getElementById('otpTimer').style.display = 'block';

    countdownInterval = setInterval(() => {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        document.getElementById('countdown').textContent =
            `${m}:${String(s).padStart(2, '0')}`;
        seconds--;
        if (seconds < 0) {
            clearInterval(countdownInterval);
            document.getElementById('otpTimer').style.display = 'none';
            document.getElementById('resendBtn').style.display = 'inline';
        }
    }, 1000);
}

async function resendOtp() {
    clearOtp();
    document.getElementById('resendBtn').style.display = 'none';
    const res = await apiFetch('/auth/register/send-otp', { email: currentEmail });
    if (res.success) {
        startCountdown(600);
        showAlert('New OTP sent to ' + currentEmail, 'success');
    } else {
        showAlert(res.message);
    }
}

// ── STEP 2: Verify OTP ───────────────────────────────────────────────────
async function verifyOtp() {
    const otp = getOtpValue();
    if (otp.length < 6) return;

    setLoading('verifyOtpBtn', true);
    const res = await apiFetch('/auth/register/verify-otp', { email: currentEmail, otp });
    setLoading('verifyOtpBtn', false, 'Verify Email →');

    if (res.success) {
        verificationToken = res.data.verification_token;
        clearInterval(countdownInterval);
        document.getElementById('prog-2').classList.remove('active');
        document.getElementById('prog-2').classList.add('done');
        goStep(3);
    } else {
        document.querySelectorAll('.otp-input').forEach(i => {
            i.classList.add('error');
            setTimeout(() => i.classList.remove('error'), 500);
        });
        showAlert(res.message);
    }
}

// ── Semester selection ────────────────────────────────────────────────────
function selectSem(n, el) {
    document.querySelectorAll('.sem-pill').forEach(p => p.classList.remove('selected'));
    el.classList.add('selected');
    selectedSem = n;
    document.getElementById('semError').style.display = 'none';
}

// ── Password strength ─────────────────────────────────────────────────────
function checkStrength() {
    const pw = document.getElementById('password').value;
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');

    let score = 0;
    if (pw.length >= 8) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;

    const levels = [
        { pct: '0%',  color: 'var(--danger)',  label: '' },
        { pct: '25%', color: 'var(--danger)',  label: '😟 Weak' },
        { pct: '50%', color: 'var(--warning)', label: '😐 Fair' },
        { pct: '75%', color: 'var(--warning)', label: '🙂 Good' },
        { pct: '100%',color: 'var(--success)', label: '💪 Strong' },
    ];
    const lvl = levels[score];
    fill.style.width = lvl.pct;
    fill.style.background = lvl.color;
    text.textContent = lvl.label;
    text.style.color = lvl.color;
}

// ── STEP 3: Complete Registration ─────────────────────────────────────────
async function completeRegistration() {
    let valid = true;

    const enrollNo = document.getElementById('enrollmentNo').value.trim().toUpperCase();
    const enrollErr = document.getElementById('enrollError');
    if (!enrollNo) {
        enrollErr.textContent = 'Enrollment number is required.';
        enrollErr.style.display = 'block';
        document.getElementById('enrollmentNo').classList.add('error');
        valid = false;
    } else {
        enrollErr.style.display = 'none';
        document.getElementById('enrollmentNo').classList.remove('error');
    }

    const password = document.getElementById('password').value;
    const passErr  = document.getElementById('passError');
    if (password.length < 8) {
        passErr.textContent = 'Password must be at least 8 characters.';
        passErr.style.display = 'block';
        document.getElementById('password').classList.add('error');
        valid = false;
    } else {
        passErr.style.display = 'none';
        document.getElementById('password').classList.remove('error');
    }

    const confirmPw  = document.getElementById('confirmPassword').value;
    const confirmErr = document.getElementById('confirmError');
    if (password !== confirmPw) {
        confirmErr.textContent = 'Passwords do not match.';
        confirmErr.style.display = 'block';
        document.getElementById('confirmPassword').classList.add('error');
        valid = false;
    } else {
        confirmErr.style.display = 'none';
        document.getElementById('confirmPassword').classList.remove('error');
    }

    if (!valid) return;

    setLoading('completeBtn', true);

    const res = await apiFetch('/auth/register/complete', {
        email:                currentEmail,
        verification_token:   verificationToken,
        enrollment_number:    enrollNo,
        password:             password,
        password_confirmation: confirmPw,
    });

    setLoading('completeBtn', false, '🎓 Create Account');

    if (res.success) {
        localStorage.setItem('access_token', res.data.access_token);
        localStorage.setItem('user', JSON.stringify(res.data.user));

        document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
        document.getElementById('step-success').classList.add('active');
        document.getElementById('successMsg').innerHTML =
            `Welcome, <strong>${res.data.user.first_name}</strong>! 🎉<br>
             Your account is linked to enrollment <strong>${enrollNo}</strong>.<br>
             Redirecting to your dashboard…`;

        setTimeout(() => { window.location.href = '/student/dashboard'; }, 2500);
    } else {
        showAlert(res.message || 'Registration failed. Please try again.');
        if (res.errors?.enrollment_number) {
            document.getElementById('enrollError').textContent = res.errors.enrollment_number[0];
            document.getElementById('enrollError').style.display = 'block';
        }
    }
}

// ── Auto-format email input ───────────────────────────────────────────────
document.getElementById('emailInput').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') sendOtp();
    // Prevent typing @
    if (e.key === '@') e.preventDefault();
});

// Allow Enter to advance OTP
document.querySelectorAll('.otp-input').forEach(input => {
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && getOtpValue().length === 6) verifyOtp();
    });
});

// Allow Enter on details form
document.getElementById('confirmPassword').addEventListener('keydown', e => {
    if (e.key === 'Enter') completeRegistration();
});
</script>
</body>
</html>
