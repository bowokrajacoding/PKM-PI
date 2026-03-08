@extends('layouts.app')

@section('title', 'Edit Surat Keluar')

@section('content')

<h3 class="mb-4">✏️ Edit Surat Keluar</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('suratkeluar.update', $letter->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Nomor Surat</label>
                <div class="col-sm-9">
                    <input type="text" name="number" class="form-control"
                           value="{{ old('number', $letter->number) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Perihal</label>
                <div class="col-sm-9">
                    <input type="text" name="subject" class="form-control"
                           value="{{ old('subject', $letter->subject) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Tujuan Surat</label>
                <div class="col-sm-9">
                    <input type="text" name="receiver" class="form-control"
                           value="{{ old('receiver', $letter->receiver) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                <div class="col-sm-9">
                    <input type="date" name="sent_date" class="form-control"
                           value="{{ old('sent_date', $letter->sent_date) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Isi Surat</label>
                <div class="col-sm-9">
                    <textarea name="content" rows="5" class="form-control">{{ old('content', $letter->content) }}</textarea>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Prioritas</label>
                <div class="col-sm-9">
                    <select name="priority" class="form-select" required>
                        <option value="rendah"  {{ $letter->priority == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang"  {{ $letter->priority == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi"  {{ $letter->priority == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
            </div>

            {{-- Lampiran --}}
            <div class="row mb-4">
                <label class="col-sm-3 col-form-label">Lampiran</label>
                <div class="col-sm-9">

                    @if($letter->attachment)
                        <p class="mb-2">
                            <a href="{{ route('suratkeluar.download', $letter->id) }}" class="btn btn-sm btn-success">
                                📄 Download Lampiran
                            </a>
                        </p>
                    @endif

                    <input type="file" name="attachment" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti. Max 20 MB</small>

                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('suratkeluar.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>

    </div>
</div>

@endsection
