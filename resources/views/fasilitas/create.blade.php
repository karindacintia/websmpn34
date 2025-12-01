@extends('layouts.app')

@section('content')
<div class="container fasilitas-wrapper">
    <style>
        .fasilitas-wrapper {
            max-width: 760px;
            margin: 32px auto;
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(24, 24, 24, 0.06);
        }

        .fasilitas-wrapper h2 {
            font-size: 1.6rem;
            margin-bottom: 1rem;
            color: #2c3a47;
            font-weight: 700;
        }

        .fasilitas-wrapper label {
            display: block;
            margin-bottom: .35rem;
            color: #444;
            font-weight: 600;
        }

        .fasilitas-wrapper .form-control {
            padding: .6rem .8rem;
            border: 1px solid #dde2e7;
            border-radius: 6px;
            box-shadow: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .fasilitas-wrapper .form-control:focus {
            border-color: #6aa2ff;
            box-shadow: 0 0 0 0.12rem rgba(106,162,255,0.15);
        }

        .fasilitas-wrapper textarea.form-control {
            min-height: 140px;
            resize: vertical;
        }

        .fasilitas-wrapper .mb-3 {
            margin-bottom: 1rem;
        }

        .fasilitas-wrapper .btn {
            min-width: 120px;
            border-radius: 6px;
            padding: .5rem .9rem;
            font-weight: 600;
        }

        .fasilitas-wrapper .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        .fasilitas-wrapper .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            color: #fff;
            margin-left: .5rem;
        }

        .fasilitas-wrapper input[type="file"] {
            padding: .25rem 0;
        }

        @media (max-width: 576px) {
            .fasilitas-wrapper {
                margin: 16px;
                padding: 18px;
            }
            .fasilitas-wrapper .btn {
                width: 100%;
                margin-bottom: 8px;
            }
            .fasilitas-wrapper .btn-secondary {
                margin-left: 0;
            }
        }
    </style>

    <h2>Tambah Fasilitas</h2>

    <form action="{{ route('fasilitas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Fasilitas</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
