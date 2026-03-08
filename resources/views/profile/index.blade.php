@extends('layouts.app')

@section('title', 'Profil Pengguna')

@push('styles')
<style>
    .profile-header {
        background-color: #D6EFFF;
        border-radius: 1rem;
        padding: 2rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #B0D7F7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        color: #fff;
    }
    .profile-info h2 {
        font-weight: bold;
        margin-bottom: 0.25rem;
    }
    .profile-info p {
        color: #555;
        margin-bottom: 0;
    }
    .edit-profile-btn {
        margin-left: auto;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #555;
        font-weight: 500;
    }
    .form-control[readonly] {
        background-color: #f0f0f0;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="profile-header">
        <div class="profile-avatar">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div class="profile-info">
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->userProfile->job_title ?? 'Belum ada jabatan' }}</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn edit-profile-btn">
            <i class="bi bi-pencil"></i> Edit Profil
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-4 fw-bold">Informasi Pribadi</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name"><i class="bi bi-person"></i> NAMA LENGKAP</label>
                        <input type="text" id="name" class="form-control" value="{{ $user->name }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nip"><i class="bi bi-person-badge"></i> NIP</label>
                        <input type="text" id="nip" class="form-control" value="{{ $user->userProfile->nip ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email"><i class="bi bi-envelope"></i> EMAIL</label>
                        <input type="email" id="email" class="form-control" value="{{ $user->email }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone"><i class="bi bi-telephone"></i> TELEPON</label>
                        <input type="text" id="phone" class="form-control" value="{{ $user->userProfile->phone ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address"><i class="bi bi-geo-alt"></i> ALAMAT</label>
                        <input type="text" id="address" class="form-control" value="{{ $user->userProfile->address ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="joined_date"><i class="bi bi-calendar-check"></i> TANGGAL BERGABUNG</label>
                        <input type="text" id="joined_date" class="form-control" value="{{ $user->created_at->format('d/m/Y') }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="education"><i class="bi bi-book"></i> PENDIDIKAN</label>
                        <input type="text" id="education" class="form-control" value="{{ $user->userProfile->education ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="job_title"><i class="bi bi-briefcase"></i> JABATAN</label>
                        <input type="text" id="job_title" class="form-control" value="{{ $user->userProfile->job_title ?? '' }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
