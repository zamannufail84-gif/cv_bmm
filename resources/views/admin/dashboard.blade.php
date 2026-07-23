@extends('admin.layout')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">

        <h2 class="fw-bold mb-1">
            Dashboard Admin
        </h2>

        <p class="text-muted mb-0">
            Selamat datang,
            <strong>{{ auth()->user()->name }}</strong>
        </p>

    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card shadow border-0 bg-primary text-white h-100">

                <div class="card-body">

                    <h6 class="mb-2">
                        Total Alat
                    </h6>

                    <h2 class="mb-0">
                        {{ $totalAlat ?? 0 }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 bg-success text-white h-100">

                <div class="card-body">

                    <h6 class="mb-2">
                        Total User
                    </h6>

                    <h2 class="mb-0">
                        {{ $totalUser ?? 0 }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 bg-warning text-dark h-100">

                <div class="card-body">

                    <h6 class="mb-2">
                        Total Peminjaman
                    </h6>

                    <h2 class="mb-0">
                        {{ $totalPeminjaman ?? 0 }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 bg-danger text-white h-100">

                <div class="card-body">

                    <h6 class="mb-2">
                        Peminjaman Aktif
                    </h6>

                    <h2 class="mb-0">
                        {{ $dipinjam ?? 0 }}
                    </h2>

                </div>

            </div>

        </div>

    </div>

    {{-- MENU --}}
    <div class="row g-4">

        <div class="col-md-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">
                        Kelola Alat Medis
                    </h5>

                    <p class="text-muted">
                        Tambah, edit, dan hapus data alat medis.
                    </p>

                    <a href="/alat" class="btn btn-primary">
                        Kelola Alat
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">
                        Data User
                    </h5>

                    <p class="text-muted">
                        Kelola akun pengguna dan role user.
                    </p>

                    <a href="/admin/users" class="btn btn-success">
                        Kelola User
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">
                        Peminjaman Aktif
                    </h5>

                    <p class="text-muted">
                        Lihat data peminjaman yang sedang berjalan.
                    </p>

                    <a href="/admin/peminjaman-aktif" class="btn btn-warning text-dark">
                        Lihat Peminjaman
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">
                        Laporan
                    </h5>

                    <p class="text-muted">
                        Lihat dan export laporan peminjaman.
                    </p>

                    <a href="{{ route('laporan.index') }}" class="btn btn-dark">
                        Lihat Laporan
                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- AKTIVITAS --}}
    <div class="card shadow border-0 mt-5">

        <div class="card-header bg-dark text-white">

            Aktivitas Peminjaman Terbaru

        </div>

        <div class="card-body">

            @forelse($latestPeminjaman as $item)

                <div class="border-bottom pb-2 mb-2">

                    <b>{{ $item->user->name ?? '-' }}</b>
                    meminjam

                    <b>{{ $item->alat->nama_alat ?? '-' }}</b>

                    <br>

                    <small class="text-muted">
                        Status:
                        <span class="badge bg-secondary">
                            {{ $item->status ?? '-' }}
                        </span>
                    </small>

                </div>

            @empty

                <p class="text-muted mb-0">
                    Belum ada aktivitas peminjaman.
                </p>

            @endforelse

        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="alert alert-info mt-4 shadow-sm">

        Sistem Informasi Peminjaman Alat Medis
        <strong>CV Bio Mitra Mandiri</strong>

    </div>

</div>

@endsection