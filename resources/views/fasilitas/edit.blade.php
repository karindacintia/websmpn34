@extends('layouts.app')

@section('title', 'Edit Fasilitas')

@section('content')
<style>
    .fasilitas-edit {
        max-width: 800px;
        margin: 28px auto;
        padding: 22px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.06);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .fasilitas-edit h1 {
        font-size: 22px;
        margin-bottom: 12px;
    }
    .form-row {
        margin-bottom: 14px;
    }
    .form-row label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        background: #fafafa;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
    }
    .form-control:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.08);
    }
    .textarea {
        min-height: 120px;
        resize: vertical;
    }
    .img-preview {
        display: block;
        max-width: 240px;
        max-height: 160px;
        margin-top: 8px;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        object-fit: cover;
    }
    .actions {
        display: flex;
        gap: 12px;
        margin-top: 18px;
    }
    .btn {
        padding: 10px 14px;
        border-radius: 8px;
        cursor: pointer;
        border: none;
        font-weight: 600;
    }
    .btn-save {
        background: #10b981;
        color: #fff;
    }
    .btn-cancel {
        background: #f3f4f6;
        color: #111827;
    }
    .error {
        color: #b91c1c;
        font-size: 13px;
        margin-top: 6px;
    }
    .alert {
        padding: 10px 12px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #065f46;
        border-radius: 6px;
        margin-bottom: 14px;
    }
</style>

<div class="fasilitas-edit">
    <h1>Edit Fasilitas</h1>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <form action="{{ route('fasilitas.update', $fasilitas->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label for="nama">Nama Fasilitas</label>
            <input
                id="nama"
                name="nama"
                type="text"
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $fasilitas->nama) }}"
                placeholder="Masukkan nama fasilitas"
                required
            >
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <label for="deskripsi">Deskripsi</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                class="form-control textarea @error('deskripsi') is-invalid @enderror"
                placeholder="Deskripsi fasilitas"
            >{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="actions">
            <a href="{{ route('fasilitas.index') }}" class="btn btn-cancel">Batal</a>
            <button type="submit" class="btn btn-save">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const img = document.getElementById('currentImage');
        if (!file) {
            img.style.display = 'none';
            img.src = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection