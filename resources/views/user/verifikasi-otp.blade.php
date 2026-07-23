@extends('user.layout')

@section('content')

<div class="card p-3">
    <h4>Verifikasi OTP</h4>

    <p class="text-muted">
        Masukkan kode OTP yang telah dikirim ke nomor HP baru Anda.
    </p>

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

    <form action="/user/profil/verifikasi-otp" method="POST">
        @csrf

        <label>Kode OTP</label>
        <input 
            type="text" 
            name="otp_code" 
            class="form-control" 
            placeholder="Masukkan kode OTP"
            required
        >

        <button type="submit" class="btn btn-danger mt-3">
            Verifikasi
        </button>

        <a href="/user/profil" class="btn btn-secondary mt-3">
            Kembali
        </a>
    </form>
</div>

@endsection