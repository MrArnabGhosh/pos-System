@php
    $currentRoute = request()->route() ? request()->route()->getName() : '';
@endphp

<style>
    .sidebar{
        width:280px;
        min-height:100vh;
        padding:22px 18px;
        border-radius:24px;
        background:rgba(255,255,255,0.08);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.12);
        box-shadow:0 8px 30px rgba(0,0,0,0.22);
        display:flex;
        flex-direction:column;
        justify-content:space-between;
        gap:20px;
    }

    .brand-block{
        display:flex;
        align-items:center;
        gap:14px;
        text-decoration:none;
        padding:12px;
        border-radius:18px;
        background:rgba(255,255,255,0.05);
        border:1px solid rgba(255,255,255,0.08);
    }

    .brand-icon{
        width:52px;
        height:52px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:22px;
        font-weight:700;
        color:#fff;
        background:linear-gradient(135deg,#3b82f6,#8b5cf6);
        box-shadow:0 10px 22px rgba(59,130,246,0.35);
    }

    .brand-text h2{
        margin:0;
        font-size:18px;
        color:#fff;
        font-weight:700;
    }

    .brand-text p{
        margin:2px 0 0;
        font-size:12px;
        color:rgba(255,255,255,0.65);
    }

    .sidebar-section-label{
        font-size:11px;
        letter-spacing:1.2px;
        color:rgba(255,255,255,0.55);
        margin:4px 8px 0;
    }

    .sidebar-nav{
        display:flex;
        flex-direction:column;
        gap:10px;
    }

    .sidebar-link{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
        color:rgba(255,255,255,0.82);
        padding:13px 14px;
        border-radius:16px;
        transition:all .3s ease;
        border:1px solid transparent;
    }

    .sidebar-link:hover{
        background:rgba(255,255,255,0.08);
        transform:translateX(4px);
        border-color:rgba(255,255,255,0.08);
    }

    .sidebar-link.active{
        background:rgba(255,255,255,0.14);
        color:#fff;
        border:1px solid rgba(255,255,255,0.14);
        box-shadow:0 8px 20px rgba(0,0,0,0.12);
    }

    .sidebar-link-icon{
        width:28px;
        height:28px;
        border-radius:10px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:11px;
        background:rgba(255,255,255,0.08);
    }

    .sidebar-bottom-card{
        margin-top:auto;
        padding:16px;
        border-radius:20px;
        background:rgba(255,255,255,0.07);
        border:1px solid rgba(255,255,255,0.10);
    }

    .sidebar-bottom-label{
        font-size:11px;
        letter-spacing:1px;
        color:rgba(255,255,255,0.55);
    }

    .sidebar-bottom-content h4{
        margin:8px 0 8px;
        color:#fff;
        font-size:16px;
    }

    .sidebar-bottom-content p{
        margin:0;
        font-size:13px;
        line-height:1.6;
        color:rgba(255,255,255,0.70);
    }

    @media(max-width:991px){
        .sidebar{
            width:100%;
            min-height:auto;
        }
    }
</style>

<aside class="sidebar">
    <div>
        <div class="sidebar-top">
            <a href="{{ route('dashboard') }}" class="brand-block">
                <div class="brand-icon">P</div>
                <div class="brand-text">
                    <h2>POS System</h2>
                    <p>Smart Retail Panel</p>
                </div>
            </a>
        </div>

        <div class="sidebar-section-label">MAIN NAVIGATION</div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ $currentRoute === 'dashboard' ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('products.create') }}"
               class="sidebar-link {{ $currentRoute === 'products.create' ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>Add Product</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="sidebar-link {{ in_array($currentRoute, ['products.index', 'products.edit']) ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>All Products</span>
            </a>

            <a href="{{ route('customers.create') }}"
               class="sidebar-link {{ $currentRoute === 'customers.create' ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>Add Customer</span>
            </a>

            <a href="{{ route('customers.index') }}"
               class="sidebar-link {{ in_array($currentRoute, ['customers.index', 'customers.edit']) ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>All Customers</span>
            </a>

            <a href="{{ route('billing.index') }}"
               class="sidebar-link {{ $currentRoute === 'billing.index' ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>Billing</span>
            </a>

            <a href="{{ route('orders.index') }}"
               class="sidebar-link {{ $currentRoute === 'orders.index' ? 'active' : '' }}">
                <span class="sidebar-link-icon">◉</span>
                <span>Order History</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom-card">
        <div class="sidebar-bottom-content">
            <span class="sidebar-bottom-label">POS STATUS</span>
            <h4>Workspace Active</h4>
            <p>Manage sales, products, and customer billing in one streamlined dashboard.</p>
        </div>
    </div>
</aside>