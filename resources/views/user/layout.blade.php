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
            --mobile-header:58px;
        }

        *{
            box-sizing:border-box;
        }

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

        img, video, iframe{
            max-width:100%;
            height:auto;
        }

        /* ================= TOPBAR MOBILE ================= */
        .mobile-topbar{
            display:none;
            position:fixed;
            top:0;
            left:0;
            right:0;
            height:var(--mobile-header);
            background:white;
            z-index:1400;
            padding:10px 14px;
            box-shadow:0 4px 18px rgba(0,0,0,.12);
            align-items:center;
            gap:12px;
        }

        .mobile-topbar-title{
            font-size:15px;
            font-weight:700;
            color:var(--maroon-dark);
            line-height:1.2;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .burger-btn{
            border:none;
            background:var(--maroon);
            color:white;
            width:38px;
            height:38px;
            border-radius:10px;
            font-size:22px;
            line-height:1;
            display:flex;
            align-items:center;
            justify-content:center;
            flex:0 0 auto;
        }

        /* ================= SIDEBAR ================= */
        .sidebar{
            width:var(--sidebar-width);
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            z-index:1300;
            background:linear-gradient(180deg, var(--maroon-dark), var(--maroon));
            color:white;
            padding:18px 14px;
            overflow-y:auto;
            transition:transform .25s ease;
            scrollbar-width:thin;
        }

        .sidebar h5{
            font-size:18px;
            font-weight:800;
            letter-spacing:.6px;
            text-align:center;
            margin:8px 0 16px;
        }

        .sidebar hr{
            border-color:rgba(255,255,255,.35);
            opacity:1;
        }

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
            transition:background .2s ease, color .2s ease;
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

        .sidebar-overlay{
            display:none;
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.48);
            z-index:1200;
        }

        .sidebar-overlay.show{
            display:block;
        }

        /* ================= CONTENT ================= */
        .content{
            margin-left:var(--sidebar-width);
            width:calc(100% - var(--sidebar-width));
            min-height:100vh;
            padding:0;
            overflow-x:hidden;
        }

        .navbar-custom{
            background:var(--maroon);
            color:white;
            padding:14px 22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:10px;
            position:sticky;
            top:0;
            z-index:800;
        }

        .navbar-custom h5{
            margin:0;
            font-weight:800;
            font-size:17px;
        }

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

        .back-btn:hover{
            color:var(--maroon-dark);
            background:#f7eeee;
        }

        .content-body{
            padding:22px;
        }

        .content > *{
            max-width:100%;
        }

        .container,
        .container-fluid{
            max-width:100%;
            padding-left:0;
            padding-right:0;
        }

        h1,h2,h3,h4,h5,h6{
            overflow-wrap:anywhere;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 10px 28px rgba(128,0,0,.11);
            overflow:hidden;
        }

        .card-body{
            max-width:100%;
        }

        /* ================= FORM & BUTTON ================= */
        .form-control,
        .form-select{
            border-radius:10px;
            min-height:42px;
        }

        textarea.form-control{
            min-height:90px;
        }

        .btn{
            border-radius:10px;
            white-space:normal;
        }

        .btn-primary{
            background:var(--maroon);
            border:none;
        }

        .btn-primary:hover{
            background:var(--maroon-dark);
        }

        /* ================= TABLE ================= */
        .table-responsive{
            width:100%;
            overflow-x:auto;
            -webkit-overflow-scrolling:touch;
            border-radius:14px;
        }

        table{
            width:100%;
            margin-bottom:0;
        }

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

        td img{
            max-width:90px;
            border-radius:10px;
        }

        .badge{
            white-space:normal;
            line-height:1.3;
        }

        /* ================= MODAL ================= */
        .modal-backdrop{ z-index:2000 !important; }
        .modal{ z-index:2050 !important; }
        .modal-dialog{ z-index:2060 !important; }
        .modal-content{
            border-radius:16px;
            overflow:hidden;
        }

        /* ================= MOBILE ================= */
        @media(max-width: 768px){
            body{
                background:#fffafa;
            }

            .mobile-topbar{
                display:flex;
            }

            .sidebar{
                width:min(82vw, 280px);
                transform:translateX(-105%);
                box-shadow:8px 0 30px rgba(0,0,0,.25);
            }

            .sidebar.show{
                transform:translateX(0);
            }

            .sidebar h5{
                margin-top:8px;
                font-size:17px;
            }

            .sidebar a{
                min-height:42px;
                padding:10px 12px;
                font-size:13.5px;
                margin-bottom:7px;
            }

            .content{
                margin-left:0;
                width:100%;
                padding:var(--mobile-header) 0 0;
                overflow-x:hidden;
            }

            .navbar-custom{
                padding:12px;
                position:relative;
            }

            .navbar-custom h5{
                font-size:15px;
            }

            .back-btn{
                font-size:12.5px;
                padding:7px 10px;
            }

            .content-body{
                padding:14px 12px 18px;
            }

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
            small{
                font-size:13px;
            }

            .card{
                border-radius:15px;
                box-shadow:0 6px 18px rgba(128,0,0,.10);
            }

            .card-body{
                padding:14px !important;
            }

            .row{
                --bs-gutter-x:.75rem;
                --bs-gutter-y:.75rem;
            }

            .btn{
                font-size:13px;
                padding:8px 10px;
            }

            .btn-sm{
                font-size:12px;
                padding:6px 8px;
            }

            .form-control,
            .form-select{
                font-size:14px;
                min-height:40px;
            }

            .table-responsive{
                border:1px solid #f0dada;
                border-radius:12px;
            }

            table{
                min-width:720px;
            }

            table th,
            table td{
                font-size:12.5px;
                padding:8px 7px !important;
                white-space:nowrap;
            }

            td img{
                max-width:70px;
            }

            .modal-dialog{
                margin:10px;
            }

            .modal-body,
            .modal-header,
            .modal-footer{
                padding:14px;
            }
        }
    </style>
</head>
<body>

<div class="mobile-topbar">
    <button type="button" class="burger-btn" onClick="toggleSidebar()">☰</button>
    <div class="mobile-topbar-title">CV. Bio Mitra Mandiri</div>
</div>

<div class="sidebar-overlay" onClick="toggleSidebar()"></div>

<div class="sidebar">
    <h5>HALO SELAMAT DATANG</h5>
    <hr>

    <a href="/user/dashboard" class="{{ request()->is('user/dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="/user/profil" class="{{ request()->is('user/profil') ? 'active' : '' }}">Profil</a>
    <a href="/user/pengajuan" class="{{ request()->is('user/pengajuan') ? 'active' : '' }}">Pengajuan Saya</a>
    <a href="/user/riwayat-peminjaman" class="{{ request()->is('user/riwayat-peminjaman') ? 'active' : '' }}">Riwayat Peminjaman</a>
    <a href="/user/peminjaman" class="{{ request()->is('user/peminjaman') ? 'active' : '' }}">Peminjaman Saya</a>

    <hr>

    <form action="/logout" method="POST" class="px-1">
        @csrf
        <button class="btn btn-light w-100">Logout</button>
    </form>
</div>

<div class="content">
    <div class="navbar-custom">
        <h5>CV. Bio Mitra Mandiri</h5>
        <a href="/" class="back-btn">Kembali</a>
    </div>

    <div class="content-body">
        <h4 class="mb-3">Halo, {{ auth()->user()->name }}</h4>
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar(){
        document.querySelector('.sidebar').classList.toggle('show');
        document.querySelector('.sidebar-overlay').classList.toggle('show');
    }

    document.addEventListener('click', function(e){
        if(e.target.closest('.sidebar a')){
            document.querySelector('.sidebar').classList.remove('show');
            document.querySelector('.sidebar-overlay').classList.remove('show');
        }
    });
</script>
</body>
</html>
