<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lengkapi Nomor WhatsApp - CV BMM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root{
            --maroon:#800000;
            --maroon-dark:#4b0000;
            --soft:#fff6f6;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI',sans-serif;

            background:
            linear-gradient(
                135deg,
                rgba(75,0,0,.95),
                rgba(128,0,0,.88)
            ),
            url('https://images.unsplash.com/photo-1588776814546-ec7e4bfc47f1');

            background-size:cover;
            background-position:center;
        }

        .logo-link{
            display:inline-block;
            text-decoration:none;
        }

        .page-logo{
            width:120px;
            height:auto;
            object-fit:contain;
            transition:.3s ease;
        }

        .page-logo:hover{
            transform:scale(1.05);
        }

        .page-box{
            width:100%;
            max-width:460px;
            background:#fff;
            padding:50px 45px;
            border-radius:28px;
            border-top:6px solid var(--maroon);

            box-shadow:
            0 18px 50px rgba(0,0,0,.18);
        }

        .page-title{
            color:var(--maroon-dark);
            font-weight:700;
        }

        .page-sub{
            color:#777;
            margin-bottom:25px;
        }

        label{
            color:var(--maroon-dark);
            font-weight:600;
            margin-bottom:8px;
        }

        .form-control{
            height:50px;
            border-radius:14px;
            border:1px solid #ddd;
        }

        .form-control:focus{
            border-color:var(--maroon);
            box-shadow:0 0 0 .15rem rgba(128,0,0,.15);
        }

        .btn-maroon{
            background:var(--maroon);
            border:none;
            color:white;
            height:50px;
            border-radius:14px;
            font-weight:600;
        }

        .btn-maroon:hover{
            background:var(--maroon-dark);
            color:white;
        }

        .alert-danger{
            background:#ffeaea;
            border:none;
            color:#7a0000;
            border-radius:14px;
        }

        .info-box{
            background:#fff2f2;
            border-radius:14px;
            padding:14px;
            color:var(--maroon-dark);
            margin-bottom:20px;
            font-size:14px;
        }

        .small-info{
            text-align:center;
            color:#777;
            margin-top:18px;
            font-size:13px;
        }
    </style>
</head>

<body>

<div class="page-box">

    <div class="text-center mb-4">
        <a href="/" class="logo-link">
            <img
                src="/storage/logo/logo-bmm.png"
                alt="Logo BMM"
                class="page-logo"
            >
        </a>
    </div>

    <h3 class="text-center page-title">
        Lengkapi Nomor WhatsApp
    </h3>

    <p class="text-center page-sub">
        Nomor WhatsApp digunakan untuk menerima notifikasi peminjaman alat kesehatan.
    </p>

    <div class="info-box">
        Pastikan nomor WhatsApp aktif dan dapat menerima pesan.
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            Nomor WhatsApp wajib diisi.
        </div>
    @endif

    <form method="POST" action="{{ route('kirim.otp.wa') }}">
        @csrf

        <div class="mb-3">
            <label>Nomor WhatsApp</label>

            <input
                type="text"
                name="no_hp"
                class="form-control"
                placeholder="Contoh: 081234567890"
                required
            >
        </div>

        <button type="submit" class="btn btn-maroon w-100">
            Simpan Nomor WhatsApp
        </button>
    </form>

    <p class="small-info">
        Dengan melanjutkan, Anda menyetujui penggunaan nomor WhatsApp untuk kebutuhan notifikasi sistem.
    </p>

</div>

</body>
</html>