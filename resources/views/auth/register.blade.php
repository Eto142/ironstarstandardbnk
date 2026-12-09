<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Open Account — Ironstar Standard Bank</title>
<link rel="shortcut icon" href="{{ asset('home/asset/img/logo.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Manrope:wght@700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#1e40af;--blue-d:#1e3a8a;--blue-l:#3b82f6;
  --navy:#0f172a;--txt:#0f172a;--muted:#64748b;
  --bg:#eef2f7;--white:#fff;--border:#e2e8f0;
  --red:#ef4444;--green:#10b981;--gold:#f59e0b;
}
body{
  font-family:'Inter',-apple-system,sans-serif;
  color:var(--txt);min-height:100vh;
  background:var(--bg);
}

/* ══ NAVBAR ════════════════════════════════════════════════ */
.rg-nav{
  background:var(--navy);
  padding:0 36px;
  display:flex;align-items:center;justify-content:space-between;
  height:64px;
  position:sticky;top:0;z-index:100;
}
.rg-nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none;}
.rg-nav-logo img{height:38px;filter:brightness(0) invert(1);}
.rg-nav-logo span{font-family:'Manrope',sans-serif;font-size:14px;font-weight:800;color:#fff;letter-spacing:.3px;}
.rg-nav-right{display:flex;align-items:center;gap:14px;}
.rg-nav-right span{font-size:13px;color:rgba(255,255,255,.5);}
.rg-nav-login{
  display:inline-flex;align-items:center;gap:6px;
  font-size:13px;font-weight:600;color:#fff;
  text-decoration:none;
  padding:8px 18px;border-radius:10px;
  background:rgba(59,130,246,.2);
  border:1px solid rgba(59,130,246,.35);
  transition:all .2s;
}
.rg-nav-login:hover{background:var(--blue);border-color:var(--blue);}

/* ══ STEPPER BAR ════════════════════════════════════════════ */
.rg-stepper{
  background:var(--white);
  border-bottom:1px solid var(--border);
  padding:0 36px;
}
.rg-stepper-inner{
  max-width:900px;margin:0 auto;
  display:flex;align-items:stretch;
}
.rg-step{
  flex:1;display:flex;align-items:center;gap:12px;
  padding:18px 16px;position:relative;
  cursor:default;transition:background .2s;
}
.rg-step::after{
  content:'';position:absolute;right:0;top:20%;height:60%;
  width:1px;background:var(--border);
}
.rg-step:last-child::after{display:none;}
.rg-step-bubble{
  width:36px;height:36px;border-radius:50%;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  font-size:13px;font-weight:800;
  background:var(--bg);color:var(--muted);
  border:2px solid var(--border);
  transition:all .3s;
}
.rg-step.active .rg-step-bubble{background:var(--blue);color:#fff;border-color:var(--blue);box-shadow:0 0 0 4px rgba(30,64,175,.15);}
.rg-step.done .rg-step-bubble{background:var(--green);color:#fff;border-color:var(--green);}
.rg-step-txt{}
.rg-step-name{font-size:12.5px;font-weight:700;color:var(--muted);transition:color .3s;}
.rg-step.active .rg-step-name{color:var(--blue);}
.rg-step.done .rg-step-name{color:var(--green);}
.rg-step-desc{font-size:11px;color:#94a3b8;margin-top:1px;}

/* Progress bar under stepper */
.rg-prog{height:3px;background:var(--border);}
.rg-prog-fill{height:100%;background:linear-gradient(90deg,var(--blue-l),var(--blue));transition:width .4s ease;}

/* ══ BODY ═══════════════════════════════════════════════════ */
.rg-body{
  max-width:1100px;margin:36px auto;padding:0 24px 60px;
  display:grid;grid-template-columns:1fr 320px;gap:28px;
  align-items:start;
}

/* Error banner */
.err-banner{
  grid-column:1/-1;
  display:flex;gap:12px;padding:14px 18px;
  background:#fef2f2;border:1px solid #fecaca;border-radius:14px;
  font-size:13px;color:#991b1b;
}
.err-banner i{font-size:18px;flex-shrink:0;margin-top:1px;}
.err-banner ul{padding-left:16px;margin-top:4px;}

/* ══ FORM CARD ═══════════════════════════════════════════════ */
.rg-card{
  background:var(--white);border-radius:20px;
  box-shadow:0 4px 24px rgba(15,23,42,.07),0 1px 2px rgba(0,0,0,.04);
  border:1px solid var(--border);overflow:hidden;
}
.rg-card-head{
  background:linear-gradient(135deg,var(--navy) 0%,var(--blue-d) 100%);
  padding:28px 32px;
}
.rg-card-head h2{
  font-family:'Manrope',sans-serif;
  font-size:22px;font-weight:800;color:#fff;margin-bottom:4px;
}
.rg-card-head p{font-size:13.5px;color:rgba(255,255,255,.6);}
.rg-card-head-icon{
  width:48px;height:48px;border-radius:14px;
  background:rgba(255,255,255,.12);
  display:flex;align-items:center;justify-content:center;
  font-size:22px;color:#fff;margin-bottom:14px;
}

/* Form body */
.rg-card-body{padding:32px;}

.g2{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px;}
.fg{margin-bottom:0;}
.fg-wrap{margin-bottom:18px;}
.fg-lbl{display:block;font-size:11.5px;font-weight:700;color:var(--txt);margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px;}
.fg-lbl .req{color:var(--red);margin-left:2px;}

.iw{position:relative;display:flex;align-items:center;}
.iw .ii{position:absolute;left:13px;font-size:17px;color:#94a3b8;pointer-events:none;transition:color .2s;}
.fc{
  width:100%;padding:11px 14px 11px 40px;
  font-size:14px;font-family:'Inter',sans-serif;
  color:var(--txt);background:#f8fafc;
  border:1.5px solid var(--border);border-radius:11px;
  transition:all .2s;-webkit-appearance:none;
}
.fc.no-icon{padding-left:14px;}
.fc:focus{outline:none;background:#fff;border-color:var(--blue);box-shadow:0 0 0 3px rgba(30,64,175,.1);}
.iw:focus-within .ii{color:var(--blue);}
.fc.err{border-color:var(--red)!important;}
select.fc{
  background-image:url("data:image/svg+xml;utf8,<svg fill='%2364748b' height='20' viewBox='0 0 24 24' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
  background-repeat:no-repeat;background-position:right 10px center;background-size:16px;
  padding-right:32px;
}
.pw-toggle{
  position:absolute;right:12px;background:none;border:none;
  color:#94a3b8;cursor:pointer;font-size:17px;padding:4px;transition:color .2s;
}
.pw-toggle:hover{color:var(--blue);}
.et{color:var(--red);font-size:11px;margin-top:4px;font-weight:500;}

/* Password meter */
.pwd-bar{height:4px;background:var(--border);border-radius:4px;overflow:hidden;margin:8px 0 4px;}
.pwd-fill{height:100%;width:0%;border-radius:4px;transition:width .3s,background .3s;}
.pwd-lbl{font-size:11px;font-weight:600;color:var(--muted);}

/* Upload zone */
.upload-z{
  border:2px dashed var(--border);background:#f8fafc;border-radius:14px;
  padding:24px 16px;text-align:center;cursor:pointer;
  transition:all .25s;position:relative;
}
.upload-z:hover{border-color:var(--blue);background:rgba(30,64,175,.03);}
.upload-z input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.upload-z i{font-size:32px;color:var(--blue-l);display:block;margin-bottom:8px;}
.upload-z p{font-size:12.5px;color:var(--muted);margin-bottom:10px;}
.upload-btn-lbl{
  display:inline-flex;align-items:center;gap:5px;
  font-size:12.5px;font-weight:600;color:#fff;
  background:var(--blue);padding:7px 16px;border-radius:8px;
}
.prev-img{
  width:80px;height:80px;border-radius:50%;object-fit:cover;
  margin:12px auto 0;border:3px solid var(--blue);display:none;
}

/* Terms */
.terms-row{display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--txt);}
.terms-row input{accent-color:var(--blue);width:16px;height:16px;margin-top:3px;flex-shrink:0;}

/* Actions */
.rg-actions{
  display:flex;justify-content:space-between;align-items:center;
  padding:24px 32px;border-top:1px solid var(--border);
  background:#fafafa;
}
.btn-back{
  display:inline-flex;align-items:center;gap:7px;
  padding:11px 20px;font-size:13.5px;font-weight:700;
  font-family:'Inter',sans-serif;border-radius:11px;cursor:pointer;
  background:#fff;color:var(--muted);border:1.5px solid var(--border);
  transition:all .2s;
}
.btn-back:hover{background:var(--border);color:var(--txt);}
.btn-fwd,.btn-submit{
  display:inline-flex;align-items:center;gap:8px;
  padding:11px 26px;font-size:13.5px;font-weight:700;
  font-family:'Inter',sans-serif;border-radius:11px;cursor:pointer;
  color:#fff;border:none;
  background:linear-gradient(135deg,var(--blue-l),var(--blue-d));
  box-shadow:0 4px 16px rgba(30,64,175,.3);
  transition:all .25s;
}
.btn-fwd:hover,.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(30,64,175,.4);}
.btn-fwd:disabled,.btn-submit:disabled{opacity:.7;cursor:not-allowed;transform:none;}
.b-spin{
  display:none;width:14px;height:14px;
  border:2px solid rgba(255,255,255,.3);border-top-color:#fff;
  border-radius:50%;animation:spin .7s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg)}}

/* Form steps */
.form-step{display:none;animation:fadeUp .3s ease;}
.form-step.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

/* Login row */
.login-row{text-align:center;padding:16px;font-size:13px;color:var(--muted);}
.login-row a{color:var(--blue);font-weight:700;text-decoration:none;}
.login-row a:hover{text-decoration:underline;}

/* ══ RIGHT PANEL ════════════════════════════════════════════ */
.rg-right{display:flex;flex-direction:column;gap:20px;}

/* Summary card */
.summary-card{
  background:var(--white);border-radius:20px;
  box-shadow:0 4px 24px rgba(15,23,42,.07);
  border:1px solid var(--border);overflow:hidden;
}
.sc-head{
  background:linear-gradient(135deg,var(--blue-d),var(--blue));
  padding:20px 22px;
}
.sc-head h4{font-family:'Manrope',sans-serif;font-size:14px;font-weight:800;color:#fff;margin-bottom:4px;}
.sc-head p{font-size:11.5px;color:rgba(255,255,255,.6);}
.sc-avatar{
  width:60px;height:60px;border-radius:50%;object-fit:cover;
  border:3px solid #fff;display:block;margin:0 auto -30px;
  position:relative;top:30px;
  background:linear-gradient(135deg,var(--blue-l),var(--blue));
  display:flex;align-items:center;justify-content:center;
  font-size:22px;color:#fff;
}
.sc-body{padding:40px 22px 22px;}
.sc-row{display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border);font-size:12.5px;}
.sc-row:last-child{border-bottom:none;}
.sc-row .k{color:var(--muted);font-weight:500;}
.sc-row .v{color:var(--txt);font-weight:700;text-align:right;max-width:160px;word-break:break-word;}

/* Benefits card */
.benefits-card{
  background:linear-gradient(160deg,var(--navy) 0%,var(--blue-d) 100%);
  border-radius:20px;padding:24px;
  box-shadow:0 4px 24px rgba(15,23,42,.2);
}
.benefits-card h4{
  font-family:'Manrope',sans-serif;font-size:14px;font-weight:800;
  color:#fff;margin-bottom:16px;display:flex;align-items:center;gap:7px;
}
.benefits-card h4 i{color:var(--gold);}
.benefit-item{
  display:flex;align-items:center;gap:10px;
  font-size:12.5px;font-weight:500;color:rgba(255,255,255,.7);
  margin-bottom:11px;
}
.benefit-item:last-child{margin-bottom:0;}
.benefit-item i{color:var(--green);font-size:15px;flex-shrink:0;}

/* Help box */
.help-box{
  background:var(--white);border:1px solid var(--border);border-radius:16px;
  padding:18px;text-align:center;
}
.help-box i{font-size:28px;color:var(--blue-l);margin-bottom:8px;}
.help-box h5{font-size:13px;font-weight:700;color:var(--txt);margin-bottom:4px;}
.help-box p{font-size:12px;color:var(--muted);line-height:1.6;margin-bottom:12px;}
.help-box a{
  display:inline-flex;align-items:center;gap:5px;
  font-size:12.5px;font-weight:600;color:var(--blue);
  text-decoration:none;
  padding:7px 16px;border-radius:8px;
  border:1.5px solid rgba(30,64,175,.3);
  transition:all .2s;
}
.help-box a:hover{background:var(--blue);color:#fff;}

@media(max-width:1000px){.g3{grid-template-columns:1fr 1fr;}}
@media(max-width:820px){
  .rg-body{grid-template-columns:1fr;padding:0 16px 48px;}
  .rg-right{display:none;}
  .rg-stepper-inner{overflow-x:auto;}
  .rg-step-desc{display:none;}
}
@media(max-width:600px){
  .g2,.g3{grid-template-columns:1fr;}
  .rg-nav{padding:0 16px;}
  .rg-card-head,.rg-card-body{padding:20px;}
  .rg-actions{padding:18px 20px;}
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

<!-- ══ NAVBAR ═══════════════════════════════════════════════════ -->
<nav class="rg-nav">
  <a href="/" class="rg-nav-logo">
    <img src="{{ asset('home/asset/img/logo.png') }}" alt="Ironstar Standard Bank">
    <span>Ironstar Standard Bank</span>
  </a>
  <div class="rg-nav-right">
    <span>Already a client?</span>
    <a href="{{ route('login') }}" class="rg-nav-login">
      <i class="ri-login-box-line"></i> Sign In
    </a>
  </div>
</nav>

<!-- ══ STEPPER ═══════════════════════════════════════════════════ -->
<div class="rg-stepper">
  <div class="rg-stepper-inner">
    <div class="rg-step active" data-s="1">
      <div class="rg-step-bubble" id="sb1">1</div>
      <div class="rg-step-txt">
        <div class="rg-step-name">Personal Info</div>
        <div class="rg-step-desc">Name, gender, contact</div>
      </div>
    </div>
    <div class="rg-step" data-s="2">
      <div class="rg-step-bubble" id="sb2">2</div>
      <div class="rg-step-txt">
        <div class="rg-step-name">Account Setup</div>
        <div class="rg-step-desc">Type, currency, PIN</div>
      </div>
    </div>
    <div class="rg-step" data-s="3">
      <div class="rg-step-bubble" id="sb3">3</div>
      <div class="rg-step-txt">
        <div class="rg-step-name">Password</div>
        <div class="rg-step-desc">Secure your account</div>
      </div>
    </div>
    <div class="rg-step" data-s="4">
      <div class="rg-step-bubble" id="sb4">4</div>
      <div class="rg-step-txt">
        <div class="rg-step-name">Next of Kin</div>
        <div class="rg-step-desc">Emergency contact</div>
      </div>
    </div>
    <div class="rg-step" data-s="5">
      <div class="rg-step-bubble" id="sb5">5</div>
      <div class="rg-step-txt">
        <div class="rg-step-name">Photo &amp; Terms</div>
        <div class="rg-step-desc">Verify &amp; agree</div>
      </div>
    </div>
  </div>
</div>
<div class="rg-prog"><div class="rg-prog-fill" id="progFill" style="width:20%"></div></div>

<!-- ══ BODY ══════════════════════════════════════════════════════ -->
<div class="rg-body">

  @if($errors->any())
    <div class="err-banner">
      <i class="ri-error-warning-fill"></i>
      <div>
        <strong>Please fix the following errors:</strong>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    </div>
  @endif

  <!-- ── FORM CARD ─────────────────────────────────────────── -->
  <form id="regForm" action="{{ route('register') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="rg-card">

      <!-- STEP 1 ─ Personal Info -->
      <div class="form-step active" id="step-1">
        <div class="rg-card-head">
          <div class="rg-card-head-icon"><i class="ri-user-settings-line"></i></div>
          <h2>Personal Information</h2>
          <p>Enter your details exactly as they appear on your government-issued ID.</p>
        </div>
        <div class="rg-card-body">
          <div class="g2" style="margin-bottom:18px;">
            <div class="fg-wrap">
              <label class="fg-lbl">First Name <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-user-line ii"></i>
                <input type="text" name="first_name" id="first_name" class="fc" placeholder="e.g. John" value="{{ old('first_name') }}" required>
              </div>
              <div class="et" id="e-first_name"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Last Name <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-user-line ii"></i>
                <input type="text" name="last_name" id="last_name" class="fc" placeholder="e.g. Smith" value="{{ old('last_name') }}" required>
              </div>
              <div class="et" id="e-last_name"></div>
            </div>
          </div>
          <div class="g3" style="margin-bottom:18px;">
            <div class="fg-wrap">
              <label class="fg-lbl">Gender <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-men-line ii"></i>
                <select name="gender" id="gender" class="fc" required>
                  <option value="">Select</option>
                  <option value="Male" {{ old('gender')=='Male'?'selected':'' }}>Male</option>
                  <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                  <option value="Other" {{ old('gender')=='Other'?'selected':'' }}>Other</option>
                </select>
              </div>
              <div class="et" id="e-gender"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Email Address <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-mail-line ii"></i>
                <input type="email" name="email" id="reg_email" class="fc" placeholder="john@example.com" value="{{ old('email') }}" required autocomplete="email">
              </div>
              <div class="et" id="e-email"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Phone Number <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-phone-line ii"></i>
                <input type="tel" name="phone" id="phone" class="fc" placeholder="+1 555 000 0000" value="{{ old('phone') }}" required>
              </div>
              <div class="et" id="e-phone"></div>
            </div>
          </div>
          <div class="fg-wrap" style="max-width:280px;">
            <label class="fg-lbl">Date of Birth <span class="req">*</span></label>
            <div class="iw">
              <i class="ri-calendar-line ii"></i>
              <input type="date" name="dob" id="dob" class="fc" value="{{ old('dob') }}" required>
            </div>
            <div class="et" id="e-dob"></div>
          </div>
        </div>
      </div>

      <!-- STEP 2 ─ Account Setup -->
      <div class="form-step" id="step-2">
        <div class="rg-card-head">
          <div class="rg-card-head-icon"><i class="ri-bank-card-2-line"></i></div>
          <h2>Account Setup</h2>
          <p>Choose your account type, preferred currency and set a 4-digit security PIN.</p>
        </div>
        <div class="rg-card-body">
          <div class="g2" style="margin-bottom:18px;">
            <div class="fg-wrap">
              <label class="fg-lbl">Account Type <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-bank-line ii"></i>
                <select name="account_type" id="account_type" class="fc" required>
                  <option value="">Select Account Type</option>
                  <option value="Savings Account" {{ old('account_type')=='Savings Account'?'selected':'' }}>Personal Savings Account</option>
                  <option value="Checking Account" {{ old('account_type')=='Checking Account'?'selected':'' }}>Checking / Everyday Account</option>
                  <option value="Corporate Account" {{ old('account_type')=='Corporate Account'?'selected':'' }}>Corporate &amp; Business Account</option>
                  <option value="Fixed Deposit Account" {{ old('account_type')=='Fixed Deposit Account'?'selected':'' }}>Tenured Fixed Deposit Account</option>
                </select>
              </div>
              <div class="et" id="e-account_type"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Country of Residence <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-global-line ii"></i>
                <select name="country" id="country" class="fc" required>
                  <option value="">Select Country</option>
                  <option value="United States" {{ old('country')=='United States'?'selected':'' }}>United States</option>
                  <option value="United Kingdom" {{ old('country')=='United Kingdom'?'selected':'' }}>United Kingdom</option>
                  <option value="Canada" {{ old('country')=='Canada'?'selected':'' }}>Canada</option>
                  <option value="Australia" {{ old('country')=='Australia'?'selected':'' }}>Australia</option>
                  <option value="Germany" {{ old('country')=='Germany'?'selected':'' }}>Germany</option>
                  <option value="France" {{ old('country')=='France'?'selected':'' }}>France</option>
                  <option value="Switzerland" {{ old('country')=='Switzerland'?'selected':'' }}>Switzerland</option>
                  <option value="Japan" {{ old('country')=='Japan'?'selected':'' }}>Japan</option>
                  <option value="Other" {{ old('country')=='Other'?'selected':'' }}>Other</option>
                </select>
              </div>
              <div class="et" id="e-country"></div>
            </div>
          </div>
          <div class="g2">
            <div class="fg-wrap">
              <label class="fg-lbl">Account Currency <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-exchange-dollar-line ii"></i>
                <select name="currency" id="currency" class="fc" required>
                  <option value="USD" {{ old('currency','USD')=='USD'?'selected':'' }}>USD — US Dollar ($)</option>
                  <option value="EUR" {{ old('currency')=='EUR'?'selected':'' }}>EUR — Euro (€)</option>
                  <option value="GBP" {{ old('currency')=='GBP'?'selected':'' }}>GBP — British Pound (£)</option>
                  <option value="CAD" {{ old('currency')=='CAD'?'selected':'' }}>CAD — Canadian Dollar (C$)</option>
                  <option value="AUD" {{ old('currency')=='AUD'?'selected':'' }}>AUD — Australian Dollar (A$)</option>
                  <option value="CHF" {{ old('currency')=='CHF'?'selected':'' }}>CHF — Swiss Franc</option>
                </select>
              </div>
              <div class="et" id="e-currency"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">4-Digit Security PIN <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-lock-password-line ii"></i>
                <input type="password" name="transaction_pin" id="transaction_pin" class="fc" placeholder="4-digit PIN" maxlength="4" pattern="\d{4}" inputmode="numeric" required>
              </div>
              <div class="et" id="e-transaction_pin"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 3 ─ Password -->
      <div class="form-step" id="step-3">
        <div class="rg-card-head">
          <div class="rg-card-head-icon"><i class="ri-lock-2-line"></i></div>
          <h2>Create Your Password</h2>
          <p>Use at least 8 characters including uppercase, numbers and symbols for maximum security.</p>
        </div>
        <div class="rg-card-body">
          <div class="g2">
            <div class="fg-wrap">
              <label class="fg-lbl">Password <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-lock-line ii"></i>
                <input type="password" name="password" id="password" class="fc" placeholder="Min. 8 characters" required autocomplete="new-password">
                <button type="button" class="pw-toggle" data-target="password"><i class="ri-eye-line"></i></button>
              </div>
              <div class="pwd-bar"><div class="pwd-fill" id="pwdFill"></div></div>
              <span class="pwd-lbl" id="pwdLbl">Password strength</span>
              <div class="et" id="e-password"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Confirm Password <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-lock-line ii"></i>
                <input type="password" name="password_confirmation" id="password_confirmation" class="fc" placeholder="Re-enter password" required autocomplete="new-password">
                <button type="button" class="pw-toggle" data-target="password_confirmation"><i class="ri-eye-line"></i></button>
              </div>
              <div class="et" id="e-password_confirmation"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 4 ─ Next of Kin -->
      <div class="form-step" id="step-4">
        <div class="rg-card-head">
          <div class="rg-card-head-icon"><i class="ri-parent-line"></i></div>
          <h2>Next of Kin</h2>
          <p>Required regulatory emergency contact — kept strictly private and secure.</p>
        </div>
        <div class="rg-card-body">
          <div class="g2" style="margin-bottom:18px;">
            <div class="fg-wrap">
              <label class="fg-lbl">Full Name <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-user-heart-line ii"></i>
                <input type="text" name="kin_full_name" id="kin_full_name" class="fc" placeholder="Full legal name" value="{{ old('kin_full_name') }}" required>
              </div>
              <div class="et" id="e-kin_full_name"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Relationship <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-links-line ii"></i>
                <input type="text" name="kin_relationship" id="kin_relationship" class="fc" placeholder="e.g. Spouse, Parent" value="{{ old('kin_relationship') }}" required>
              </div>
              <div class="et" id="e-kin_relationship"></div>
            </div>
          </div>
          <div class="g2" style="margin-bottom:18px;">
            <div class="fg-wrap">
              <label class="fg-lbl">Phone <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-phone-line ii"></i>
                <input type="tel" name="kin_phone" id="kin_phone" class="fc" placeholder="Phone number" value="{{ old('kin_phone') }}" required>
              </div>
              <div class="et" id="e-kin_phone"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">Email (Optional)</label>
              <div class="iw">
                <i class="ri-mail-line ii"></i>
                <input type="email" name="kin_email" class="fc" placeholder="Email address" value="{{ old('kin_email') }}">
              </div>
            </div>
          </div>
          <div class="g2">
            <div class="fg-wrap">
              <label class="fg-lbl">Address <span class="req">*</span></label>
              <div class="iw">
                <i class="ri-home-4-line ii"></i>
                <input type="text" name="kin_address" id="kin_address" class="fc" placeholder="Residential address" value="{{ old('kin_address') }}" required>
              </div>
              <div class="et" id="e-kin_address"></div>
            </div>
            <div class="fg-wrap">
              <label class="fg-lbl">How did you hear about us?</label>
              <div class="iw">
                <i class="ri-question-line ii"></i>
                <select name="referral_source" class="fc">
                  <option value="">Select (optional)</option>
                  <option value="Search Engine">Search Engine</option>
                  <option value="Social Media">Social Media</option>
                  <option value="Friend or Family Referral">Friend or Family</option>
                  <option value="Advertisement">Advertisement</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 5 ─ Photo & Terms -->
      <div class="form-step" id="step-5">
        <div class="rg-card-head">
          <div class="rg-card-head-icon"><i class="ri-shield-check-line"></i></div>
          <h2>Photo &amp; Terms Agreement</h2>
          <p>Upload a profile photo (optional) and accept our terms to activate your account.</p>
        </div>
        <div class="rg-card-body">
          <div class="fg-wrap">
            <label class="fg-lbl">Profile / ID Photo (Optional)</label>
            <div class="upload-z" id="uploadZone">
              <i class="ri-image-add-line"></i>
              <p>Drag &amp; drop your photo here, or click to browse files</p>
              <span class="upload-btn-lbl"><i class="ri-folder-open-line"></i> Choose Photo</span>
              <input type="file" name="display_picture" id="display_picture" accept="image/jpeg,image/png,image/jpg">
              <img id="imgPreview" class="prev-img" alt="Preview">
            </div>
          </div>
          <div class="fg-wrap" style="margin-top:24px;">
            <label class="terms-row">
              <input type="checkbox" name="terms_agree" id="terms_agree" value="1" required>
              <span>I confirm all information is accurate and I agree to the
                <a href="{{ url('terms') }}" target="_blank" style="color:var(--blue);font-weight:700;">Terms of Service</a>
                and Privacy Policy of Ironstar Standard Bank.
                <span class="req">*</span>
              </span>
            </label>
            <div class="et" id="e-terms_agree"></div>
          </div>
        </div>
      </div>

      <!-- Action buttons -->
      <div class="rg-actions">
        <button type="button" class="btn-back" id="btnBack" style="display:none;">
          <i class="ri-arrow-left-line"></i> Back
        </button>
        <div></div>
        <button type="button" class="btn-fwd" id="btnFwd">
          Continue <i class="ri-arrow-right-line"></i>
        </button>
        <button type="submit" class="btn-submit" id="btnSubmit" style="display:none;">
          <span class="b-spin" id="subSpin"></span>
          <i class="ri-checkbox-circle-line"></i> Complete Enrollment
        </button>
      </div>

      <div class="login-row">
        Already have an account? <a href="{{ route('login') }}">Sign In</a>
      </div>

    </div><!-- /rg-card -->
  </form>

  <!-- ── RIGHT PANEL ────────────────────────────────────────── -->
  <div class="rg-right">

    <!-- Summary card -->
    <div class="summary-card">
      <div class="sc-head">
        <h4><i class="ri-file-list-3-line"></i> Application Summary</h4>
        <p>Live preview of your details</p>
      </div>
      <div style="text-align:center;padding:36px 0 8px;">
        <div class="sc-avatar" id="scAvatar"><i class="ri-user-3-fill"></i></div>
      </div>
      <div class="sc-body">
        <div class="sc-row"><span class="k">Name</span><span class="v" id="sc-name">—</span></div>
        <div class="sc-row"><span class="k">Email</span><span class="v" id="sc-email">—</span></div>
        <div class="sc-row"><span class="k">Phone</span><span class="v" id="sc-phone">—</span></div>
        <div class="sc-row"><span class="k">Gender</span><span class="v" id="sc-gender">—</span></div>
        <div class="sc-row"><span class="k">Account</span><span class="v" id="sc-actype">—</span></div>
        <div class="sc-row"><span class="k">Country</span><span class="v" id="sc-country">—</span></div>
        <div class="sc-row"><span class="k">Currency</span><span class="v" id="sc-currency">USD</span></div>
      </div>
    </div>

    <!-- Benefits -->
    <div class="benefits-card">
      <h4><i class="ri-star-fill"></i> Why Bank With Us</h4>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> Zero monthly maintenance fees</div>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> Instant global transfers</div>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> 256-bit SSL encryption</div>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> 24/7 live customer support</div>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> High-yield savings options</div>
      <div class="benefit-item"><i class="ri-checkbox-circle-fill"></i> Real-time transaction alerts</div>
    </div>

    <!-- Help -->
    <div class="help-box">
      <i class="ri-customer-service-2-line"></i>
      <h5>Need Help?</h5>
      <p>Our team is available 24/7 to guide you through the enrollment process.</p>
      <a href="{{ url('contact') }}"><i class="ri-chat-3-line"></i> Contact Support</a>
    </div>

  </div><!-- /rg-right -->

</div><!-- /rg-body -->

<script>
document.addEventListener('DOMContentLoaded', function () {
  let cur = 1;
  const TOTAL = 5;

  const btnFwd    = document.getElementById('btnFwd');
  const btnBack   = document.getElementById('btnBack');
  const btnSubmit = document.getElementById('btnSubmit');
  const subSpin   = document.getElementById('subSpin');
  const progFill  = document.getElementById('progFill');

  // ── UI
  function updateUI() {
    for (let i = 1; i <= TOTAL; i++) {
      const stepEl = document.getElementById(`step-${i}`);
      const sbEl   = document.getElementById(`sb${i}`);
      const sEl    = document.querySelector(`.rg-step[data-s="${i}"]`);
      stepEl.classList.toggle('active', i === cur);
      sEl.classList.toggle('active', i === cur);
      sEl.classList.toggle('done',   i < cur);
      sbEl.innerHTML = i < cur ? '<i class="ri-check-line"></i>' : i;
    }
    btnBack.style.display   = cur === 1     ? 'none'       : 'inline-flex';
    btnFwd.style.display    = cur < TOTAL   ? 'inline-flex' : 'none';
    btnSubmit.style.display = cur === TOTAL ? 'inline-flex' : 'none';
    progFill.style.width    = (cur / TOTAL * 100) + '%';
    updateSummary();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // ── Summary live update
  function updateSummary() {
    const fn = document.getElementById('first_name')?.value.trim() || '';
    const ln = document.getElementById('last_name')?.value.trim() || '';
    document.getElementById('sc-name').textContent    = fn || ln ? `${fn} ${ln}`.trim() : '—';
    document.getElementById('sc-email').textContent   = document.getElementById('reg_email')?.value.trim() || '—';
    document.getElementById('sc-phone').textContent   = document.getElementById('phone')?.value.trim() || '—';
    document.getElementById('sc-gender').textContent  = document.getElementById('gender')?.value || '—';
    document.getElementById('sc-actype').textContent  = document.getElementById('account_type')?.value || '—';
    document.getElementById('sc-country').textContent = document.getElementById('country')?.value || '—';
    document.getElementById('sc-currency').textContent= document.getElementById('currency')?.value || 'USD';
  }

  // Live summary on input
  ['first_name','last_name','reg_email','phone','gender','account_type','country','currency'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', updateSummary);
    if (el) el.addEventListener('change', updateSummary);
  });

  // ── Validation
  function validate(s) {
    let ok = true;
    document.getElementById(`step-${s}`).querySelectorAll('[required]').forEach(inp => {
      const eEl  = document.getElementById(`e-${inp.name}`);
      const empty = inp.value.trim() === '';
      if (empty || !inp.checkValidity()) {
        ok = false; inp.classList.add('err');
        if (eEl) eEl.textContent = empty ? 'This field is required.' : inp.validationMessage;
      } else {
        inp.classList.remove('err');
        if (eEl) eEl.textContent = '';
      }
    });
    if (s === 3) {
      const pw = document.getElementById('password').value;
      const pc = document.getElementById('password_confirmation').value;
      if (pw.length < 8) { ok = false; document.getElementById('e-password').textContent = 'Password must be at least 8 characters.'; }
      if (pw !== pc)      { ok = false; document.getElementById('e-password_confirmation').textContent = 'Passwords do not match.'; }
    }
    return ok;
  }

  btnFwd.addEventListener('click', () => { if (validate(cur)) { cur++; updateUI(); } });
  btnBack.addEventListener('click', () => { if (cur > 1) { cur--; updateUI(); } });

  // ── Password toggles
  document.querySelectorAll('.pw-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
      const tgt  = document.getElementById(this.dataset.target);
      const icon = this.querySelector('i');
      const show = tgt.type === 'password';
      tgt.type = show ? 'text' : 'password';
      icon.className = show ? 'ri-eye-off-line' : 'ri-eye-line';
    });
  });

  // ── Password strength meter
  const pwInput = document.getElementById('password');
  const pwFill  = document.getElementById('pwdFill');
  const pwLbl   = document.getElementById('pwdLbl');
  if (pwInput) {
    pwInput.addEventListener('input', function () {
      let sc = 0, v = this.value;
      if (v.length >= 8)           sc += 30;
      if (/[A-Z]/.test(v))         sc += 20;
      if (/[0-9]/.test(v))         sc += 25;
      if (/[^A-Za-z0-9]/.test(v))  sc += 25;
      pwFill.style.width = sc + '%';
      if (sc < 40)      { pwFill.style.background='var(--red)';   pwLbl.textContent='Weak';   pwLbl.style.color='var(--red)'; }
      else if (sc < 75) { pwFill.style.background='var(--gold)';  pwLbl.textContent='Fair';   pwLbl.style.color='var(--gold)'; }
      else              { pwFill.style.background='var(--green)'; pwLbl.textContent='Strong'; pwLbl.style.color='var(--green)'; }
    });
  }

  // ── Image preview + avatar
  const fileInp = document.getElementById('display_picture');
  const imgPrev = document.getElementById('imgPreview');
  const scAvatar = document.getElementById('scAvatar');
  if (fileInp) {
    fileInp.addEventListener('change', function () {
      const f = this.files[0];
      if (f) {
        const reader = new FileReader();
        reader.onload = e => {
          imgPrev.src = e.target.result; imgPrev.style.display = 'block';
          scAvatar.innerHTML = `<img src="${e.target.result}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">`;
        };
        reader.readAsDataURL(f);
      }
    });
  }

  // ── Submit
  document.getElementById('regForm').addEventListener('submit', function (e) {
    for (let s = 1; s <= TOTAL; s++) {
      if (!validate(s)) {
        e.preventDefault(); cur = s; updateUI();
        const bad = document.getElementById(`step-${s}`).querySelector('.err');
        if (bad) bad.focus();
        return;
      }
    }
    btnSubmit.disabled    = true;
    subSpin.style.display = 'inline-block';
  });

  updateUI();
});
</script>
</body>
</html>
