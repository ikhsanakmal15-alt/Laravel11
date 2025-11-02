@extends('layouts.admin')
@section('title','Dashboard - Sinar Jaya Teknik')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="text-center mb-5">
        <img src="{{ asset('images/LOGO.PNG') }}" alt="Sinar Jaya Teknik" height="80" class="mb-3 shadow-lg rounded-circle border border-white">
        <h1 class="fw-bold display-4 text-gradient">Admin Dashboard</h1>
        <p class="text-secondary fs-5">Kelola konten dan data pengunjung website <strong>Sinar Jaya Teknik</strong> dengan mudah dan cepat.</p>
    </div>

    <!-- Cards -->
    <div class="row g-4">

        <!-- Pages Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0 p-4 h-100 hover-effect">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-file-alt fa-2x text-primary me-3"></i>
                    <h5 class="card-title fw-bold mb-0">Pages</h5>
                </div>
                <div style="max-height:220px; overflow-y:auto;">
                    <ul class="list-unstyled mt-2 mb-0">
                        @forelse($pages as $page)
                            <li class="mb-2 d-flex justify-content-between align-items-center list-item">
                                <span>{{ $page->title }}</span>
                                <a href="{{ route('admin.page.edit', $page->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </li>
                        @empty
                            <li class="text-muted">Tidak ada halaman</li>
                        @endforelse
                    </ul>
                </div>
                {{-- <a href="{{ route('admin.page.create') }}" class="btn btn-primary btn-sm mt-3 w-100 shadow-sm">Tambah Page</a> --}}
            </div>
        </div>

        <!-- Services Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0 p-4 h-100 hover-effect">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-cogs fa-2x text-warning me-3"></i>
                    <h5 class="card-title fw-bold mb-0">Services</h5>
                </div>
                <div style="max-height:220px; overflow-y:auto;">
                    <ul class="list-unstyled mt-2 mb-0">
                        @forelse($services as $service)
                            <li class="mb-2 d-flex justify-content-between align-items-center list-item">
                                <span>{{ $service->name }}</span>
                                <div class="d-flex">
                                    <a href="{{ route('admin.service.edit', $service->id) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <form action="{{ route('admin.service.destroy', $service->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-muted">Tidak ada service</li>
                        @endforelse
                    </ul>
                </div>
                <a href="{{ route('admin.service.create') }}" class="btn btn-warning btn-sm mt-3 w-100 shadow-sm">Tambah Service</a>
            </div>
        </div>

        <!-- Visitors Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0 p-4 h-100 hover-effect">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-users fa-2x text-success me-3"></i>
                    <h5 class="card-title fw-bold mb-0">Data Pengunjung</h5>
                </div>
                <form method="GET" action="{{ route('admin.visitor.index') }}" class="mb-3">
                    <div class="input-group">
                        <input type="month" name="filter_month" class="form-control rounded-start" value="{{ request('filter_month') }}">
                        <button class="btn btn-success rounded-end" type="submit"><i class="fa fa-filter me-1"></i> Filter</button>
                    </div>
                </form>
                <div style="max-height:220px; overflow-y:auto;">
                    <ul class="list-unstyled mt-2 mb-0">
                        @forelse($visitors as $visitor)
                            <li class="mb-2 list-item">
                                <span>{{ $visitor->name ?? 'Guest' }} - {{ date('d M Y', strtotime($visitor->created_at)) }}</span>
                            </li>
                        @empty
                            <li class="text-muted">Belum ada pengunjung</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

@push('styles')
<style>
.text-gradient {
    background: linear-gradient(90deg, #007bff, #6610f2, #e83e8c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hover-effect {
    transition: all 0.3s ease-in-out;
    transform-style: preserve-3d;
    cursor: pointer;
}
.hover-effect:hover {
    transform: translateY(-10px) rotateX(2deg) rotateY(2deg) scale(1.05);
    box-shadow: 0 2rem 4rem rgba(0,0,0,0.35);
}

.list-item {
    padding: 8px 12px;
    border-radius: 8px;
    transition: all 0.2s ease-in-out;
}
.list-item:hover {
    background: rgba(0,123,255,0.05);
    transform: translateX(5px);
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}
.btn-outline-warning:hover {
    background-color: #ffc107;
    color: #212529;
}
.btn-outline-danger:hover {
    background-color: #dc3545;
    color: #fff;
}

::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #f0f0f0;
    border-radius: 8px;
}
::-webkit-scrollbar-thumb {
    background: #007bff;
    border-radius: 8px;
}
</style>
@endpush
@endsection
