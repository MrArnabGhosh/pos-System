@php
    $user = auth()->user();
    $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
@endphp

<style>
    .topbar{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:20px;
        padding:18px 24px;
        border-radius:22px;
        background:rgba(255,255,255,0.08);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.12);
        box-shadow:0 8px 30px rgba(0,0,0,0.18);
    }

    .topbar-left{
        display:flex;
        align-items:center;
    }

    .topbar-overline{
        display:block;
        font-size:12px;
        letter-spacing:1px;
        text-transform:uppercase;
        color:rgba(255,255,255,0.65);
        margin-bottom:4px;
    }

    .topbar-title{
        font-size:24px;
        font-weight:700;
        color:#ffffff;
        margin:0;
    }

    .topbar-right{
        display:flex;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
    }

    .topbar-user-card{
        display:flex;
        align-items:center;
        gap:12px;
        padding:10px 14px;
        border-radius:16px;
        background:rgba(255,255,255,0.06);
        border:1px solid rgba(255,255,255,0.10);
    }

    .user-avatar{
        width:45px;
        height:45px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:700;
        font-size:18px;
        color:#fff;
        background:linear-gradient(135deg,#3b82f6,#8b5cf6);
        box-shadow:0 6px 15px rgba(59,130,246,0.35);
    }

    .user-meta{
        display:flex;
        flex-direction:column;
        line-height:1.3;
    }

    .user-name{
        color:#fff;
        font-size:14px;
        font-weight:600;
    }

    .user-role{
        color:rgba(255,255,255,0.65);
        font-size:12px;
    }

    .logout-form{
        margin:0;
    }

    .logout-btn{
        border:none;
        outline:none;
        cursor:pointer;
        padding:11px 18px;
        border-radius:14px;
        font-size:14px;
        font-weight:600;
        color:#fff;
        background:linear-gradient(135deg,#ef4444,#f97316);
        box-shadow:0 8px 18px rgba(239,68,68,0.25);
        transition:0.3s ease;
    }

    .logout-btn:hover{
        transform:translateY(-2px);
        box-shadow:0 12px 24px rgba(239,68,68,0.35);
    }

    @media(max-width:768px){
        .topbar{
            flex-direction:column;
            align-items:flex-start;
            padding:18px;
        }

        .topbar-right{
            width:100%;
            justify-content:space-between;
        }

        .topbar-title{
            font-size:20px;
        }
    }

    @media(max-width:576px){
        .topbar-right{
            flex-direction:column;
            align-items:stretch;
        }

        .topbar-user-card,
        .logout-btn{
            width:100%;
        }

        .logout-btn{
            text-align:center;
        }
    }
</style>

<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-title-wrap">
            <span class="topbar-overline">Retail Operations</span>
            <h2 class="topbar-title">@yield('page-heading', 'Dashboard')</h2>
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-user-card">
            <div class="user-avatar">{{ $firstLetter }}</div>

            <div class="user-meta">
                <span class="user-name">{{ $user->name ?? 'User' }}</span>
                <span class="user-role">{{ ucfirst($user->role ?? 'staff') }}</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</header>