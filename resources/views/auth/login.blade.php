<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Sign In  Ironstar Standard Bank</title>
<link rel="shortcut icon" href="{{ asset('home/asset/img/logo.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Manrope:wght@700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow:hidden}
:root{
  --blue:#1e40af;--blue-d:#1e3a8a;--blue-l:#3b82f6;
  --navy:#0f172a;--txt:#0f172a;--muted:#64748b;
  --border:#e2e8f0;--red:#ef4444;--green:#10b981;--gold:#f59e0b;
}
body{
  font-family:'Inter',-apple-system,sans-serif;
  color:var(--txt);
  position:relative;
  display:flex;align-items:center;justify-content:center;
  min-height:100vh;
}

/* Full-page background */
.page-bg{
  position:fixed;inset:0;z-index:0;
  background:url('{{ asset('frontassets/images/banner/4.jpg') }}') center/cover no-repeat;
  animation:slowZoom 20s ease-in-out infinite alternate;
}
@keyframes slowZoom{from{transform:scale(1)}to{transform:scale(1.07)}}
.page-overlay{
  position:fixed;inset:0;z-index:1;
  background:linear-gradient(135deg,rgba(10,15,35,.88) 0%,rgba(15,30,70,.78) 50%,rgba(10,15,35,.82) 100%);
}

/* Floating particles (pure CSS) */
.particles{position:fixed;inset:0;z-index:2;pointer-events:none;overflow:hidden;}
.particle{
  position:absolute;border-radius:50%;
  background:rgba(59,130,246,.15);
  animation:floatUp linear infinite;
}
.particle:nth-child(1){width:6px;height:6px;left:10%;animation-duration:12s;animation-delay:0s;}
.particle:nth-child(2){width:4px;height:4px;left:25%;animation-duration:15s;animation-delay:2s;}
.particle:nth-child(3){width:8px;height:8px;left:45%;animation-duration:10s;animation-delay:4s;}
.particle:nth-child(4){width:5px;height:5px;left:65%;animation-duration:14s;animation-delay:1s;}
.particle:nth-child(5){width:7px;height:7px;left:80%;animation-duration:11s;animation-delay:3s;}
.particle:nth-child(6){width:3px;height:3px;left:90%;animation-duration:16s;animation-delay:5s;}
@keyframes floatUp{
  0%{bottom:-20px;opacity:0}
  10%{opacity:.6}
  90%{opacity:.4}
  100%{bottom:110%;opacity:0}
}

/* Main wrapper */
.login-wrap{
  position:relative;z-index:10;
  width:100%;max-width:1060px;
  display:grid;
  grid-template-columns:1fr 420px;
  gap:0;
  border-radius:24px;
  overflow:hidden;
  box-shadow:0 32px 80px rgba(0,0,0,.55),0 2px 4px rgba(0,0,0,.2);
  margin:20px;
}

/* Left brand half */
.lw-brand{
  background:linear-gradient(160deg,rgba(15,23,42,.85) 0%,rgba(30,64,175,.65) 100%);
  backdrop-filter:blur(2px);
  padding:52px 44px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  border-right:1px solid rgba(255,255,255,.08);
}
.lw-logo{display:flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:40px;}
.lw-logo img{height:42px;filter:brightness(0) invert(1);}

.lw-tagline{margin-bottom:auto;}
.lw-pill{
  display:inline-flex;align-items:center;gap:6px;
  font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  color:rgba(147,197,253,1);
  background:rgba(30,64,175,.25);
  border:1px solid rgba(59,130,246,.3);
  padding:5px 14px;border-radius:50px;margin-bottom:18px;
}
.lw-h1{
  font-family:'Manrope',sans-serif;
  font-size:52px;font-weight:900;line-height:1.05;
  color:#fff;letter-spacing:-2px;margin-bottom:16px;
}
.lw-h1 em{
  font-style:normal;
  background:linear-gradient(90deg,#93c5fd 0%,#c4b5fd 100%);
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.lw-desc{font-size:14.5px;color:rgba(255,255,255,.58);line-height:1.75;max-width:360px;margin-bottom:40px;}

/* Stats */
.lw-stats{display:flex;gap:0;border-top:1px solid rgba(255,255,255,.1);padding-top:28px;margin-bottom:36px;}
.lw-stat{flex:1;padding:0 20px;}
.lw-stat:first-child{padding-left:0;}
.lw-stat:last-child{border-right:none;}
.lw-stat-n{font-family:'Manrope',sans-serif;font-size:30px;font-weight:900;color:#fff;line-height:1;}
.lw-stat-l{font-size:10.5px;font-weight:600;color:rgba(255,255,255,.4);margin-top:5px;text-transform:uppercase;letter-spacing:.6px;}

/* Virtual card */
.lw-vcard{
  background:linear-gradient(135deg,rgba(30,58,138,.7) 0%,rgba(37,99,235,.55) 100%);
  backdrop-filter:blur(16px);
  border:1px solid rgba(255,255,255,.15);
  border-radius:16px;padding:20px 22px;
  position:relative;overflow:hidden;
  box-shadow:0 12px 32px rgba(0,0,0,.3);
}
.lw-vcard::before{
  content:'';position:absolute;
  width:200px;height:200px;border-radius:50%;
  background:rgba(255,255,255,.04);
  top:-80px;right:-60px;
}
.lw-vc-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.vc-chip{width:32px;height:22px;border-radius:4px;background:linear-gradient(135deg,#fde68a,#d97706);}
.vc-chip::after{content:'';display:block;margin:4px;border:1px solid rgba(0,0,0,.18);border-radius:2px;height:14px;}
.vc-brand{font-size:9px;font-weight:800;letter-spacing:.8px;color:rgba(255,255,255,.6);text-align:right;}
.vc-num{font-family:monospace;font-size:16px;letter-spacing:3px;color:#fff;margin-bottom:14px;}
.vc-foot{display:flex;justify-content:space-between;align-items:center;}
.vc-foot-info small{font-size:8px;text-transform:uppercase;color:rgba(255,255,255,.4);letter-spacing:.6px;display:block;margin-bottom:2px;}
.vc-foot-info span{font-size:12px;font-weight:700;color:#fff;}
.vc-visa{font-size:16px;font-weight:900;color:rgba(255,255,255,.7);letter-spacing:-1px;}

/* trust badges */
.lw-trust{display:flex;gap:16px;margin-top:20px;}
.lw-trust-i{display:flex;align-items:center;gap:5px;font-size:10.5px;font-weight:600;color:rgba(255,255,255,.45);}
.lw-trust-i i{color:rgba(96,165,250,1);font-size:13px;}

/* Right form half */
.lw-form{
  background:#fff;
  padding:48px 40px;
  display:flex;flex-direction:column;justify-content:center;
  overflow-y:auto;
}
.lf-head{margin-bottom:32px;}
.lf-head h2{font-family:'Manrope',sans-serif;font-size:28px;font-weight:900;color:var(--txt);margin-bottom:6px;letter-spacing:-.5px;}
.lf-head p{font-size:14px;color:var(--muted);}

/* Alert */
.alert{
  display:flex;align-items:flex-start;gap:9px;
  padding:12px 15px;border-radius:12px;
  font-size:13px;font-weight:500;margin-bottom:18px;
  animation:slideAlert .3s ease;
}
@keyframes slideAlert{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.alert.ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;}
.alert.fail{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
.alert i{font-size:16px;flex-shrink:0;margin-top:1px;}

/* Input groups */
.fg{margin-bottom:18px;}
.fg-lbl{display:block;font-size:11.5px;font-weight:700;color:var(--txt);margin-bottom:7px;text-transform:uppercase;letter-spacing:.4px;}
.iw{position:relative;display:flex;align-items:center;}
.iw .ii{position:absolute;left:14px;font-size:18px;color:#94a3b8;pointer-events:none;transition:color .2s;}
.fc{
  width:100%;padding:13px 44px;
  font-size:14px;font-family:'Inter',sans-serif;
  color:var(--txt);background:#f8fafc;
  border:1.5px solid var(--border);border-radius:12px;
  transition:all .2s;-webkit-appearance:none;
}
.fc:focus{outline:none;background:#fff;border-color:var(--blue);box-shadow:0 0 0 3px rgba(30,64,175,.1);}
.iw:focus-within .ii{color:var(--blue);}
.pw-toggle{
  position:absolute;right:13px;background:none;border:none;
  color:#94a3b8;cursor:pointer;font-size:17px;padding:4px;transition:color .2s;
}
.pw-toggle:hover{color:var(--blue);}
.et{color:var(--red);font-size:11.5px;margin-top:4px;font-weight:500;}

.fm-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;}
.rm-label{display:flex;align-items:center;gap:7px;font-size:13px;color:var(--muted);cursor:pointer;}
.rm-label input{accent-color:var(--blue);width:15px;height:15px;}
.fm-forgot{font-size:13px;font-weight:600;color:var(--blue);text-decoration:none;}
.fm-forgot:hover{text-decoration:underline;}

/* Sign in button */
.btn-signin{
  width:100%;padding:14px;
  font-size:15px;font-weight:700;font-family:'Inter',sans-serif;
  color:#fff;border:none;border-radius:12px;cursor:pointer;
  background:linear-gradient(135deg,var(--blue-l),var(--blue-d));
  box-shadow:0 4px 20px rgba(30,64,175,.35);
  transition:all .25s;
  display:flex;align-items:center;justify-content:center;gap:9px;
}
.btn-signin:hover{transform:translateY(-2px);box-shadow:0 10px 32px rgba(30,64,175,.45);}
.btn-signin:disabled{opacity:.7;cursor:not-allowed;transform:none;}
.btn-spin{
  display:none;width:16px;height:16px;
  border:2.5px solid rgba(255,255,255,.3);border-top-color:#fff;
  border-radius:50%;animation:spin .7s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg)}}

/* Security note */
.sec-note{
  display:flex;gap:10px;align-items:flex-start;
  background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;
  padding:13px 15px;margin-top:18px;
  font-size:12px;color:var(--muted);line-height:1.6;
}
.sec-note i{color:var(--blue);font-size:17px;flex-shrink:0;margin-top:1px;}
.sec-note strong{display:block;color:var(--txt);margin-bottom:2px;font-size:12.5px;}

.signup-row{text-align:center;margin-top:20px;font-size:13.5px;color:var(--muted);}
.signup-row a{color:var(--blue);font-weight:700;text-decoration:none;}
.signup-row a:hover{text-decoration:underline;}

@media(max-width:860px){
  html,body{overflow:auto;}
  .login-wrap{grid-template-columns:1fr;margin:0;border-radius:0;box-shadow:none;}
  .lw-brand{display:none;}
  .lw-form{padding:36px 24px;min-height:100vh;}
}
</style>
</head>
<body>

<!-- GTranslate Wrapper -->
<div class="gtranslate_wrapper"></div>
<script>
  window.gtranslateSettings = {
    default_language: "en",
    detect_browser_language: true,
    wrapper_selector: ".gtranslate_wrapper",
    alt_flags: {
      pt: "brazil",
      es: "colombia",
      fr: "quebec"
    }
  };
</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>
<style>
  .gtranslate_wrapper {
    position: fixed !important;
    top: 80px !important;
    right: 20px !important;
    z-index: 9999 !important;
  }
</style>

<div class="page-bg"></div>
<div class="page-overlay"></div>
<div class="particles">
  <div class="particle"></div><div class="particle"></div><div class="particle"></div>
  <div class="particle"></div><div class="particle"></div><div class="particle"></div>
</div>

<div class="login-wrap">

  <!-- ══ LEFT BRAND PANEL ════════════════════════════════════ -->
  <div class="lw-brand">
    <a href="/" class="lw-logo">
      <img src="{{ asset('home/asset/img/logo.png') }}" alt="Ironstar Standard Bank">
    </a>

    <div class="lw-tagline">
      <div class="lw-pill"><i class="ri-shield-check-fill"></i> Secured Banking</div>
      <h1 class="lw-h1">Bank <em>Smarter.</em><br>Live Better.</h1>
      <p class="lw-desc">Instant transfers, real-time insights and 24/7 support  all in one secure portal built for modern banking.</p>
    </div>

    <div class="lw-stats">
      <div class="lw-stat">
        <div class="lw-stat-n">250K+</div>
        <div class="lw-stat-l">Clients</div>
      </div>
      <div class="lw-stat" style="border-left:1px solid rgba(255,255,255,.1);">
        <div class="lw-stat-n">50+</div>
        <div class="lw-stat-l">Countries</div>
      </div>
      <div class="lw-stat" style="border-left:1px solid rgba(255,255,255,.1);">
        <div class="lw-stat-n">$0</div>
        <div class="lw-stat-l">Monthly Fee</div>
      </div>
    </div>

    <div class="lw-vcard">
      <div class="lw-vc-top">
        <div class="vc-chip"></div>
        <span class="vc-brand">IRONSTAR STANDARD BANK</span>
      </div>
      <div class="vc-num">•••• &nbsp;•••• &nbsp;•••• &nbsp;4092</div>
      <div class="vc-foot">
        <div class="vc-foot-info">
          <small>Cardholder</small>
          <span>VALUED CLIENT</span>
        </div>
        <span class="vc-visa">VISA</span>
      </div>
    </div>

    <div class="lw-trust">
      <div class="lw-trust-i"><i class="ri-lock-2-fill"></i> SSL Encrypted</div>
      <div class="lw-trust-i"><i class="ri-24-hours-fill"></i> 24/7 Support</div>
      <div class="lw-trust-i"><i class="ri-global-fill"></i> Worldwide</div>
    </div>
  </div>

  <!-- ══ RIGHT FORM PANEL ════════════════════════════════════ -->
  <div class="lw-form">

    <div class="lf-head">
      <h2>Welcome Back 👋</h2>
      <p>Sign in to your Ironstar Standard Bank account</p>
    </div>

    <div id="alertBox">
      @if(session('status'))
        <div class="alert ok">
          <i class="ri-checkbox-circle-fill"></i>
          <span>{{ session('status') }}</span>
        </div>
      @endif
    </div>

    <form id="loginForm" novalidate>
      @csrf

      <div class="fg">
        <label class="fg-lbl" for="email">Email or Phone Number</label>
        <div class="iw">
          <i class="ri-user-3-line ii"></i>
          <input type="text" id="email" name="email" class="fc"
            placeholder="Enter your email or phone" required autocomplete="username">
        </div>
        <div class="et" id="e-email"></div>
      </div>

      <div class="fg">
        <label class="fg-lbl" for="password">Password</label>
        <div class="iw">
          <i class="ri-lock-2-line ii"></i>
          <input type="password" id="password" name="password" class="fc"
            placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="pw-toggle" id="pwToggle">
            <i class="ri-eye-line" id="pwIcon"></i>
          </button>
        </div>
        <div class="et" id="e-password"></div>
      </div>

      <div class="fm-row">
        <label class="rm-label">
          <input type="checkbox" id="remember" name="remember">
          <span>Keep me signed in</span>
        </label>
        <a href="{{ route('password.request') }}" class="fm-forgot">Forgot password?</a>
      </div>

      <button type="submit" class="btn-signin" id="signBtn">
        <span class="btn-spin" id="signSpin"></span>
        <i class="ri-login-box-line" id="signIcon"></i>
        Access My Account
      </button>

      <div class="sec-note">
        <i class="ri-shield-flash-fill"></i>
        <div>
          <strong>Your security matters</strong>
          We will never ask for your password via phone or email. Never share your credentials with anyone.
        </div>
      </div>

      <div class="signup-row">
        New to Ironstar Standard Bank?
        <a href="{{ route('register') }}">Open a Free Account</a>
      </div>
    </form>
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form    = document.getElementById('loginForm');
  const alertBox = document.getElementById('alertBox');
  const btn     = document.getElementById('signBtn');
  const spin    = document.getElementById('signSpin');
  const icon    = document.getElementById('signIcon');
  const pwToggle = document.getElementById('pwToggle');
  const pwIcon  = document.getElementById('pwIcon');
  const pwInput = document.getElementById('password');

  const saved = localStorage.getItem('isbEmail');
  if (saved) { document.getElementById('email').value = saved; document.getElementById('remember').checked = true; }

  pwToggle.addEventListener('click', () => {
    const show = pwInput.type === 'password';
    pwInput.type = show ? 'text' : 'password';
    pwIcon.className = show ? 'ri-eye-off-line' : 'ri-eye-line';
  });

  function showAlert(type, msg) {
    const cls = type === 'ok' ? 'ok' : 'fail';
    const ic  = type === 'ok' ? 'ri-checkbox-circle-fill' : 'ri-error-warning-fill';
    alertBox.innerHTML = `<div class="alert ${cls}"><i class="${ic}"></i><span>${msg}</span></div>`;
  }
  function setLoading(on) {
    btn.disabled = on;
    spin.style.display = on ? 'inline-block' : 'none';
    icon.style.display = on ? 'none' : 'inline';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    document.getElementById('e-email').textContent    = '';
    document.getElementById('e-password').textContent = '';
    alertBox.innerHTML = '';

    const emailVal = document.getElementById('email').value.trim();
    const pwVal    = pwInput.value;
    if (!emailVal) { document.getElementById('e-email').textContent = 'Email or phone is required.'; return; }
    if (!pwVal)    { document.getElementById('e-password').textContent = 'Password is required.'; return; }

    setLoading(true);
    fetch("{{ route('login') }}", {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
      body: new FormData(form)
    })
    .then(r => { if (!r.ok) throw r; return r.json(); })
    .then(data => {
      if (data.success) {
        if (document.getElementById('remember').checked) localStorage.setItem('isbEmail', emailVal);
        else localStorage.removeItem('isbEmail');
        showAlert('ok', data.message || 'Login successful. Redirecting…');
        setTimeout(() => { window.location.href = data.redirect; }, 700);
      } else {
        showAlert('fail', data.message || 'Invalid credentials. Please try again.');
        if (data.errors) {
          if (data.errors.email)    document.getElementById('e-email').textContent    = data.errors.email[0];
          if (data.errors.password) document.getElementById('e-password').textContent = data.errors.password[0];
        }
        setLoading(false);
      }
    })
    .catch(async err => {
      let msg = 'An unexpected error occurred. Please try again.';
      try { const d = await err.json(); if (d.message) msg = d.message; } catch(_){}
      showAlert('fail', msg);
      setLoading(false);
    });
  });

  document.getElementById('email').focus();
});
</script>
</body>
</html>
