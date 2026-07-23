@extends('mekanik.layout')

@section('content')

<style>
    body {
        overflow-x: hidden;
    }

    .dashboard-wrapper {
        width: 100%;
        max-width: 100%;
        margin: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    .dashboard-wrapper * {
        box-sizing: border-box;
    }

    .dashboard-wrapper .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .dashboard-wrapper [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        min-width: 0;
    }

    .dashboard-wrapper .card {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .dashboard-wrapper small,
    .dashboard-wrapper p,
    .dashboard-wrapper h6 {
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .stat-card {
        min-height: 115px;
    }

    .quick-card {
        min-height: 150px;
    }

    .info-card {
        min-height: 110px;
    }

    @media (max-width: 768px) and (orientation: portrait) {
        .dashboard-wrapper .row {
            margin-left: -5px;
            margin-right: -5px;
        }

        .dashboard-wrapper [class*="col-"] {
            padding-left: 5px;
            padding-right: 5px;
        }

        .dashboard-title {
            font-size: 21px;
        }

        .stat-card {
            min-height: 105px;
        }

        .stat-card h3 {
            font-size: 24px;
        }

        .stat-card h6,
        .stat-card small {
            font-size: 12px;
        }

        .quick-card {
            min-height: auto;
        }

        .quick-card .btn {
            width: 100%;
        }

        .info-card {
            min-height: auto;
        }
    }
</style>

<div class="container-fluid px-3">

    <div class="dashboard-wrapper">

        {{-- HEADER --}}
        <div class="mb-3">
            <h4 class="fw-bold mb-1 dashboard-title">
                Dashboard Mekanik
            </h4>

            <p class="text-muted mb-0 small">
                Selamat datang,
                {{ auth()->user()->name }}
            </p>
        </div>

        {{-- STATISTIK --}}
        <div class="row g-2 mb-3">

            <div class="col-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3 bg-primary text-white stat-card">
                    <div class="card-body py-3 px-3">
                        <h6 class="mb-1 small">
                            Peminjaman Aktif
                        </h6>

                        <h3 class="fw-bold mb-1">
                            {{ $dipinjam ?? 0 }}
                        </h3>

                        <small>
                            Alat dipinjam
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3 bg-warning text-dark stat-card">
                    <div class="card-body py-3 px-3">
                        <h6 class="mb-1 small">
                            Diproses
                        </h6>

                        <h3 class="fw-bold mb-1">
                            {{ $diproses ?? 0 }}
                        </h3>

                        <small>
                            Menunggu cek
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3 bg-success text-white stat-card">
                    <div class="card-body py-3 px-3">
                        <h6 class="mb-1 small">
                            Selesai
                        </h6>

                        <h3 class="fw-bold mb-1">
                            {{ $selesai ?? 0 }}
                        </h3>

                        <small>
                            Pengembalian selesai
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3 bg-danger text-white stat-card">
                    <div class="card-body py-3 px-3">
                        <h6 class="mb-1 small">
                            Kerusakan
                        </h6>

                        <h3 class="fw-bold mb-1">
                            {{ $bermasalah ?? 0 }}
                        </h3>

                        <small>
                            Alat bermasalah
                        </small>
                    </div>
                </div>
            </div>

        </div>

        {{-- QUICK MENU --}}
        <div class="row g-2 mb-3">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100 quick-card">
                    <div class="card-body py-3 px-3 d-flex flex-column">

                        <h6 class="fw-bold mb-2">
                            Data Peminjaman
                        </h6>

                        <p class="text-muted small mb-3">
                            Lihat seluruh data alat yang sedang dipinjam user.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ url('/mekanik/peminjaman') }}"
                               class="btn btn-primary btn-sm rounded-3">
                                Buka Menu
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100 quick-card">
                    <div class="card-body py-3 px-3 d-flex flex-column">

                        <h6 class="fw-bold mb-2">
                            Pengembalian
                        </h6>

                        <p class="text-muted small mb-3">
                            Kelola pengecekan dan konfirmasi pengembalian alat.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ url('/mekanik/pengembalian') }}"
                               class="btn btn-warning btn-sm rounded-3">
                                Kelola Data
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100 quick-card">
                    <div class="card-body py-3 px-3 d-flex flex-column">

                        <h6 class="fw-bold mb-2">
                            Riwayat Pemeriksaan
                        </h6>

                        <p class="text-muted small mb-3">
                            Lihat data peminjaman yang sudah selesai diperiksa.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ url('/mekanik/riwayat') }}"
                               class="btn btn-success btn-sm rounded-3">
                                Lihat Riwayat
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- INFORMASI PEMERIKSAAN --}}
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body py-3 px-3">

                <h6 class="fw-bold mb-3">
                    Informasi Pemeriksaan
                </h6>

                <div class="row g-2">

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100 info-card">
                            <h6 class="small mb-1">
                                Total Aktivitas
                            </h6>

                            <h4 class="fw-bold text-primary mb-1">
                                {{ ($diproses ?? 0) + ($dipinjam ?? 0) + ($selesai ?? 0) }}
                            </h4>

                            <small class="text-muted">
                                Total data peminjaman
                            </small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100 info-card">
                            <h6 class="small mb-1">
                                Pengembalian Diajukan
                            </h6>

                            <h4 class="fw-bold text-warning mb-1">
                                {{ $pengembalianDiajukan ?? 0 }}
                            </h4>

                            <small class="text-muted">
                                Menunggu konfirmasi mekanik
                            </small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100 info-card">
                            <h6 class="small mb-1">
                                Jumlah Stok Alat
                            </h6>

                            <h4 class="fw-bold text-success mb-1">
                                {{ $totalAlat ?? 0 }}
                            </h4>

                            <small class="text-muted">
                                Total stok alat tersedia di sistem
                            </small>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection