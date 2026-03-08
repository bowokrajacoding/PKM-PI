
@php
use Illuminate\Support\Facades\Storage;
@endphp

<div class="container">
    <div class="card shadow-sm border-0" style="border-radius: 18px;">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    Detail Arsip
                </h3>
                <div>
                    @php
                        $filePath = $letter->type === 'keluar' ? $letter->pdf_path : $letter->attachment;
                        $fileExists = $filePath && Storage::disk('public')->exists($filePath);
                        $downloadRoute = $letter->type === 'keluar' ? route('suratkeluar.download', $letter->id) : route('letters.download', $letter->id);
                    @endphp

                    @if($fileExists)
                        <a href="{{ $downloadRoute }}" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Unduh File
                        </a>
                    @endif
                    <a href="{{ route('arsip.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Arsip
                    </a>
                </div>
            </div>

            {{-- INFO SURAT --}}
            <div class="row">
                <div class="col-md-7">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Nomor Arsip</strong></td>
                            <td>: {{ $letter->archive_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Perihal</strong></td>
                            <td>: {{ $letter->subject }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Surat</strong></td>
                            <td>: 
                                <span class="badge bg-{{ $letter->type == 'masuk' ? 'info' : 'success' }}">
                                    {{ $letter->type == 'masuk' ? 'SURAT MASUK' : 'SURAT KELUAR' }}
                                </span>
                            </td>
                        </tr>
                        @if($letter->type === 'masuk')
                            <tr>
                                <td><strong>Pengirim</strong></td>
                                <td>: {{ $letter->sender ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Diterima</strong></td>
                                <td>: {{ $letter->received_date ? \Carbon\Carbon::parse($letter->received_date)->translatedFormat('d F Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Prioritas</strong></td>
                                <td>: 
                                    @if($letter->priority == 'tinggi')
                                        <span class="badge bg-danger">Tinggi</span>
                                    @elseif($letter->priority == 'sedang')
                                        <span class="badge bg-warning text-dark">Sedang</span>
                                    @else
                                        <span class="badge bg-secondary">Rendah</span>
                                    @endif
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td><strong>Penerima</strong></td>
                                <td>: {{ $letter->destination ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Surat</strong></td>
                                <td>: {{ $letter->letter_date ? \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') : '-' }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td><strong>Dibuat Oleh</strong></td>
                            <td>: {{ $letter->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- PREVIEW --}}
            @if($fileExists)
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Pratinjau Berkas</h5>
                    @php
                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                        $fileUrl = asset('storage/' . $filePath);
                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
                        $pdfExtensions = ['pdf'];
                    @endphp

                    @if(in_array($extension, $pdfExtensions))
                        <iframe src="{{ $fileUrl }}#toolbar=0" width="100%" height="600" style="border: 1px solid #ddd; border-radius: 10px;"></iframe>
                    @elseif(in_array($extension, $imageExtensions))
                        <div style="border: 1px solid #ddd; border-radius: 10px; padding: 20px; background: #f5f5f5; text-align: center;">
                            <img src="{{ $fileUrl }}" alt="Pratinjau Lampiran" style="max-width: 100%; max-height: 600px; object-fit: contain; border-radius: 8px;">
                        </div>
                    @else
                        <div style="border: 1px solid #ddd; border-radius: 10px; padding: 40px; background: #f5f5f5; text-align: center;">
                            <i class="bi bi-file-earmark-break" style="font-size: 64px; color: #757575;"></i>
                            <p class="mt-3 text-muted">Preview tidak tersedia untuk file jenis .{{ $extension }}</p>
                            <p class="text-muted"><small>Silakan download file untuk membuka</small></p>
                        </div>
                    @endif
                </div>
            @else
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Pratinjau Berkas</h5>
                    <div class="alert alert-secondary text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        @if($letter->type === 'keluar')
                            PDF untuk surat ini belum dibuat atau tidak ditemukan.
                        @else
                            Tidak ada lampiran pada surat ini.
                        @endif
                    </div>
                </div>
            @endif

            {{-- RIWAYAT AKTIVITAS --}}
            @if($letter->activities && $letter->activities->count() > 0)
            <div class="mt-4 pt-4 border-top">
                <h5 class="fw-bold mb-3">Riwayat Aktivitas</h5>
                <ul class="list-group list-group-flush">
                    @foreach($letter->activities as $activity)
                        <li class="list-group-item px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <p class="mb-1"><strong>{{ $activity->user->name ?? 'Sistem' }}</strong> &mdash; <span class="text-muted">{{ $activity->notes ?? $activity->action }}</span></p>
                                <small>{{ $activity->created_at->setTimezone('Asia/Jakarta')->diffForHumans() }}</small>
                            </div>
                            <small class="text-muted">{{ $activity->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</small>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- AKSI ADMIN --}}
            @if(auth()->user()->hasRole('admin'))
                <div class="mt-4 pt-4 border-top">
                    @if($letter->type === 'masuk')
                        <a href="{{ route('letters.edit', $letter->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit Surat
                        </a>
                        <form action="{{ route('letters.destroy', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus surat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    @else
                        <a href="{{ route('suratkeluar.edit', $letter->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit Surat
                        </a>
                        <form action="{{ route('suratkeluar.destroy', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus surat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    @endif
                </div>
            @endif

        </div>
    </div>
</div>
