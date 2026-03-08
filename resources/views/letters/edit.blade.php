@extends('layouts.app')

@section('content')

<h3 class="mb-4">✏ Edit Surat Masuk</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('letters.update', $letter->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Surat masuk: type tidak boleh diubah --}}
            <input type="hidden" name="type" value="masuk">

            {{-- Nomor Surat (Archive Number) - Read Only --}}
            <div class="mb-3">
                <label class="form-label">Nomor Surat</label>
                <input type="text" class="form-control" value="{{ $letter->archive_number ?? '-' }}" readonly disabled>
                <small class="text-muted">Nomor surat otomatis dibuat dan tidak dapat diubah</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Perihal / Subject</label>
                <input type="text" name="subject" class="form-control"
                       value="{{ $letter->subject }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pengirim</label>
                <input type="text" name="sender" class="form-control"
                       value="{{ $letter->sender }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Diterima</label>
                @php
                    $receivedDate = $letter->received_date 
                        ? (is_string($letter->received_date) ? \Carbon\Carbon::parse($letter->received_date)->format('Y-m-d') : $letter->received_date->format('Y-m-d'))
                        : $letter->created_at->format('Y-m-d');
                @endphp
                <input type="date" name="received_date" class="form-control"
                       value="{{ $receivedDate }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prioritas</label>
                <select name="priority" class="form-control" required>
                    <option value="rendah" {{ $letter->priority == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ $letter->priority == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ $letter->priority == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Proses</label>
                <select name="process_status" class="form-control" required>
                    <option value="belum_diproses" {{ $letter->process_status == 'belum_diproses' ? 'selected' : '' }}>Belum Diproses</option>
                    <option value="diproses" {{ $letter->process_status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $letter->process_status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi / Keterangan</label>
                <textarea name="content" rows="4" class="form-control">{{ $letter->content }}</textarea>
            </div>

            {{-- LAMPIRAN --}}
            <div class="mb-3">
                <label class="form-label">Lampiran (PDF/IMG)</label>
                <input type="file" name="attachment" class="form-control">

                @if($letter->attachment && Storage::disk('public')->exists($letter->attachment))
                    <p class="mt-2">
                        Lampiran saat ini:
                        <a href="{{ asset('storage/' . $letter->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                    </p>
                @endif
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('letters.index') }}" class="btn btn-light">Batal</a>

        </form>

    </div>
</div>

@endsection
