@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Laporan Alat Rusak</h3>

        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali ke Laporan Peminjaman
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card shadow-sm mb-3 border-0">
        <div class="card-body">

            <form method="GET" class="row g-2 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua</option>
                        @for($i = 2023; $i <= date('Y'); $i++)
                            <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('laporan.alat-rusak') }}" class="btn btn-secondary w-100">
                        Reset (1 Bulan Terakhir)
                    </a>
                </div>

            </form>

        </div>
    </div>

    <p class="text-muted">
        Menampilkan data untuk periode: <strong>{{ $periode }}</strong>
    </p>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Dilaporkan</th>
                            <th>Nama Alat</th>
                            <th>Peminjam</th>
                            <th>Kondisi</th>
                            <th>Deskripsi Kerusakan</th>
                            <th>Nominal Denda</th>
                            <th>Status Perbaikan</th>
                            <th>Ditangani Mekanik</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->created_at->format('d/m/Y') }}</td>
                            <td>{{ $d->peminjaman->alat->nama_alat ?? '-' }}</td>
                            <td>{{ $d->peminjaman->user->name ?? '-' }}</td>
                            <td>
                                @if($d->kondisi == 'rusak_ringan')
                                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                @elseif($d->kondisi == 'rusak_berat')
                                    <span class="badge bg-danger">Rusak Berat</span>
                                @else
                                    <span class="badge bg-secondary">{{ $d->kondisi }}</span>
                                @endif
                            </td>
                            <td class="text-start">{{ $d->deskripsi ?? '-' }}</td>
                            <td>Rp {{ number_format($d->nominal ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if($d->status_validasi == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($d->status_validasi == 'perbaikan')
                                    <span class="badge bg-warning text-dark">Perbaikan</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($d->status_validasi ?? 'Rusak') }}</span>
                                @endif
                            </td>
                            <td>{{ $d->mekanik->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-muted py-4">
                                Tidak ada alat rusak pada periode ini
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
