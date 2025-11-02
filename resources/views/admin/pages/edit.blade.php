@extends('layouts.app')
@section('title','Edit Page - Sinar Jaya Teknik')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold display-6">Edit Page: <span class="text-primary">{{ $page->title }}</span></h1>
        <p class="text-muted">Perbarui konten halaman <strong>Sinar Jaya Teknik</strong> di sini.</p>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('admin.page.update', $page->id) }}" method="POST" enctype="multipart/form-data" class="card shadow-lg p-4 border-0">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Judul</label>
            <input type="text" name="title" class="form-control form-control-lg" value="{{ $page->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Konten</label>
            <textarea name="content" class="form-control form-control-lg" rows="8" required>{{ $page->content }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Gambar</label>
            <input type="file" name="image" class="form-control form-control-lg">
            @if($page->image)
                <div class="mt-3">
                    <p class="mb-1 fw-semibold">Preview Gambar Saat Ini:</p>
                    <img src="{{ asset('images/'.$page->image) }}" class="img-thumbnail shadow-sm" style="max-width:300px;" alt="Current Image">
                </div>
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-success btn-lg px-4">Simpan Perubahan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg px-4">Batal</a>
        </div>
    </form>
</div>

@push('styles')
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
}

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

h1 {
    color: #212529;
}

.text-muted {
    color: #6c757d !important;
}
</style>
@endpush
@endsection
