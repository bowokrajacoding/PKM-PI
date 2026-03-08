@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0" style="border-radius: 18px;">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    Detail Surat Keluar
                </h3>
                <div>
                    @if($letter->pdf_path)
                        <a href="{{ route('suratkeluar.download', $letter->id) }}" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Download PDF
                        </a>
                    @endif
                    <a href="{{ route('suratkeluar.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>

            {{-- INFO SURAT --}}
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><strong>Nomor Surat</strong></td>
                            <td>: {{ $letter->archive_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Surat</strong></td>
                            <td>: 
                                @if($letter->letter_type == 'pengantar')
                                    <span class="badge bg-info">Surat Pengantar</span>
                                @elseif($letter->letter_type == 'undangan')
                                    <span class="badge bg-success">Surat Undangan</span>
                                @elseif($letter->letter_type == 'tugas')
                                    <span class="badge bg-warning text-dark">Surat Tugas</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Perihal</strong></td>
                            <td>: {{ $letter->subject }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tujuan</strong></td>
                            <td>: {{ $letter->destination }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Dibuat</strong></td>
                            <td>: {{ $letter->letter_date ? \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat oleh</strong></td>
                            <td>: {{ $letter->user->name ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- PREVIEW PDF --}}
            @if($letter->pdf_path)
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Preview Surat</h5>
                    <iframe src="{{ Storage::url($letter->pdf_path) }}" 
                            width="100%" 
                            height="600" 
                            style="border: 1px solid #ddd; border-radius: 10px;">
                    </iframe>
                </div>
            @endif

            {{-- RIWAYAT AKTIVITAS --}}
            <div class="mt-4 pt-3 border-top">
                <h5 class="fw-bold mb-3">Riwayat Aktivitas</h5>
                @if($letter->activities && $letter->activities->count() > 0)
                    <ul class="list-group">
                        @foreach($letter->activities as $act)
                            <li class="list-group-item">
                                <strong>{{ $act->user->name ?? 'System' }}</strong> - {{ $act->notes ?? $act->action }}<br>
                                <small class="text-muted">{{ $act->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}</small>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Belum ada aktivitas.</p>
                @endif
            </div>

            {{-- AKSI --}}
            @if(auth()->user()->hasRole('admin'))
                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('suratkeluar.edit', $letter->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit Surat
                    </a>
                    <form action="{{ route('suratkeluar.destroy', $letter->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus surat ini?')" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
