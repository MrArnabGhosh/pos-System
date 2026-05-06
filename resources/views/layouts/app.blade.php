<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS System')</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height:100vh;
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            background-attachment: fixed;
            color:#fff;
            overflow-x:hidden;
        }

        body::before{
            content:'';
            position:fixed;
            top:-100px;
            left:-100px;
            width:300px;
            height:300px;
            background:rgba(255,255,255,0.08);
            border-radius:50%;
            filter:blur(80px);
            z-index:-1;
        }

        body::after{
            content:'';
            position:fixed;
            bottom:-120px;
            right:-120px;
            width:350px;
            height:350px;
            background:rgba(59,130,246,0.15);
            border-radius:50%;
            filter:blur(100px);
            z-index:-1;
        }

        .app-shell{
            display:flex;
            min-height:100vh;
            gap:20px;
            padding:20px;
        }

        .main-shell{
            flex:1;
            display:flex;
            flex-direction:column;
            gap:20px;
        }

        .page-shell{
            flex:1;
            padding:25px;
            border-radius:24px;
            background:rgba(255,255,255,0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border:1px solid rgba(255,255,255,0.12);
            box-shadow:0 8px 32px rgba(0,0,0,0.25);
        }

        .page-header-block{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:20px;
            margin-bottom:25px;
            padding-bottom:20px;
            border-bottom:1px solid rgba(255,255,255,0.08);
        }

        .page-badge{
            display:inline-block;
            padding:8px 14px;
            font-size:12px;
            font-weight:600;
            letter-spacing:1px;
            border-radius:50px;
            background:rgba(255,255,255,0.12);
            border:1px solid rgba(255,255,255,0.15);
            color:#cbd5e1;
            margin-bottom:14px;
        }

        .page-heading-group h1{
            font-size:32px;
            font-weight:700;
            margin-bottom:8px;
            color:#ffffff;
        }

        .page-subtitle{
            color:rgba(255,255,255,0.75);
            font-size:15px;
            max-width:650px;
            line-height:1.6;
        }

        .mini-stat-pill{
            display:flex;
            align-items:center;
            gap:10px;
            padding:12px 18px;
            border-radius:50px;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(12px);
        }

        .mini-stat-dot{
            width:10px;
            height:10px;
            border-radius:50%;
            background:#22c55e;
            box-shadow:0 0 10px #22c55e;
        }

        .content-shell{
            padding:5px 0;
        }

        @media(max-width:991px){
            .app-shell{
                flex-direction:column;
                padding:15px;
            }

            .page-shell{
                padding:18px;
            }

            .page-heading-group h1{
                font-size:26px;
            }
        }

        @media(max-width:576px){
            .page-header-block{
                flex-direction:column;
                align-items:flex-start;
            }

            .page-heading-group h1{
                font-size:22px;
            }

            .page-subtitle{
                font-size:14px;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar')

        <div class="main-shell">
            @include('partials.navbar')

            <main class="page-shell">
                <div class="page-header-block">
                    <div class="page-heading-group">
                        <span class="page-badge">POS MANAGEMENT</span>
                        <h1>@yield('page-heading', 'Dashboard')</h1>
                        <p class="page-subtitle">
                            Manage your products, customers, billing, and orders with a smarter POS workflow.
                        </p>
                    </div>

                    <div class="page-header-meta">
                        <div class="mini-stat-pill">
                            <span class="mini-stat-dot"></span>
                            <span>Live Workspace</span>
                        </div>
                    </div>
                </div>

                <div class="content-shell">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>