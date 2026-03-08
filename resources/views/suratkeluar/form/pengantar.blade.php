@extends('layouts.app')

@section('title', 'Buat Surat Pengantar')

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
                Buat Surat Pengantar
            </h3>

            <form action="{{ route('suratkeluar.store') }}" method="POST" id="pengantarForm">
                @csrf
                <input type="hidden" name="letter_type" value="pengantar">

                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">A. Informasi Surat</h5>

                            <div class="mb-3">
                                <label class="form-label">Kepada Yth</label>
                                <input type="text" name="destination" class="form-control" 
                                       placeholder="Contoh: Kepala Dinas Kesehatan" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan Tujuan</label>
                                <input type="text" name="destination_position" class="form-control" 
                                       placeholder="Contoh: Kabid Kepegawaian">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Perihal</label>
                                <input type="text" name="subject" class="form-control" 
                                       placeholder="Contoh: Perubahan Data Pegawai" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Surat</label>
                                <input type="date" name="letter_date" class="form-control" 
                                       value="{{ date('Y-m-d') }}" required>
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
                                       placeholder="Contoh: Candrawaty, S. Kep,. Ners" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIP Pengirim</label>
                                <input type="text" name="sender_nip" class="form-control" 
                                       placeholder="Contoh: 19770710 200901 1 003">
                                <span class="error-message" data-field="sender_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pangkat/Golongan</label>
                                <input type="text" name="sender_rank" class="form-control" 
                                       placeholder="Contoh: Pembina / IV.a">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan Pengirim</label>
                                <input type="text" name="sender_position" class="form-control" 
                                       placeholder="Contoh: Kepala BLUD Puskesmas Kutaraya">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABEL DATA PEGAWAI --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Data Pegawai yang Diusulkan</h5>

                    <div id="pegawai-container">
                        <div class="pegawai-row row mb-2">
                            <div class="col-md-4">
                                <input type="text" name="pegawai_nama[]" class="form-control" 
                                       placeholder="Nama Pegawai" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="pegawai_nip[]" class="form-control" 
                                       placeholder="NIP">
                                <span class="error-message" data-field="pegawai_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="pegawai_keterangan[]" class="form-control" 
                                       placeholder="Keterangan (misal: Perbaikan Jabatan)">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm remove-pegawai" style="display:none;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-pegawai" class="btn btn-outline-primary btn-sm mt-2">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pegawai
                    </button>
                </div>

                {{-- ISI SURAT --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">D. Isi Surat</h5>
                    <textarea name="content" rows="4" class="form-control" 
                              placeholder="Dengan ini kami mengusulkan perubahan data pegawai pada Data SI-ASN Unit Kerja Puskesmas Kutaraya pada atas nama pegawai :">Dengan ini kami mengusulkan perubahan data pegawai pada Data SI-ASN Unit Kerja Puskesmas Kutaraya pada atas nama pegawai :</textarea>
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
console.log("Script pengantar.blade.php loaded.");
const mainForm = document.getElementById('pengantarForm');
if (mainForm) {
    console.log("Main form found:", mainForm);
} else {
    console.log("Main form not found!");
}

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
    
    // Validasi NIP Pengirim
    const senderNip = document.querySelector('[name="sender_nip"]');
    const senderNipError = document.querySelector('[data-field="sender_nip"]');
    console.log('Validating sender_nip:', senderNip ? senderNip.value : 'N/A');
    if (senderNip && senderNip.value.trim() !== '' && !numberRegex.test(senderNip.value.trim())) {
        senderNip.classList.add('error');
        senderNipError.style.display = 'block';
        isValid = false;
        senderNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        console.log('sender_nip invalid. isValid:', isValid);
    }
    
    // Validasi NIP Pegawai yang Diusulkan (semua baris)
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

