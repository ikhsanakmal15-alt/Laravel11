@extends('layouts.auth')
@section('title','Register - Sinar Jaya Teknik')

@section('content')
<div class="text-center mb-4">
    <img src="{{ asset('images/LOGO.PNG') }}" alt="Sinar Jaya Teknik" class="logo">
    <h3>Register</h3>
    <p class="text-muted">Buat akun untuk mengelola dashboard</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card-auth">
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Masukkan email">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-dark w-100">Register</button>
    </form>
</div>

<p class="mt-3 text-center text-muted">
    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
</p>
@endsection
