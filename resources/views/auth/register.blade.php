@extends('layouts.app', ['title' => 'Register'])

@section('content')
<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <h2>Daftar Akun Baru</h2>
    <p class="text-muted">Buat akun untuk dapat melakukan operasi Create, Update, dan Delete.</p>
    
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
        </div>

        <div class="flex-actions" style="margin-top: 1.5rem; justify-content: space-between;">
            <button type="submit" class="btn btn-primary">Register</button>
            <a href="{{ route('login') }}">Sudah punya akun? Login di sini</a>
        </div>
    </form>
</div>
@endsection
