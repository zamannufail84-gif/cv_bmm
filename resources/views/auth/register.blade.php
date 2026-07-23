<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - CV BMM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root{
            --maroon:#800000;
            --maroon-dark:#4b0000;
            --soft:#fff8f8;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px 15px;
            font-family:'Segoe UI',sans-serif;

            background:
                linear-gradient(
                    rgba(75,0,0,.90),
                    rgba(128,0,0,.88)
                ),
                url('https://images.unsplash.com/photo-1588776814546-ec7e4bfc47f1');

            background-size:cover;
            background-position:center;
        }

        /* CARD */
        .register-box{
            background:#fff;
            width:100%;
            max-width:430px;
            padding:42px;
            border-radius:28px;
            box-shadow:0 18px 45px rgba(0,0,0,.25);
        }

        /* LOGO */
        .logo-link{
            display:block;
            text-align:center;
            margin-bottom:8px;
        }

        .logo-img{
            width:115px;
            transition:.3s;
        }

        .logo-img:hover{
            transform:scale(1.05);
        }

        .brand{
            text-align:center;
            color:var(--maroon-dark);
            font-weight:700;
            font-size:30px;
            margin-bottom:4px;
        }

        .subtitle{
            text-align:center;
            color:#777;
            margin-bottom:30px;
        }

        /* FORM */
        .form-label{
            font-weight:600;
            color:var(--maroon-dark);
            margin-bottom:7px;
        }

        .form-control{
            height:52px;
            border-radius:14px;
            padding-left:15px;
        }

        .form-control:focus{
            border-color:var(--maroon);
            box-shadow:
                0 0 0 .15rem rgba(128,0,0,.15);
        }

        .error-text{
            color:#dc3545;
            font-size:13px;
            margin-top:5px;
        }

        /* BUTTON */
        .btn-register{
            background:
                linear-gradient(
                    90deg,
                    var(--maroon-dark),
                    var(--maroon)
                );

            border:none;
            color:#fff;
            height:52px;
            border-radius:14px;
            font-weight:600;
            margin-top:8px;
        }

        .btn-register:hover{
            transform:translateY(-2px);
            box-shadow:
                0 8px 18px rgba(128,0,0,.25);
        }

        .google-btn{
            height:52px;
            border-radius:14px;
            font-weight:600;
            display:flex;
            justify-content:center;
            align-items:center;
            gap:10px;
        }

        .login-link{
            color:var(--maroon);
            text-decoration:none;
            font-weight:600;
        }

        .login-link:hover{
            color:var(--maroon-dark);
        }

        .password-toggle{
            margin-top:10px;
            font-size:14px;
            color:#555;
        }

        hr{
            margin:22px 0;
            opacity:.15;
        }

        @media(max-width:576px){

            .register-box{
                padding:30px 25px;
            }

            .brand{
                font-size:25px;
            }

            .logo-img{
                width:90px;
            }

        }

    </style>
</head>
<body>

    <div class="register-box">

        <a href="/" class="logo-link">
            <img
                src="/storage/logo/logo-bmm.png"
                class="logo-img"
                alt="Logo"
            >
        </a>

        <h2 class="brand">
            CV Bio Mitra Mandiri
        </h2>

        <p class="subtitle">
            Buat Akun Baru
        </p>


        <form
            method="POST"
            action="{{ route('register') }}"
        >
            @csrf


            <div class="mb-3">

                <label class="form-label">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required
                    autofocus
                >

                @error('name')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>



            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                >

                @error('email')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

            <label class="form-label">
                Nomor WhatsApp
            </label>

                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        class="form-control @error('no_hp') is-invalid @enderror"
                        placeholder="Contoh: 081234567890"
                        required
                    >

                    @error('no_hp')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>



            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                >

                @error('password')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>



            <div class="mb-3">

                <label class="form-label">
                    Konfirmasi Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required
                >

                <div class="password-toggle">
                    <label>
                        <input
                            type="checkbox"
                            onclick="togglePassword()"
                        >
                        Lihat Password
                    </label>
                </div>

            </div>



            <button
                type="submit"
                class="btn btn-register w-100"
            >
                Daftar Sekarang
            </button>


            <hr>


            <a
                href="/auth/google"
                class="btn btn-outline-danger google-btn w-100"
            >
                <img
                    src="https://img.icons8.com/color/20/google-logo.png"
                >

                Daftar dengan Google
            </a>



            <div class="text-center mt-4">

                Sudah punya akun?

                <a
                    href="{{ route('login') }}"
                    class="login-link"
                >
                    Login
                </a>

            </div>

        </form>

    </div>


<script>
function togglePassword(){

    let p  =
        document.getElementById("password");

    let pc =
        document.getElementById(
            "password_confirmation"
        );

    if(p.type==="password"){
        p.type="text";
        pc.type="text";
    }else{
        p.type="password";
        pc.type="password";
    }

}
</script>

</body>
</html>