@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@push('styles')
<link href="{{ asset('css/dashboard-admin.css') }}?v={{ filemtime(public_path('css/dashboard-admin.css')) }}" rel="stylesheet">
@endpush

@section('content')

<div class="mb-4">
    <h2 class="fw-bold dashboard-title" style="color: #212121;">DASHBOARD</h2>
</div>

{{-- Dashboard Cards --}}
<div class="row g-3 mb-4">
    {{-- Surat Masuk Hari ini --}}
    <div class="col-12 col-sm-6 col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="bi bi-envelope"></i>
            </div>
            <div class="dashboard-card-title">Surat Masuk Hari ini</div>
            <div class="dashboard-card-number">{{ $todayIncoming ?? 0 }}</div>
            <a href="{{ route('letters.index') }}" class="dashboard-card-link">View Report</a>
        </div>
    </div>

    {{-- Surat Keluar Hari ini --}}
    <div class="col-12 col-sm-6 col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="bi bi-envelope-arrow-up"></i>
            </div>
            <div class="dashboard-card-title">Surat Keluar Hari ini</div>
            <div class="dashboard-card-number">{{ $todayOutgoing ?? 0 }}</div>
            <a href="{{ route('suratkeluar.index') }}" class="dashboard-card-link">View Report</a>
        </div>
    </div>

    {{-- Arsip Digital --}}
    <div class="col-12 col-sm-6 col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="bi bi-folder"></i>
            </div>
            <div class="dashboard-card-title">Arsip Digital</div>
            <div class="dashboard-card-number">{{ $totalArchives ?? 0 }}</div>
            <a href="{{ route('arsip.index') }}" class="dashboard-card-link">View Report</a>
        </div>
    </div>
</div>

{{-- Trend Chart Section --}}
<div class="chart-container">
    <h3 class="chart-title">Tren Surat Diproses per Bulan</h3>
    <div class="chart-wrapper">
        <canvas id="monthlyChart"></canvas>
    </div>
</div>

{{-- Recent Letters Section --}}
<div class="recent-letters-container">
    <div class="recent-letters-header">
        <h3 class="recent-letters-title">Recent Letters</h3>
        <select id="letterFilter" class="form-select form-select-sm" style="width: auto; max-width: 150px;">
            <option value="all">ALL</option>
            <option value="masuk">Surat Masuk</option>
            <option value="keluar">Surat Keluar</option>
        </select>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul Surat</th>
                    <th>Tanggal</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent as $index => $item)
                <tr data-letter-type="{{ $item->type }}">
                    <td>{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $item->subject ?? ($item->sender ?? 'N/A') }}</td>
                    <td>
    @if($item->type === 'masuk')
        {{ $item->received_date ? $item->received_date->format('d/m/Y') : 'N/A' }}
    @else
        {{ $item->letter_date ? $item->letter_date->format('d/m/Y') : 'N/A' }}
    @endif
</td>
                    <td>
                        @if($item->type === 'masuk')
                            <a href="{{ route('letters.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('letters.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('letters.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('suratkeluar.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('suratkeluar.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suratkeluar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Tidak ada surat terbaru</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('monthlyChart');
    
    const monthlyData = @json($monthlyStats ?? []);
    
    const monthMap = {
        'Jan': 'Januari',
        'Feb': 'Februari',
        'Mar': 'Maret',
        'Apr': 'April',
        'May': 'Mei',
        'Jun': 'Juni',
        'Jul': 'Juli',
        'Aug': 'Agustus',
        'Sep': 'September',
        'Oct': 'Oktober',
        'Nov': 'November',
        'Dec': 'Desember'
    };
    
    const labels = monthlyData.map(item => monthMap[item.month] || item.month);
    const totalData = monthlyData.map(item => (parseInt(item.masuk) || 0) + (parseInt(item.keluar) || 0));

    const monthlyChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Surat Diproses',
                data: totalData,
                backgroundColor: '#64b5f6',
                borderColor: '#1976d2',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            onClick: (e, elements) => {
                if (elements.length > 0) {
                    const clickedElementIndex = elements[0].index;
                    const monthName = labels[clickedElementIndex];

                    // Find the original three-letter month code
                    let originalMonthCode = '';
                    for (const key in monthMap) {
                        if (monthMap[key] === monthName) {
                            originalMonthCode = key;
                            break;
                        }
                    }

                    // Map three-letter month code to month number (1-12)
                    const monthNumberMap = {
                        'Jan': 1, 'Feb': 2, 'Mar': 3, 'Apr': 4, 'May': 5, 'Jun': 6,
                        'Jul': 7, 'Aug': 8, 'Sep': 9, 'Oct': 10, 'Nov': 11, 'Dec': 12
                    };
                    const monthNumber = monthNumberMap[originalMonthCode];

                    if (monthNumber) {
                        const currentYear = new Date().getFullYear(); // Assuming current year for archive
                        window.location.href = `/arsip?month=${monthNumber}&year=${currentYear}`;
                    }
                }
            },
            responsive: true,
            maintainAspectRatio: false,
            resizeDelay: 0,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 2
                    },
                    grid: {
                        color: '#e0e0e0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Handle window resize untuk chart
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (monthlyChart) {
                monthlyChart.resize();
            }
        }, 100);
    });
    
    // Filter table by letter type
    document.getElementById('letterFilter').addEventListener('change', function() {
        const filterValue = this.value;
        const rows = document.querySelectorAll('tbody tr[data-letter-type]');
        
        rows.forEach(row => {
            if (filterValue === 'all') {
                row.style.display = '';
            } else {
                const letterType = row.getAttribute('data-letter-type');
                row.style.display = (letterType === filterValue) ? '' : 'none';
            }
        });
    });
</script>
@endpush
