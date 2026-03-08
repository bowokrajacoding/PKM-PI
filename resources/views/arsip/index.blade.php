@extends('layouts.app')

@section('title', 'Arsip Digital')

@push('styles')
<link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
@endpush

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@php
    $currentYear = $year ?: date('Y');
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<div class="arsip-container">
    {{-- SEARCH BAR KHUSUS ARSIP --}}
    <div class="card shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('arsip.index') }}" id="arsipSearchForm">
                <div class="row g-3 align-items-end">
                    {{-- Search Input --}}
                    <div class="col-md-10">
                        <input type="text" 
                               name="search" 
                               class="form-control"
                               placeholder="Cari berdasarkan Nomor Arsip, Nama Pegawai, Jenis Surat, Hari, atau Status..."
                               value="{{ $search }}">
                    </div>

                    {{-- Hidden fields untuk month dan year --}}
                    @if($month)
                        <input type="hidden" name="month" value="{{ $month }}">
                    @endif
                    @if($year)
                        <input type="hidden" name="year" value="{{ $year }}">
                    @endif

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Cari
                        </button>
                    </div>
                </div>
                @if($search)
                <div class="row mt-2">
                    <div class="col-12">
                        <a href="{{ route('arsip.index', array_merge(request()->except('search'), ['month' => $month, 'year' => $year])) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset Pencarian
                        </a>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="arsip-main">
        {{-- TITLE --}}
        <h1 class="arsip-title">Arsip Digital</h1>

        {{-- MONTHLY ARCHIVE FOLDERS --}}
        <div class="arsip-monthly-section">
            <button class="arsip-month-arrow" id="prevMonth">
                <i class="bi bi-chevron-left"></i>
            </button>
            
            <div class="arsip-month-cards">
                @foreach([-1, 0, 1] as $offset)
                    @php
                        $displayMonth = $month ? (int)$month + $offset : (int)date('n') + $offset;
                        if ($displayMonth < 1) { $displayMonth += 12; $displayYear = $currentYear - 1; }
                        else if ($displayMonth > 12) { $displayMonth -= 12; $displayYear = $currentYear + 1; }
                        else { $displayYear = $currentYear; }
                        
                        $isActive = (int)($month ?: date('n')) === $displayMonth;
                    @endphp
                    <a href="{{ route('arsip.index', array_merge(['month' => $displayMonth, 'year' => $displayYear], request()->except(['month', 'year']))) }}" 
                       class="arsip-month-card {{ $isActive ? 'active' : '' }}">
                        <i class="bi bi-folder-fill"></i>
                        <span>{{ $monthNames[$displayMonth] }}</span>
                    </a>
                @endforeach
            </div>
            
            <button class="arsip-month-arrow" id="nextMonth">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        {{-- MAIN ARCHIVE LIST --}}
        <div class="arsip-recently-section mb-4">
            <div class="arsip-section-header">
                <h3 class="arsip-section-title">Daftar Arsip Digital</h3>
                <button class="arsip-refresh-btn" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            
            <div class="arsip-table-wrapper">
                <table class="arsip-table">
                    <thead>
                        <tr>
                            <th>Nomor Arsip</th>
                            <th>Nama Pegawai</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Size</th>
                            <th>Scan File</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($letters as $letter)
                            @php
                                $namaPegawai = $letter->sender ?? $letter->destination ?? '-';
                                
                                if ($letter->letter_type) {
                                    $jenisSurat = 'Surat ' . ucfirst($letter->letter_type);
                                } else {
                                    $jenisSurat = $letter->type === 'masuk' ? 'Surat Masuk' : 'Surat Keluar';
                                }
                                
                                $attachmentPath = $letter->attachment ?? $letter->pdf_path;
                                $sizeKb = '-';
                                if ($attachmentPath) {
                                    try {
                                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($attachmentPath)) {
                                            $sizeKb = round(\Illuminate\Support\Facades\Storage::disk('public')->size($attachmentPath) / 1024) . ' kb';
                                        }
                                    } catch (\Exception $e) {
                                        $sizeKb = '-';
                                    }
                                }
                                
                                $statusText = $letter->status ?? 'Done';
                                if ($letter->type === 'masuk' && $letter->process_status) {
                                    $statusText = ucfirst(str_replace('_', ' ', $letter->process_status));
                                }

                                $statusClass = '';
                                if (strtolower($statusText) === 'done' || strtolower($statusText) === 'selesai') {
                                    $statusClass = 'done';
                                } elseif (strtolower($statusText) === 'diproses') {
                                    $statusClass = 'in-process';
                                } elseif (strtolower($statusText) === 'final') {
                                    $statusClass = 'final';
                                }
                            @endphp
                            <tr>
                                <td>{{ $letter->archive_number ?? '-' }}</td>
                                <td>{{ $namaPegawai }}</td>
                                <td>
                                    @php
                                        $jenisSuratClass = '';
                                        if (Str::contains(strtolower($jenisSurat), 'masuk')) {
                                            $jenisSuratClass = 'badge-surat-masuk';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'keluar')) {
                                            $jenisSuratClass = 'badge-surat-keluar';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'pengantar')) {
                                            $jenisSuratClass = 'badge-surat-pengantar';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'undangan')) {
                                            $jenisSuratClass = 'badge-surat-undangan';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'tugas')) {
                                            $jenisSuratClass = 'badge-surat-tugas';
                                        }
                                    @endphp
                                    <span class="arsip-status-badge {{ $jenisSuratClass }}">
                                        {{ $jenisSurat }}
                                    </span>
                                </td>
                                <td>
                                    @if($letter->type === 'masuk')
                                        {{ optional($letter->received_date)->format('d/m/Y') }}
                                    @else
                                        {{ optional($letter->letter_date)->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="arsip-status-badge {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td>{{ $sizeKb }}</td>
                                <td>
                                    @if($letter->scanned_file_path)
                                        <a href="{{ $letter->scannedFileUrl() }}" target="_blank" class="btn btn-sm btn-primary" title="Lihat Scan">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat
                                        </a>
                                        <button type="button" class="btn btn-sm btn-warning mt-1" data-bs-toggle="modal" data-bs-target="#uploadScanModal" data-letter-id="{{ $letter->id }}" title="Ubah Scan">
                                            <i class="bi bi-pencil"></i> Ubah
                                        </button>
                                        <form action="{{ route('arsip.deleteScan', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus file scan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mt-1" title="Hapus Scan">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#uploadScanModal" data-letter-id="{{ $letter->id }}" title="Upload Scan">
                                            <i class="bi bi-upload"></i> Upload
                                        </button>
                                    @endif
                                </td>
                                <td>
                                    <div class="arsip-actions">
                                        <a href="{{ route('arsip.show', $letter->id) }}" 
                                           class="btn btn-sm btn-info" title="Lihat Detail"> 
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->hasRole('admin'))
                                            @if($letter->type === 'masuk')
                                                <a href="{{ route('letters.edit', $letter->id) }}" 
                                                   class="btn btn-sm btn-warning" title="Edit"> 
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('letters.destroy', $letter->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('suratkeluar.edit', $letter->id) }}" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('suratkeluar.destroy', $letter->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada surat dalam arsip.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $letters->links() }}
            </div>
        </div>

        {{-- RECENTLY VIEW SECTION --}}
        <div class="arsip-recently-section">
            <div class="arsip-section-header">
                <h3 class="arsip-section-title">Recently View</h3>
                <button class="arsip-refresh-btn" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            
            <div class="arsip-table-wrapper">
                <table class="arsip-table">
                    <thead>
                        <tr>
                            <th>Nomor Arsip</th>
                            <th>Nama Pegawai</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Size</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentlyViewed as $rv)
                            @php
                                $namaPegawai = $rv->sender ?? $rv->destination ?? '-';
                                
                                if ($rv->letter_type) {
                                    $jenisSurat = 'Surat ' . ucfirst($rv->letter_type);
                                } else {
                                    $jenisSurat = $rv->type === 'masuk' ? 'Surat Masuk' : 'Surat Keluar';
                                }
                                
                                $attachmentPath = $rv->attachment ?? $rv->pdf_path;
                                $sizeKb = '-';
                                if ($attachmentPath) {
                                    try {
                                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($attachmentPath)) {
                                            $sizeKb = round(\Illuminate\Support\Facades\Storage::disk('public')->size($attachmentPath) / 1024) . ' kb';
                                        }
                                    } catch (\Exception $e) {
                                        $sizeKb = '-';
                                    }
                                }
                                
                                $statusText = $rv->status ?? 'Done';
                                if ($rv->type === 'masuk' && $rv->process_status) {
                                    $statusText = ucfirst(str_replace('_', ' ', $rv->process_status));
                                }

                                $statusClass = '';
                                if (strtolower($statusText) === 'done' || strtolower($statusText) === 'selesai') {
                                    $statusClass = 'done';
                                } elseif (strtolower($statusText) === 'diproses') {
                                    $statusClass = 'in-process';
                                } elseif (strtolower($statusText) === 'final') {
                                    $statusClass = 'final';
                                }
                            @endphp
                            <tr>
                                <td>{{ $rv->archive_number ?? '-' }}</td>
                                <td>{{ $namaPegawai }}</td>
                                <td>
                                    @php
                                        $jenisSuratClass = '';
                                        if (Str::contains(strtolower($jenisSurat), 'masuk')) {
                                            $jenisSuratClass = 'badge-surat-masuk';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'keluar')) {
                                            $jenisSuratClass = 'badge-surat-keluar';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'pengantar')) {
                                            $jenisSuratClass = 'badge-surat-pengantar';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'undangan')) {
                                            $jenisSuratClass = 'badge-surat-undangan';
                                        } elseif (Str::contains(strtolower($jenisSurat), 'tugas')) {
                                            $jenisSuratClass = 'badge-surat-tugas';
                                        }
                                    @endphp
                                    <span class="arsip-status-badge {{ $jenisSuratClass }}">
                                        {{ $jenisSurat }}
                                    </span>
                                </td>
                                <td>
                                    @if($rv->type === 'masuk')
                                        {{ optional($rv->received_date)->format('d/m/Y') }}
                                    @else
                                        {{ optional($rv->letter_date)->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="arsip-status-badge {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td>{{ $sizeKb }}</td>
                                <td>
                                    <div class="arsip-actions">
                                        <a href="{{ route('arsip.show', $rv->id) }}" 
                                           class="btn btn-sm btn-info" title="Lihat Detail"> 
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->hasRole('admin'))
                                            @if($rv->type === 'masuk')
                                                <a href="{{ route('letters.edit', $rv->id) }}" 
                                                   class="btn btn-sm btn-warning" title="Edit"> 
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('letters.destroy', $rv->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('letters.edit', $rv->id) }}" 
                                                   class="btn btn-sm btn-warning" title="Edit"> 
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('suratkeluar.destroy', $rv->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" 
                                                            title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada surat yang baru dilihat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Upload Scan -->
<div class="modal fade" id="uploadScanModal" tabindex="-1" aria-labelledby="uploadScanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadScanModalLabel">Upload/Ubah File Scan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="uploadScanForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="file" name="scanned_file" class="form-control" accept=".pdf" required>
                    <small class="form-text text-muted">Hanya file PDF yang diizinkan (maks 2MB).</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Unggah File</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Navigasi bulan dengan arrow buttons
    document.getElementById('prevMonth')?.addEventListener('click', function() {
        const currentMonth = {{ $month ?: date('n') }};
        const currentYear = {{ $currentYear }};
        let prevMonth = currentMonth - 1;
        let prevYear = currentYear;
        
        if (prevMonth < 1) {
            prevMonth = 12;
            prevYear = currentYear - 1;
        }
        
        const params = new URLSearchParams(window.location.search);
        params.set('month', prevMonth);
        params.set('year', prevYear);
        window.location.href = '{{ route("arsip.index") }}?' + params.toString();
    });
    
    document.getElementById('nextMonth')?.addEventListener('click', function() {
        const currentMonth = {{ $month ?: date('n') }};
        const currentYear = {{ $currentYear }};
        let nextMonth = currentMonth + 1;
        let nextYear = currentYear;
        
        if (nextMonth > 12) {
            nextMonth = 1;
            nextYear = currentYear + 1;
        }
        
        const params = new URLSearchParams(window.location.search);
        params.set('month', nextMonth);
        params.set('year', nextYear);
        window.location.href = '{{ route("arsip.index") }}?' + params.toString();
    });

    // Logika untuk Modal Upload Scan
    const uploadScanModal = document.getElementById('uploadScanModal');
    uploadScanModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Tombol yang memicu modal
        const letterId = button.getAttribute('data-letter-id');
        const form = uploadScanModal.querySelector('#uploadScanForm');
        form.action = `/arsip/${letterId}/upload-scan`;
    });
</script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadScanModal = document.getElementById('uploadScanModal');
        if (uploadScanModal) {
            uploadScanModal.addEventListener('shown.bs.modal', function () {
                console.log('Modal Upload Scan telah ditampilkan.');
                // Pindahkan modal ke body untuk memastikan stacking context yang benar
                document.body.appendChild(uploadScanModal);
            });
        }
    });
</script>
@endpush

@endsection
