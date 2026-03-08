@extends('layouts.app')

@section('title', 'Buat Surat Keluar')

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

<h3 class="mb-4">📤 Buat Surat Keluar</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('suratkeluar.store') }}" method="POST" enctype="multipart/form-data" id="suratKeluarForm">
            @csrf

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Nomor Surat</label>
                <div class="col-sm-9">
                    <input type="text" name="number" class="form-control" value="{{ old('number') }}" required>
                    <span class="error-message" data-field="number">Ini harus diisi</span>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Perihal</label>
                <div class="col-sm-9">
                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                    <span class="error-message" data-field="subject">Ini harus diisi</span>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Tujuan Surat</label>
                <div class="col-sm-9">
                    <input type="text" name="receiver" class="form-control" value="{{ old('receiver') }}" required>
                    <span class="error-message" data-field="receiver">Ini harus diisi</span>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                <div class="col-sm-9">
                    <input type="date" name="sent_date" class="form-control" value="{{ old('sent_date') }}" required>
                    <span class="error-message" data-field="sent_date">Ini harus diisi</span>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Isi Surat</label>
                <div class="col-sm-9">
                    <textarea name="content" rows="5" class="form-control">{{ old('content') }}</textarea>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Prioritas</label>
                <div class="col-sm-9">
                    <select name="priority" class="form-select" required>
                        <option value="rendah">Rendah</option>
                        <option value="sedang">Sedang</option>
                        <option value="tinggi">Tinggi</option>
                    </select>
                    <span class="error-message" data-field="priority">Ini harus diisi</span>
                </div>
            </div>

            <div class="row mb-4">
                <label class="col-sm-3 col-form-label">Lampiran (PDF/DOC/Gambar)</label>
                <div class="col-sm-9">
                    <input type="file" name="attachment" class="form-control">
                    <small class="text-muted">Max 20 MB</small>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('suratkeluar.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Surat</button>
            </div>

        </form>

        <script>
            document.getElementById('suratKeluarForm').addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = ['number', 'subject', 'receiver', 'sent_date', 'priority'];
                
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
