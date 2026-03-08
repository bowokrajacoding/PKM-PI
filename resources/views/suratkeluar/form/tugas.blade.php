@extends('layouts.app')

@section('title', 'Buat Surat Tugas')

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
                Buat Surat Perintah Tugas
            </h3>

            <form action="{{ route('suratkeluar.store') }}" method="POST" id="tugasForm">
                @csrf
                <input type="hidden" name="letter_type" value="tugas">

                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">A. Yang Memberi Perintah</h5>

                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="pemberi_nama" class="form-control" 
                                       placeholder="Contoh: Candrawaty, S.Kep Ners" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" name="pemberi_nip" class="form-control" 
                                       placeholder="Contoh: 19780616 200903 2 003">
                                <span class="error-message" data-field="pemberi_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pangkat / Golongan</label>
                                <input type="text" name="pemberi_pangkat" class="form-control" 
                                       placeholder="Contoh: Penata TK I / III.d">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <input type="text" name="pemberi_jabatan" class="form-control" 
                                       placeholder="Contoh: Kepala Puskesmas">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Unit Kerja</label>
                                <input type="text" name="pemberi_unit" class="form-control" 
                                       placeholder="Contoh: Puskesmas Kutaraya" value="Puskesmas Kutaraya">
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
                                       placeholder="Contoh: Kepala Dinas Kesehatan Kab. OKI">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dalam Rangka</label>
                                <input type="text" name="subject" class="form-control" 
                                       placeholder="Contoh: Pertemuan Workshop Pelayanan Geriatri dan Lansia" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Hari</label>
                                <input type="text" name="hari_kegiatan" class="form-control" 
                                       placeholder="Contoh: Senin, Selasa, Rabu">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Kegiatan</label>
                                <input type="text" name="tanggal_kegiatan" class="form-control" 
                                       placeholder="Contoh: 24-26 November 2025">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Surat</label>
                                <input type="date" name="letter_date" class="form-control" 
                                       value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tempat Ditetapkan</label>
                                <input type="text" name="tempat_ditetapkan" class="form-control" 
                                       placeholder="Contoh: Kayuagung" value="Kayuagung">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR PEGAWAI YANG DITUGASKAN --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Pegawai yang Ditugaskan</h5>

                    <div id="pegawai-container">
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
                                           placeholder="Puskesmas Kutaraya" value="Puskesmas Kutaraya">
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-danger btn-sm remove-pegawai" style="display:none;">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-pegawai" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pegawai
                    </button>
                </div>

                <div class="text-end">
                    <a href="{{ route('suratkeluar.create') }}" class="btn btn-secondary me-2">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i>Simpan & Buat PDF
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
console.log("Script tugas.blade.php loaded.");
const mainForm = document.getElementById('tugasForm');
if (mainForm) {
    console.log("Main form found:", mainForm);
} else {
    console.log("Main form not found!");
}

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

mainForm.addEventListener('submit', function(e) {
    console.log('Form submission initiated.');
    e.preventDefault(); // Prevent default submission initially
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
    console.log('Validating pemberi_nip:', pemberiNip ? pemberiNip.value : 'N/A');
    if (pemberiNip && pemberiNip.value.trim() !== '' && !numberRegex.test(pemberiNip.value.trim())) {
        pemberiNip.classList.add('error');
        pemberiNipError.style.display = 'block';
        isValid = false;
        pemberiNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        console.log('pemberi_nip invalid. isValid:', isValid);
    }
    
    // Validasi NIP Pegawai yang Ditugaskan (semua baris)
    const pegawaiNipInputs = document.querySelectorAll('[name="pegawai_nip[]"]');
    pegawaiNipInputs.forEach((input, index) => {
        const errorMsg = input.nextElementSibling;
        console.log(`Validating pegawai_nip[${index}]:`, input.value);
        if (input.value.trim() !== '' && !numberRegex.test(input.value.trim())) {
            input.classList.add('error');
            errorMsg.style.display = 'block';
            if (isValid) { // Only scroll to the first error
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            isValid = false; // Set isValid to false regardless of scrolling
            console.log(`pegawai_nip[${index}] invalid. isValid:`, isValid);
        }
    });
    
    console.log('Final isValid:', isValid);
    if (isValid) {
        // If everything is valid, submit the form programmatically
        console.log('Form is valid. Submitting form.');
        e.target.submit();
    } else {
        console.log('Form is invalid. Preventing default submission.');
    }
});
</script>
@endpush
@endsection

