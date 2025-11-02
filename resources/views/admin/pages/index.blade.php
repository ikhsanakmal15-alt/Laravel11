@extends('layouts.admin')
@section('title','Pages - Sinar Jaya Teknik')

@section('content')
<div class="container-fluid mt-4">
    <h2 class="fw-bold mb-3">Daftar Pages</h2>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    {{-- <a href="{{ route('admin.page.create') }}" class="btn btn-primary mb-3">Tambah Page Baru</a> --}}

    <table class="table table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Slug</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
            <tr>
                <td>{{ $page->id }}</td>
                <td>{{ $page->title }}</td>
                <td>{{ $page->slug }}</td>
                <td>
                    <a href="{{ route('admin.page.edit', $page->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Tidak ada halaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
