@extends('mekanik.layout')

@section('content')

<div class="container-fluid">

    <style>
        .table-alat-rusak {
            font-size: 12px;
        }

        .table-alat-rusak th,
        .table-alat-rusak td {
            padding: 8px 6px;
            vertical-align: middle;
        }

        .table-alat-rusak .badge {
            font-size: 11px;
        }

        .table-alat-rusak .form-select,
        .table-alat-rusak .btn {
            font-size: 11px;
        }

        .table-alat-rusak img {
            width: 55px;
            height: 55px;
            object-fit: cover;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">
                Data Alat Rusak
            </h3>

            <p class="text-muted mb-0">
                Kelola alat rusak, perbaikan, dan pengembalian stok alat.
            </p>
        </div>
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
                <table class="table table-hover align-middle text-center table-alat-rusak">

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
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $d)

                        @php
                            $foto = $d->foto ? route('gambar.denda', $d->id) : null;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $d->pengajuan->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $d->pengajuan->alat->nama_alat ?? '-' }}
                            </td>

                            <td>
                                @if($d->kondisi == 'rusak_ringan')
                                    <span class="badge bg-warning text-dark">
                                        Rusak Ringan
                                    </span>
                                @elseif($d->kondisi == 'rusak_berat')
                                    <span class="badge bg-danger">
                                        Rusak Berat
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $d->kondisi ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $d->deskripsi ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($d->nominal ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($d->status_validasi == 'rusak' || $d->status_validasi == 'pending')
                                    <span class="badge bg-danger">
                                        Rusak
                                    </span>
                                @elseif($d->status_validasi == 'perbaikan')
                                    <span class="badge bg-warning text-dark">
                                        Perbaikan
                                    </span>
                                @elseif($d->status_validasi == 'selesai')
                                    <span class="badge bg-success">
                                        Selesai
                                    </span>
                                @elseif($d->status_validasi == 'disetujui')
                                    <span class="badge bg-success">
                                        Disetujui Admin
                                    </span>
                                @elseif($d->status_validasi == 'ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak Admin
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $d->status_validasi ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($foto)
                                    <a href="{{ $foto }}" target="_blank">
                                        <img 
                                            src="{{ $foto }}"
                                            class="rounded border shadow-sm"
                                            alt="Foto Kerusakan"
                                        >
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($d->status_validasi != 'selesai')

                                    <form action="{{ route('mekanik.alat-rusak.update', $d->id) }}"
                                          method="POST">
                                        @csrf

                                        <div class="d-flex gap-1 justify-content-center">

                                            <select name="status_perbaikan"
                                                    class="form-select form-select-sm">

                                                <option value="rusak"
                                                    {{ $d->status_validasi == 'rusak' || $d->status_validasi == 'pending' ? 'selected' : '' }}>
                                                    Rusak
                                                </option>

                                                <option value="perbaikan"
                                                    {{ $d->status_validasi == 'perbaikan' ? 'selected' : '' }}>
                                                    Perbaikan
                                                </option>

                                                <option value="selesai"
                                                    {{ $d->status_validasi == 'selesai' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>

                                            </select>

                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Simpan
                                            </button>

                                        </div>
                                    </form>

                                @else
                                    <span class="text-success fw-bold d-block mb-1">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>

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