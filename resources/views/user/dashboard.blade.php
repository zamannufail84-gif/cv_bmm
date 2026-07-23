@extends('user.layout')

@section('content')

<div class="container mt-4">

    <h3>Dashboard Saya</h3>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <!-- PROFIL -->
    <div class="card shadow p-3 mb-4">
        <h5>Profil</h5>

        <p>
            <b>Nama:</b> {{ auth()->user()->name }}
        </p>

        <p>
            <b>Email:</b> {{ auth()->user()->email }}
        </p>
    </div>

    <!-- PENGAJUAN -->
    <div class="card shadow p-3 mb-4">

        <h5>Pengajuan Saya</h5>

        <table class="table table-bordered mt-3">

            <tr>
                <th>No</th>
                <th>Alat</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            @forelse($pengajuan as $p)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $p->alat->nama_alat ?? '-' }}
                </td>

                <td>
                    {{ $p->tgl_pinjam }} s/d {{ $p->tgl_kembali }}
                </td>

                <td>

                    @if($p->status == 'disetujui')

                        <span class="badge bg-success">
                            Disetujui
                        </span>

                    @elseif($p->status == 'ditolak')

                        <span class="badge bg-danger">
                            Ditolak
                        </span>

                    @else

                        <span class="badge bg-warning text-dark">
                            Menunggu
                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="4" class="text-center">
                    Belum ada pengajuan
                </td>
            </tr>

            @endforelse

        </table>
    </div>

    <!-- RIWAYAT -->
    <div class="card shadow p-3">

        <h5>Riwayat Peminjaman</h5>

        <table class="table table-bordered mt-3">

            <tr>
                <th>No</th>
                <th>Alat</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            @forelse($riwayat as $r)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $r->alat->nama_alat ?? '-' }}
                </td>

                <td>
                    {{ $r->tgl_pinjam }} s/d {{ $r->tgl_kembali }}
                </td>

                <td>
                    <span class="badge bg-primary">
                        {{ $r->status }}
                    </span>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="4" class="text-center">
                    Belum ada riwayat
                </td>
            </tr>

            @endforelse

        </table>

    </div>

</div>

@endsection