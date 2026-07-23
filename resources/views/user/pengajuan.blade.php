@extends('user.layout')

@section('content')

<div class="container">
    <h4>Pengajuan Saya</h4>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuan as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $p->alat->nama_alat ?? '-' }}</td>

                    <td>{{ $p->tgl_pinjam }}</td>
                    <td>{{ $p->tgl_kembali }}</td>

                    <td>
                        @if($p->status == 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>

                        @elseif($p->status == 'diproses')
                            <span class="badge bg-primary">Diproses</span>

                        @elseif($p->status == 'disetujui')
                            <span class="badge bg-success">Disetujui</span>

                        @elseif($p->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada pengajuan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection