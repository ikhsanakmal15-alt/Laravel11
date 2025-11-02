@extends('layouts.admin')

@section('title', 'Data Pengunjung')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold">Data Pengunjung</h1>
        <p class="text-muted mb-0">Monitor kunjungan website secara real-time.</p>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label">Filter Tanggal</label>
            <input type="date" name="filter_date" class="form-control" value="{{ $filter_date ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Filter Bulan</label>
            <input type="month" name="filter_month" class="form-control" value="{{ $filter_month ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Filter Tahun</label>
            <input type="number" name="filter_year" class="form-control" placeholder="YYYY" value="{{ $filter_year ?? '' }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
        </div>
    </form>

    @if($visitors->isEmpty())
        <div class="alert alert-info shadow-sm rounded" role="alert">
            Tidak ada data pengunjung.
        </div>
    @else
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                <span>Daftar Pengunjung</span>
                <span class="small">Total: {{ $visitors->total() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light text-uppercase small">
                            <tr>
                                <th>#</th>
                                <th>IP Address</th>
                                <th>Browser</th>
                                <th>OS</th>
                                <th>Waktu Kunjungan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr>
                                <td>{{ $loop->iteration + ($visitors->currentPage()-1) * $visitors->perPage() }}</td>
                                <td>{{ $visitor->ip_address }}</td>
                                <td>{{ $visitor->browser }}</td>
                                <td>{{ $visitor->os }}</td>
                                <td>{{ $visitor->created_at->format('d-m-Y H:i:s') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-end">
            {{-- {{ $visitors->links() }} --}}
        </div>
    @endif
</div>

@push('styles')
<style>
/* Card */
.card-header {
    border-radius: 0.5rem 0.5rem 0 0;
    font-size: 1rem;
}

/* Table */
.table-hover tbody tr:hover {
    background-color: rgba(25, 135, 84, 0.1);
    transition: background-color 0.3s;
}
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
}
.table th, .table td {
    vertical-align: middle;
}

/* Scrollbar */
.table-responsive::-webkit-scrollbar {
    width: 8px;
}
.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: #0d6efd;
    border-radius: 10px;
}
.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #0b5ed7;
}

/* Responsive */
@media (max-width: 768px) {
    .table th, .table td { font-size: 0.85rem; }
    .card-header { font-size: 0.95rem; }
}
</style>
@endpush
@endsection
