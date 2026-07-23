@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <h3 class="fw-bold mb-4">
        Peminjaman Aktif
    </h3>
    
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

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle text-center">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Status</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Perpanjangan</th>
                            <th>Harga</th>
                            <th>Foto Diproses</th>
                            <th>Foto Dipinjam</th>
                            <th>Foto Pengecekan</th>
                            <th>Foto Pengembalian</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $d)

                    @php

                        $fotoProses = $d->foto_proses ? route('gambar.peminjaman', [$d->id, 'proses']) : null;
                        $fotoDipinjam = $d->foto_dipinjam ? route('gambar.peminjaman', [$d->id, 'dipinjam']) : null;

                        // FOTO PENGECEKAN (fallback ke foto denda kalau peminjaman sendiri kosong)
                        if ($d->foto_pengecekan) {
                            $fotoPengecekan = route('gambar.peminjaman', [$d->id, 'pengecekan']);
                        } elseif (optional($d->denda)->foto) {
                            $fotoPengecekan = route('gambar.denda', $d->denda->id);
                        } else {
                            $fotoPengecekan = null;
                        }

                        $fotoPengembalian = $d->foto_pengembalian ? route('gambar.peminjaman', [$d->id, 'pengembalian']) : null;

                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $d->user->name ?? '-' }}</td>

                        <td>{{ $d->alat->nama_alat ?? '-' }}</td>

                        <td>
                            @if($d->status == 'diproses')
                                <span class="badge bg-warning">Diproses</span>
                            @elseif($d->status == 'dipinjam')
                                <span class="badge bg-primary">Dipinjam</span>
                            @elseif($d->status == 'menunggu_konfirmasi_mekanik')
                                <span class="badge bg-info">Menunggu Konfirmasi</span>
                            @elseif($d->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($d->status == 'dikonfirmasi_mekanik')
                                <span class="badge bg-dark">Dikonfirmasi Mekanik</span>
                            @else
                                <span class="badge bg-secondary">{{ $d->status }}</span>
                            @endif
                        </td>

                        <td>{{ $d->tgl_pinjam }}</td>

                        <td>
                            {{ $d->tgl_kembali }}
                            @if($d->sudah_telat)
                                <br><span class="badge bg-danger">Telat</span>
                            @endif
                        </td>

                        <td>
                            @if($d->status_perpanjangan == 'diajukan')
                                <div class="mb-1">
                                    Minta jadi:<br>
                                    <strong>{{ $d->tgl_kembali_baru }}</strong>
                                </div>

                                @if($d->alasan_perpanjangan)
                                    <div class="small text-muted mb-1">"{{ $d->alasan_perpanjangan }}"</div>
                                @endif

                                <form action="{{ route('admin.perpanjangan.setuju', $d->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Setuju</button>
                                </form>
                                <form action="{{ route('admin.perpanjangan.tolak', $d->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @elseif($d->status_perpanjangan == 'disetujui')
                                <span class="badge bg-success">Sudah diperpanjang ({{ $d->jumlah_perpanjangan }}x)</span>
                            @elseif($d->status_perpanjangan == 'ditolak')
                                <span class="badge bg-secondary">Ditolak</span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <strong>
                                Rp {{ number_format($d->harga ?? 0, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            @if($fotoProses)
                                <a href="{{ $fotoProses }}" target="_blank">
                                    <img src="{{ $fotoProses }}" width="80" height="80"
                                         class="rounded border shadow-sm"
                                         style="object-fit: cover;">
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($fotoDipinjam)
                                <a href="{{ $fotoDipinjam }}" target="_blank">
                                    <img src="{{ $fotoDipinjam }}" width="80" height="80"
                                         class="rounded border shadow-sm"
                                         style="object-fit: cover;">
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($fotoPengecekan)
                                <a href="{{ $fotoPengecekan }}" target="_blank">
                                    <img src="{{ $fotoPengecekan }}" width="80" height="80"
                                         class="rounded border shadow-sm"
                                         style="object-fit: cover;">
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($fotoPengembalian)
                                <a href="{{ $fotoPengembalian }}" target="_blank">
                                    <img src="{{ $fotoPengembalian }}" width="80" height="80"
                                         class="rounded border shadow-sm"
                                         style="object-fit: cover;">
                                </a>
                            @else
                                -
                            @endif
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">
                            Tidak ada peminjaman aktif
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