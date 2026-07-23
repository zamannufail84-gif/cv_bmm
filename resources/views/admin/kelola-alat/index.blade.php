@extends('admin.layout')

@section('content')

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Kelola Alat Medis
            </h3>

            <p class="text-muted mb-0">
                Manajemen data alat CV Bio Mitra Mandiri
            </p>
        </div>

        <button
            class="btn btn-primary px-4 rounded-3"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah"
        >
            + Tambah Produk
        </button>

    </div>

        {{-- ================= NOTIFIKASI ================= --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('modalTambah'));
        myModal.show();
    </script>
    @endif


    <!-- ================= MODAL TAMBAH ================= -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">

                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Tambah Alat</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- âœ… FIX: HARUS POST, BUKAN PUT -->
                <form action="/alat" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label>Nama Alat</label>
                                <input type="text" name="nama_alat" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label>Harga</label>
                                <input type="number" name="harga_sewa" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label>Gambar</label>
                                <input type="file" name="gambar" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>


    <!-- ================= TABLE ================= -->
    <div class="card shadow border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th class="text-start">Nama</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th width="250">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($alat as $item)

                        <tr class="text-center">

                            <td>{{ $loop->iteration }}</td>

                            <!-- GAMBAR -->
                            <td>
                                @if($item->gambar)
                                    <img src="{{ route('gambar.alat', $item->id) }}" width="65" class="rounded shadow-sm">
                                @else
                                    -
                                @endif
                            </td>

                            <!-- NAMA -->
                            <td class="text-start fw-semibold">
                                {{ $item->nama_alat }}
                            </td>

                            <!-- STOK -->
                            <td>
                                <span class="badge bg-success px-3 py-2">
                                    {{ $item->stok }}
                                </span>
                            </td>

                            <!-- HARGA -->
                            <td class="fw-semibold text-primary">
                                Rp {{ number_format($item->harga_sewa) }}
                            </td>

                            <!-- AKSI -->
                            <td>

                                <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">

                                    <!-- TAMBAH STOK -->
                                    <form action="/alat/tambah-stok/{{ $item->id }}" method="POST" class="d-flex gap-1">
                                        @csrf

                                        <input
                                            type="number"
                                            name="jumlah"
                                            class="form-control form-control-sm text-center"
                                            style="width:60px"
                                            placeholder="+"
                                        >

                                        <button class="btn btn-outline-primary btn-sm">
                                            +
                                        </button>
                                    </form>

                                    <!-- EDIT -->
                                    <button
                                        class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit{{ $item->id }}"
                                    >
                                        Edit
                                    </button>

                                    <!-- HAPUS -->
                                    <a
                                        href="{{ route('kelola.alat.delete',$item->id) }}"
                                        onclick="return confirm('Hapus alat ini?')"
                                        class="btn btn-outline-danger btn-sm"
                                    >
                                        Hapus
                                    </a>

                                </div>

                            </td>

                        </tr>


                        <!-- ================= MODAL EDIT ================= -->
                        <div class="modal fade" id="edit{{ $item->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title">Edit Alat</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- âœ… FIX: TAMBAH enctype -->
                                    <form action="/alat/{{ $item->id }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-body">

                                            <input type="text" name="nama_alat" value="{{ $item->nama_alat }}" class="form-control mb-2" required>

                                            <textarea name="deskripsi" class="form-control mb-2">{{ $item->deskripsi }}</textarea>

                                            <input type="number" name="stok" value="{{ $item->stok }}" class="form-control mb-2" required>

                                            <input type="number" name="harga_sewa" value="{{ number_format($item->harga_sewa, 0, ',', '.') }}" class="form-control mb-2" required>

                                            <input type="file" name="gambar" class="form-control">

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-warning">Update</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection