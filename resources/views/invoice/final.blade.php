<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Peminjaman</title>
    <style>
        @page {
            margin: 100px 30px 60px 30px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #000;
        }

        header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 90px;
        }

        .kop-surat {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
        }

        .kop-surat table {
            width: 100%;
        }

        .kop-surat .nama-perusahaan {
            font-size: 19px;
            font-weight: bold;
            margin: 0;
        }

        .kop-surat .tagline {
            font-size: 10px;
            margin: 2px 0 0 0;
        }

        .kop-surat .kontak {
            font-size: 9px;
            text-align: right;
            line-height: 1.5;
        }

        footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
            height: 40px;
            font-size: 8px;
            text-align: center;
            color: #555;
            border-top: 1px solid #999;
            padding-top: 4px;
        }

        .judul-invoice {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 18px;
        }

        .judul-invoice h2 {
            margin: 0;
            font-size: 15px;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .judul-invoice p {
            margin: 3px 0 0 0;
            font-size: 10.5px;
            color: #444;
        }

        table.info {
            width: 100%;
            margin-bottom: 18px;
        }

        table.info td {
            padding: 2px 0;
            font-size: 11px;
            vertical-align: top;
        }

        table.info td.label {
            width: 110px;
        }

        table.rincian {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.rincian th,
        table.rincian td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 11px;
        }

        table.rincian th {
            background-color: #e9e9e9;
            text-align: left;
        }

        table.rincian td.right {
            text-align: right;
            width: 160px;
        }

        table.rincian tr.total td {
            font-weight: bold;
            font-size: 13px;
            background-color: #f5f5f5;
        }

        .catatan-kerusakan {
            font-size: 10.5px;
            color: #444;
            margin: 8px 0 20px 0;
            padding: 6px 8px;
            border-left: 3px solid #c00;
            background-color: #fff6f6;
        }

        .ttd {
            width: 100%;
            margin-top: 35px;
        }

        .ttd table {
            width: 100%;
        }

        .ttd .kotak-ttd {
            width: 45%;
            text-align: center;
            font-size: 11px;
        }

        .ttd .spasi-ttd {
            height: 60px;
        }

        .ttd .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .status-lunas {
            display: inline-block;
            border: 2px solid #1a7a1a;
            color: #1a7a1a;
            font-weight: bold;
            padding: 4px 14px;
            font-size: 13px;
            letter-spacing: 2px;
            transform: rotate(-6deg);
            float: right;
            margin-top: -10px;
        }
    </style>
</head>
<body>

    <header>
        <div class="kop-surat">
            <table>
                <tr>
                    <td style="width: 65%;">
                        <p class="nama-perusahaan">CV. BIO MITRA MANDIRI</p>
                        <p class="tagline">Penyedia Alat Medis Berkualitas &amp; Layanan Profesional</p>
                    </td>
                    <td class="kontak" style="width: 35%;">
                        Jl. Bunga Cempaka PSR III No.10, Titi Rantai,<br>
                        Medan Baru, Kota Medan, Sumatera Utara<br>
                        Telp/WA: 085762350728<br>
                        Email: biomitramandiri10@gmail.com
                    </td>
                </tr>
            </table>
        </div>
    </header>

    <footer>
        Invoice ini dicetak otomatis oleh Sistem Peminjaman Alat CV. Bio Mitra Mandiri — {{ now()->format('d/m/Y H:i') }}
    </footer>

    <div class="judul-invoice">
        <h2>INVOICE PEMINJAMAN ALAT</h2>
        <p>No. Invoice: INV/{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}/{{ now()->format('Y') }}</p>
    </div>

    <span class="status-lunas">LUNAS</span>

    <table class="info">
        <tr>
            <td class="label">Nama Peminjam</td>
            <td>: {{ $peminjaman->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nama Alat</td>
            <td>: {{ $peminjaman->alat->nama_alat ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td>: {{ date('d-m-Y', strtotime($peminjaman->tgl_pinjam)) }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Kembali</td>
            <td>: {{ date('d-m-Y', strtotime($peminjaman->tgl_kembali)) }}</td>
        </tr>
    </table>

    <table class="rincian">
        <thead>
            <tr>
                <th>Rincian</th>
                <th style="text-align:right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Harga Sewa</td>
                <td class="right">Rp {{ number_format($harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>PPN 11%</td>
                <td class="right">Rp {{ number_format($ppn, 0, ',', '.') }}</td>
            </tr>

            @if($hariTelat > 0)
            <tr>
                <td>Terlambat</td>
                <td class="right">{{ $hariTelat }} hari</td>
            </tr>
            <tr>
                <td>Denda Telat</td>
                <td class="right">Rp {{ number_format($dendaTelat, 0, ',', '.') }}</td>
            </tr>
            @endif

            @if($dendaKerusakan > 0)
            <tr>
                <td>Denda Kerusakan</td>
                <td class="right">Rp {{ number_format($dendaKerusakan, 0, ',', '.') }}</td>
            </tr>
            @endif

            <tr class="total">
                <td>Total Pembayaran</td>
                <td class="right">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    @if($dendaKerusakan > 0 && !empty($kerusakan) && $kerusakan != '-')
    <div class="catatan-kerusakan">
        <strong>Catatan Kerusakan:</strong> {{ $kerusakan }}
    </div>
    @endif

    <div class="ttd">
        <table>
            <tr>
                <td class="kotak-ttd">
                    Medan, {{ now()->translatedFormat('d F Y') }}<br>
                    Dicetak oleh,
                    <div class="spasi-ttd"></div>
                    <span class="nama-ttd">{{ $dicetakOleh }}</span><br>
                    Mekanik
                </td>
                <td class="kotak-ttd">
                    Mengetahui,
                    <div class="spasi-ttd"></div>
                    <span class="nama-ttd">{{ $penanggungJawab }}</span><br>
                    Penanggung Jawab
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
