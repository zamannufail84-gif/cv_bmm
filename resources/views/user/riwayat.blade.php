@extends('user.layout')

@section('content')

<div class="container">

    <h4 class="mb-4">Riwayat Peminjaman</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Harga</th>
                            <th>Denda Kerusakan</th>
                            <th>Denda Telat</th>
                            <th>Hari Telat</th>
                            <th>Kerusakan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($riwayat as $r)

                    @php

                        $harga = $r->harga ?? 0;

                        $dendaKerusakan = $r->denda->nominal ?? 0;

                        $dendaTelat = $r->denda_telat ?? 0;

                        $hariTelat = $r->hari_telat ?? 0;

                        $total = $harga + $dendaKerusakan + $dendaTelat;

                    @endphp

                    <tr class="text-center">

                        {{-- NO --}}
                        <td>{{ $loop->iteration }}</td>

                        {{-- NAMA ALAT --}}
                        <td>
                            {{ $r->alat->nama_alat ?? '-' }}
                        </td>

                        {{-- TGL PINJAM --}}
                        <td>
                            {{ $r->tgl_pinjam }}
                        </td>

                        {{-- TGL KEMBALI --}}
                        <td>
                            {{ $r->tgl_kembali }}
                        </td>

                        {{-- HARGA --}}
                        <td>
                            <span class="fw-bold">
                                Rp {{ number_format($harga,0,',','.') }}
                            </span>
                        </td>

                        {{-- DENDA KERUSAKAN --}}
                        <td>

                            @if($dendaKerusakan > 0)

                                <span class="text-danger fw-bold">
                                    Rp {{ number_format($dendaKerusakan,0,',','.') }}
                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- DENDA TELAT --}}
                        <td>

                            @if($dendaTelat > 0)

                                <span class="text-warning fw-bold">
                                    Rp {{ number_format($dendaTelat,0,',','.') }}
                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- HARI TELAT --}}
                        <td>

                            @if($hariTelat > 0)

                                <span class="badge bg-danger">
                                    {{ $hariTelat }} Hari
                                </span>

                            @else

                                -

                            @endif

                        </td>

                        {{-- KERUSAKAN --}}
                        <td class="text-start">

                            @if($r->denda)

                                <div>
                                    <b>Kondisi:</b>
                                    {{ ucfirst(str_replace('_',' ',$r->denda->kondisi)) }}
                                </div>

                                <small class="text-danger">
                                    {{ $r->denda->deskripsi }}
                                </small>

                            @else

                                -

                            @endif

                        </td>

                        {{-- TOTAL --}}
                        <td>

                            <span class="fw-bold text-dark">
                                Rp {{ number_format($total,0,',','.') }}
                            </span>

                        </td>

                        {{-- STATUS --}}
                        <td>

                            <span class="badge bg-success">
                                {{ ucfirst($r->status) }}
                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">
                            Belum ada riwayat peminjaman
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