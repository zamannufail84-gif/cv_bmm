@php
    use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        Produk | CV Bio Mitra Mandiri
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root{
            --maroon:#800000;
            --maroon-dark:#4b0000;
            --soft:#fff6f6;
            --white:#ffffff;
            --muted:#6c757d;
        }

        *{
            box-sizing:border-box;
        }

        html{
            scroll-behavior:smooth;
            overflow-x:hidden;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            background:var(--soft);
            overflow-x:hidden;
            margin:0;
        }

        img{
            max-width:100%;
            height:auto;
        }

        a{
            text-decoration:none;
        }

        /* ================= NAVBAR ================= */

        .navbar{
            background:linear-gradient(
                90deg,
                var(--maroon-dark),
                var(--maroon)
            ) !important;
            min-height:72px;
            padding:6px 0;
            z-index:999;
        }

        .navbar-brand{
            display:flex;
            align-items:center;
            min-width:0;
        }

        .logo-navbar{
            width:62px;
            height:62px;
            object-fit:contain;
            flex-shrink:0;
        }

        .brand-text{
            font-size:22px;
            font-weight:700;
            color:white;
            letter-spacing:.4px;
            white-space:nowrap;
        }

        .nav-link{
            color:rgba(255,255,255,.88) !important;
            font-weight:500;
            letter-spacing:.3px;
            padding:10px 13px;
            border-radius:10px;
            transition:.25s;
        }

        .nav-link:hover,
        .nav-link.active{
            background:rgba(255,255,255,.12);
            color:white !important;
        }

        .navbar-toggler{
            border:1px solid rgba(255,255,255,.75);
            padding:6px 9px;
            box-shadow:none !important;
        }

        .navbar-toggler:focus{
            box-shadow:none !important;
        }

        .btn-maroon{
            background:var(--maroon);
            color:#fff;
            border:none;
            padding:10px 18px;
            border-radius:12px;
            font-weight:600;
        }

        .btn-maroon:hover{
            background:var(--maroon-dark);
            color:#fff;
        }

        /* ================= SECTION ================= */

        .section{
            padding:55px 0;
        }

        .page-header{
            background:white;
            border-radius:22px;
            padding:26px 28px;
            box-shadow:0 8px 26px rgba(70,0,0,.10);
            margin-bottom:28px;
        }

        .section-title{
            font-weight:800;
            color:var(--maroon-dark);
            margin-bottom:8px;
        }

        .section-subtitle{
            color:var(--muted);
            margin-bottom:0;
            line-height:1.6;
        }

        /* ================= CARD PRODUK ================= */

        .produk-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 7px 22px rgba(70,0,0,.11);
            transition:.25s;
            background:#fff;
            height:100%;
        }

        .produk-card:hover{
            transform:translateY(-5px);
        }

        .produk-img-wrap{
            width:100%;
            height:205px;
            background:#ffffff;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            cursor:pointer;
            border-bottom:1px solid #f0e8e8;
        }

        .produk-img{
            width:100%;
            height:100%;
            object-fit:contain;
            padding:12px;
            transition:.25s;
        }

        .produk-img-wrap:hover .produk-img{
            transform:scale(1.05);
        }

        .produk-body{
            padding:17px;
            display:flex;
            flex-direction:column;
            height:calc(100% - 205px);
        }

        .produk-title{
            font-size:16px;
            font-weight:800;
            line-height:1.35;
            min-height:43px;
            margin-bottom:8px;
            color:#2b2b2b;
            word-break:break-word;
        }

        .produk-desc{
            font-size:13px;
            color:var(--muted);
            line-height:1.55;
            min-height:42px;
            margin-bottom:10px;
        }

        .produk-price{
            font-size:17px;
            font-weight:800;
            color:var(--maroon);
            margin-bottom:4px;
        }

        .produk-stok{
            font-size:13px;
            margin-bottom:14px;
            color:#555;
        }

        .stok-badge{
            display:inline-block;
            background:#fff1f1;
            color:var(--maroon-dark);
            border-radius:999px;
            padding:4px 10px;
            font-weight:600;
        }

        .produk-card .btn{
            font-size:13px;
            padding:10px 10px;
            border-radius:12px;
            font-weight:700;
        }

        /* ================= BUTTON ================= */

        .btn-primary{
            background:var(--maroon);
            border-color:var(--maroon);
        }

        .btn-primary:hover{
            background:var(--maroon-dark);
            border-color:var(--maroon-dark);
        }

        .btn-success{
            background:var(--maroon);
            border:none;
        }

        .btn-success:hover{
            background:var(--maroon-dark);
        }

        .btn-light{
            border-radius:12px;
        }

        /* ================= MODAL ================= */

        .modal-content{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .modal-header{
            background:linear-gradient(
                90deg,
                var(--maroon-dark),
                var(--maroon)
            );
            color:#fff;
        }

        .btn-close{
            filter:invert(1);
            box-shadow:none !important;
        }

        .form-label{
            font-weight:600;
            color:#333;
        }

        .form-control{
            border-radius:12px;
            padding:10px 12px;
        }

        .form-control:focus{
            border-color:var(--maroon);
            box-shadow:0 0 0 .15rem rgba(128,0,0,.2);
        }

        .preview-img{
            width:100%;
            max-height:78vh;
            object-fit:contain;
            background:#fff;
        }

        /* ================= ALERT ================= */

        .alert-warning{
            border:none;
            background:#fff0f0;
            color:var(--maroon-dark);
            border-radius:15px;
        }

        /* ================= RESPONSIVE TABLET ================= */

        @media(max-width:991px){
            .navbar-collapse{
                background:linear-gradient(
                    180deg,
                    var(--maroon-dark),
                    var(--maroon)
                );
                margin-top:10px;
                padding:15px;
                border-radius:18px;
                box-shadow:0 12px 30px rgba(0,0,0,.25);
            }

            .navbar-nav{
                text-align:center;
            }

            .navbar-nav .nav-link{
                padding:12px;
            }

            .navbar .btn{
                width:100%;
                margin-top:10px;
                border-radius:12px;
            }
        }

        /* ================= RESPONSIVE MOBILE ================= */

        @media(max-width:768px){

            .navbar{
                min-height:64px;
                padding:6px 0;
            }

            .container{
                padding-left:14px;
                padding-right:14px;
            }

            .logo-navbar{
                width:48px;
                height:48px;
            }

            .brand-text{
                font-size:15px;
                line-height:1.2;
                white-space:normal;
                max-width:205px;
            }

            .section{
                padding:34px 0;
            }

            .page-header{
                padding:20px 16px;
                border-radius:18px;
                text-align:center;
                margin-bottom:22px;
            }

            .section-title{
                font-size:24px;
            }

            .section-subtitle{
                font-size:14px;
            }

            .produk-card{
                border-radius:16px;
                box-shadow:0 5px 18px rgba(70,0,0,.10);
            }

            .produk-img-wrap{
                height:150px;
            }

            .produk-img{
                padding:8px;
            }

            .produk-body{
                padding:12px;
                height:calc(100% - 150px);
            }

            .produk-title{
                font-size:14px;
                line-height:1.35;
                min-height:38px;
                margin-bottom:6px;
            }

            .produk-desc{
                font-size:12px;
                line-height:1.45;
                min-height:35px;
                margin-bottom:8px;
            }

            .produk-price{
                font-size:14px;
            }

            .produk-stok{
                font-size:12px;
                margin-bottom:10px;
            }

            .stok-badge{
                padding:3px 8px;
            }

            .produk-card .btn{
                font-size:12px;
                padding:8px 7px;
                border-radius:10px;
            }

            .modal-dialog{
                margin:12px;
            }

            .modal-title{
                font-size:16px;
            }

            .modal-body{
                padding:16px;
            }

            .modal-footer{
                flex-direction:column;
                gap:8px;
            }

            .modal-footer .btn{
                width:100%;
                margin:0;
            }

            .preview-img{
                max-height:70vh;
            }

            .swal2-popup{
                width:92% !important;
                font-size:14px !important;
                border-radius:18px !important;
            }
        }

        @media(max-width:430px){
            .brand-text{
                font-size:14px;
                max-width:180px;
            }

            .produk-img-wrap{
                height:140px;
            }

            .produk-body{
                padding:10px;
            }

            .produk-title{
                font-size:13px;
                min-height:36px;
            }

            .produk-desc{
                font-size:11.5px;
                min-height:34px;
            }

            .produk-price{
                font-size:13px;
            }

            .produk-card .btn{
                font-size:11.5px;
                padding:8px 5px;
            }
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top">
    <div class="container">

        <a class="navbar-brand" href="/">
            <img
                src="/storage/logo/logo-bmm.png"
                class="logo-navbar me-2"
                alt="Logo"
            >

            <span class="brand-text">
                CV. Bio Mitra Mandiri
            </span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto mt-3 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#tentang">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        href="#"
                        class="nav-link active"
                        onclick="showProdukNotice(event)"
                    >
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#layanan">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#kontak">
                        Kontak
                    </a>
                </li>

            </ul>

            @auth

                @if(auth()->user()->role == 'admin')
                    <a href="/admin" class="btn btn-maroon">
                        Dashboard
                    </a>

                @elseif(auth()->user()->role == 'mekanik')
                    <a href="/mekanik" class="btn btn-maroon">
                        Dashboard
                    </a>

                @else
                    <a href="/user/dashboard" class="btn btn-maroon">
                        Dashboard Saya
                    </a>
                @endif

            @else
                <a href="/login" class="btn btn-outline-light">
                    Login
                </a>
            @endauth

        </div>
    </div>
</nav>

<!-- ================= CONTENT ================= -->

<div class="container section">

    <div class="page-header">
        <h2 class="section-title">
            Alat Tersedia
        </h2>

        <p class="section-subtitle">
            Pilih alat kesehatan yang tersedia, lihat detail foto, lalu ajukan peminjaman sesuai kebutuhan.
        </p>
    </div>

    @if($alat->isEmpty())
        <div class="alert alert-warning">
            Belum ada data alat tersedia.
        </div>
    @endif

    <div class="row g-3 g-md-4">

        @foreach($alat as $d)

            @php
                $gambarAlat = $d->gambar
                    ? route('gambar.alat', $d->id)
                    : 'https://via.placeholder.com/500x350?text=Tidak+Ada+Gambar';
            @endphp

            <div class="col-6 col-md-4 col-lg-3">

                <div class="produk-card">

                    <div
                        class="produk-img-wrap"
                        data-bs-toggle="modal"
                        data-bs-target="#modalFoto{{ $d->id }}"
                        title="Klik untuk melihat foto"
                    >
                        <img
                            src="{{ $gambarAlat }}"
                            class="produk-img"
                            alt="{{ $d->nama_alat }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="produk-body">

                        <h5 class="produk-title">
                            {{ $d->nama_alat }}
                        </h5>

                        <p class="produk-desc">
                            {{ Str::limit($d->deskripsi, 65) }}
                        </p>

                        <p class="produk-price">
                            Rp {{ number_format($d->harga_sewa, 0, ',', '.') }}
                        </p>

                        <p class="produk-stok">
                            <span class="stok-badge">
                                Stok: {{ $d->stok }}
                            </span>
                        </p>

                        <button
                            class="btn btn-primary w-100 mt-auto"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPengajuan{{ $d->id }}"
                            @if($d->stok <= 0) disabled @endif
                        >
                            @if($d->stok <= 0)
                                Stok Habis
                            @else
                                Ajukan Peminjaman
                            @endif
                        </button>

                    </div>

                </div>

            </div>

            <!-- ================= MODAL PREVIEW FOTO ================= -->

            <div
                class="modal fade"
                id="modalFoto{{ $d->id }}"
                tabindex="-1"
                aria-hidden="true"
            >
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                {{ $d->nama_alat }}
                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>
                        </div>

                        <div class="modal-body p-2 bg-white text-center">
                            <img
                                src="{{ $gambarAlat }}"
                                class="preview-img"
                                alt="{{ $d->nama_alat }}"
                            >
                        </div>

                    </div>
                </div>
            </div>

            <!-- ================= MODAL PENGAJUAN ================= -->

            <div
                class="modal fade"
                id="modalPengajuan{{ $d->id }}"
                tabindex="-1"
                aria-hidden="true"
            >
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form
                            action="/pengajuan"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <div class="modal-header">

                                <h5 class="modal-title">
                                    Ajukan Peminjaman
                                </h5>

                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"
                                ></button>

                            </div>

                            <div class="modal-body">

                                <input
                                    type="hidden"
                                    name="alat_id"
                                    value="{{ $d->id }}"
                                >

                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama Alat
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $d->nama_alat }}"
                                        readonly
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Tanggal Pinjam
                                    </label>

                                    <input
                                        type="date"
                                        name="tgl_pinjam"
                                        class="form-control"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Tanggal Kembali
                                    </label>

                                    <input
                                        type="date"
                                        name="tgl_kembali"
                                        class="form-control"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Upload Surat
                                    </label>

                                    <input
                                        type="file"
                                        name="surat"
                                        class="form-control"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Keterangan
                                    </label>

                                    <textarea
                                        name="keterangan"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Masukkan keterangan peminjaman jika diperlukan"
                                    ></textarea>
                                </div>

                            </div>

                            <div class="modal-footer">

                                <button
                                    type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    Batal
                                </button>

                                <button class="btn btn-success px-4">
                                    Kirim Pengajuan
                                </button>

                            </div>

                        </form>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

</div>

<!-- ================= SCRIPT ================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function showProdukNotice(e){
    e.preventDefault();

    let timerInterval;

    Swal.fire({
        icon:'warning',
        title:'Informasi Peminjaman',
        html:`
            <div style="text-align:left">
                <p>
                    Pembayaran awal dilakukan secara
                    <b>tatap muka / COD</b> pada saat alat akan diserahkan.
                </p>

                <p>
                    Sebelum alat dipinjam, mekanik kami akan:
                </p>

                <ul style="text-align:left; padding-left:20px;">
                    <li>Menyerahkan alat secara langsung kepada peminjam</li>
                    <li>Mengecek kondisi alat sebelum alat diserahkan</li>
                    <li>Memastikan alat berfungsi dengan baik sebelum dipinjam</li>
                </ul>

                <p>
                    Pembayaran total akan dilakukan setelah alat dikembalikan
                    dan mekanik selesai melakukan pengecekan kondisi barang yang dikembalikan.
                </p>

                <p>
                    Total pembayaran akhir dapat berubah apabila terdapat
                    <b>PPN 11%</b>, denda keterlambatan, atau denda kerusakan alat.
                </p>

                <p>
                    Harga yang tertera pada halaman produk
                    <b>belum termasuk pajak</b>.
                </p>

                <div class="alert alert-warning mt-3 mb-0 text-center">
                    Tombol <b>Saya Mengerti</b> dapat diklik dalam
                    <b><span id="countdown">10</span> detik</b>.
                </div>
            </div>
        `,
        confirmButtonText:'Saya Mengerti',
        confirmButtonColor:'#800000',
        allowOutsideClick:false,
        allowEscapeKey:false,

        didOpen: () => {
            const confirmButton = Swal.getConfirmButton();
            confirmButton.disabled = true;

            let waktu = 10;
            const countdown = document.getElementById('countdown');

            timerInterval = setInterval(() => {
                waktu--;
                countdown.textContent = waktu;

                if (waktu <= 0) {
                    clearInterval(timerInterval);
                    confirmButton.disabled = false;
                    countdown.textContent = '0';
                }
            }, 1000);
        },

        willClose: () => {
            clearInterval(timerInterval);
        }

    }).then((result)=>{
        if(result.isConfirmed){
            window.location.href='/produk';
        }
    });
}
</script>

@if(session('success'))
<script>
Swal.fire({
    icon:'success',
    title:'Berhasil!',
    text:'{{ session("success") }}',
    timer:2200,
    showConfirmButton:false
});
</script>
@endif

</body>
</html>