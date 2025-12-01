@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">➕ Tambah Agenda</h1>

    <form action="{{ route('agenda.store') }}" method="POST"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label class="font-semibold">Judul Agenda</label>
            <input type="text" name="judul"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Tanggal</label>
            <input type="date" name="tanggal"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="w-full border rounded p-2"
                      rows="4" required></textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('agenda.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded">
               Kembali
            </a>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                Simpan
            </button>
        </div>
    </form>

</div>
@endsection
