@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Data User</h3>
            <p class="text-muted mb-0">
                Admin dapat mengelola data pengguna sistem
            </p>
        </div>

        <a href="/admin/users/create" class="btn btn-primary">
            Tambah User
        </a>
    </div>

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

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle text-center">

                    <thead class="table-dark">
                        <tr>
                            <th width="70">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Role</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($users as $u)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $u->name }}</td>

                        <td>{{ $u->email }}</td>

                        <td>
                            {{ $u->no_hp ?? '-' }}
                        </td>

                        <td>
                            @if($u->role == 'admin')
                                <span class="badge bg-danger">
                                    Admin
                                </span>
                            @elseif($u->role == 'mekanik')
                                <span class="badge bg-primary">
                                    Mekanik
                                </span>
                            @elseif($u->role == 'peminjam')
                                <span class="badge bg-success">
                                    Peminjam
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $u->role }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="/admin/users/{{ $u->id }}/edit"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="/admin/users/{{ $u->id }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus user ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    {{ auth()->id() == $u->id ? 'disabled' : '' }}
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada user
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