<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #111;
            margin: 0;
        }

        .kop {
            width: 100%;
            border-bottom: 3px solid #111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop td {
            vertical-align: middle;
        }

        .logo {
            width: 82px;
            height: 82px;
            object-fit: contain;
        }

        .company {
            text-align: center;
        }

        .company h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: .5px;
        }

        .company p {
            margin: 2px 0;
            font-size: 11px;
        }

        .title {
            text-align: center;
            margin: 12px 0 10px;
        }

        .title h2 {
            margin: 0;
            font-size: 16px;
            text-decoration: underline;
        }

        .title p {
            margin: 4px 0 0;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #333;
            padding: 4px;
            vertical-align: top;
        }

        table.data th {
            background: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .signature {
            width: 260px;
            margin-left: auto;
            margin-top: 34px;
            text-align: center;
            font-size: 11px;
        }

        .signature .space {
            height: 64px;
        }
    </style>
</head>
<body>
@php
    $logo = storage_path('app/public/logo/logo-bmm.png');
    $namaBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $periode = 'Semua Periode';

    if ($bulan && $tahun) {
        $periode = ($namaBulan[(int) $bulan] ?? $bulan) . ' ' . $tahun;
    } elseif ($tahun) {
        $periode = 'Tahun ' . $tahun;
    } elseif ($bulan) {
        $periode = 'Bulan ' . ($namaBulan[(int) $bulan] ?? $bulan);
    }
@endphp

<table class="kop">
    <tr>
        <td style="width: 100px;">
            @if(file_exists($logo))
                <img src="{{ $logo }}" class="logo" alt="Logo">
            @endif
        </td>
        <td class="company">
            <h1>CV. BIO MITRA MANDIRI</h1>
            <p>Jl. Bunga Cempaka PSR III No.10, Titi Rantai, Medan Baru, Kota Medan, Sumatera Utara</p>
            <p>Email: biomitramandiri10@gmail.com | WhatsApp: 085762350728</p>
        </td>
        <td style="width: 100px;"></td>
    </tr>
</table>

<div class="title">
    <h2>LAPORAN PEMINJAMAN ALAT MEDIS</h2>
    <p>Periode: {{ $periode }} | Tanggal Cetak: {{ $tanggalCetak }}</p>
</div>

<table class="data">
    <thead>
        <tr>
            <th style="width: 24px;">No</th>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Harga</th>
            <th>Denda Kerusakan</th>
            <th>Denda Telat</th>
            <th>Hari Telat</th>
            <th>Kerusakan</th>
            <th>PPN</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporan as $item)
            @php
                $harga = $item->harga ?? 0;
                $ppn = $item->ppn ?? 0;
                $dendaKerusakan = $item->denda->nominal ?? 0;
                $dendaTelat = $item->denda_telat ?? 0;
                $hariTelat = $item->hari_telat ?? 0;
                $kerusakan = $item->denda->deskripsi ?? '-';
            @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->user->name ?? '-' }}</td>
                <td>{{ $item->alat->nama_alat ?? '-' }}</td>
                <td class="text-center">{{ $item->tgl_pinjam ?? '-' }}</td>
                <td class="text-center">{{ $item->tgl_kembali ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($dendaKerusakan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($dendaTelat, 0, ',', '.') }}</td>
                <td class="text-center">{{ $hariTelat }}</td>
                <td>{{ $kerusakan }}</td>
                <td class="text-right">Rp {{ number_format($ppn, 0, ',', '.') }}</td>
                <td class="text-center">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" class="text-center">Data laporan kosong</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="signature">
    <div>Medan, {{ $tanggalCetak }}</div>
    <div>Penanggung Jawab</div>
    <div class="space"></div>
    <div><strong><u>{{ $penanggungJawab }}</u></strong></div>
</div>
</body>
</html>