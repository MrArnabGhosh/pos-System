@extends('layouts.app')

@section('title', 'Dashboard | POS System')
@section('page-heading', 'Dashboard')

@section('content')

<style>
    .alert-box.success-alert{
        padding:14px 18px;
        border-radius:16px;
        margin-bottom:20px;
        color:#fff;
        background:rgba(34,197,94,0.18);
        border:1px solid rgba(34,197,94,0.30);
        backdrop-filter:blur(12px);
    }

    .dashboard-hero{
        display:grid;
        grid-template-columns:2fr 1fr;
        gap:20px;
        margin-bottom:25px;
    }

    .hero-left,
    .hero-right,
    .stat-card{
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.12);
        border-radius:24px;
        padding:24px;
        backdrop-filter:blur(16px);
        -webkit-backdrop-filter:blur(16px);
        box-shadow:0 10px 30px rgba(0,0,0,0.18);
    }

    .hero-left h1{
        font-size:32px;
        margin-bottom:12px;
        color:#fff;
    }

    .hero-left p{
        margin-bottom:8px;
        color:rgba(255,255,255,0.82);
        font-size:15px;
    }

    .hero-subtext{
        margin-top:14px;
        line-height:1.7;
        max-width:550px;
    }

    .hero-right{
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .hero-badge{
        width:180px;
        height:180px;
        border-radius:50%;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        text-align:center;
        color:#fff;
        background:linear-gradient(135deg,#3b82f6,#8b5cf6);
        box-shadow:0 18px 35px rgba(59,130,246,0.30);
    }

    .hero-badge span{
        font-size:34px;
        font-weight:700;
        line-height:1;
    }

    .hero-badge small{
        margin-top:8px;
        font-size:13px;
        opacity:0.9;
    }

    .stats-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
        gap:20px;
    }

    .stat-card h3{
        color:#fff;
        font-size:20px;
        margin-bottom:12px;
    }

    .stat-card p{
        color:rgba(255,255,255,0.75);
        line-height:1.6;
        font-size:14px;
        margin-bottom:18px;
        min-height:48px;
    }

    .stat-card a{
        display:inline-block;
        text-decoration:none;
        padding:10px 16px;
        border-radius:14px;
        color:#fff;
        font-size:14px;
        font-weight:600;
        background:linear-gradient(135deg,#06b6d4,#3b82f6);
        transition:0.3s ease;
        box-shadow:0 10px 20px rgba(59,130,246,0.22);
    }

    .stat-card a:hover{
        transform:translateY(-3px);
    }

    .stat-card:hover{
        transform:translateY(-4px);
        transition:0.3s ease;
    }

    @media(max-width:991px){
        .dashboard-hero{
            grid-template-columns:1fr;
        }

        .hero-left h1{
            font-size:26px;
        }
    }

    @media(max-width:576px){
        .hero-left,
        .hero-right,
        .stat-card{
            padding:18px;
        }

        .hero-badge{
            width:140px;
            height:140px;
        }

        .hero-badge span{
            font-size:28px;
        }
    }
</style>

@if(session('success'))
    <div class="alert-box success-alert">
        {{ session('success') }}
    </div>
@endif

<section class="dashboard-hero">
    <div class="hero-left">
        <h1>Welcome to POS System</h1>
        <p>Hello, <strong>{{ auth()->user()->name }}</strong> 👋</p>
        <p>Your role: <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
        <p class="hero-subtext">
            Manage products, customers, and billing-ready records from one place.
        </p>
    </div>

    <div class="hero-right">
        <div class="hero-badge">
            <span>POS</span>
            <small>Smart Billing Panel</small>
        </div>
    </div>
</section>

<section class="stats-grid">
    <div class="stat-card">
        <h3>Products</h3>
        <p>Manage your inventory items quickly.</p>
        <a href="{{ route('products.index') }}">View Products</a>
    </div>

    <div class="stat-card">
        <h3>Customers</h3>
        <p>Store customer details for fast billing.</p>
        <a href="{{ route('customers.index') }}">View Customers</a>
    </div>

    <div class="stat-card">
        <h3>Add Product</h3>
        <p>Create new products with barcode and pricing.</p>
        <a href="{{ route('products.create') }}">Add Now</a>
    </div>

    <div class="stat-card">
        <h3>Add Customer</h3>
        <p>Add customer name and phone for POS usage.</p>
        <a href="{{ route('customers.create') }}">Add Now</a>
    </div>
</section>

@endsection