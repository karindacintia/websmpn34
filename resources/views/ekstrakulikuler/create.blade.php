@extends('layouts.app')

@section('content')
<style>
    .container {
        max-width: 760px;
        margin: 40px auto;
        background: #ffffff;
        padding: 24px;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    }

    .container h1 {
        margin-bottom: 18px;
        font-size: 26px;
        color: #1f2d3d;
        font-weight: 600;
    }

    .form-label {
        display: block;
        margin-bottom: 6px;
        color: #3a4856;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        background: #ffffff;
        border: 1px solid #d1d7dd;
        border-radius: 8px;
        padding: 10px 12px;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-control:focus {
        border-color: #6aa8ff;
        box-shadow: 0 0 0 4px rgba(106, 168, 255, 0.08);
        outline: none;
    }

    .mb-3 {
        margin-bottom: 16px;
    }

    .btn {
        padding: 0.52rem 0.9rem;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7a33;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: #fff;
        margin-left: 8px;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }

    @media (max-width: 576px) {
        .container {
            padding: 16px;
            margin: 20px 12px;
        }
        .btn {
            width: 100%;
            display: block;
            margin-bottom: 8px;
        }
        .btn-secondary {
            margin-left: 0;
        }
    }
</style>

<div class="container">
    <h1>Tambah Ekstrakurikuler</h1>

    <form action="{{ route('ekstrakulikuler.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Ekstrakurikuler</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pembina</label>
            <input type="text" name="pembina" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('ekstrakulikuler.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
