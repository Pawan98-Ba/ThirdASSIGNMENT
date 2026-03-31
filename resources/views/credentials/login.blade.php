
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HamroThau — Admin Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg-deep:    #0a0c10;
      --bg-card:    #111520;
      --bg-input:   #191e2e;
      --border:     #232a3e;
      --border-glow:#2e5fff44;
      --accent:     #3d6bff;
      --accent-soft:#2e5fff;
      --accent-dim: #1a2f7a;
      --gold:       #c9922a;
      --gold-light: #f0c060;
      --text-main:  #e8eaf2;
      --text-muted: #6b7394;
      --text-dim:   #3a3f5c;
      --success:    #22c55e;
      --error:      #ef4444;
      --radius:     14px;
    }

    html, body {
      height: 100%;
      font-family: 'Outfit', sans-serif;
      background: var(--bg-deep);
      color: var(--text-main);
      overflow: hidden;
    }

    /* ─── BACKGROUND ─── */
    .bg {
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 0%, #0f1f5533 0%, transparent 70%),
        radial-gradient(ellipse 60% 50% at 80% 100%, #1a0f3a33 0%, transparent 70%),
        var(--bg-deep);
    }
    .bg::before {
      content:'';
      position: absolute; inset: 0;
      background-image:
        repeating-linear-gradient(0deg, transparent, transparent 39px, #1c2240 39px, #1c2240 40px),
        repeating-linear-gradient(90deg, transparent, transparent 39px, #1c2240 39px, #1c2240 40px);
      opacity: 0.25;
    }
    /* Mountain silhouette */
    .mountains {
      position: fixed;
      bottom: 0; left: 0; right: 0;
      height: 38vh;
      z-index: 0;
      pointer-events: none;
    }
    .mountains svg { width: 100%; height: 100%; }

    /* Stars */
    .stars {
      position: fixed; inset: 0; z-index: 0;
      pointer-events: none;
    }
    .star {
      position: absolute;
      border-radius: 50%;
      background: #fff;
      animation: twinkle var(--dur, 3s) ease-in-out infinite;
      animation-delay: var(--delay, 0s);
    }
    @keyframes twinkle {
      0%,100% { opacity: var(--lo, .15); transform: scale(1); }
      50%      { opacity: var(--hi, .8);  transform: scale(1.3); }
    }

    /* ─── LAYOUT ─── */
    .page {
      position: relative; z-index: 1;
      min-height: 100vh;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 24px;
    }

    /* ─── LOGO / BRAND ─── */
    .brand {
      text-align: center;
      margin-bottom: 32px;
      animation: fadeDown .7s ease both;
    }
    .brand-icon {
      width: 54px; height: 54px;
      margin: 0 auto 12px;
      position: relative;
    }
    .brand-icon svg { width: 100%; height: 100%; }
    .brand-title {
      font-family: 'Cinzel', serif;
      font-size: 2.1rem;
      font-weight: 800;
      letter-spacing: .04em;
      background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 60%, #e8a030 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1;
    }
    .brand-sub {
      margin-top: 6px;
      font-size: .78rem;
      font-weight: 500;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: var(--text-muted);
    }

    /* ─── CARD ─── */
    .card {
      width: 100%;
      max-width: 420px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 40px 36px 36px;
      box-shadow:
        0 0 0 1px #ffffff06,
        0 20px 60px #00000080,
        0 0 80px #1a3aff18;
      animation: fadeUp .7s .1s ease both;
      position: relative;
      overflow: hidden;
    }
    .card::before {
      content:'';
      position: absolute;
      top: 0; left: 50%; transform: translateX(-50%);
      width: 60%; height: 1px;
      background: linear-gradient(90deg, transparent, var(--accent) 50%, transparent);
      opacity: .6;
    }

    .card-header {
      margin-bottom: 28px;
    }
    .card-title {
      font-family: 'Cinzel', serif;
      font-size: 1.15rem;
      font-weight: 600;
      color: var(--text-main);
      letter-spacing: .05em;
    }
    .card-desc {
      margin-top: 6px;
      font-size: .82rem;
      color: var(--text-muted);
      font-weight: 300;
    }

    /* ─── FORM ─── */
    .form-group { margin-bottom: 20px; }

    label {
      display: block;
      font-size: .75rem;
      font-weight: 600;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 8px;
    }

    .input-wrap {
      position: relative;
    }
    .input-icon {
      position: absolute;
      left: 14px; top: 50%; transform: translateY(-50%);
      color: var(--text-dim);
      pointer-events: none;
      transition: color .2s;
    }
    input {
      width: 100%;
      background: var(--bg-input);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 12px 14px 12px 42px;
      font-family: 'Outfit', sans-serif;
      font-size: .92rem;
      font-weight: 400;
      color: var(--text-main);
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    input::placeholder { color: var(--text-dim); }
    input:focus {
      border-color: var(--accent-soft);
      box-shadow: 0 0 0 3px var(--border-glow);
    }
    input:focus + .input-icon { color: var(--accent); }
    .input-wrap input:focus ~ .input-icon,
    .input-wrap:focus-within .input-icon { color: var(--accent); }

    .eye-toggle {
      position: absolute;
      right: 14px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: var(--text-dim);
      padding: 2px;
      transition: color .2s;
    }
    .eye-toggle:hover { color: var(--accent); }

    /* ─── ERROR / SUCCESS MSG ─── */
    .msg {
      display: none;
      align-items: center;
      gap: 8px;
      font-size: .8rem;
      font-weight: 500;
      padding: 10px 14px;
      border-radius: 8px;
      margin-bottom: 18px;
    }
    .msg.error  { display: flex; background: #ef444418; color: var(--error); border: 1px solid #ef444430; }
    .msg.success{ display: flex; background: #22c55e18; color: var(--success); border: 1px solid #22c55e30; }

    /* ─── BUTTON ─── */
    .btn-login {
      width: 100%;
      padding: 13px;
      background: linear-gradient(135deg, var(--accent) 0%, #1a3aff 100%);
      border: none;
      border-radius: 8px;
      color: #fff;
      font-family: 'Outfit', sans-serif;
      font-size: .95rem;
      font-weight: 600;
      letter-spacing: .06em;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      transition: transform .15s, box-shadow .2s;
      box-shadow: 0 4px 24px #2e5fff44;
    }
    .btn-login::before {
      content:'';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, #ffffff22, transparent);
      opacity: 0;
      transition: opacity .2s;
    }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 32px #2e5fff66; }
    .btn-login:hover::before { opacity: 1; }
    .btn-login:active { transform: translateY(0); }
    .btn-login:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    .btn-login .spinner {
      display: none;
      width: 18px; height: 18px;
      border: 2px solid rgba(255,255,255,.3);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin .7s linear infinite;
      margin: 0 auto;
    }
    .btn-login.loading .btn-text { display: none; }
    .btn-login.loading .spinner  { display: block; }

    /* ─── FOOTER ─── */
    .card-footer {
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid var(--border);
      text-align: center;
      font-size: .75rem;
      color: var(--text-muted);
    }

    /* ─── DASHBOARD (hidden initially) ─── */
    .dashboard-overlay {
      display: none;
      position: fixed; inset: 0; z-index: 100;
      background: var(--bg-deep);
      flex-direction: column;
      align-items: center;
      justify-content: center;
      animation: fadeIn .5s ease both;
    }
    .dashboard-overlay.show { display: flex; }
    .dash-icon { font-size: 3.5rem; margin-bottom: 16px; }
    .dash-msg {
      font-family: 'Cinzel', serif;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--gold-light);
      margin-bottom: 8px;
    }
    .dash-sub { color: var(--text-muted); font-size: .9rem; }
    .dash-loader {
      margin-top: 32px;
      width: 200px; height: 3px;
      background: var(--border);
      border-radius: 4px;
      overflow: hidden;
    }
    .dash-loader-bar {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--accent), var(--gold));
      border-radius: 4px;
      transition: width 2s ease;
    }

    /* ─── ANIMATIONS ─── */
    @keyframes fadeDown { from { opacity:0; transform:translateY(-16px); } to { opacity:1; transform:none; } }
    @keyframes fadeUp   { from { opacity:0; transform:translateY(16px);  } to { opacity:1; transform:none; } }
    @keyframes fadeIn   { from { opacity:0; } to { opacity:1; } }
    @keyframes spin     { to { transform: rotate(360deg); } }

    /* ─── INPUT ERROR STATE ─── */
    input.invalid {
      border-color: var(--error);
      box-shadow: 0 0 0 3px #ef444422;
    }
  </style>
</head>
<body>

<!-- Background -->
<div class="bg"></div>

<!-- Stars -->
<div class="stars" id="stars"></div>

<!-- Mountains -->
<div class="mountains">
  <svg viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
    <polygon points="0,320 0,200 120,120 240,180 360,80 480,150 600,60 680,130 760,40 860,110 960,50 1080,130 1200,70 1320,140 1440,90 1440,320" fill="#0d1020" opacity="0.9"/>
    <polygon points="0,320 0,240 100,200 200,220 300,160 400,190 500,140 600,170 700,120 800,155 900,110 1000,145 1100,100 1200,135 1300,100 1440,130 1440,320" fill="#0a0d1a" opacity="0.95"/>
    <!-- Snow caps -->
    <polygon points="340,100 360,80 380,105" fill="#c8d8f0" opacity="0.35"/>
    <polygon points="580,75  600,60  620,78" fill="#c8d8f0" opacity="0.35"/>
    <polygon points="740,55  760,40  780,60" fill="#c8d8f0" opacity="0.4"/>
    <polygon points="940,65  960,50  980,68" fill="#c8d8f0" opacity="0.35"/>
  </svg>
</div>

<!-- Page -->
<div class="page">

  <!-- Brand -->
  <div class="brand">
    <div class="brand-icon">
      <!-- Trekking/mountain icon -->
   
    </div>
    <div class="brand-title">HamroThau</div>
    <div class="brand-sub">Admin Control Panel</div>
  </div>

  <!-- Card -->
  <div class="card">
    <div class="card::before"></div>
    <div class="card-header">
      <div class="card-title">Welcome back, Administrator</div>
      <div class="card-desc">Sign in to access your dashboard</div>
    </div>

    <!-- Message -->
    <div class="msg" id="msg">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" id="msgIcon">
        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
        <line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        <circle cx="12" cy="16" r="1" fill="currentColor"/>
      </svg>
      <span id="msgText"></span>
    </div>

    <!-- Email -->
    <div class="form-group">
      <label for="email">Email Address</label>
      <div class="input-wrap">
        <input type="email" id="email" placeholder="admin@hamrothau.com" autocomplete="email"/>
        <svg class="input-icon" width="18" height="18" fill="none" viewBox="0 0 24 24">
          <rect x="2" y="4" width="20" height="16" rx="3" stroke="currentColor" stroke-width="1.8"/>
          <path d="M2 8l10 6 10-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </div>
    </div>

    <!-- Password -->
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <input type="password" id="password" placeholder="••••••••••" autocomplete="current-password"/>
        <svg class="input-icon" width="18" height="18" fill="none" viewBox="0 0 24 24">
          <rect x="5" y="11" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.8"/>
          <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <button class="eye-toggle" id="eyeToggle" type="button" aria-label="Toggle password visibility">
          <svg id="eyeIcon" width="18" height="18" fill="none" viewBox="0 0 24 24">
            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.8"/>
            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Submit -->
    <button class="btn-login" id="loginBtn" type="button">
      <span class="btn-text">Sign In to Dashboard</span>
      <div class="spinner"></div>
    </button>

    <div class="card-footer">
      <span>Protected area — Authorized personnel only</span><br>
      <span style="color:var(--text-dim);margin-top:4px;display:block;">© 2025 HamroThau Local Tourism</span>
    </div>
  </div>

</div>


<script>
    const VALID_EMAIL    = 'admin@hamrothau.com';
const VALID_PASSWORD = 'Admin@1234';
const DASHBOARD_URL  = '{{route('dash')}}';

const emailEl  = document.getElementById('email');
const passEl   = document.getElementById('password');
const loginBtn = document.getElementById('loginBtn');
const msgEl    = document.getElementById('msg');
const msgText  = document.getElementById('msgText');
const eyeToggle = document.getElementById('eyeToggle');

function showMsg(type, text) {
  msgEl.className = 'msg ' + type;
  msgText.textContent = text;
}

eyeToggle.addEventListener('click', () => {
  const show = passEl.type === 'password';
  passEl.type = show ? 'text' : 'password';
});

loginBtn.addEventListener('click', () => {
  const email = emailEl.value.trim();
  const pass  = passEl.value;

  msgEl.className = 'msg';
  emailEl.classList.remove('invalid');
  passEl.classList.remove('invalid');

  if (!email) {
    showMsg('error', 'Email is required.');
    emailEl.classList.add('invalid');
    return;
  }

  if (!pass) {
    showMsg('error', 'Password is required.');
    passEl.classList.add('invalid');
    return;
  }

  if (email !== VALID_EMAIL || pass !== VALID_PASSWORD) {
    showMsg('error', 'Invalid email or password.');
    emailEl.classList.add('invalid');
    passEl.classList.add('invalid');
    return;
  }

  window.location.href = DASHBOARD_URL;
});

[emailEl, passEl].forEach(el => {
  el.addEventListener('keydown', e => { if (e.key === 'Enter') loginBtn.click(); });
  el.addEventListener('input',   () => el.classList.remove('invalid'));
});
</script>
</body>
</html>
