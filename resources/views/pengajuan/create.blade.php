@extends('layouts.app')

@section('content')

<div class="container">
    <h4>Form Pengajuan Peminjaman</h4>

    <form action="/pengajuan" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ALAT --}}
        @if(isset($alat))
        <div class="mb-3">
            <label>Nama Alat</label>
            <input type="text" class="form-control" value="{{ $alat->nama_alat }}" readonly>
            <input type="hidden" name="alat_id" value="{{ $alat->id }}">
        </div>
        @endif

        {{-- TANGGAL PINJAM --}}
        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>

        {{-- TANGGAL KEMBALI --}}
        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" required>
        </div>

        {{-- FILE --}}
        <div class="mb-3">
            <label>Upload Surat Pengajuan</label>
            <input type="file" name="surat" class="form-control" required>
        </div>

        {{-- KETERANGAN --}}
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Kirim Pengajuan</button>
    </form>
</div>

@endsection