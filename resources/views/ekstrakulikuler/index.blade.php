@extends('layouts.app')

<style>
/* Page layout */
.container {
    max-width: 1100px;
    margin: 2rem auto;
    padding: 1.25rem;
    background: transparent;
}

/* Heading */
h1 {
    font-size: 1.6rem;
    margin-bottom: 1rem;
    color: #111827;
    font-weight: 600;
}

/* Buttons */
.btn {
    border-radius: 6px;
    padding: .4rem .75rem;
    font-size: .9rem;
    transition: transform .12s ease, filter .12s ease;
    line-height: 1;
}

.btn-primary {
    background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
    color: #fff;
    border: none;
}
.btn-primary:hover { filter: brightness(.95); transform: translateY(-1px); }

.btn-warning {
    background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%);
    color: #fff;
    border: none;
}
.btn-warning:hover { filter: brightness(.95); transform: translateY(-1px); }

.btn-danger {
    background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
    color: #fff;
    border: none;
}
.btn-danger:hover { filter: brightness(.95); transform: translateY(-1px); }

/* Small buttons version */
.btn-sm {
    padding: .28rem .5rem;
    font-size: .8rem;
    border-radius: 5px;
}

/* Table styles */
.table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(13, 27, 62, 0.04);
}

.table th, .table td {
    padding: .75rem 1rem;
    text-align: left;
    vertical-align: middle;
}

.table th {
    background: #f3f4f6;
    color: #374151;
    font-weight: 600;
    font-size: .92rem;
    border-bottom: 1px solid #e6e6e6;
}

.table tr:not(:first-child) td {
    border-top: 1px solid #f1f5f9;
    color: #374151;
}

.table tr:hover td {
    background: #fbfdff;
}

/* Spacing helpers */
.mb-3 { margin-bottom: 1rem; }

.form-inline { display: inline; }

.action-btns {
    display: flex;
    gap: .4rem;
    justify-content: center;
    align-items: center;
}

.action-btns form {
    margin: 0;
}

.header-page {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
    gap: .75rem;
    flex-wrap: wrap;
}

.header-page h1 {
    margin: 0;
}

@media (max-width: 640px) {
    .header-page {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container { padding: .8rem; }
    .table th, .table td { padding: .5rem .6rem; font-size: .85rem; }
    .btn { padding: .32rem .55rem; font-size: .85rem; }
    h1 { font-size: 1.25rem; }
}
</style>

@section('content')
<div class="container">
   <div class="header-page">
    <h1>Daftar Ekstrakurikuler</h1>

    <a href="{{ route('ekstrakulikuler.create') }}" 
       class="btn btn-primary">
        + Tambah Ekstrakurikuler
    </a>
</div>
    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Pembina</th>
            <th>Aksi</th>
        </tr>

        @foreach($ekstrakulikulers as $e)
        <tr>
            <td>{{ $e->nama }}</td>
            <td>{{ $e->deskripsi }}</td>
            <td>{{ $e->pembina }}</td>
            <td>
                <div class="action-btns">
                 <a href="{{ route('ekstrakulikuler.edit', $e->id) }}" 
                    class="btn btn-warning btn-sm">
                    Edit
                    </a>
                 <form action="{{ route('ekstrakulikuler.destroy', $e->id) }}" method="POST">
            @csrf
            @method('DELETE')
                <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus data ini?')">
                Hapus
            </button>
                </form>
        </div>
        </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
