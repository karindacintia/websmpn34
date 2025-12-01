@extends('layouts.app')

@section('content')
<style>
    .container {
        max-width: 600px;
        margin: auto;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .form-label {
        font-weight: bold;
    }
    .btn {
        margin-top: 10px;
    }
</style>

<div class="container">
    <h1>Edit Ekstrakurikuler</h1>

    <form action="{{ route('ekstrakulikuler.update', $ekstrakulikuler->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Ekstrakurikuler</label>
            <input type="text" name="nama" class="form-control" value="{{ $ekstrakulikuler->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required>{{ $ekstrakulikuler->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pembina</label>
            <input type="text" name="pembina" class="form-control" value="{{ $ekstrakulikuler->pembina }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('ekstrakulikuler.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
