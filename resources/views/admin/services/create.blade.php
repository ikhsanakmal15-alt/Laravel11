@extends('layouts.app')

@section('title','Tambah Service - Sinar Jaya Teknik')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary display-6">Tambah Service Baru</h2>
        <p class="text-muted">Tambahkan layanan baru untuk <strong>Sinar Jaya Teknik</strong>.</p>
    </div>

    <!-- Error Alert -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('admin.service.store') }}" enctype="multipart/form-data" class="card shadow-lg p-4 border-0">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Service</label>
            <input type="text" name="name" class="form-control form-control-lg" placeholder="Nama Service" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi Service</label>
            <textarea name="description" class="form-control form-control-lg" rows="5" placeholder="Deskripsi Service"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Harga Service</label>
            <input type="number" name="price" class="form-control form-control-lg" placeholder="Harga Service">
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Gambar</label>
            <input type="file" name="image" class="form-control form-control-lg">
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
            <button type="submit" class="btn btn-success btn-lg px-4">Simpan</button>
            <a href="{{ route('admin.service.index') }}" class="btn btn-secondary btn-lg px-4">Batal</a>
        </div>
    </form>
</div>

@push('styles')
<style>
.card {
    border-radius: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1.5rem 3rem rgba(0,0,0,0.2);
}
.btn-success {
    background-color: #198754;
    border: none;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-success:hover {
    background-color: #157347;
}
.btn-secondary {
    background-color: #6c757d;
    border: none;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-secondary:hover {
    background-color: #5c636a;
}
.form-control-lg {
    border-radius: 10px;
}
.text-muted {
    color: #6c757d !important;
}
</style>
@endpush
@endsection
