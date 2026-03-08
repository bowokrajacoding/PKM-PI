@extends('layouts.app')

@section('title', 'Buat Surat Undangan')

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
                Buat Surat Undangan
            </h3>

            <form action="{{ route('suratkeluar.store') }}" method="POST" id="undanganForm">
                @csrf
                <input type="hidden" name="letter_type" value="undangan">

                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <h5 class="fw-bold mb-3">A. Informasi Surat</h5>

                            <div class="mb-3">
                                <label class="form-label">Kepada Yth</label>
                                <input type="text" name="destination" class="form-control" 
                                       placeholder="Contoh: Kepala SD/SMP/SMA se-Kecamatan..." required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lampiran</label>
                                <input type="text" name="lampiran" class="form-control" 
                                       placeholder="Contoh: - atau 1 Lembar" value="-">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Perihal</label>
                                <input type="text" name="subject" class="form-control" 
                                       placeholder="Contoh: Pemberitahuan Kegiatan Pemberian Obat..." required>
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
                            <h5 class="fw-bold mb-3">B. Detail Kegiatan</h5>

                            <div class="mb-3">
                                <label class="form-label">Hari Pelaksanaan</label>
                                <input type="text" name="hari_kegiatan" class="form-control" 
                                       placeholder="Contoh: Senin">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal_kegiatan" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Waktu</label>
                                <input type="text" name="waktu_kegiatan" class="form-control" 
                                       placeholder="Contoh: 08.00 WIB s/d Selesai">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tempat</label>
                                <input type="text" name="tempat_kegiatan" class="form-control" 
                                       placeholder="Contoh: Aula Puskesmas Kutaraya">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ISI SURAT --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">C. Isi Surat</h5>
                    <textarea name="content" rows="5" class="form-control" 
                              placeholder="Isi surat undangan...">Bersama ini disampaikan bahwa kami Puskesmas Kutaraya akan mengadakan kegiatan Pemberian Obat Pencegahan Massal (POPM) Kecacingan yang akan diberikan pada anak usia 1 – 12 Tahun. Adapun tujuan dari kegiatan tersebut untuk mengobati dan mencegah kecacingan yang dapat menghambat pertumbuhan pada anak.

Sehubungan dengan kegiatan tersebut, maka kami memohon bantuan Bapak/Ibu untuk menyiapkan waktu dan tempat pelaksanaan kegiatan :</textarea>
                </div>

                {{-- CATATAN/NB --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">D. Catatan (Nb)</h5>
                    <textarea name="catatan" rows="2" class="form-control" 
                              placeholder="Contoh: Mohon untuk di persiapkan Fotocopy Absensi Seluruh siswa">Mohon untuk di persiapkan Fotocopy Absensi Seluruh siswa</textarea>
                </div>

                {{-- PENANDATANGAN --}}
                <div class="p-3 bg-light rounded-3 mb-3">
                    <h5 class="fw-bold mb-3">E. Penandatangan</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Nama</label>
                            <input type="text" name="sender_name" class="form-control" 
                                   placeholder="Contoh: Muherli, SKM" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="sender_position" class="form-control" 
                                   placeholder="Contoh: Kepala Puskesmas Kutaraya">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP</label>
                            <input type="text" name="sender_nip" class="form-control" 
                                   placeholder="Contoh: 19770710 200501 1 004">
                                <span class="error-message" data-field="sender_nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                        </div>
                    </div>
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
@endsection

@push('scripts')
<script>
console.log("Script undangan.blade.php loaded.");
const mainForm = document.getElementById('undanganForm');
if (mainForm) {
    console.log("Main form found:", mainForm);
} else {
    console.log("Main form not found!");
}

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

