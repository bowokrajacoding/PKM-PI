@extends('layouts.app')

@section('title', 'Edit Surat Pengantar')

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
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Edit Surat Pengantar
            </h3>

            {{-- Nomor Surat (Read Only) --}}
            <div class="alert alert-info mb-4">
                <strong>Nomor Surat:</strong> {{ $letter->archive_number ?? '-' }}
                <small class="d-block text-muted mt-1">Nomor surat otomatis dibuat dan tidak dapat diubah</small>
            </div>

            <form action="{{ route('suratkeluar.update', $letter->id) }}" method="POST" id="editSuratPengantarForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="letter_type" value="pengantar">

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
                                <label class="form-label">Jabatan Tujuan</label>
                                <input type="text" name="destination_position" class="form-control" 
                                       value="{{ old('destination_position', $extraData['destination_position'] ?? '') }}">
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
                            <h5 class="fw-bold mb-3">B. Pengirim (Yang Bertanda Tangan)</h5>

                            <div class="mb-3">
                                <label class="form-label">Nama Pengirim</label>
                                <input type="text" name="sender_name" class="form-control" 
                                       value="{{ old('sender_name', $extraData['sender_name'] ?? '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIP Pengirim</label>
                                <input type="text" name="sender_nip" class="form-control" 
                                       value="{{ old('sender_nip', $extraData['sender_nip'] ?? '') }}">
                                <span class="error-message" data-field="sender_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pangkat/Golongan</label>
                                <input type="text" name="sender_rank" class="form-control" 
                                       value="{{ old('sender_rank', $extraData['sender_rank'] ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan Pengirim</label>
                                <input type="text" name="sender_position" class="form-control" 
                                       value="{{ old('sender_position', $extraData['sender_position'] ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABEL DATA PEGAWAI --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Data Pegawai yang Diusulkan</h5>

                    <div id="pegawai-container">
                        @if(isset($extraData['pegawai']) && count($extraData['pegawai']) > 0)
                            @foreach($extraData['pegawai'] as $index => $pegawai)
                                <div class="pegawai-row row mb-2">
                                    <div class="col-md-4">
                                        <input type="text" name="pegawai_nama[]" class="form-control" 
                                               value="{{ old("pegawai_nama.$index", $pegawai['nama'] ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="pegawai_nip[]" class="form-control" 
                                               value="{{ old("pegawai_nip.$index", $pegawai['nip'] ?? '') }}">
                                    <span class="error-message" data-field="pegawai_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="pegawai_keterangan[]" class="form-control" 
                                               value="{{ old("pegawai_keterangan.$index", $pegawai['keterangan'] ?? '') }}">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm remove-pegawai" {{ $index === 0 && count($extraData['pegawai']) === 1 ? 'style=display:none;' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="pegawai-row row mb-2">
                                <div class="col-md-4">
                                    <input type="text" name="pegawai_nama[]" class="form-control" 
                                           placeholder="Nama Pegawai" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="pegawai_nip[]" class="form-control" 
                                           placeholder="NIP">
                                    <span class="error-message" data-field="pegawai_nip">Hanya boleh mengandung angka</span>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="pegawai_keterangan[]" class="form-control" 
                                           placeholder="Keterangan">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-pegawai" style="display:none;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="button" id="add-pegawai" class="btn btn-outline-primary btn-sm mt-2">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pegawai
                    </button>
                </div>

                {{-- ISI SURAT --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">D. Isi Surat</h5>
                    <textarea name="content" rows="4" class="form-control">{{ old('content', 'Dengan ini kami mengusulkan perubahan data pegawai pada Data SI-ASN Unit Kerja Puskesmas Kutaraya pada atas nama pegawai :') }}</textarea>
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
console.log('Script edit-pengantar.blade.php loaded');
document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editSuratPengantarForm');

        document.getElementById('add-pegawai').addEventListener('click', function() {
            const container = document.getElementById('pegawai-container');
            const newRow = document.querySelector('.pegawai-row').cloneNode(true);
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelector('.remove-pegawai').style.display = 'block';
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
        
        // Validasi NIP Pengirim
        const senderNip = document.querySelector('[name="sender_nip"]');
        const senderNipError = document.querySelector('[data-field="sender_nip"]');
        console.log('Sender NIP:', senderNip ? senderNip.value.trim() : 'N/A');
        console.log('Sender NIP test result:', senderNip ? numberRegex.test(senderNip.value.trim()) : 'N/A');
        if (senderNip && senderNip.value.trim() !== '' && !numberRegex.test(senderNip.value.trim())) {
            senderNip.classList.add('error');
            senderNipError.style.display = 'block';
            isValid = false;
            senderNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        // Validasi NIP Pegawai yang Diusulkan (semua baris)
        const pegawaiNipInputs = document.querySelectorAll('[name="pegawai_nip[]"]');
        pegawaiNipInputs.forEach((input, index) => {
            const errorMsg = input.nextElementSibling;
            console.log(`Pegawai NIP[${index}]:`, input.value.trim());
            console.log(`Pegawai NIP[${index}] test result:`, numberRegex.test(input.value.trim()));
            if (input.value.trim() !== '' && !numberRegex.test(input.value.trim())) {
                input.classList.add('error');
                errorMsg.style.display = 'block';
                if (isValid) { // Only scroll to the first error
                    input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                isValid = false; // Set isValid to false regardless of scrolling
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

