@extends('user.layout')

@section('content')

<div class="card p-3">
    <h4>Profil Saya</h4>

    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-2">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/user/profil/update" method="POST">
        @csrf

        <label class="mt-2">Nama</label>
        <input 
            type="text" 
            name="name" 
            class="form-control" 
            value="{{ old('name', auth()->user()->name) }}"
            required
        >

        <label class="mt-2">Email</label>
        <input 
            type="email" 
            name="email" 
            class="form-control" 
            value="{{ old('email', auth()->user()->email) }}"
            required
        >

        <label class="mt-2">Nomor HP</label>
        <input 
            type="text" 
            name="no_hp" 
            class="form-control" 
            value="{{ old('no_hp', auth()->user()->no_hp) }}"
            placeholder="Contoh: 08123456789"
        >

        <small class="text-muted">
            Jika nomor HP diganti, sistem akan mengirim kode OTP ke nomor baru.
        </small>

        <br>

        <label class="mt-2">Password Baru</label>
        <input 
            type="password" 
            name="password" 
            class="form-control" 
            placeholder="Kosongkan jika tidak ingin mengganti password"
        >

        <button type="submit" class="btn btn-danger mt-3">
            Update
        </button>
    </form>
</div>

@endsection