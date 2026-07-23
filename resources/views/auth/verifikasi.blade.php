<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP - CV BMM</title>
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

        .otp-logo{
            width:120px;
            height:auto;
            object-fit:contain;
            transition:.3s ease;
        }

        .otp-logo:hover{
            transform:scale(1.06);
            filter:drop-shadow(
                0 6px 15px rgba(128,0,0,.25)
            );
            cursor:pointer;
        }

        .otp-box{
            width:100%;
            max-width:440px;
            background:#fff;
            padding:50px 45px;
            border-radius:28px;
            border-top:6px solid var(--maroon);

            box-shadow:
                0 18px 50px rgba(0,0,0,.18);
        }

        .otp-title{
            color:var(--maroon-dark);
            font-weight:700;
        }

        .otp-sub{
            color:#777;
            margin-bottom:24px;
        }

        .timer-box{
            background:#fff2f2;
            color:var(--maroon-dark);
            border-radius:14px;
            padding:13px;
            text-align:center;
            font-weight:600;
            margin-bottom:18px;
        }

        #timer{
            color:var(--maroon);
            font-weight:800;
        }

        .form-control{
            height:50px;
            border-radius:14px;
            border:1px solid #ddd;
            text-align:center;
            font-size:20px;
            font-weight:700;
            letter-spacing:5px;
        }

        .form-control:focus{
            border-color:var(--maroon);
            box-shadow:0 0 0 .15rem rgba(128,0,0,.15);
        }

        .btn-success{
            background:var(--maroon);
            border:none;
            height:48px;
            border-radius:14px;
            font-weight:600;
        }

        .btn-success:hover{
            background:var(--maroon-dark);
        }

        .btn-outline-danger{
            border:2px solid #ddd;
            color:#444;
            border-radius:14px;
            height:48px;
            font-weight:600;
        }

        .btn-outline-danger:hover{
            background:#fff4f4;
            color:var(--maroon);
            border-color:var(--maroon);
        }

        .alert-warning{
            background:#fff2f2;
            border:none;
            color:var(--maroon-dark);
            border-radius:14px;
        }

        .alert-success{
            background:#eaf7ea;
            border:none;
            color:#146c2e;
            border-radius:14px;
        }

        .small-info{
            color:#777;
            font-size:13px;
            text-align:center;
            margin-top:15px;
            margin-bottom:0;
        }
    </style>
</head>

<body>

<div class="otp-box">

    <div class="text-center mb-4">
        <a href="/" class="logo-link">
            <img
                src="/storage/logo/logo-bmm.png"
                alt="Logo BMM"
                class="otp-logo"
            >
        </a>
    </div>

    <h3 class="text-center otp-title">
        Verifikasi OTP
    </h3>

    <p class="text-center otp-sub">
        Masukkan kode OTP yang dikirim ke WhatsApp kamu.
    </p>

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="timer-box">
        Sisa waktu OTP:
        <span id="timer">05:00</span>
    </div>

    <form method="POST" action="{{ route('verifikasi.otp', $id) }}">
        @csrf

        <div class="mb-3">
            <input
                type="text"
                name="otp"
                class="form-control"
                placeholder="------"
                maxlength="6"
                required
            >
        </div>

        <button class="btn btn-success w-100">
            Verifikasi
        </button>
    </form>

    <form method="POST" action="{{ route('verifikasi.resend', $id) }}" class="mt-2">
        @csrf

        <button class="btn btn-outline-danger w-100">
            Kirim Ulang OTP
        </button>
    </form>

    <p class="small-info">
        Jangan bagikan kode OTP kepada siapa pun.
    </p>

</div>

<script>
let waktu = 5 * 60;

let timer = setInterval(function () {
    let menit = Math.floor(waktu / 60);
    let detik = waktu % 60;

    document.getElementById('timer').innerHTML =
        String(menit).padStart(2, '0') + ':' +
        String(detik).padStart(2, '0');

    if (waktu <= 0) {
        clearInterval(timer);
        document.getElementById('timer').innerHTML = 'Expired';
    }

    waktu--;
}, 1000);
</script>

</body>
</html>