<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Bio Mitra Mandiri</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --maroon: #800000;
            --maroon-dark: #4b0000;
            --maroon-soft: #fff4f4;
            --gold: #d4af37;
            --text-dark: #2b2b2b;
            --text-muted: #6c757d;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fffaf9;
            color: var(--text-dark);
            overflow-x: hidden;
            margin: 0;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        a {
            text-decoration: none;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            min-height: 72px;
            background: linear-gradient(90deg, var(--maroon-dark), var(--maroon)) !important;
            padding: 6px 0;
            z-index: 999;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .logo-navbar {
            width: 62px;
            height: 62px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text {
            font-size: 22px;
            font-weight: 700;
            color: white;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, .92) !important;
            font-weight: 500;
            padding: 10px 13px;
            border-radius: 10px;
            transition: .25s;
        }

        .navbar .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: white !important;
        }

        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, .75);
            padding: 6px 9px;
            box-shadow: none !important;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* ================= BUTTON ================= */

        .btn-maroon,
        .btn-success {
            background: var(--maroon);
            border-color: var(--maroon);
            color: white;
        }

        .btn-maroon:hover,
        .btn-success:hover {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
            color: white;
        }

        .btn-outline-light:hover {
            background: var(--maroon);
            border-color: var(--maroon);
            color: white;
        }

        .btn-danger {
            background: var(--maroon);
            border-color: var(--maroon);
        }

        .btn-danger:hover {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
        }

        /* ================= HERO ================= */

        .hero {
            position: relative;
            min-height: calc(100vh - 72px);
            display: flex;
            align-items: center;
            color: white;
            background:
                linear-gradient(rgba(0, 0, 0, .58), rgba(0, 0, 0, .58)),
                url('/storage/bg/HOMPAGE_page-0001.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 80px 0;
        }

        .hero-content {
            max-width: 850px;
            margin: auto;
            text-align: center;
        }

        .hero-title {
            font-size: clamp(34px, 5vw, 64px);
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 20px;
            color: white;
            text-shadow: 0 4px 18px rgba(0, 0, 0, .8);
        }

        .hero-text {
            font-size: clamp(16px, 2vw, 22px);
            line-height: 1.7;
            font-weight: 400;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, .96);
            text-shadow: 0 3px 12px rgba(0, 0, 0, .8);
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-actions .btn {
            min-width: 170px;
            border-radius: 14px;
            padding: 12px 22px;
            font-weight: 600;
        }

        /* ================= SECTION ================= */

        .section {
            padding: 90px 0;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 18px;
            color: var(--maroon-dark);
            line-height: 1.3;
        }

        .section-subtitle {
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 40px;
        }

        /* ================= ABOUT ================= */

        .about-logo {
            max-width: 330px;
            width: 100%;
            object-fit: contain;
            padding: 24px;
            background: white;
            border-radius: 28px;
            box-shadow: 0 10px 35px rgba(128, 0, 0, .16);
        }

        .about-text {
            font-size: 18px;
            line-height: 1.8;
            color: #5f5f5f;
            text-align: justify;
        }

        .check-item {
            background: white;
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 5px 18px rgba(128, 0, 0, .08);
            font-weight: 500;
            color: var(--maroon-dark);
            height: 100%;
        }

        /* ================= FEATURE ================= */

        .feature-box {
            background: white;
            padding: 32px 26px;
            border-radius: 22px;
            box-shadow: 0 7px 25px rgba(128, 0, 0, .14);
            transition: .25s;
            border-top: 5px solid var(--maroon);
            height: 100%;
        }

        .feature-box:hover {
            transform: translateY(-6px);
        }

        .feature-box h4 {
            color: var(--maroon-dark);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-box p {
            color: var(--text-muted);
            margin-bottom: 0;
        }

        /* ================= PRODUCT ================= */

        .product-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(80, 0, 0, .13);
            height: 100%;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .product-body {
            padding: 24px;
        }

        .product-body h5 {
            color: var(--maroon-dark);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .product-body p {
            color: var(--text-muted);
            margin-bottom: 0;
            line-height: 1.6;
        }

        /* ================= COUNTER ================= */

        .counter {
            background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
            color: white;
            padding: 34px 18px;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(80, 0, 0, .22);
            height: 100%;
        }

        .counter h1 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        /* ================= TESTIMONI ================= */

        .testimonial-card {
            background: white;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(128, 0, 0, .12);
            transition: .25s;
            height: 100%;
            border-top: 5px solid var(--maroon);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
        }

        .stars {
            color: #ffc107;
            font-size: 18px;
            margin-bottom: 12px;
            word-break: break-word;
        }

        .testi-message {
            color: #666;
            font-style: italic;
            line-height: 1.7;
            word-break: break-word;
        }

        .testi-user {
            font-weight: 700;
            color: var(--maroon-dark);
        }

        /* ================= CTA ================= */

        .cta {
            background: linear-gradient(135deg, #3b0000, #650000, #800000);
            color: white;
            padding: 70px 45px;
            border-radius: 28px;
            box-shadow: 0 15px 40px rgba(70, 0, 0, .28);
        }

        .cta h2 {
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta p {
            max-width: 700px;
            margin: 0 auto 25px;
            color: rgba(255, 255, 255, .92);
            line-height: 1.8;
        }

        /* ================= MAP ================= */

        .map-wrapper {
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(80, 0, 0, .18);
            background: white;
        }

        .map-wrapper iframe {
            width: 100%;
            height: 420px;
            border: 0;
            display: block;
        }

        /* ================= MODAL ================= */

        .modal-header {
            background: linear-gradient(90deg, var(--maroon-dark), var(--maroon)) !important;
        }

        .modal-content {
            border: none;
        }

        .modal-body p {
            word-break: break-word;
        }

        /* ================= FOOTER ================= */

        footer {
            background: linear-gradient(90deg, #1a0000, #3d0000);
            color: #d9c1c1;
            padding: 60px 0 22px;
        }

        .footer-title {
            color: white;
            font-weight: 700;
            margin-bottom: 15px;
        }

        footer p {
            line-height: 1.7;
            margin-bottom: 0;
        }

        footer hr {
            border-color: rgba(255, 255, 255, .2);
            margin: 35px 0 20px;
        }

        /* ================= RESPONSIVE TABLET ================= */

        @media (max-width: 991px) {
            .navbar-collapse {
                background: linear-gradient(180deg, var(--maroon-dark), var(--maroon));
                margin-top: 10px;
                padding: 15px;
                border-radius: 18px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
            }

            .navbar-nav {
                text-align: center;
            }

            .navbar-nav .nav-link {
                padding: 12px;
            }

            .navbar-collapse .btn {
                width: 100%;
                margin-top: 10px;
                border-radius: 12px;
            }
        }

        /* ================= RESPONSIVE MOBILE ================= */

        @media (max-width: 768px) {
            .navbar {
                min-height: 64px;
                padding: 6px 0;
            }

            .container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .logo-navbar {
                width: 48px;
                height: 48px;
            }

            .brand-text {
                font-size: 15px;
                white-space: normal;
                line-height: 1.2;
                max-width: 205px;
            }

            .hero {
                min-height: calc(100vh - 64px);
                padding: 80px 0 60px;
                background-position: center center;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-title {
                font-size: 33px;
                line-height: 1.22;
                margin-bottom: 16px;
            }

            .hero-text {
                font-size: 16px;
                line-height: 1.6;
                margin-bottom: 24px;
            }

            .hero-actions {
                flex-direction: column;
                gap: 10px;
            }

            .hero-actions .btn {
                width: 100%;
                min-width: unset;
                padding: 12px 18px;
                font-size: 16px;
            }

            .section {
                padding: 58px 0;
            }

            .section-title {
                font-size: 26px;
                text-align: center;
            }

            .section-subtitle {
                font-size: 15px;
                margin-bottom: 28px;
            }

            .about-logo {
                max-width: 210px;
                padding: 16px;
                margin-bottom: 8px;
            }

            .about-text {
                font-size: 15px;
                line-height: 1.75;
                text-align: justify;
            }

            .check-item {
                text-align: left;
                font-size: 14px;
                padding: 11px 13px;
            }

            .feature-box {
                padding: 24px 20px;
                border-radius: 18px;
            }

            .feature-box h4 {
                font-size: 19px;
            }

            .product-img {
                height: 190px;
            }

            .product-body {
                padding: 20px;
            }

            .counter {
                padding: 28px 15px;
                border-radius: 18px;
            }

            .counter h1 {
                font-size: 28px;
            }

            .testimonial-card {
                padding: 23px 20px;
                border-radius: 18px;
            }

            .card-body {
                padding: 22px !important;
            }

            .cta {
                padding: 42px 20px;
                border-radius: 20px;
            }

            .cta h2 {
                font-size: 25px;
                line-height: 1.35;
            }

            .cta p {
                font-size: 15px;
                line-height: 1.7;
            }

            .cta .btn {
                width: 100%;
                border-radius: 14px;
            }

            .map-wrapper iframe {
                height: 310px;
            }

            footer {
                text-align: center;
                padding: 45px 0 20px;
            }

            footer .col-md-4 {
                margin-bottom: 24px;
            }

            .modal-dialog {
                margin: 12px;
            }

            .modal-body {
                padding: 20px !important;
            }

            .modal-footer {
                flex-direction: column;
                gap: 8px;
            }

            .modal-footer .btn {
                width: 100%;
                margin: 0;
            }

            .swal2-popup {
                width: 92% !important;
                font-size: 14px !important;
                border-radius: 18px !important;
            }
        }

        @media (max-width: 420px) {
            .brand-text {
                font-size: 14px;
                max-width: 180px;
            }

            .hero-title {
                font-size: 29px;
            }

            .hero-text {
                font-size: 15px;
            }

            .section-title {
                font-size: 24px;
            }

            .product-img {
                height: 175px;
            }
        }
    </style>
</head>

<body>

    {{-- MODAL KONTAK --}}
    <div class="modal fade" id="kontakModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header text-white">
                    <h5 class="modal-title">Hubungi Kami</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <h6 class="mb-3 fw-bold">Informasi Kontak</h6>

                    <p>
                        <b>Email:</b><br>
                        biomitramandiri10@gmail.com
                    </p>

                    <p>
                        <b>Nomor HP / WhatsApp:</b><br>
                        085762350728
                    </p>

                    <p>
                        <b>Alamat:</b><br>
                        Medan, Sumatera Utara
                    </p>
                                        
                   
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <a
                        href="https://mail.google.com/mail/?view=cm&fs=1&to=biomitramandiri10@gmail.com&su=Informasi%20CV%20Bio%20Mitra%20Mandiri"
                        target="_blank"
                        class="btn btn-primary"
                    >
                        Kirim Email
                    </a>

                    <a
                        href="https://wa.me/6285762350728"
                        class="btn btn-success"
                        target="_blank"
                    >
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top">
        <div class="container">

            <a class="navbar-brand" href="#">
                <img
                    src="/storage/logo/logo-bmm.png"
                    alt="Logo BMM"
                    class="logo-navbar me-2"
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
                        <a class="nav-link" href="#">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showProdukNotice(event)">
                            Produk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">
                            Layanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="#"
                            data-bs-toggle="modal"
                            data-bs-target="#kontakModal"
                        >
                            Kontak
                        </a>
                    </li>
                </ul>

                @auth
                    @if(auth()->user()->role == 'admin')
                        <a href="/admin" class="btn btn-success">
                            Dashboard
                        </a>
                    @elseif(auth()->user()->role == 'mekanik')
                        <a href="/mekanik" class="btn btn-success">
                            Dashboard
                        </a>
                    @else
                        <a href="/user/dashboard" class="btn btn-success">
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

    {{-- HERO --}}
    <section class="hero">
        <div class="container">
            <div class="hero-content">

                <h1 class="hero-title">
                    Solusi Alat Medis Berkualitas
                </h1>

                <p class="hero-text">
                    Penyedia peralatan rumah sakit, perlengkapan medis,
                    dan instrumen bedah untuk kebutuhan layanan kesehatan.
                </p>

                <div class="hero-actions">
                    <a
                        href="#"
                        onclick="showProdukNotice(event)"
                        class="btn btn-success btn-lg"
                    >
                        Lihat Produk
                    </a>

                    <a
                        href="#"
                        class="btn btn-outline-light btn-lg"
                        data-bs-toggle="modal"
                        data-bs-target="#kontakModal"
                    >
                        Hubungi Kami
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- TENTANG --}}
    <section class="section bg-light" id="tentang">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-5 text-center">
                    <img
                        src="/storage/logo/logo-bmm.png"
                        alt="Logo CV BMM"
                        class="about-logo"
                    >
                </div>

                <div class="col-lg-7">
                    <h2 class="section-title text-lg-start">
                        Tentang CV Bio Mitra Mandiri
                    </h2>

                    <p class="about-text">
                        <b>CV Bio Mitra Mandiri (CV BMM)</b> merupakan perusahaan
                        yang bergerak di bidang pengadaan dan peminjaman alat kesehatan.
                        Kami hadir untuk memberikan solusi terpercaya bagi rumah sakit,
                        klinik, laboratorium, dan fasilitas layanan kesehatan lainnya.
                    </p>

                    <p class="about-text">
                        Dengan mengedepankan kualitas produk, pelayanan profesional,
                        serta dukungan teknisi berpengalaman, CV Bio Mitra Mandiri
                        berkomitmen menjadi mitra terbaik dalam memenuhi kebutuhan
                        alat medis secara efektif, aman, dan berstandar tinggi.
                    </p>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <div class="check-item">
                                ✔ Produk Berkualitas & Lengkap
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="check-item">
                                ✔ Teknisi Profesional Berpengalaman
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="check-item">
                                ✔ Peminjaman Alat Medis
                            </div>
                        </div>
                    </div>

                    <div class="text-center text-lg-start">
                        <a
                            href="#"
                            onclick="showProdukNotice(event)"
                            class="btn btn-danger mt-4 px-4 py-2"
                        >
                            Lihat Produk Kami
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- LAYANAN --}}
    <section class="section bg-light" id="layanan">
        <div class="container text-center">

            <h2 class="section-title">
                Mengapa Memilih Kami
            </h2>

            <p class="section-subtitle">
                Kami memberikan layanan alat medis dengan kualitas terbaik,
                proses yang jelas, dan dukungan teknisi yang berpengalaman.
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>✔ Berkualitas</h4>
                        <p>
                            Alat medis terjamin, layak digunakan, dan dicek
                            sebelum diserahkan kepada peminjam.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>✔ Profesional</h4>
                        <p>
                            Didukung oleh tim teknisi yang berpengalaman dalam
                            pengecekan dan pemeliharaan alat.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>✔ Terpercaya</h4>
                        <p>
                            Memberikan proses peminjaman yang jelas, aman,
                            dan mudah dipantau oleh pelanggan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- PRODUK --}}
    <section class="section" id="produk">
        <div class="container text-center">

            <h2 class="section-title">
                Produk Unggulan
            </h2>

            <p class="section-subtitle">
                Beberapa contoh alat kesehatan yang tersedia pada CV Bio Mitra Mandiri.
            </p>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="product-card">
                        <img
                            src="{{ asset('storage/alat/DcCeZ8YgRojDr4zUCDmj5glrK6GqnkfxhIxXBz57.jpg') }}"
                            class="product-img"
                            alt="Patient Monitor"
                            loading="lazy"
                        >

                        <div class="product-body">
                            <h5>Patient Monitor</h5>
                            <p>
                                Patient Monitor Multi Parameter YKDmed YKD-1000PLUS.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="product-card">
                        <img
                            src="{{ asset('storage/alat/gqVaEMgOVB5DdDVGTDjQ8SBThcGl635QVW4bsZ2f.jpg') }}"
                            class="product-img"
                            alt="Philips Monitor"
                            loading="lazy"
                        >

                        <div class="product-body">
                            <h5>Philips Monitor</h5>
                            <p>
                                Philips Healthcare Monitor untuk kebutuhan pemantauan pasien.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="product-card">
                        <img
                            src="{{ asset('storage/alat/FhiTgvUxRb3buRVPh7MZFG8YUVCFmy0Ze8LZzU4c.jpg') }}"
                            class="product-img"
                            alt="Ventilator"
                            loading="lazy"
                        >

                        <div class="product-body">
                            <h5>Ventilator</h5>
                            <p>
                                Ventilator Machine ICU untuk kebutuhan penunjang medis.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-4">
                <a
                    href="#"
                    onclick="showProdukNotice(event)"
                    class="btn btn-success px-4 py-2"
                >
                    Lihat Semua Produk
                </a>
            </div>

        </div>
    </section>

    {{-- COUNTER --}}
    <section class="section bg-light">
        <div class="container">
            <div class="row text-center g-4">

                <div class="col-6 col-md-3">
                    <div class="counter">
                        <h1>50+</h1>
                        <div>Pelanggan</div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="counter">
                        <h1>70+</h1>
                        <div>Stok Alat</div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="counter">
                        <h1>15+</h1>
                        <div>Tahun Pengalaman</div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="counter">
                        <h1>24/7</h1>
                        <div>Support</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    <section class="section bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    Rating & Testimoni Pelanggan
                </h2>

                <p class="text-muted">
                    Kepercayaan pelanggan adalah prioritas kami.
                </p>

                <h4 class="text-warning fw-bold">
                    ⭐ {{ number_format($avgRating ?? 0, 1) }}/5
                </h4>
            </div>

            @auth

            @if(!$userTestimoni)

            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-4">

                            <h4 class="mb-4 text-center">
                                Berikan Testimoni
                            </h4>

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <form action="{{ route('testimoni.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Rating</label>

                                    <select name="rating" class="form-control" required>
                                        <option value="">-- Pilih Rating --</option>
                                        <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                                        <option value="4">⭐⭐⭐⭐ Baik</option>
                                        <option value="3">⭐⭐⭐ Cukup</option>
                                        <option value="2">⭐⭐ Kurang</option>
                                        <option value="1">⭐ Buruk</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Testimoni</label>

                                    <textarea
                                        name="pesan"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Tulis pengalaman Anda..."
                                        required
                                    ></textarea>
                                </div>

                                <button class="btn btn-success w-100">
                                    Kirim Testimoni
                                </button>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

            @else

            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="alert alert-success text-center shadow rounded-4 p-4">

                        <h4 class="mb-3">
                            ✅ Terima Kasih
                        </h4>

                        <p class="mb-0">
                            Anda sudah memberikan testimoni.
                            <br>
                            Testimoni hanya dapat dikirim satu kali agar penilaian pelanggan tetap objektif.
                        </p>

                    </div>
                </div>
            </div>

            @endif

            @else

            <div class="text-center mb-5">
                <a href="/login" class="btn btn-outline-danger px-4">
                    Login untuk memberikan testimoni
                </a>
            </div>

            @endauth
            <div class="row g-4">

                @forelse($testimonis ?? [] as $item)
                    <div class="col-md-4">
                        <div class="testimonial-card">

                            <div class="stars">
                                @for($i = 1; $i <= $item->rating; $i++)
                                    ⭐
                                @endfor
                            </div>

                            <p class="testi-message">
                                "{{ $item->pesan }}"
                            </p>

                            <div class="mt-3 testi-user">
                                — {{ $item->user->name }}
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        Belum ada testimoni pelanggan.
                    </div>
                @endforelse

            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="section">
        <div class="container">
            <div class="cta text-center">

                <h2>
                    Butuh Peminjaman Alat Medis?
                </h2>

                <p>
                    Hubungi kami sekarang untuk informasi ketersediaan alat,
                    konsultasi peminjaman, dan proses penyewaan alat kesehatan.
                </p>

                <a
                    href="#"
                    class="btn btn-outline-light btn-lg"
                    data-bs-toggle="modal"
                    data-bs-target="#kontakModal"
                >
                    Hubungi Kami
                </a>

            </div>
        </div>
    </section>

    {{-- LOKASI --}}
    <section class="section bg-light" id="lokasi">
        <div class="container text-center">

            <h2 class="section-title mb-3">
                Lokasi Kami
            </h2>

            <p class="text-muted mb-4">
                Kunjungi kantor CV Bio Mitra Mandiri.
            </p>

            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3982.1568450841255!2d98.65669407394456!3d3.551295350551133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zM8KwMzMnMDQuNiJOIDk4wrAzOSczMy40IkU!5e0!3m2!1sen!2sid!4v1778150463012!5m2!1sen!2sid"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>

        </div>
    </section>

    {{-- FOOTER --}}
    <footer id="kontak">
        <div class="container">

            <div class="row">
                <div class="col-md-4">
                    <h5 class="footer-title">
                        CV Bio Mitra Mandiri
                    </h5>

                    <p>
                        Penyedia alat medis berkualitas dan layanan profesional.
                    </p>
                </div>

                <div class="col-md-4">
                    <h5 class="footer-title">
                        Kontak
                    </h5>

                    <p>
                        085762350728<br>
                        biomitramandiri10@gmail.com
                    </p>
                </div>

                <div class="col-md-4">
                    <h5 class="footer-title">
                        Alamat
                    </h5>

                    <p>
                        Jl. Bunga Cempaka PSR III No.10,
                        Titi Rantai, Medan Baru,
                        Kota Medan, Sumatera Utara
                    </p>
                </div>
            </div>

            <hr>

            <div class="text-center">
                © 2026 CV Bio Mitra Mandiri
            </div>

        </div>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function showProdukNotice(e) {
            e.preventDefault();

            let timerInterval;

            Swal.fire({
                icon: 'warning',
                title: 'Informasi Peminjaman',
                html: `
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
                confirmButtonText: 'Saya Mengerti',
                confirmButtonColor: '#800000',
                allowOutsideClick: false,
                allowEscapeKey: false,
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
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/produk';
                }
            });
        }
    </script>

</body>

</html>