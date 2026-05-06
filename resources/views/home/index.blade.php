<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS System | Smart Retail Billing Solution</title>
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    min-height:100vh;
    color:#fff;
    overflow-x:hidden;
}
.landing-page{
    max-width:1400px;
    margin:auto;
    padding:24px;
    position:relative;
}
.bg-glow{
    position:fixed;
    border-radius:50%;
    filter:blur(90px);
    z-index:-1;
}
.bg-glow-1{
    width:320px;height:320px;
    background:rgba(59,130,246,.16);
    top:-80px;left:-80px;
}
.bg-glow-2{
    width:380px;height:380px;
    background:rgba(139,92,246,.14);
    bottom:-120px;right:-120px;
}
.landing-navbar,
.hero-visual-card,
.stat-pill,
.feature-card,
.workflow-step,
.final-cta-card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 12px 30px rgba(0,0,0,.18);
    border-radius:24px;
}
.landing-navbar{
    padding:16px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:28px;
}
.landing-brand{
    display:flex;
    align-items:center;
    gap:14px;
    text-decoration:none;
}
.landing-brand-icon{
    width:52px;height:52px;
    border-radius:16px;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:22px;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:#fff;
}
.landing-brand-text h2{font-size:18px;color:#fff;}
.landing-brand-text p{font-size:12px;color:rgba(255,255,255,.65);}
.landing-nav-actions{display:flex;gap:12px;flex-wrap:wrap;}

.nav-login-btn,.nav-register-btn,
.hero-primary-btn,.hero-secondary-btn{
    text-decoration:none;
    padding:12px 18px;
    border-radius:14px;
    color:#fff;
    font-size:14px;
    font-weight:600;
    transition:.3s ease;
}
.nav-login-btn,.hero-secondary-btn{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
}
.nav-register-btn,.hero-primary-btn{
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
}
.nav-login-btn:hover,.nav-register-btn:hover,
.hero-primary-btn:hover,.hero-secondary-btn:hover{
    transform:translateY(-2px);
}

.hero-section{
    display:grid;
    grid-template-columns:1.1fr .9fr;
    gap:26px;
    align-items:center;
    margin-bottom:28px;
}
.hero-badge,.section-tag{
    display:inline-block;
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    background:rgba(255,255,255,.08);
    margin-bottom:16px;
}
.hero-left h1{
    font-size:54px;
    line-height:1.1;
    margin-bottom:18px;
}
.hero-left p{
    color:rgba(255,255,255,.78);
    line-height:1.8;
    margin-bottom:18px;
    font-size:15px;
}
.hero-cta-group{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-bottom:22px;
}
.hero-mini-points{display:grid;gap:12px;}
.mini-point{
    display:flex;align-items:center;gap:10px;
    color:rgba(255,255,255,.78);
}
.mini-point-dot{
    width:10px;height:10px;border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 10px #22c55e;
}

.hero-visual-card{padding:22px;position:relative;}
.hero-visual-top{
    display:flex;justify-content:space-between;
    margin-bottom:16px;font-size:12px;
}
.hero-image-frame{
    min-height:340px;
    border-radius:22px;
    overflow:hidden;
    background:rgba(255,255,255,.06);
    display:flex;align-items:center;justify-content:center;
}
.hero-main-image{
    width:100%;height:100%;object-fit:cover;
}
.hero-image-fallback{width:100%;padding:18px;}
.fallback-card-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}
.fallback-card{
    padding:16px;
    border-radius:18px;
    background:rgba(255,255,255,.06);
}
.large-card{min-height:120px;}
.fallback-lines span{
    display:block;height:8px;border-radius:20px;
    background:rgba(255,255,255,.12);
    margin-top:10px;
}
.hero-floating-stat{
    position:absolute;
    padding:12px 14px;
    border-radius:16px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
}
.stat-1{top:80px;right:-12px;}
.stat-2{bottom:24px;left:-12px;}
.stat-label{
    display:block;
    font-size:11px;
    color:rgba(255,255,255,.65);
}

.stats-strip,.feature-grid,.workflow-grid{
    display:grid;
    gap:18px;
    margin-bottom:28px;
}
.stats-strip{grid-template-columns:repeat(4,1fr);}
.feature-grid,.workflow-grid{grid-template-columns:repeat(4,1fr);}
.stat-pill,.feature-card,.workflow-step{padding:22px;}
.stat-pill h3,.feature-card h3,.workflow-step h3{
    margin-bottom:10px;
}
.stat-pill p,.feature-card p,.workflow-step p,
.section-heading p,.cta-content p{
    color:rgba(255,255,255,.75);
    line-height:1.7;
    font-size:14px;
}
.section-heading{
    text-align:center;
    max-width:760px;
    margin:0 auto 24px;
}
.section-heading h2,.cta-content h2{
    font-size:38px;
    margin-bottom:12px;
}
.feature-icon,.workflow-step-no{
    width:44px;height:44px;
    border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;
    margin-bottom:14px;
    background:linear-gradient(135deg,#06b6d4,#3b82f6);
}
.final-cta-card{
    padding:28px;
    display:flex;
    justify-content:space-between;
    gap:20px;
    align-items:center;
}
.cta-actions{display:flex;gap:12px;flex-wrap:wrap;}

@media(max-width:1100px){
    .hero-section,
    .stats-strip,
    .feature-grid,
    .workflow-grid{
        grid-template-columns:1fr 1fr;
    }
}
@media(max-width:768px){
    .landing-navbar,
    .hero-section,
    .final-cta-card{
        grid-template-columns:1fr;
        flex-direction:column;
        align-items:flex-start;
    }
    .hero-left h1{font-size:38px;}
    .section-heading h2,.cta-content h2{font-size:30px;}
}
@media(max-width:576px){
    .stats-strip,
    .feature-grid,
    .workflow-grid{
        grid-template-columns:1fr;
    }
    .landing-page{padding:16px;}
    .hero-left h1{font-size:32px;}
}
</style>
</head>

<body>
<div class="landing-page">
<div class="bg-glow bg-glow-1"></div>
<div class="bg-glow bg-glow-2"></div>

<header class="landing-navbar">
<a href="{{ route('home') }}" class="landing-brand">
<div class="landing-brand-icon">P</div>
<div class="landing-brand-text">
<h2>POS System</h2>
<p>Smart Retail Billing</p>
</div>
</a>

<nav class="landing-nav-actions">
<a href="{{ route('login.form') }}" class="nav-login-btn">Sign In</a>
<a href="{{ route('register.form') }}" class="nav-register-btn">Sign Up</a>
</nav>
</header>

<section class="hero-section">
<div class="hero-left">
<span class="hero-badge">MODERN POINT OF SALE PLATFORM</span>
<h1>Smarter Billing.<br>Faster Checkout.<br>Better Retail Control.</h1>
<p>
Welcome to <strong>POS System</strong> — a modern retail billing and management solution for products, customers, orders, and daily shop operations.
</p>

<div class="hero-cta-group">
<a href="{{ route('register.form') }}" class="hero-primary-btn">Get Started</a>
<a href="{{ route('login.form') }}" class="hero-secondary-btn">Sign In</a>
</div>

<div class="hero-mini-points">
<div class="mini-point"><span class="mini-point-dot"></span><span>Custom role-based access</span></div>
<div class="mini-point"><span class="mini-point-dot"></span><span>Smart billing with customer flow</span></div>
<div class="mini-point"><span class="mini-point-dot"></span><span>Modern POS-ready UI experience</span></div>
</div>
</div>

<div class="hero-right">
<div class="hero-visual-card">
<div class="hero-image-frame">
<img src="{{ asset('images/pos-hero.png') }}" class="hero-main-image"
onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

<div class="hero-image-fallback" style="display:none;">
<div class="fallback-card-grid">
<div class="fallback-card large-card"><strong>Billing Console</strong></div>
<div class="fallback-card">Orders</div>
<div class="fallback-card">Customers</div>
<div class="fallback-card large-card"><strong>Product Flow</strong></div>
</div>
</div>
</div>

<div class="hero-floating-stat stat-1">
<span class="stat-label">Billing</span>
<strong>Fast Checkout</strong>
</div>

<div class="hero-floating-stat stat-2">
<span class="stat-label">Orders</span>
<strong>Track Every Sale</strong>
</div>
</div>
</div>
</section>

<section class="stats-strip">
<div class="stat-pill"><h3>Products</h3><p>Manage stock-ready product records for billing.</p></div>
<div class="stat-pill"><h3>Customers</h3><p>Save registered and walk-in customer details smartly.</p></div>
<div class="stat-pill"><h3>Billing</h3><p>Generate bills faster with cleaner workflow.</p></div>
<div class="stat-pill"><h3>Orders</h3><p>Maintain complete order history easily.</p></div>
</section>

<section class="feature-section">
<div class="section-heading">
<span class="section-tag">WHY THIS POS</span>
<h2>Built for Real Retail Counter Operations</h2>
<p>A practical POS system designed for day-to-day shop billing and management.</p>
</div>

<div class="feature-grid">
<div class="feature-card"><div class="feature-icon">01</div><h3>Product Management</h3><p>Add, update and manage products with barcode support.</p></div>
<div class="feature-card"><div class="feature-icon">02</div><h3>Customer Capture</h3><p>Handle registered and walk-in customers smoothly.</p></div>
<div class="feature-card"><div class="feature-icon">03</div><h3>Billing Workflow</h3><p>Scan products, preview bills, and checkout faster.</p></div>
<div class="feature-card"><div class="feature-icon">04</div><h3>Order History</h3><p>Track all sales and future payment status.</p></div>
</div>
</section>

<section class="workflow-section">
<div class="section-heading">
<span class="section-tag">HOW IT WORKS</span>
<h2>Simple, Fast & Practical POS Flow</h2>
</div>

<div class="workflow-grid">
<div class="workflow-step"><div class="workflow-step-no">1</div><h3>Add Products</h3><p>Create product records with pricing and barcode.</p></div>
<div class="workflow-step"><div class="workflow-step-no">2</div><h3>Select Customer</h3><p>Choose registered or walk-in customer.</p></div>
<div class="workflow-step"><div class="workflow-step-no">3</div><h3>Build Cart</h3><p>Scan products and review totals.</p></div>
<div class="workflow-step"><div class="workflow-step-no">4</div><h3>Checkout</h3><p>Preview bill and complete payment flow.</p></div>
</div>
</section>

<section class="final-cta-section">
<div class="final-cta-card">
<div class="cta-content">
<span class="section-tag">START NOW</span>
<h2>Build a More Professional Billing Experience</h2>
<p>Access your POS workspace with a cleaner and smarter system.</p>
</div>

<div class="cta-actions">
<a href="{{ route('register.form') }}" class="hero-primary-btn">Create Account</a>
<a href="{{ route('login.form') }}" class="hero-secondary-btn">Login Now</a>
</div>
</div>
</section>

</div>
</body>
</html>