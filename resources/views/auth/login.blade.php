<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - CV BMM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root{
        --maroon:#800000;
        --maroon-dark:#4b0000;
        --soft:#fff6f6;
    }

    /* Background */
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

        /* logo full tanpa lingkaran */
    .logo-link{
        display:inline-block;
        text-decoration:none;
    }

    .login-logo{
        width:120px;
        height:auto;
        object-fit:contain;
        transition:.3s ease;
    }

    /* efek hover saat diarahkan */
    .login-logo:hover{
        transform:scale(1.06);
        filter:drop-shadow(
            0 6px 15px rgba(128,0,0,.25)
        );
        cursor:pointer;
    }

    /* box sedikit dirapikan */
    .login-box{
        width:100%;
        max-width:440px;
        background:#fff;
        padding:50px 45px;
        border-radius:28px;
        border-top:6px solid #800000;

        box-shadow:
            0 18px 50px rgba(0,0,0,.18);
    }

    /* Judul */
    .login-title{
        color:var(--maroon-dark);
        font-weight:700;
    }

    .login-sub{
        color:#777;
        margin-bottom:28px;
    }


    /* Input */
    .form-control{
        height:50px;
        border-radius:14px;
        border:1px solid #ddd;
    }

    .form-control:focus{
        border-color:var(--maroon);
        box-shadow:0 0 0 .15rem rgba(128,0,0,.15);
    }


    /* Label */
    label{
        font-weight:600;
        color:#4b0000;
        margin-bottom:8px;
    }


    /* Login Button */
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


    /* Google Button */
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


    /* Alerts */
    .alert-warning{
        background:#fff2f2;
        border:none;
        color:var(--maroon-dark);
        border-radius:14px;
    }

    .alert-danger{
        border:none;
        background:#ffeaea;
        color:#7a0000;
        border-radius:14px;
    }


    /* Register link */
    a{
        color:var(--maroon);
        text-decoration:none;
    }

    a:hover{
        color:var(--maroon-dark);
    }


    /* checkbox */
    input[type="checkbox"]{
        accent-color:var(--maroon);
    }
    </style>
</head>
<body>

<div class="login-box">
        <div class="text-center mb-4">
            <a href="/" class="logo-link">
                <img
                    src="/storage/logo/logo-bmm.png"
                    alt="Logo BMM"
                    class="login-logo"
                >
            </a>
        </div>

        <h3 class="text-center login-title">
            CV. Bio Mitra Mandiri
        </h3>

        <p class="text-center login-sub">
            Silakan masuk ke akun Anda
        </p>

    {{-- NOTIF HARUS LOGIN --}}
        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show">
        {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

    {{-- NOTIF ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            Email atau password salah
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input id="password" type="password" name="password" class="form-control" required>

            <div class="mt-2">
                <input type="checkbox" onclick="togglePassword()"> Lihat Password
            </div>
        </div>

        <button class="btn btn-success w-100">Login</button>

        <a href="/auth/google" class="btn btn-outline-danger w-100 mt-2">
            <img src="https://img.icons8.com/color/16/google-logo.png"/>
            Login dengan Google
        </a>

        <div class="text-center mt-3">
            <a href="/register">Belum punya akun? Register</a>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    let x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>