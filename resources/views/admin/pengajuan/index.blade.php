@extends('admin.layout')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold"> Data Pengajuan</h4>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CARD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    {{-- HEADER --}}
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th width="50">No</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal</th>
                            <th>Surat</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $d)
                        <tr class="text-center">

                            {{-- NO --}}
                            <td>{{ $loop->iteration }}</td>

                            {{-- PEMINJAM --}}
                            <td class="fw-semibold">
                                {{ $d->user->name ?? '-' }}
                            </td>

                            {{-- ALAT --}}
                            <td>
                                {{ $d->alat->nama_alat ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td style="font-size: 13px;">
                                {{ $d->tgl_pinjam ?? '-' }} <br>
                                <small class="text-muted">s/d</small><br>
                                {{ $d->tgl_kembali ?? '-' }}
                            </td>

                            {{-- SURAT --}}
                            <td>
    @if($d->surat)
        <a href="{{ route('gambar.pengajuan-surat', $d->id) }}" 
           target="_blank"
           class="btn btn-sm btn-outline-info">
            Lihat
        </a>
    @else
        <span class="text-muted">-</span>
    @endif
</td>

                            {{-- STATUS --}}
                            <td>
                                @if($d->status == 'menunggu')
                                    <span class="badge bg-secondary">Menunggu</span>

                                @elseif($d->status == 'diproses')
                                    <span class="badge bg-warning text-dark">Diproses</span>

                                @elseif($d->status == 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>

                                @elseif($d->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>

                                @else
                                    <span class="badge bg-dark">-</span>
                                @endif
                            </td>

                            {{-- KETERANGAN --}}
                            <td class="text-start">
                                {{ $d->keterangan ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td>

                                @if($d->status == 'menunggu')

                                <div class="d-flex justify-content-center gap-1">

                                    {{-- SETUJUI --}}
                                    <form action="/peminjaman" method="POST">
                                        @csrf
                                        <input type="hidden" name="pengajuan_id" value="{{ $d->id }}">
                                        <input type="hidden" name="user_id" value="{{ $d->user_id }}">
                                        <input type="hidden" name="alat_id" value="{{ $d->alat_id }}">
                                        <input type="hidden" name="tgl_pinjam" value="{{ $d->tgl_pinjam }}">
                                        <input type="hidden" name="tgl_kembali" value="{{ $d->tgl_kembali }}">

                                        <button class="btn btn-success btn-sm px-2" title="Setujui">
                                            ✔
                                        </button>
                                    </form>

                                    {{-- TOLAK --}}
                                    <a href="/pengajuan/tolak/{{ $d->id }}" 
                                       class="btn btn-danger btn-sm px-2"
                                       onclick="return confirm('Yakin tolak?')"
                                       title="Tolak">
                                        ✖
                                    </a>

                                </div>

                                @else
                                    <span class="text-success small">✔</span>
                                @endif

                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada pengajuan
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