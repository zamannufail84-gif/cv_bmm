@extends('mekanik.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                Data Peminjaman
            </h3>
            <p class="text-muted mb-0">
                Kelola status peminjaman alat dan upload bukti foto.
            </p>
        </div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Gagal update!</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="min-width: 150px;">Peminjam</th>
                            <th style="min-width: 180px;">Alat</th>
                            <th style="width: 120px;">Status</th>
                            <th style="min-width: 120px;">Tgl Pinjam</th>
                            <th style="min-width: 120px;">Tgl Kembali</th>
                            <th style="min-width: 130px;">Harga</th>
                            <th style="min-width: 120px;">PPN 11%</th>
                            <th style="min-width: 150px;">Total</th>
                            <th style="min-width: 220px;">Bukti Foto</th>
                            <th style="min-width: 260px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $d)

                            @php
                                $fotoProses = $d->foto_proses ? route('gambar.peminjaman', [$d->id, 'proses']) : null;
                                $fotoDipinjam = $d->foto_dipinjam ? route('gambar.peminjaman', [$d->id, 'dipinjam']) : null;
                                $fotoPengembalian = $d->foto_pengembalian ? route('gambar.peminjaman', [$d->id, 'pengembalian']) : null;
                            @endphp

                            <tr class="{{ $d->status == 'terlambat' ? 'table-danger' : '' }}">

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $d->user->name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $d->alat->nama_alat ?? '-' }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    @switch($d->status)

                                        @case('diproses')
                                            <span class="badge bg-warning text-dark">
                                                Diproses
                                            </span>
                                            @break

                                        @case('dipinjam')
                                            <span class="badge bg-primary">
                                                Dipinjam
                                            </span>
                                            @break

                                        @case('menunggu_konfirmasi_mekanik')
                                            <span class="badge bg-info text-dark">
                                                Menunggu Cek Mekanik
                                            </span>
                                            @break

                                        @case('menunggu_update_selesai')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Selesai
                                            </span>
                                            @break

                                        @case('dikonfirmasi_mekanik')
                                            <span class="badge bg-info text-dark">
                                                Dikonfirmasi Mekanik
                                            </span>
                                            @break

                                        @case('selesai')
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>
                                            @break

                                        @case('terlambat')
                                            <span class="badge bg-danger">
                                                Terlambat
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $d->status)) }}
                                            </span>

                                    @endswitch
                                </td>

                                <td class="text-center">
                                    {{ $d->tgl_pinjam }}
                                </td>

                                <td class="text-center">
                                    {{ $d->tgl_kembali }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($d->harga ?? 0, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    Rp {{ number_format($d->ppn ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($d->total_pembayaran ?? 0, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center flex-wrap">

                                        <div class="text-center">
                                            <small class="d-block text-muted mb-1">
                                                Proses
                                            </small>

                                            @if($fotoProses)
                                                <a href="{{ $fotoProses }}" target="_blank">
                                                    <img
                                                        src="{{ $fotoProses }}"
                                                        width="55"
                                                        height="55"
                                                        class="rounded border shadow-sm"
                                                        style="object-fit: cover;"
                                                    >
                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    -
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-center">
                                            <small class="d-block text-muted mb-1">
                                                Pinjam
                                            </small>

                                            @if($fotoDipinjam)
                                                <a href="{{ $fotoDipinjam }}" target="_blank">
                                                    <img
                                                        src="{{ $fotoDipinjam }}"
                                                        width="55"
                                                        height="55"
                                                        class="rounded border shadow-sm"
                                                        style="object-fit: cover;"
                                                    >
                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    -
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-center">
                                            <small class="d-block text-muted mb-1">
                                                Kembali
                                            </small>

                                            @if($fotoPengembalian)
                                                <a href="{{ $fotoPengembalian }}" target="_blank">
                                                    <img
                                                        src="{{ $fotoPengembalian }}"
                                                        width="55"
                                                        height="55"
                                                        class="rounded border shadow-sm"
                                                        style="object-fit: cover;"
                                                    >
                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    -
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    @if($d->status != 'selesai')

                                        <form
                                            action="/mekanik/update/{{ $d->id }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                        >

                                            @csrf

                                            <div class="mb-2">
                                                <select
                                                    name="status"
                                                    class="form-select form-select-sm"
                                                    required
                                                >
                                                    <option
                                                        value="diproses"
                                                        {{ $d->status == 'diproses' ? 'selected' : '' }}
                                                    >
                                                        Diproses
                                                    </option>

                                                    <option
                                                        value="dipinjam"
                                                        {{ $d->status == 'dipinjam' ? 'selected' : '' }}
                                                    >
                                                        Dipinjam
                                                    </option>

                                                    <option
                                                        value="selesai"
                                                        {{ $d->status == 'selesai' ? 'selected' : '' }}
                                                    >
                                                        Selesai
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <input
                                                    type="file"
                                                    name="bukti"
                                                    class="form-control form-control-sm"
                                                    accept="image/*"
                                                    required
                                                >

                                                <small class="text-danger">
                                                    Bukti foto wajib diupload.
                                                </small>
                                            </div>

                                            <div class="mb-2">
                                                <input
                                                    type="text"
                                                    name="harga"
                                                    class="form-control form-control-sm harga-input"
                                                    placeholder="Harga"
                                                    value="{{ number_format($d->harga ?? 0, 0, ',', '.') }}"
                                                    required
                                                >
                                            </div>

                                            <button
                                                type="submit"
                                                class="btn btn-success btn-sm w-100"
                                            >
                                                Update
                                            </button>

                                        </form>

                                    @else

                                        <div class="text-center">
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>
                                        </div>

                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Tidak ada data peminjaman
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
document.addEventListener('input', function (e) {
    if (e.target.classList.contains('harga-input')) {
        let value = e.target.value.replace(/\D/g, '');

        if (!value) {
            e.target.value = '';
            return;
        }

        e.target.value = new Intl.NumberFormat('id-ID').format(value);
    }
});
</script>

@endsection
