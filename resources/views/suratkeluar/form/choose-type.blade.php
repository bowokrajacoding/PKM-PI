@extends('layouts.app')

@section('title', 'Pilih Jenis Surat Keluar')

@section('content')
<style>
    .letter-type-card {
        background: linear-gradient(135deg, #e8f4ff 0%, #f8fbff 100%);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        border: 2px solid transparent;
        transition: all 0.2s ease;
        text-decoration: none;
        color: #1a3a5c;
        display: block;
    }
    .letter-type-card:hover {
        transform: translateY(-5px);
        border-color: #3b9aff;
        box-shadow: 0 12px 30px rgba(59, 154, 255, 0.25);
        color: #1a3a5c;
    }
    .letter-type-card .icon-wrapper {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b9aff 0%, #1a6ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .letter-type-card .icon-wrapper i {
        font-size: 36px;
        color: white;
    }
    .letter-type-card h5 {
        font-weight: 700;
        margin-bottom: 8px;
    }
    .letter-type-card p {
        font-size: 14px;
        color: #6b7c93;
        margin: 0;
    }
</style>

<div class="container">
    <div class="text-center mb-5">
        <h2 class="fw-bold">📤 Buat Surat Keluar</h2>
        <p class="text-muted">Pilih jenis surat yang ingin Anda buat</p>
    </div>

    <div class="row justify-content-center g-4">

        {{-- SURAT PENGANTAR --}}
        <div class="col-md-4">
            <a href="{{ route('suratkeluar.createByType', 'pengantar') }}" class="letter-type-card">
                <div class="icon-wrapper">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <h5>Surat Pengantar</h5>
                <p>Surat pengantar untuk keperluan administrasi dan perubahan data pegawai</p>
            </a>
        </div>

        {{-- SURAT UNDANGAN --}}
        <div class="col-md-4">
            <a href="{{ route('suratkeluar.createByType', 'undangan') }}" class="letter-type-card">
                <div class="icon-wrapper">
                    <i class="bi bi-envelope-paper"></i>
                </div>
                <h5>Surat Undangan</h5>
                <p>Surat undangan untuk kegiatan, rapat, atau acara resmi</p>
            </a>
        </div>

        {{-- SURAT TUGAS --}}
        <div class="col-md-4">
            <a href="{{ route('suratkeluar.createByType', 'tugas') }}" class="letter-type-card">
                <div class="icon-wrapper">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h5>Surat Tugas</h5>
                <p>Surat perintah tugas untuk pegawai dalam rangka kegiatan dinas</p>
            </a>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="{{ route('suratkeluar.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Surat
        </a>
    </div>
</div>
@endsection
