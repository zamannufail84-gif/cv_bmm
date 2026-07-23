@extends('mekanik.layout')

@section('content')

<style>
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }

    h3 {
        font-size: 21px;
    }

    p {
        font-size: 13px;
    }

    .card-body {
        padding: 12px;
    }

    .table {
        font-size: 13px;
        margin-bottom: 0;
    }

    .table th,
    .table td {
        padding: 8px 10px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .badge {
        font-size: 11px;
        padding: 5px 8px;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3 class="fw-bold">
                Riwayat Peminjaman
            </h3>

            <p class="text-muted mb-0">
                Data peminjaman yang sudah selesai diperiksa
            </p>
        </div>

    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Kerusakan</th>
                            <th>Denda Kerusakan</th>
                            <th>Status</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $d)

                    <tr class="text-center">

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $d->user->name ?? '-' }}</td>

                        <td>{{ $d->alat->nama_alat ?? '-' }}</td>

                        <td>
                            {{ $d->denda->deskripsi ?? 'Baik' }}
                        </td>

                        <td>
                            Rp {{ number_format($d->denda->nominal ?? 0, 0, ',', '.') }}
                        </td>

                        <td>

                            @if($d->status == 'selesai')
                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @elseif($d->status == 'bermasalah')
                                <span class="badge bg-danger">
                                    Bermasalah
                                </span>

                            @elseif($d->status == 'menunggu_update_selesai')
                                <span class="badge bg-warning text-dark">
                                    Menunggu Update Selesai
                                </span>

                            @else
                                <span class="badge bg-primary">
                                    Dikonfirmasi
                                </span>
                            @endif

                        </td>

                        <td>
                            {{ $d->tgl_pinjam ? date('d-m-Y', strtotime($d->tgl_pinjam)) : '-' }}
                        </td>

                        <td>
                            {{ $d->tgl_kembali ? date('d-m-Y', strtotime($d->tgl_kembali)) : '-' }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data riwayat
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection