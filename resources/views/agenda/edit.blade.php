@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">✏️ Edit Agenda</h1>

    <form action="{{ route('agenda.update', $agenda->id) }}"
          method="POST"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="font-semibold">Judul Agenda</label>
            <input type="text" name="judul"
                   value="{{ old('judul', $agenda->judul) }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Tanggal</label>
            <input type="date" name="tanggal"
                   value="{{ old('tanggal', $agenda->tanggal) }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="w-full border rounded p-2"
                      rows="4"
                      required>{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('agenda.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded">
               Kembali
            </a>

            <button
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded">
                Update
            </button>
        </div>
    </form>

</div>
@endsection
