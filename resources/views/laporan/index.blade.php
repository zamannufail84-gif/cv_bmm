@extends('admin.layout')

@section('content')
    
@error('penanggung_jawab')
    <div class="alert alert-danger">
        {{ $message }}
    </div>
@enderror

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">
            Laporan Peminjaman
        </h3>

        <a href="{{ route('laporan.alat-rusak') }}" class="btn btn-outline-danger">
            Laporan Alat Rusak
        </a>

    </div>

    {{-- FILTER + EXPORT (1 CARD) --}}
    <div class="card shadow-sm mb-3 border-0">
        <div class="card-body">
            <div class="row g-3">

                {{-- KOLOM KIRI: FILTER BULAN/TAHUN --}}
                <div class="col-md-6 border-end">

                    <form method="GET" class="row g-2 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label">Bulan</label>
                            <select name="bulan" class="form-select">
                                <option value="">Semua</option>
                                @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0,0,0,$i,1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-select">
                                <option value="">Semua</option>
                                @for($i=2023; $i<=date('Y'); $i++)
                                    <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-1">
                            <button class="btn btn-primary w-100">Filter</button>
                        </div>

                        <div class="col-12">
                            <a href="/laporan" class="btn btn-secondary btn-sm">
                                Reset
                            </a>
                        </div>

                    </form>

                </div>

                {{-- KOLOM KANAN: PENANGGUNG JAWAB + EXPORT --}}
                <div class="col-md-6">

                    <form id="form-export-laporan" method="GET">
                        <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                        <input type="hidden" name="tahun" value="{{ request('tahun') }}">

                        <label class="form-label small mb-1">Nama Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control form-control-sm mb-2"
                            placeholder="Penanggung Jawab" required>

                        <div class="d-flex gap-2">
                            <button type="submit" formaction="{{ route('laporan.export') }}" class="btn btn-success w-100">
                                Export Excel
                            </button>

                            <button type="submit" formaction="{{ route('laporan.export-pdf') }}" formtarget="_blank" class="btn btn-danger w-100">
                                Export PDF
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark text-center">

                        <tr>

                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Harga</th>
                            <th>Denda Kerusakan</th>
                            <th>Denda Telat</th>
                            <th>Hari Telat</th>
                            <th>Kerusakan</th>
                            <th>Bukti Foto</th>
                            <th>Total</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse ($laporan as $item)

                    @php

                        $harga = $item->harga ?? 0;

                        $dendaKerusakan = $item->denda->nominal ?? 0;

                        $dendaTelat = $item->denda_telat ?? 0;

                        $total = $harga + $dendaKerusakan + $dendaTelat;

                        // FOTO
                        if ($item->foto_pengecekan) {
                            $urlFoto = route('gambar.peminjaman', [$item->id, 'pengecekan']);
                        } elseif (optional($item->denda)->foto) {
                            $urlFoto = route('gambar.denda', $item->denda->id);
                        } else {
                            $urlFoto = null;
                        }

                    @endphp

                    <tr class="text-center">

                        {{-- NO --}}
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        {{-- PEMINJAM --}}
                        <td class="text-start">
                            {{ $item->user->name ?? '-' }}
                        </td>

                        {{-- ALAT --}}
                        <td>
                            {{ $item->alat->nama_alat ?? '-' }}
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            {{ $item->tgl_pinjam }}
                        </td>

                        <td>
                            {{ $item->tgl_kembali }}
                        </td>

                        {{-- HARGA --}}
                        <td>

                            <span class="fw-bold text-dark">

                                Rp {{ number_format($harga, 0, ',', '.') }}

                            </span>

                        </td>

                        {{-- DENDA KERUSAKAN --}}
                        <td>

                            @if($dendaKerusakan > 0)

                                <span class="text-danger fw-bold">

                                    Rp {{ number_format($dendaKerusakan, 0, ',', '.') }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- DENDA TELAT --}}
                        <td>

                            @if($dendaTelat > 0)

                                <span class="text-warning fw-bold">

                                    Rp {{ number_format($dendaTelat, 0, ',', '.') }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- HARI TELAT --}}
                        <td>

                            @if($item->hari_telat > 0)

                                <span class="badge bg-danger">

                                    {{ $item->hari_telat }} Hari

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- KERUSAKAN --}}
                        <td class="text-start">

                            @if($item->denda)

                                <div>

                                    <b>Kondisi:</b>

                                    {{ ucfirst(str_replace('_',' ',$item->denda->kondisi)) }}

                                </div>

                                <small class="text-danger">

                                    {{ $item->denda->deskripsi }}

                                </small>

                            @else

                                -

                            @endif

                        </td>

                        {{-- FOTO --}}
                        <td>

                            @if($urlFoto)

                                <a href="{{ $urlFoto }}"
                                   target="_blank">

                                    <img
                                        src="{{ $urlFoto }}"
                                        width="90"
                                        height="90"
                                        class="rounded shadow-sm border"
                                        style="object-fit: cover;"
                                    >

                                </a>

                            @else

                                <span class="text-muted">
                                    Tidak Ada
                                </span>

                            @endif

                        </td>

                        {{-- TOTAL --}}
                        <td>

                            <span class="fw-bold">

                                Rp {{ number_format($total, 0, ',', '.') }}

                            </span>

                        </td>

                        {{-- STATUS --}}
                        <td>

                            @if($item->status == 'diperiksa')

                                <span class="badge bg-info">
                                    Diperiksa
                                </span>

                            @elseif($item->status == 'bermasalah')

                                <span class="badge bg-danger">
                                    Bermasalah
                                </span>

                            @elseif($item->status == 'selesai')

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @elseif($item->status == 'dikembalikan')

                                <span class="badge bg-primary">
                                    Dikembalikan
                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    {{ ucfirst($item->status) }}

                                </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="13"
                            class="text-center text-muted py-4">

                            Data laporan kosong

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