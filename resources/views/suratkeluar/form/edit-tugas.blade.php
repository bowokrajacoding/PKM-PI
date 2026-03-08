@extends('layouts.app')

@section('title', 'Edit Surat Tugas')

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
                <i class="bi bi-person-badge text-primary me-2"></i>
                Edit Surat Perintah Tugas
            </h3>

            {{-- Nomor Surat (Read Only) --}}
            <div class="alert alert-info mb-4">
                <strong>Nomor Surat:</strong> {{ $letter->archive_number ?? '-' }}
                <small class="d-block text-muted mt-1">Nomor surat otomatis dibuat dan tidak dapat diubah</small>
            </div>

            <form action="{{ route('suratkeluar.update', $letter->id) }}" method="POST" id="editSuratTugasForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="letter_type" value="tugas">

                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">A. Yang Memberi Perintah</h5>

                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="pemberi_nama" class="form-control" 
                                       value="{{ old('pemberi_nama', $extraData['pemberi_nama'] ?? '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" name="pemberi_nip" class="form-control" 
                                       value="{{ old('pemberi_nip', $extraData['pemberi_nip'] ?? '') }}">
                                <span class="error-message" data-field="pemberi_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pangkat / Golongan</label>
                                <input type="text" name="pemberi_pangkat" class="form-control" 
                                       value="{{ old('pemberi_pangkat', $extraData['pemberi_pangkat'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <input type="text" name="pemberi_jabatan" class="form-control" 
                                       value="{{ old('pemberi_jabatan', $extraData['pemberi_jabatan'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Unit Kerja</label>
                                <input type="text" name="pemberi_unit" class="form-control" 
                                       value="{{ old('pemberi_unit', $extraData['pemberi_unit'] ?? 'Puskesmas Kutaraya') }}">
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">B. Detail Kegiatan</h5>

                            <div class="mb-3">
                                <label class="form-label">Tujuan (Kepada)</label>
                                <input type="text" name="destination" class="form-control" 
                                       value="{{ old('destination', $letter->destination) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dalam Rangka</label>
                                <input type="text" name="subject" class="form-control" 
                                       value="{{ old('subject', $letter->subject) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Hari</label>
                                <input type="text" name="hari_kegiatan" class="form-control" 
                                       value="{{ old('hari_kegiatan', $extraData['hari_kegiatan'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Kegiatan</label>
                                <input type="text" name="tanggal_kegiatan" class="form-control" 
                                       value="{{ old('tanggal_kegiatan', $extraData['tanggal_kegiatan'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Surat</label>
                                <input type="date" name="letter_date" class="form-control" 
                                       value="{{ old('letter_date', $letter->letter_date ? date('Y-m-d', strtotime($letter->letter_date)) : date('Y-m-d')) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tempat Ditetapkan</label>
                                <input type="text" name="tempat_ditetapkan" class="form-control" 
                                       value="{{ old('tempat_ditetapkan', $extraData['tempat_ditetapkan'] ?? 'Kayuagung') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR PEGAWAI YANG DITUGASKAN --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Pegawai yang Ditugaskan</h5>

                    <div id="pegawai-container">
                        @if(isset($extraData['pegawai']) && count($extraData['pegawai']) > 0)
                            @foreach($extraData['pegawai'] as $index => $pegawai)
                                <div class="pegawai-row card p-3 mb-3">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Nama</label>
                                            <input type="text" name="pegawai_nama[]" class="form-control" 
                                                   value="{{ old("pegawai_nama.$index", $pegawai['nama'] ?? '') }}" required>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">NIP</label>
                                            <input type="text" name="pegawai_nip[]" class="form-control" 
                                                   value="{{ old("pegawai_nip.$index", $pegawai['nip'] ?? '') }}">
                                            <span class="error-message" data-field="pegawai_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Pangkat / Gol</label>
                                            <input type="text" name="pegawai_pangkat[]" class="form-control" 
                                                   value="{{ old("pegawai_pangkat.$index", $pegawai['pangkat'] ?? '') }}">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Jabatan</label>
                                            <input type="text" name="pegawai_jabatan[]" class="form-control" 
                                                   value="{{ old("pegawai_jabatan.$index", $pegawai['jabatan'] ?? '') }}">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Unit Kerja</label>
                                            <input type="text" name="pegawai_unit[]" class="form-control" 
                                                   value="{{ old("pegawai_unit.$index", $pegawai['unit'] ?? 'Puskesmas Kutaraya') }}">
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="button" class="btn btn-danger btn-sm remove-pegawai" {{ $index === 0 && count($extraData['pegawai']) === 1 ? 'style=display:none;' : '' }}>
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="pegawai-row card p-3 mb-3">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Nama</label>
                                        <input type="text" name="pegawai_nama[]" class="form-control" 
                                               placeholder="Nama Pegawai" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">NIP</label>
                                        <input type="text" name="pegawai_nip[]" class="form-control" 
                                               placeholder="NIP Pegawai">
                                        <span class="error-message" data-field="pegawai_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Pangkat / Gol</label>
                                        <input type="text" name="pegawai_pangkat[]" class="form-control" 
                                               placeholder="Contoh: Penata Muda TK I/ III.b">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Jabatan</label>
                                        <input type="text" name="pegawai_jabatan[]" class="form-control" 
                                               placeholder="Contoh: Dokter Ahli Muda">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Unit Kerja</label>
                                        <input type="text" name="pegawai_unit[]" class="form-control" 
                                               value="Puskesmas Kutaraya">
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-pegawai" style="display:none;">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="button" id="add-pegawai" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pegawai
                    </button>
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
    const form = document.getElementById('editSuratTugasForm');

    document.getElementById('add-pegawai').addEventListener('click', function() {
        const container = document.getElementById('pegawai-container');
        const template = document.querySelector('.pegawai-row');
        const newRow = template.cloneNode(true);
        
        newRow.querySelectorAll('input').forEach(input => {
            if (!input.value.includes('Puskesmas')) {
                input.value = '';
            }
        });
        newRow.querySelector('.remove-pegawai').style.display = 'inline-block';
        container.appendChild(newRow);
        
        newRow.querySelector('.remove-pegawai').addEventListener('click', function() {
            newRow.remove();
        });
    });

    // Enable remove buttons for existing rows
    document.querySelectorAll('.remove-pegawai').forEach(btn => {
        if (btn.style.display !== 'none') {
            btn.addEventListener('click', function() {
                this.closest('.pegawai-row').remove();
            });
        }
    });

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
        
        // Validasi NIP Pemberi Perintah
        const pemberiNip = document.querySelector('[name="pemberi_nip"]');
        const pemberiNipError = document.querySelector('[data-field="pemberi_nip"]');
        if (pemberiNip && pemberiNip.value.trim() !== '' && !numberRegex.test(pemberiNip.value.trim())) {
            pemberiNip.classList.add('error');
            pemberiNipError.style.display = 'block';
            isValid = false;
            pemberiNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        // Validasi NIP Pegawai yang Ditugaskan (semua baris)
        const pegawaiNipInputs = document.querySelectorAll('[name="pegawai_nip[]"]');
        pegawaiNipInputs.forEach((input, index) => {
            const errorMsg = input.nextElementSibling;
            if (input.value.trim() !== '' && !numberRegex.test(input.value.trim())) {
                input.classList.add('error');
                errorMsg.style.display = 'block';
                isValid = false;
                // Gulir ke baris pertama yang error
                if (index === 0 && isValid === false) { // Hanya gulir ke error pertama
                    input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
@endsection

