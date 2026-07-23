@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Monitoring Alat Rusak</h3>
        <p class="text-muted mb-0">
            Data alat rusak berdasarkan hasil pemeriksaan mekanik.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Nama Alat</th>
                            <th>Kondisi</th>
                            <th>Kerusakan</th>
                            <th>Denda</th>
                            <th>Status Perbaikan</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $d)

                        @php
                            $foto = $d->foto ? route('gambar.denda', $d->id) : null;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $d->peminjaman->user->name ?? '-' }}</td>

                            <td>{{ $d->peminjaman->alat->nama_alat ?? '-' }}</td>

                            <td>
                                @if($d->kondisi == 'rusak_ringan')
                                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                @elseif($d->kondisi == 'rusak_berat')
                                    <span class="badge bg-danger">Rusak Berat</span>
                                @else
                                    <span class="badge bg-secondary">{{ $d->kondisi }}</span>
                                @endif
                            </td>

                            <td>{{ $d->deskripsi ?? '-' }}</td>

                            <td>
                                <div class="mb-1">
                                    <small class="text-muted d-block">Usulan Mekanik:</small>
                                    Rp {{ number_format($d->nominal_mekanik ?? 0, 0, ',', '.') }}
                                </div>

                                @if($d->divalidasi_admin)
                                    <div>
                                        <small class="text-muted d-block">Denda Final:</small>
                                        <strong>Rp {{ number_format($d->nominal ?? 0, 0, ',', '.') }}</strong>
                                    </div>
                                @else
                                    <span class="text-muted">Menunggu validasi admin</span>
                                @endif
                            </td>

                            <td>
                                @if($d->status_validasi == 'rusak' || $d->status_validasi == 'pending')
                                    <span class="badge bg-danger">Rusak</span>
                                @elseif($d->status_validasi == 'perbaikan')
                                    <span class="badge bg-warning text-dark">Perbaikan</span>
                                @elseif($d->status_validasi == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $d->status_validasi }}</span>
                                @endif
                            </td>

                            <td>
                                @if($foto)
                                    <a href="{{ $foto }}" target="_blank">
                                        <img src="{{ $foto }}"
                                             width="70"
                                             height="70"
                                             class="rounded border shadow-sm"
                                             style="object-fit: cover;">
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($d->divalidasi_admin)

                                    <span class="badge bg-success">
                                        Divalidasi ({{ $d->divalidasiOleh->name ?? '-' }})
                                    </span>

                                @else

                                    <div class="d-flex flex-column gap-1">

                                        <form action="{{ route('admin.alat-rusak.aksi', $d->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="setuju">
                                            <button class="btn btn-success btn-sm w-100"
                                                    onclick="return confirm('Setujui denda Rp {{ number_format($d->nominal_mekanik ?? 0, 0, ',', '.') }} dari mekanik?');">
                                                Setuju
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalRevisi{{ $d->id }}">
                                            Tidak Setuju
                                        </button>

                                    </div>

                                @endif
                            </td>
                        </tr>
					<div class="modal fade" id="modalRevisi{{ $d->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('admin.alat-rusak.aksi', $d->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="aksi" value="revisi">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Ubah Harga Denda</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <p class="text-muted">
                                            Usulan mekanik: Rp {{ number_format($d->nominal_mekanik ?? 0, 0, ',', '.') }}
                                        </p>

                                        <label class="form-label">Nominal Denda Baru</label>
                                        <input type="number" name="nominal" class="form-control" min="0" required>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-maroon">Simpan & Kirim Notifikasi</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                    @empty

                        <tr>
                            <td colspan="9" class="text-muted py-4">
                                Belum ada data alat rusak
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