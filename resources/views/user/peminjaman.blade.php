@extends('user.layout')

@section('content')

<style>
    /* Header Modal */
    .bg-maroon{
        background:#800000 !important;
        color:#fff;
    }

    /* Tombol */
    .btn-maroon{
        background:#800000;
        border-color:#800000;
        color:#fff;
        transition:.3s;
    }

    .btn-maroon:hover{
        background:#660000;
        border-color:#660000;
        color:#fff;
    }

    .btn-outline-maroon{
        color:#800000;
        border-color:#800000;
    }

    .btn-outline-maroon:hover{
        background:#800000;
        color:#fff;
    }

    /* Ukuran tombol */
    .fit-btn{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:6px 12px;
        border-radius:6px;
        font-size:.875rem;
        font-weight:500;
        white-space:nowrap;
    }

    /* Badge Status */
    .badge{
        font-size:.82rem;
        font-weight:500;
        padding:.45rem .75rem;
        border-radius:6px;
    }

    /* Modal */
    .modal-content{
        border:none;
        border-radius:15px;
        overflow:hidden;
    }

    .modal-header{
        border-bottom:none;
    }

    .modal-footer{
        border-top:none;
    }

    .form-control{
        border-radius:8px;
    }

    td{
        vertical-align:middle;
    }

    .table th,
    .table td{
        text-align:center;
        vertical-align:middle;
    }
</style>

<div class="container">

    <h4 class="mb-4">
        Barang Sedang Dipinjam
    </h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Alat</th>
                    <th width="140">Tanggal Pinjam</th>
                    <th width="140">Tanggal Kembali</th>
                    <th width="120">Status</th>
                    <th width="220">Perpanjangan</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($peminjaman as $p)

            @php
                $perpanjanganMenunggu = $p->perpanjangan_status == 'menunggu';
            @endphp

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td class="text-start">
                    {{ $p->alat->nama_alat ?? '-' }}
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}
                </td>

                <td>
                    <span class="badge bg-primary">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>

                {{-- ===================== PERPANJANGAN ===================== --}}
                <td>

                    @if($p->status != 'dipinjam')

                        <span class="text-muted">-</span>

                    @elseif($p->status_perpanjangan == 'diajukan')

                        <span class="badge bg-warning text-dark">
                            Menunggu Admin
                        </span>

                        <br>

                        <small class="text-muted d-block mt-2">
                            Sampai {{ \Carbon\Carbon::parse($p->tgl_kembali_baru)->format('d M Y') }}
                        </small>

                    @elseif($p->status_perpanjangan == 'disetujui')

                        <span class="badge bg-success">
                            Disetujui
                        </span>

                    @elseif($p->status_perpanjangan == 'ditolak')

                        <span class="badge bg-danger">
                            Ditolak
                        </span>

                    @else

                        <button
                            class="btn btn-sm btn-maroon fit-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPerpanjang{{ $p->id }}"
                        >
                            <i class="fas fa-clock me-1"></i>
                            Ajukan Perpanjangan
                        </button>

                    @endif

                </td>

                {{-- ===================== AKSI ===================== --}}
                <td>

                    @if($p->status == 'dipinjam')

                        <form action="{{ route('user.ajukan.kembali', $p->id) }}" method="POST">
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-sm btn-warning fit-btn"
                            >
                                <i class="fas fa-undo-alt me-1"></i>
                                Ajukan Pengembalian
                            </button>

                        </form>

                    @else

                        <span class="text-muted">-</span>

                    @endif

                </td>

            </tr>

            @if($p->status == 'dipinjam')

            <div
                class="modal fade"
                id="modalPerpanjang{{ $p->id }}"
                tabindex="-1"
                aria-hidden="true"
            >

                <div class="modal-dialog">

                    <div class="modal-content">

                        <form
                            action="{{ route('peminjaman.perpanjang', $p->id) }}"
                            method="POST"
                        >

                            @csrf

                            <div class="modal-header bg-maroon">

                                <h5 class="modal-title">
                                    <i class="fas fa-calendar-plus me-2"></i>
                                    Ajukan Perpanjangan
                                </h5>

                                <button
                                    type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"
                                ></button>

                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama Alat
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $p->alat->nama_alat }}"
                                        readonly
                                    >
                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Tanggal Kembali Saat Ini
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}"
                                        readonly
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Perpanjang Sampai
                                    </label>

                                    <input
                                        type="date"
                                        name="tgl_perpanjangan"
                                        class="form-control"
                                        min="{{ now()->addDay()->format('Y-m-d') }}"
                                        required
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Alasan Perpanjangan
                                    </label>

                                    <textarea
                                        name="catatan_perpanjangan"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Masukkan alasan perpanjangan..."
                                        required
                                    ></textarea>

                                </div>

                            </div>

                            <div class="modal-footer">

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-maroon"
                                >
                                    <i class="fas fa-paper-plane me-1"></i>
                                    Kirim Pengajuan
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            @endif
                 @empty

            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-box-open fa-2x mb-2"></i>
                        <br>
                        Tidak ada peminjaman.
                    </div>
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection