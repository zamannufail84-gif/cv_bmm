<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ auth()->user()->name }} - CV BMM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --maroon:#800000;
            --maroon-dark:#4b0000;
            --maroon-soft:#fff6f6;
            --sidebar-width:250px;
            --mobile-header:64px;
        }

        *{ box-sizing:border-box; }

        html, body{
            width:100%;
            min-height:100%;
            overflow-x:hidden;
        }

        body{
            margin:0;
            background:var(--maroon-soft);
            font-family:'Segoe UI', Arial, sans-serif;
            color:#222;
        }

        img, video, iframe{ max-width:100%; height:auto; }
        h1,h2,h3,h4,h5,h6{ overflow-wrap:anywhere; }

        /* ================= DESKTOP SIDEBAR ================= */
        .sidebar{
            width:var(--sidebar-width);
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            z-index:1000;
            background:linear-gradient(180deg, var(--maroon-dark), var(--maroon));
            color:white;
            padding:18px 14px;
            overflow-y:auto;
            scrollbar-width:thin;
        }

        .sidebar h5{
            font-size:18px;
            font-weight:800;
            letter-spacing:.6px;
            text-align:center;
            margin:8px 0 16px;
        }

        .sidebar hr{ border-color:rgba(255,255,255,.35); opacity:1; }

        .sidebar a{
            display:flex;
            align-items:center;
            min-height:44px;
            color:#ffe2e2;
            text-decoration:none;
            padding:11px 14px;
            border-radius:12px;
            margin-bottom:8px;
            font-size:14px;
            font-weight:500;
            transition:.2s;
        }

        .sidebar a:hover,
        .sidebar a.active{
            background:white;
            color:var(--maroon);
        }

        .sidebar .btn{
            border-radius:12px;
            min-height:42px;
            font-size:14px;
            font-weight:600;
        }

        /* ================= MOBILE NAVBAR BURGER ================= */
        .mobile-navbar{
            display:none;
            position:fixed;
            top:0;
            left:0;
            right:0;
            z-index:1500;
            background:linear-gradient(90deg, var(--maroon-dark), var(--maroon));
            box-shadow:0 5px 18px rgba(0,0,0,.18);
        }

        .mobile-navbar-main{
            min-height:var(--mobile-header);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:8px 14px;
        }

        .mobile-brand{
            display:flex;
            align-items:center;
            min-width:0;
            color:white;
            text-decoration:none;
        }

        .mobile-brand img{
            width:46px;
            height:46px;
            object-fit:contain;
            flex:0 0 auto;
            margin-right:8px;
        }

        .mobile-brand span{
            font-size:15px;
            line-height:1.2;
            font-weight:800;
            color:white;
            white-space:normal;
            overflow:hidden;
            display:-webkit-box;
            -webkit-line-clamp:2;
            -webkit-box-orient:vertical;
        }

        .mobile-burger{
            width:40px;
            height:38px;
            border:1px solid rgba(255,255,255,.75);
            border-radius:10px;
            background:transparent;
            color:white;
            font-size:24px;
            line-height:1;
            display:flex;
            align-items:center;
            justify-content:center;
            flex:0 0 auto;
        }

        .mobile-menu{
            display:none;
            background:linear-gradient(180deg, var(--maroon-dark), var(--maroon));
            padding:10px 14px 14px;
            border-top:1px solid rgba(255,255,255,.18);
            max-height:calc(100vh - var(--mobile-header));
            overflow-y:auto;
        }

        .mobile-menu.show{ display:block; }

        .mobile-menu a{
            display:block;
            color:white;
            text-decoration:none;
            text-align:center;
            padding:10px 12px;
            border-radius:12px;
            margin-bottom:6px;
            font-size:14px;
            font-weight:600;
        }

        .mobile-menu a:hover,
        .mobile-menu a.active{
            background:rgba(255,255,255,.15);
            color:white;
        }

        .mobile-menu .logout-btn{
            width:100%;
            border-radius:12px;
            margin-top:8px;
            font-weight:700;
        }

        .mobile-back-link{
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.18);
        }

        /* ================= CONTENT ================= */
        .content{
            margin-left:var(--sidebar-width);
            width:calc(100% - var(--sidebar-width));
            min-height:100vh;
            padding:28px;
            overflow-x:hidden;
        }

        .content > *{ max-width:100%; }

        .container,
        .container-fluid{
            max-width:100%;
            padding-left:0;
            padding-right:0;
        }

        .navbar-custom{
            background:var(--maroon);
            color:white;
            padding:14px 22px;
            display:none;
            justify-content:space-between;
            align-items:center;
            gap:10px;
            position:sticky;
            top:0;
            z-index:800;
        }

        .navbar-custom h5{ margin:0; font-weight:800; font-size:17px; }

        .back-btn{
            background:white;
            color:var(--maroon);
            border:none;
            padding:7px 12px;
            border-radius:10px;
            text-decoration:none;
            font-weight:700;
            font-size:14px;
            flex:0 0 auto;
        }

        .back-btn:hover{ color:var(--maroon-dark); background:#f7eeee; }
        .content-body{ padding:22px; }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 10px 28px rgba(128,0,0,.11);
            overflow:hidden;
        }

        .card-body{ max-width:100%; }

        .form-control,
        .form-select{
            border-radius:10px;
            min-height:42px;
        }

        textarea.form-control{ min-height:90px; }
        .btn{ border-radius:10px; white-space:normal; }
        .btn-primary{ background:var(--maroon); border:none; }
        .btn-primary:hover{ background:var(--maroon-dark); }

        .table-responsive{
            width:100%;
            overflow-x:auto;
            -webkit-overflow-scrolling:touch;
            border-radius:14px;
        }

        table{ width:100%; margin-bottom:0; }
        table th{
            background:var(--maroon-dark) !important;
            color:white !important;
            text-align:center;
            vertical-align:middle;
            white-space:nowrap;
            font-size:14px;
        }
        table td{
            text-align:center;
            vertical-align:middle;
            font-size:14px;
        }
        td img{ max-width:90px; border-radius:10px; }
        .badge{ white-space:normal; line-height:1.3; }

        .modal-backdrop{ z-index:2000 !important; }
        .modal{ z-index:2050 !important; }
        .modal-dialog{ z-index:2060 !important; }
        .modal-content{ border-radius:16px; overflow:hidden; }

        /* ================= MODE POTRET: BURGER SEPERTI LANDING PAGE ================= */
        @media(max-width:991px) and (orientation:portrait){
            body{ background:#fffafa; }

            .sidebar{ display:none; }
            .mobile-navbar{ display:block; }

            .content{
                margin-left:0;
                width:100%;
                padding:calc(var(--mobile-header) + 14px) 12px 18px;
                overflow-x:hidden;
            }

            .navbar-custom{
                
            }

            .content-body{ padding:14px 12px 18px; }

            .content .d-flex{
                flex-wrap:wrap;
                gap:10px;
            }

            .content h1,
            .content h2,
            .content h3{
                font-size:20px !important;
                line-height:1.25;
                margin-bottom:6px;
            }

            .content h4,
            .content h5{
                font-size:17px !important;
                line-height:1.3;
            }

            .text-muted,
            p,
            small{ font-size:13px; }

            .card{
                border-radius:15px;
                box-shadow:0 6px 18px rgba(128,0,0,.10);
            }

            .card-body{ padding:14px !important; }

            .row{
                --bs-gutter-x:.75rem;
                --bs-gutter-y:.75rem;
            }

            .btn{ font-size:13px; padding:8px 10px; }
            .btn-sm{ font-size:12px; padding:6px 8px; }

            .form-control,
            .form-select{
                font-size:14px;
                min-height:40px;
            }

            .table-responsive{
                border:1px solid #f0dada;
                border-radius:12px;
            }

            table{ min-width:720px; }
            table th,
            table td{
                font-size:12.5px;
                padding:8px 7px !important;
                white-space:nowrap;
            }

            td img{ max-width:70px; }

            .modal-dialog{ margin:10px; }
            .modal-body,
            .modal-header,
            .modal-footer{ padding:14px; }
        }

        /* LANDSCAPE HP: tetap kompak, tidak berantakan */
        @media(max-width:991px) and (orientation:landscape){
            .sidebar{ width:210px; padding:12px 10px; }
            .sidebar h5{ font-size:15px; margin-bottom:10px; }
            .sidebar a{ min-height:36px; padding:8px 10px; font-size:12.5px; margin-bottom:5px; }
            .sidebar .btn{ min-height:36px; font-size:12.5px; padding:7px 10px; }
            .content{ margin-left:210px; width:calc(100% - 210px); padding:16px; }
            .content-body{ padding:14px; }
        }
    </style>
</head>
<body>

<div class="mobile-navbar">
    <div class="mobile-navbar-main">
        <a class="mobile-brand" href="{{ url('/') }}">
            <img src="/storage/logo/logo-bmm.png" alt="Logo CV BMM">
            <span>Admin Panel</span>
        </a>

        <button type="button" class="mobile-burger" onClick="toggleMobileMenu()" aria-label="Buka menu">
            ☰
        </button>
    </div>

    <div class="mobile-menu" id="mobileMenu">
    <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
    <a href="/alat" class="{{ request()->is('alat*') ? 'active' : '' }}">Kelola Alat</a>
    <a href="/admin/peminjaman" class="{{ request()->is('admin/peminjaman') ? 'active' : '' }}">Peminjaman</a>
    <a href="/admin/peminjaman-aktif" class="{{ request()->is('admin/peminjaman-aktif*') ? 'active' : '' }}">Peminjaman Aktif</a>
    <a href="/admin/alat-rusak" class="{{ request()->is('admin/alat-rusak*') ? 'active' : '' }}">Monitoring Alat Rusak</a>
    <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">Laporan</a>
    <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">User</a>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-danger logout-btn">Logout</button>
        </form>
    </div>
</div>

<div class="sidebar">
    <h5>ADMIN PANEL</h5>
    <hr>

    <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
    <a href="/alat" class="{{ request()->is('alat*') ? 'active' : '' }}">Kelola Alat</a>
    <a href="/admin/peminjaman" class="{{ request()->is('admin/peminjaman') ? 'active' : '' }}">Peminjaman</a>
    <a href="/admin/peminjaman-aktif" class="{{ request()->is('admin/peminjaman-aktif*') ? 'active' : '' }}">Peminjaman Aktif</a>
    <a href="/admin/alat-rusak" class="{{ request()->is('admin/alat-rusak*') ? 'active' : '' }}">Monitoring Alat Rusak</a>
    <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">Laporan</a>
    <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">User</a>

    <hr>

    <form method="POST" action="/logout" class="px-1">
        @csrf
        <button type="submit" class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleMobileMenu(){
        document.getElementById('mobileMenu').classList.toggle('show');
    }

    document.addEventListener('click', function(e){
        const menu = document.getElementById('mobileMenu');
        const navbar = document.querySelector('.mobile-navbar');

        if(!menu || !navbar) return;

        if(menu.classList.contains('show') && !navbar.contains(e.target)){
            menu.classList.remove('show');
        }

        if(e.target.closest('.mobile-menu a')){
            menu.classList.remove('show');
        }
    });
</script>
</body>
</html>
