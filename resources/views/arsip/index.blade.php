@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📂 Arsip Sekolah</h1>
        <a href="{{ route('arsip.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            + Tambah Arsip
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Judul Arsip</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">File</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($arsips as $arsip)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $arsip->judul }}</td>
                    <td class="px-4 py-3">{{ date('d-m-Y', strtotime($arsip->tanggal)) }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('arsip.download', $arsip->id) }}"
                            class="text-blue-600 hover:underline">
                             📄 Download
                        </a>
                    </td>

                    <td class="px-4 py-3 text-center flex justify-center gap-2">
                        <a href="{{ route('arsip.edit', $arsip->id) }}"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus arsip ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">
                        Data arsip belum tersedia.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
