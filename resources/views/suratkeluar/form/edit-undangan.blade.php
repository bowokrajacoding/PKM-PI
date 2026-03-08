@extends('layouts.app')

@section('title', 'Edit Surat Undangan')

@section('content')
<style>
    .error-message {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25em;
        display: none;
    }
    .form-control.error {
        border-color: #dc3545;
    }
</style>
<div class="container">
    <div class="card shadow-sm border-0" style="border-radius: 20px;">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">
                <i class="bi bi-envelope-paper text-primary me-2"></i>
                Edit Surat Undangan
            </h3>

            {{-- Nomor Surat (Read Only) --}}
            <div class="alert alert-info mb-4">
                <strong>Nomor Surat:</strong> {{ $letter->archive_number ?? '-' }}
                <small class="d-block text-muted mt-1">Nomor surat otomatis dibuat dan tidak dapat diubah</small>
            </div>

            <form action="{{ route('suratkeluar.update', $letter->id) }}" method="POST" id="editSuratUndanganForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="letter_type" value="undangan">

                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">A. Informasi Surat</h5>

                            <div class="mb-3">
                                <label class="form-label">Kepada Yth</label>
                                <input type="text" name="destination" class="form-control" 
                                       value="{{ old('destination', $letter->destination) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lampiran</label>
                                <input type="text" name="lampiran" class="form-control" 
                                       value="{{ old('lampiran', $extraData['lampiran'] ?? '-') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Perihal</label>
                                <input type="text" name="subject" class="form-control" 
                                       value="{{ old('subject', $letter->subject) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Surat</label>
                                <input type="date" name="letter_date" class="form-control" 
                                       value="{{ old('letter_date', $letter->letter_date ? date('Y-m-d', strtotime($letter->letter_date)) : date('Y-m-d')) }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">B. Detail Kegiatan</h5>

                            <div class="mb-3">
                                <label class="form-label">Hari Pelaksanaan</label>
                                <input type="text" name="hari_kegiatan" class="form-control" 
                                       value="{{ old('hari_kegiatan', $extraData['hari_kegiatan'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal_kegiatan" class="form-control" 
                                       value="{{ old('tanggal_kegiatan', isset($extraData['tanggal_kegiatan']) ? date('Y-m-d', strtotime($extraData['tanggal_kegiatan'])) : '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Waktu</label>
                                <input type="text" name="waktu_kegiatan" class="form-control" 
                                       value="{{ old('waktu_kegiatan', $extraData['waktu_kegiatan'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tempat</label>
                                <input type="text" name="tempat_kegiatan" class="form-control" 
                                       value="{{ old('tempat_kegiatan', $extraData['tempat_kegiatan'] ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ISI SURAT --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Isi Surat</h5>
                    <textarea name="content" rows="5" class="form-control">{{ old('content', 'Bersama ini disampaikan bahwa kami Puskesmas Kutaraya akan mengadakan kegiatan Pemberian Obat Pencegahan Massal (POPM) Kecacingan yang akan diberikan pada anak usia 1 – 12 Tahun. Adapun tujuan dari kegiatan tersebut untuk mengobati dan mencegah kecacingan yang dapat menghambat pertumbuhan pada anak.

Sehubungan dengan kegiatan tersebut, maka kami memohon bantuan Bapak/Ibu untuk menyiapkan waktu dan tempat pelaksanaan kegiatan :') }}</textarea>
                </div>

                {{-- CATATAN/NB --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">D. Catatan (Nb)</h5>
                    <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $extraData['catatan'] ?? 'Mohon untuk di persiapkan Fotocopy Absensi Seluruh siswa') }}</textarea>
                </div>

                {{-- PENANDATANGAN --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">E. Penandatangan</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Nama</label>
                            <input type="text" name="sender_name" class="form-control" 
                                   value="{{ old('sender_name', $extraData['sender_name'] ?? '') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="sender_position" class="form-control" 
                                   value="{{ old('sender_position', $extraData['sender_position'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP</label>
                            <input type="text" name="sender_nip" class="form-control" 
                                   value="{{ old('sender_nip', $extraData['sender_nip'] ?? '') }}">
                            <span class="error-message" data-field="sender_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('suratkeluar.index') }}" class="btn btn-secondary me-2">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editSuratUndanganForm');

    form.addEventListener('submit', function(e) {
        let isValid = true;
        const numberRegex = /^[0-9\s-]*$/;
        
        // Reset semua error
        document.querySelectorAll('.error-message').forEach(msg => {
            msg.style.display = 'none';
        });
        document.querySelectorAll('.form-control').forEach(input => {
            input.classList.remove('error');
        });
        
        // Validasi NIP Penandatangan
        const senderNip = document.querySelector('[name="sender_nip"]');
        const senderNipError = document.querySelector('[data-field="sender_nip"]');
        if (senderNip && senderNip.value.trim() !== '' && !numberRegex.test(senderNip.value.trim())) {
            senderNip.classList.add('error');
            senderNipError.style.display = 'block';
            isValid = false;
            senderNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endpush

@endsection

