@extends('layouts.app')

@section('title', 'Data Fasilitas')

@section('content')
<div class="container mx-auto px-4 py-8">

    <h2 class="text-3xl font-bold text-gray-800 mb-6">Data Fasilitas</h2>

    <a href="{{ route('fasilitas.create') }}" 
       class="inline-flex items-center bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition mb-4">
        + Tambah Fasilitas
    </a>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Fasilitas</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($fasilitas as $f)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-center">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $f->nama }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $f->deskripsi }}</td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2 flex-wrap">

                            <!-- Tombol Edit -->
                            <a href="{{ route('fasilitas.edit', $f->id) }}" 
                               class="inline-flex items-center bg-yellow-500 text-white px-4 py-2 rounded text-sm hover:bg-yellow-600 transition">
                                ✏️ Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('fasilitas.destroy', $f->id) }}" 
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menghapus fasilitas ini?')"
                                        class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded text-sm hover:bg-red-700 transition">
                                    🗑️ Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
