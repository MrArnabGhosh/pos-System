<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP | POS System</title>
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    color:#fff;
    overflow-x:hidden;
}
.auth-page{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:24px;
    position:relative;
}
.auth-bg-glow{
    position:fixed;
    border-radius:50%;
    filter:blur(90px);
    z-index:-1;
}
.auth-bg-glow-1{
    width:320px;height:320px;
    top:-90px;left:-90px;
    background:rgba(59,130,246,.16);
}
.auth-bg-glow-2{
    width:360px;height:360px;
    bottom:-120px;right:-120px;
    background:rgba(139,92,246,.14);
}
.auth-container{
    width:100%;
    max-width:1220px;
    display:grid;
    grid-template-columns:1fr 480px;
    gap:24px;
}
.auth-brand-panel,
.auth-card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:28px;
    padding:34px;
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 12px 30px rgba(0,0,0,.18);
}
.auth-brand-badge{
    display:inline-block;
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    background:rgba(255,255,255,.08);
    margin-bottom:18px;
}
.auth-brand-panel h1{
    font-size:44px;
    line-height:1.1;
    margin-bottom:18px;
}
.auth-brand-panel p{
    color:rgba(255,255,255,.78);
    line-height:1.8;
    margin-bottom:20px;
}
.auth-feature-list{display:grid;gap:14px;}
.auth-feature-item{
    display:flex;
    align-items:center;
    gap:10px;
    color:rgba(255,255,255,.82);
}
.auth-feature-dot{
    width:10px;height:10px;border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 10px #22c55e;
}

.auth-card-header h2{
    font-size:30px;
    margin-bottom:8px;
}
.auth-card-header p{
    color:rgba(255,255,255,.72);
    margin-bottom:18px;
}

.alert-box{
    padding:14px 16px;
    border-radius:16px;
    margin-bottom:16px;
    font-size:14px;
}
.success-alert{
    background:rgba(34,197,94,.18);
    border:1px solid rgba(34,197,94,.28);
}
.error-alert{
    background:rgba(239,68,68,.14);
    border:1px solid rgba(239,68,68,.28);
}
.error-alert ul{padding-left:18px;}

.otp-email-box{
    padding:16px;
    border-radius:18px;
    margin-bottom:18px;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
}
.otp-email-box label{
    display:block;
    font-size:12px;
    color:rgba(255,255,255,.65);
    margin-bottom:6px;
}
.otp-email-value{
    font-weight:700;
    word-break:break-word;
}

.form-group{margin-bottom:16px;}
.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
}
.form-group input{
    width:100%;
    padding:14px 16px;
    border:none;
    outline:none;
    border-radius:16px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
    color:#fff;
    text-align:center;
    letter-spacing:6px;
    font-size:20px;
    font-weight:700;
}
.form-group input::placeholder{
    color:rgba(255,255,255,.45);
    letter-spacing:1px;
    font-size:14px;
    font-weight:400;
}
.form-group input:focus{
    border-color:rgba(59,130,246,.55);
    box-shadow:0 0 0 4px rgba(59,130,246,.10);
}

.auth-submit-btn,
.auth-secondary-btn{
    width:100%;
    border:none;
    cursor:pointer;
    padding:14px;
    border-radius:16px;
    color:#fff;
    font-size:15px;
    font-weight:700;
    transition:.3s ease;
}
.auth-submit-btn{
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
}
.auth-secondary-btn{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
}
.auth-submit-btn:hover,
.auth-secondary-btn:hover{
    transform:translateY(-2px);
}

.otp-divider{
    height:1px;
    background:rgba(255,255,255,.08);
    margin:18px 0;
}

.auth-footer-links{
    margin-top:18px;
    text-align:center;
}
.auth-footer-links p{
    margin-bottom:8px;
    color:rgba(255,255,255,.72);
    font-size:14px;
}
.auth-footer-links a{
    color:#fff;
    font-weight:700;
    text-decoration:none;
}

@media(max-width:991px){
    .auth-container{grid-template-columns:1fr;}
    .auth-brand-panel h1{font-size:36px;}
}
@media(max-width:576px){
    .auth-brand-panel,.auth-card{padding:22px;}
    .auth-brand-panel h1{font-size:30px;}
    .auth-card-header h2{font-size:24px;}
}
</style>
</head>

<body>
<div class="auth-page">
<div class="auth-bg-glow auth-bg-glow-1"></div>
<div class="auth-bg-glow auth-bg-glow-2"></div>

<div class="auth-container">

<div class="auth-brand-panel">
<span class="auth-brand-badge">STEP 2 OF REGISTRATION</span>
<h1>Verify Your Email with OTP</h1>
<p>
We’ve sent a 6-digit OTP to your email address. Enter the OTP below to verify your account and complete registration.
</p>

<div class="auth-feature-list">
<div class="auth-feature-item"><span class="auth-feature-dot"></span><span>Secure email verification</span></div>
<div class="auth-feature-item"><span class="auth-feature-dot"></span><span>OTP valid for 10 minutes</span></div>
<div class="auth-feature-item"><span class="auth-feature-dot"></span><span>Welcome email after successful verification</span></div>
</div>
</div>

<div class="auth-form-panel">
<div class="auth-card">

<div class="auth-card-header">
<h2>OTP Verification</h2>
<p>Complete your account verification to continue.</p>
</div>

@if(session('success'))
<div class="alert-box success-alert">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert-box error-alert">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert-box error-alert">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="otp-email-box">
<label>Email Address</label>
<div class="otp-email-value">{{ $email }}</div>
</div>

<form action="{{ route('verify.otp.submit') }}" method="POST">
@csrf
<input type="hidden" name="email" value="{{ $email }}">

<div class="form-group">
<label for="otp">Enter 6-Digit OTP</label>
<input type="text"
name="otp"
id="otp"
maxlength="6"
inputmode="numeric"
placeholder="Enter OTP"
value="{{ old('otp') }}"
required>
</div>

<button type="submit" class="auth-submit-btn">Verify OTP</button>
</form>

<div class="otp-divider"></div>

<form action="{{ route('verify.otp.resend') }}" method="POST">
@csrf
<input type="hidden" name="email" value="{{ $email }}">
<button type="submit" class="auth-secondary-btn">Resend OTP</button>
</form>

<div class="auth-footer-links">
<p>Already verified? <a href="{{ route('login.form') }}">Go to Login</a></p>
<p>Want to register again? <a href="{{ route('register.form') }}">Back to Register</a></p>
</div>

</div>
</div>

</div>
</div>
</body>
</html>