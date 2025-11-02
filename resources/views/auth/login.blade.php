@extends('layouts.auth')
@section('title','Login Admin - Sinar Jaya Teknik')

@section('content')
<div class="text-center mb-4">
    <img src="{{ asset('images/LOGO.PNG') }}" alt="Sinar Jaya Teknik" class="logo">
    <h3>Login Admin</h3>
    <p class="text-muted">Masuk untuk mengelola dashboard</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card-auth">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Masukkan email">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-dark w-100">Login</button>
    </form>
</div>

<p class="mt-3 text-center text-muted">
    Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
</p>
@endsection
