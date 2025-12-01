@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">✏ Edit Arsip</h1>

    <form action="{{ route('arsip.update', $arsip->id) }}" method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="font-semibold">Judul Arsip</label>
            <input type="text" name="judul"
                   value="{{ $arsip->judul }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Tanggal</label>
            <input type="date" name="tanggal"
                   value="{{ $arsip->tanggal }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div>
            <label class="font-semibold">Ganti File (Opsional)</label>
            <input type="file" name="file"
                   class="w-full border rounded p-2">
            <p class="text-sm text-gray-500 mt-1">
                File lama: {{ $arsip->file }}
            </p>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('arsip.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded">
               Kembali
            </a>

            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
                Update
            </button>
        </div>
    </form>

</div>
@endsection
