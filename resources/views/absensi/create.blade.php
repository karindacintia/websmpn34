@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-5">Input Absensi</h1>

    <form action="{{ route('absensi.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label>Nama</label>
            <input type="text" name="nama" class="w-full border p-2 rounded">
        </div>

        <div>
            <label>Kelas</label>
            <input type="text" name="kelas" class="w-full border p-2 rounded">
        </div>

        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="w-full border p-2 rounded">
        </div>

        <div>
            <label>Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option>Hadir</option>
                <option>Izin</option>
                <option>Sakit</option>
                <option>Alfa</option>
            </select>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>
</div>
@endsection
