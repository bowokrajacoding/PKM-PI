@extends('layouts.app')

@section('title', 'Edit Profil')

@push('styles')
<style>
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
@endpush

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-4 fw-bold">Edit Informasi Pribadi</h4>
            <form action="{{ route('profile.update') }}" method="POST" id="profileEditForm">
                @csrf
                @method('PATCH')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name"><i class="bi bi-person"></i> NAMA LENGKAP</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" @if($user->hasRole('admin')) readonly @endif>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nip"><i class="bi bi-person-badge"></i> NIP</label>
                            <input type="text" name="nip" id="nip" class="form-control" value="{{ old('nip', $user->userProfile->nip) }}">
                            <span class="error-message" data-field="nip">NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email"><i class="bi bi-envelope"></i> EMAIL</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" @if($user->hasRole('admin')) readonly @endif>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone"><i class="bi bi-telephone"></i> TELEPON</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->userProfile->phone) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address"><i class="bi bi-geo-alt"></i> ALAMAT</label>
                            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $user->userProfile->address) }}">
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
                            <input type="text" name="education" id="education" class="form-control" value="{{ old('education', $user->userProfile->education) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="job_title"><i class="bi bi-briefcase"></i> JABATAN</label>
                            <input type="text" name="job_title" id="job_title" class="form-control" value="{{ old('job_title', $user->userProfile->job_title) }}">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('profile.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("Script profile/edit.blade.php loaded.");
        const profileForm = document.getElementById('profileEditForm');
        if (profileForm) {
            console.log("Profile form found.");
            profileForm.addEventListener('submit', function(e) {
                console.log('Form submission initiated.');
                let isValid = true;
                const numberRegex = /^[0-9\s-]*$/;

                // Reset semua error
                document.querySelectorAll('.error-message').forEach(msg => {
                    msg.style.display = 'none';
                });
                document.querySelectorAll('.form-control').forEach(input => {
                    input.classList.remove('error');
                });

                // Validasi NIP
                const nipInput = document.getElementById('nip');
                const nipError = document.querySelector('[data-field="nip"]');
                console.log('Validating NIP:', nipInput ? nipInput.value : 'N/A');
                if (nipInput && nipInput.value.trim() !== '' && !numberRegex.test(nipInput.value.trim())) {
                    nipInput.classList.add('error');
                    nipError.style.display = 'block';
                    isValid = false;
                    nipInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    console.log('NIP invalid. isValid:', isValid);
                }

                console.log('Final isValid:', isValid);
                if (!isValid) {
                    e.preventDefault(); // Mencegah pengiriman form jika ada error
                    console.log('Form is invalid. Preventing default submission.');
                }
            });
        }
    });
</script>
@endpush
