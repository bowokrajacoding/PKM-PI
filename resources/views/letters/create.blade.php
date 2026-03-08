@extends('layouts.app')

@section('title', 'Tambah Surat Masuk')

@section('content')
<style>
    .error-message {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
        display: none;
    }
    .form-control.error {
        border-color: #dc3545;
    }
</style>
<div class="container">

    <div class="card shadow-sm border-0 p-4" style="background:#f8fbff; border-radius:20px;">
        <h3 class="fw-bold mb-4">
            <i class="bi bi-envelope-plus text-primary fs-3 me-2"></i>
            Tambah Surat Masuk
        </h3>

        <form action="{{ route('letters.store') }}" method="POST" enctype="multipart/form-data" id="suratMasukForm">
            @csrf

            <div class="row">

                <div class="col-md-6">
                    <div class="p-4 bg-light rounded-3 shadow-sm">

                        <h5 class="fw-bold mb-3">A. Detail Surat</h5>

                        <div class="mb-3">
                            <label>Pengirim</label>
                            <input type="text" name="sender" class="form-control" required>
                            <span class="error-message" data-field="sender">Ini harus diisi</span>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Diterima</label>
                            <input type="date" name="received_date" class="form-control" required>
                            <span class="error-message" data-field="received_date">Ini harus diisi</span>
                        </div>

                        <div class="mb-3">
                            <label>Prioritas</label>
                            <select name="priority" class="form-select" required>
                                <option value="rendah">Rendah</option>
                                <option value="sedang">Sedang</option>
                                <option value="tinggi">Tinggi</option>
                            </select>
                            <span class="error-message" data-field="priority">Ini harus diisi</span>
                        </div>

                        <div class="mb-3">
                            <label>Upload Lampiran (PDF)</label>
                            <input type="file" name="attachment" class="form-control">
                        </div>

                    </div>
                </div>


                <div class="col-md-6">
                    <div class="p-4 bg-light rounded-3 shadow-sm">

                        <h5 class="fw-bold mb-3">B. Informasi Tambahan</h5>

                        <div class="mb-3">
                            <label>Perihal</label>
                            <input type="text" name="subject" class="form-control" required>
                            <span class="error-message" data-field="subject">Ini harus diisi</span>
                        </div>

                        <div class="mb-3">
                            <label>Status Proses</label>
                            <select name="process_status" class="form-select" required>
                                <option value="belum_diproses">Belum Diproses</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                            <span class="error-message" data-field="process_status">Ini harus diisi</span>
                        </div>

                        <div class="mb-3">
                            <label>Isi / Keterangan</label>
                            <textarea name="content" rows="4" class="form-control"></textarea>
                        </div>

                        <input type="hidden" name="type" value="masuk">

                    </div>
                </div>

            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-save2 me-2"></i> Simpan Surat
                </button>
            </div>

        </form>

        <script>
            document.getElementById('suratMasukForm').addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = ['sender', 'received_date', 'priority', 'subject', 'process_status'];
                
                // Reset semua error
                requiredFields.forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    const errorMsg = document.querySelector(`[data-field="${field}"]`);
                    input.classList.remove('error');
                    errorMsg.style.display = 'none';
                });
                
                // Periksa setiap bidang wajib
                requiredFields.forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    const errorMsg = document.querySelector(`[data-field="${field}"]`);
                    
                    if (!input.value || input.value.trim() === '') {
                        input.classList.add('error');
                        errorMsg.style.display = 'block';
                        isValid = false;
                        
                        // Gulir ke bidang pertama yang error
                        if (isValid === false) {
                            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
        </script>
    </div>

</div>
@endsection
