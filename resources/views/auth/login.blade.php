@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <h2>Login Pengguna</h2>
    <p class="text-muted">Masuk untuk mengelola data (Create, Update, Delete).</p>
    
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="remember" id="remember" style="width: auto;">
            <label for="remember" style="margin: 0; font-weight: normal; cursor: pointer;">Ingat Saya</label>
        </div>

        <div class="flex-actions" style="margin-top: 1.5rem; justify-content: space-between;">
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="{{ route('register') }}">Belum punya akun? Register di sini</a>
        </div>
    </form>
</div>
@endsection
