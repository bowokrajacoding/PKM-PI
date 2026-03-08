@extends('layouts.app')

@section('title', 'Surat Keluar')

@push('styles')
<link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
<style>
    .summary-card {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 1.5rem;
        color: #1976d2;
        transition: all 0.3s;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(25, 118, 210, 0.2);
    }
    .summary-card h3 {
        font-weight: 700;
        color: #1976d2;
    }
    .summary-card span {
        font-weight: 500;
        color: #424242;
    }
    .filter-buttons .btn {
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .filter-buttons .btn-outline-secondary {
        color: #1976d2;
        border-color: #1976d2;
    }
    .filter-buttons .btn-outline-secondary:hover,
    .filter-buttons .btn-outline-secondary.active {
        background-color: #1976d2;
        color: white;
        border-color: #1976d2;
        box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
    }
    .badge-custom {
        padding: 0.5em 1em;
        border-radius: 15px;
        font-weight: 500;
    }
    .badge-status-pengantar { background-color: #d1ecf1; color: #0c5460; }
    .badge-status-undangan { background-color: #e2e3e5; color: #383d41; }
    .badge-status-tugas { background-color: #fff3cd; color: #856404; }

    .arsip-section-header {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .arsip-section-title {
        font-size: 20px;
        font-weight: 700;
        color: #212121;
        margin: 0;
    }
    .arsip-table-wrapper {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .arsip-table {
        width: 100%;
        border-collapse: collapse;
    }
    .arsip-table thead {
        background: #e3f2fd;
    }
    .arsip-table thead th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #424242;
        border-bottom: 2px solid #bbdefb;
    }
    .arsip-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #e0e0e0;
        vertical-align: middle;
        font-size: 14px;
        color: #424242;
    }
    .arsip-table tbody tr:hover {
        background: #f5f5f5;
    }
    .arsip-status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        background: #e0e0e0;
        color: #424242;
    }
    .arsip-status-badge.done {
        background-color: #d4edda;
        color: #155724;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="arsip-section-header mb-4">
        <h3 class="arsip-section-title"><i class="bi bi-envelope-fill me-2"></i>Surat Keluar</h3>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('suratkeluar.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Buat Surat</a>
        @endif
    </div>

    <div class="row summary-cards mb-4 g-4">
        <div class="col-md-3">
            <div class="summary-card text-center">
                <h3>{{ $total }}</h3>
                <span>Total Surat</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card text-center">
                <h3>{{ $pengantar }}</h3>
                <span>Surat Pengantar</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card text-center">
                <h3>{{ $undangan }}</h3>
                <span>Surat Undangan</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card text-center">
                <h3>{{ $tugas }}</h3>
                <span>Surat Tugas</span>
            </div>
        </div>
    </div>

    <div class="arsip-recently-section mb-4 p-4">
        <div class="filter-bar d-flex justify-content-between align-items-center mb-3">
            <form action="{{ route('suratkeluar.index') }}" method="GET" class="search-form w-50">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari surat..." value="{{ request('search') }}">
                </div>
            </form>
            <div class="filter-buttons btn-group">
                <a href="{{ route('suratkeluar.index') }}" class="btn btn-outline-secondary{{ !request('filter') ? ' active' : '' }}">Semua</a>
                <a href="{{ route('suratkeluar.index', ['filter' => 'pengantar']) }}" class="btn btn-outline-secondary{{ request('filter') == 'pengantar' ? ' active' : '' }}">Surat Pengantar</a>
                <a href="{{ route('suratkeluar.index', ['filter' => 'undangan']) }}" class="btn btn-outline-secondary{{ request('filter') == 'undangan' ? ' active' : '' }}">Surat Undangan</a>
                <a href="{{ route('suratkeluar.index', ['filter' => 'tugas']) }}" class="btn btn-outline-secondary{{ request('filter') == 'tugas' ? ' active' : '' }}">Surat Tugas</a>
            </div>
        </div>
    </div>

    <div class="arsip-table-wrapper">
        <table class="arsip-table">
            <thead>
                <tr>
                    <th>No. Surat</th>
                    <th>Jenis Surat</th>
                    <th>Perihal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($letters as $letter)
                <tr>
                    <td>{{ $letter->archive_number }}</td>
                    <td>
                        @if($letter->letter_type === 'pengantar')
                            <span class="arsip-status-badge badge-surat-pengantar">Surat Pengantar</span>
                        @elseif($letter->letter_type === 'undangan')
                            <span class="arsip-status-badge badge-surat-undangan">Surat Undangan</span>
                        @elseif($letter->letter_type === 'tugas')
                            <span class="arsip-status-badge badge-surat-tugas">Surat Tugas</span>
                        @else
                            <span class="arsip-status-badge">{{ ucfirst($letter->letter_type) }}</span>
                        @endif
                    </td>
                    <td>{{ $letter->subject }}</td>
                    <td>{{ $letter->destination }}</td>
                    <td>{{ $letter->letter_date ? $letter->letter_date->translatedFormat('d F Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('suratkeluar.show', $letter->id) }}" class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('suratkeluar.edit', $letter->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('suratkeluar.destroy', $letter->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus surat ini?')" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data surat keluar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $letters->links() }}
    </div>
</div>
@endsection
