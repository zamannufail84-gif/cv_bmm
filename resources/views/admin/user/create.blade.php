@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="mb-1">Tambah User</h3>
        <p class="text-muted mb-0">
            Tambahkan pengguna baru ke dalam sistem
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/admin/users" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Nama
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama user"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email user"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        No HP / WhatsApp
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        value="{{ old('no_hp') }}"
                        placeholder="Contoh: 08123456789"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Role
                    </label>

                    <select name="role" class="form-control" required>
                        <option value="">
                            -- Pilih Role --
                        </option>

                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="mekanik" {{ old('role') == 'mekanik' ? 'selected' : '' }}>
                            Mekanik
                        </option>

                        <option value="peminjam" {{ old('role') == 'peminjam' ? 'selected' : '' }}>
                            Peminjam
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/admin/users" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection