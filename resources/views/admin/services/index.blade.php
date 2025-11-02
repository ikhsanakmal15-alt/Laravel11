<!-- resources/views/admin/services/index.blade.php -->

@extends('layouts.admin') <!-- jika kamu punya layout admin -->

@section('title', 'Daftar Layanan')

@section('content')
<div class="container">
    <h1 class="my-4">Layanan Kami</h1>

    <p>Belum ada data layanan. Silakan tambah layanan baru.</p>

    <a href="{{ route('admin.service.create') }}">Tambah Service</a>
</div>
@endsection
