@extends('mekanik.layout')

@section('content')

@php
    $pengembalians = $pengembalians ?? collect();
@endphp

<style>
    html,
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden !important;
        max-width: 100vw;
    }

    .tabel-pas {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .tabel-pas * {
        box-sizing: border-box;
    }

    .page-header-pengembalian {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .page-header-pengembalian h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .page-header-pengembalian p {
        font-size: 14px;
    }

    .tabel-pas .card {
        width: 100%;
        max-width: 100%;
        border-radius: 18px;
        overflow: hidden;
    }

    .tabel-pas .card-body {
        padding: 16px !important;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .tabel-pas table {
        width: 100%;
        min-width: 760px;
        margin-bottom: 0;
    }

    .tabel-pas th,
    .tabel-pas td {
        padding: 10px 12px;
        vertical-align: middle;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
        font-size: 14px;
    }

    .tabel-pas .collapse-form {
        padding: 14px !important;
        background: #f8f9fa;
    }

    .tabel-pas .form-control {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        height: 38px;
        padding: 7px 10px;
        font-size: 14px;
    }

    .tabel-pas textarea.form-control {
        height: auto;
    }

    .tabel-pas .form-label {
        margin-bottom: 5px;
        font-size: 13px;
        font-weight: 600;
    }

    .tabel-pas input[type="file"] {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .tabel-pas .btn {
        white-space: nowrap;
        border-radius: 10px;
    }

    .tabel-pas .preview-foto {
        display: none;
        max-height: 90px;
        object-fit: cover;
    }

    /* ================= MODE POTRET HP ================= */
    @media (max-width: 768px) and (orientation: portrait) {

        .content,
        .main-content,
        .page-content {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            overflow-x: hidden !important;
        }

        .tabel-pas {
            padding-bottom: 20px;
        }

        .page-header-pengembalian {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
        }

        .page-header-pengembalian h3 {
            font-size: 20px;
            line-height: 1.3;
        }

        .page-header-pengembalian p {
            font-size: 13px;
        }

        .page-header-pengembalian .badge {
            font-size: 12px !important;
            padding: 7px 10px !important;
        }

        .tabel-pas .card {
            border-radius: 16px;
        }

        .tabel-pas .card-body {
            padding: 12px !important;
        }

        .table-wrapper {
            overflow-x: visible !important;
        }

        .tabel-pas table,
        .tabel-pas thead,
        .tabel-pas tbody,
        .tabel-pas th,
        .tabel-pas td,
        .tabel-pas tr {
            display: block;
            width: 100%;
            min-width: 0;
        }

        .tabel-pas thead {
            display: none;
        }

        .tabel-pas .row-data {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
        }

        .tabel-pas .row-data td {
            border: none !important;
            padding: 6px 0;
            font-size: 13px;
            text-align: center;
        }

        .tabel-pas .row-data td:nth-child(1)::before {
            content: "No: ";
            font-weight: 700;
        }

        .tabel-pas .row-data td:nth-child(2)::before {
            content: "Peminjam: ";
            font-weight: 700;
        }

        .tabel-pas .row-data td:nth-child(3)::before {
            content: "Alat: ";
            font-weight: 700;
        }

        .tabel-pas .row-data td:nth-child(4) {
            padding-top: 12px;
        }

        .tabel-pas .row-data td:nth-child(4)::before {
            content: "" !important;
            display: none !important;
        }

        .tabel-pas .row-data td:nth-child(4) .btn {
            width: 100%;
            font-size: 13px;
            padding: 9px 10px;
            background: #9b0000;
            border-color: #9b0000;
        }

        .tabel-pas .row-collapse-form {
            display: block;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: -8px 0 12px 0 !important;
        }

        .tabel-pas .collapse-cell {
            display: block;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        .tabel-pas .collapse-cell::before {
            content: "" !important;
            display: none !important;
        }

        .tabel-pas .row-collapse-form td::before {
            content: "" !important;
            display: none !important;
        }

        .collapse-form {
            border-radius: 14px !important;
            margin-bottom: 12px;
            border: 1px solid #eee;
            background: #f8f9fa;
            padding: 14px !important;
        }

        .collapse-form .row {
            margin-left: 0;
            margin-right: 0;
        }

        .collapse-form .row > div {
            width: 100%;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-bottom: 10px;
        }

        .tabel-pas .form-control {
            height: 38px;
            font-size: 13px;
        }

        .tabel-pas .btn-simpan {
            width: 100%;
            font-size: 13px;
            padding: 9px 10px;
        }

        .tabel-pas .d-flex.justify-content-end {
            justify-content: stretch !important;
        }

        .tabel-pas .empty-row {
            background: #fff;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
        }

        .tabel-pas .empty-row td::before {
            content: "" !important;
            display: none !important;
        }
    }

    /* ================= MODE LANDSCAPE HP ================= */
    @media (max-width: 991px) and (orientation: landscape) {

        .content,
        .main-content,
        .page-content {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            overflow-x: hidden !important;
        }

        .page-header-pengembalian h3 {
            font-size: 20px;
        }

        .tabel-pas .card-body {
            padding: 12px !important;
        }

        .table-wrapper {
            overflow-x: auto !important;
        }

        .tabel-pas table {
            min-width: 720px;
        }

        .tabel-pas th,
        .tabel-pas td {
            font-size: 13px;
            padding: 8px 10px;
        }

        .collapse-form {
            padding: 10px !important;
        }

        .tabel-pas .form-label {
            font-size: 12px;
        }

        .tabel-pas .form-control {
            font-size: 13px;
            height: 36px;
        }
    }
</style>

<div class="tabel-pas">

    <div class="page-header-pengembalian">

        <div>
            <h3 class="mb-1">
                Pengajuan Pengembalian
            </h3>

            <p class="text-muted mb-0">
                Daftar permintaan pengembalian dari peminjam
            </p>
        </div>

        <span class="badge bg-warning text-dark fs-6 px-3 py-2">
            {{ $pengembalians->count() }} Pengajuan
        </span>

    </div>

    <div class="card shadow border-0 rounded-4">

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-wrapper">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th style="width: 6%;">
                                No
                            </th>

                            <th style="width: 28%;">
                                Peminjam
                            </th>

                            <th style="width: 46%;">
                                Alat
                            </th>

                            <th style="width: 20%;">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($pengembalians as $p)

                        <tr class="row-data">
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $p->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $p->alat->nama_alat ?? '-' }}
                            </td>

                            <td>
                                <button
                                    class="btn btn-primary btn-sm"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#form{{ $p->id }}"
                                >
                                    Cek & Konfirmasi
                                </button>
                            </td>
                        </tr>

                        <tr class="row-collapse-form">
                            <td colspan="4" class="p-0 border-0 collapse-cell">

                                <div class="collapse" id="form{{ $p->id }}">

                                    <div class="collapse-form rounded-bottom">

                                        <form
                                            action="/mekanik/konfirmasi/{{ $p->id }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                        >
                                            @csrf

                                            <div class="row g-2">

                                                <div class="col-md-2">
                                                    <label class="form-label">
                                                        Kondisi
                                                    </label>

                                                    <select
                                                        name="kondisi"
                                                        class="form-control"
                                                        required
                                                    >
                                                        <option value="baik">
                                                            Baik
                                                        </option>

                                                        <option value="rusak_ringan">
                                                            Rusak Ringan
                                                        </option>

                                                        <option value="rusak_berat">
                                                            Rusak Berat
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">
                                                        Denda
                                                    </label>

                                                    <input
                                                        type="number"
                                                        name="denda"
                                                        class="form-control"
                                                        placeholder="Denda"
                                                        value="0"
                                                        min="0"
                                                    >
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">
                                                        Deskripsi
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="deskripsi"
                                                        class="form-control"
                                                        placeholder="Catatan kerusakan"
                                                    >
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">
                                                        Foto Bukti
                                                    </label>

                                                    <input
                                                        type="file"
                                                        name="foto"
                                                        class="form-control"
                                                        accept="image/*"
                                                        capture="environment"
                                                        onchange="previewFoto(event, {{ $p->id }})"
                                                        required
                                                    >

                                                    <small class="text-muted d-block mt-1">
                                                        Foto wajib diupload sebagai bukti pengecekan alat.
                                                    </small>

                                                    <img
                                                        id="preview{{ $p->id }}"
                                                        src=""
                                                        class="img-fluid mt-2 rounded border shadow-sm preview-foto"
                                                    >
                                                </div>

                                            </div>

                                            <div class="d-flex justify-content-end mt-2">
                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-simpan"
                                                >
                                                    Simpan
                                                </button>
                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </td>
                        </tr>

                    @empty

                        <tr class="empty-row">
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada pengajuan pengembalian
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
function previewFoto(event, id)
{
    const input = event.target;
    const preview = document.getElementById('preview' + id);

    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    }
}
</script>

@endsection