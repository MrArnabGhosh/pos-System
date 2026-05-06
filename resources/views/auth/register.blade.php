<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | POS System</title>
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
.auth-bg-orb{
    position:fixed;
    border-radius:50%;
    filter:blur(90px);
    z-index:-1;
}
.auth-orb-1{
    width:320px;height:320px;
    top:-90px;left:-90px;
    background:rgba(59,130,246,.16);
}
.auth-orb-2{
    width:360px;height:360px;
    bottom:-120px;right:-120px;
    background:rgba(139,92,246,.14);
}
.auth-grid{
    width:100%;
    max-width:1280px;
    display:grid;
    grid-template-columns:1fr 500px;
    gap:24px;
    align-items:stretch;
}
.auth-showcase,
.auth-card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:28px;
    padding:34px;
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 12px 30px rgba(0,0,0,.18);
}
.auth-brand-badge,
.auth-card-overline{
    display:inline-block;
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    background:rgba(255,255,255,.08);
    margin-bottom:18px;
}
.auth-showcase h1{
    font-size:46px;
    line-height:1.1;
    margin-bottom:18px;
}
.auth-showcase p{
    color:rgba(255,255,255,.78);
    line-height:1.8;
    margin-bottom:20px;
}
.auth-feature-list{display:grid;gap:14px;margin-bottom:26px;}
.auth-feature-item{
    display:flex;
    align-items:center;
    gap:10px;
    color:rgba(255,255,255,.82);
}
.feature-dot{
    width:10px;height:10px;border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 10px #22c55e;
}
.auth-showcase-card{
    padding:22px;
    border-radius:22px;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
}
.showcase-card-top{
    display:flex;
    justify-content:space-between;
    margin-bottom:16px;
    font-size:12px;
}
.showcase-stats{
    display:grid;
    gap:14px;
}
.showcase-stat{
    padding:14px;
    border-radius:18px;
    background:rgba(255,255,255,.05);
}
.showcase-stat h3{margin-bottom:6px;}

.auth-card{
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.auth-card-header h2{
    font-size:30px;
    margin-bottom:10px;
}
.auth-card-header p{
    color:rgba(255,255,255,.74);
    margin-bottom:18px;
}
.auth-alert{
    padding:14px 16px;
    border-radius:16px;
    margin-bottom:16px;
    font-size:14px;
}
.error-alert{
    background:rgba(239,68,68,.14);
    border:1px solid rgba(239,68,68,.28);
}
.error-alert ul{padding-left:18px;}

.form-group{margin-bottom:16px;}
.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
}
.form-group input,
.form-group select{
    width:100%;
    padding:14px 16px;
    border:none;
    outline:none;
    border-radius:16px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
    color:#fff;
}
.form-group select option{color:#111;}
.form-group input::placeholder{
    color:rgba(255,255,255,.45);
}
.form-group input:focus,
.form-group select:focus{
    border-color:rgba(59,130,246,.55);
    box-shadow:0 0 0 4px rgba(59,130,246,.10);
}

.auth-btn{
    width:100%;
    border:none;
    cursor:pointer;
    padding:14px;
    border-radius:16px;
    color:#fff;
    font-size:15px;
    font-weight:700;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    margin-top:8px;
    transition:.3s ease;
}
.auth-btn:hover{transform:translateY(-2px);}

.auth-footer-text{
    margin-top:18px;
    text-align:center;
    color:rgba(255,255,255,.72);
    font-size:14px;
}
.auth-footer-text a{
    color:#fff;
    font-weight:700;
    text-decoration:none;
}

@media(max-width:991px){
    .auth-grid{grid-template-columns:1fr;}
    .auth-showcase h1{font-size:38px;}
}
@media(max-width:576px){
    .auth-showcase,.auth-card{padding:22px;}
    .auth-showcase h1{font-size:30px;}
    .auth-card-header h2{font-size:24px;}
}
</style>
</head>

<body>
<div class="auth-page">
<div class="auth-bg-orb auth-orb-1"></div>
<div class="auth-bg-orb auth-orb-2"></div>

<div class="auth-grid">

<div class="auth-showcase">
<span class="auth-brand-badge">POS SYSTEM</span>
<h1>Create Your POS Access Account.</h1>
<p>
Register as an Admin or Sales user to access the POS workspace and manage products, customers, billing, and orders professionally.
</p>

<div class="auth-feature-list">
<div class="auth-feature-item"><span class="feature-dot"></span><span>Admin and Sales role based access</span></div>
<div class="auth-feature-item"><span class="feature-dot"></span><span>Secure custom authentication flow</span></div>
<div class="auth-feature-item"><span class="feature-dot"></span><span>Modern POS experience for daily operations</span></div>
</div>

<div class="auth-showcase-card">
<div class="showcase-card-top">
<span>SMART ACCESS</span>
<span>Ready</span>
</div>

<div class="showcase-stats">
<div class="showcase-stat"><h3>Admin</h3><p>Manage complete POS operations.</p></div>
<div class="showcase-stat"><h3>Sales</h3><p>Handle customer billing efficiently.</p></div>
<div class="showcase-stat"><h3>Secure</h3><p>Clean authentication system.</p></div>
</div>
</div>
</div>

<div class="auth-card-wrap">
<div class="auth-card">

<div class="auth-card-header">
<span class="auth-card-overline">CREATE ACCOUNT</span>
<h2>Register for POS Access</h2>
<p>Fill in your details to create a new Admin or Sales account.</p>
</div>

@if($errors->any())
<div class="auth-alert error-alert">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('register.submit') }}" method="POST" class="auth-form">
@csrf

<div class="form-group">
<label for="name">Full Name</label>
<input type="text" name="name" id="name"
placeholder="Enter your full name"
value="{{ old('name') }}" required>
</div>

<div class="form-group">
<label for="email">Email Address</label>
<input type="email" name="email" id="email"
placeholder="Enter your email"
value="{{ old('email') }}" required>
</div>

<div class="form-group">
<label for="role">Select Role</label>
<select name="role" id="role" required>
<option value="">-- Select Role --</option>
<option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
<option value="sales" {{ old('role') === 'sales' ? 'selected' : '' }}>Sales</option>
</select>
</div>

<div class="form-group">
<label for="password">Password</label>
<input type="password" name="password" id="password"
placeholder="Enter password" required>
</div>

<div class="form-group">
<label for="password_confirmation">Confirm Password</label>
<input type="password" name="password_confirmation" id="password_confirmation"
placeholder="Confirm password" required>
</div>

<button type="submit" class="auth-btn">Create Account</button>
</form>

<div class="auth-footer-text">
Already have an account?
<a href="{{ route('login.form') }}">Sign in here</a>
</div>

</div>
</div>

</div>
</div>
</body>
</html>