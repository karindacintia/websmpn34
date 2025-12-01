@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Agenda Sekolah</h1>

    <a href="{{ route('agenda.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Agenda
    </a>

    <table class="w-full mt-4 border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Judul</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($agendas as $item)
            <tr class="border">
                <td class="p-2 border">{{ $item->judul }}</td>
                <td class="p-2 border">{{ $item->tanggal }}</td>
                <td class="p-2 border">
                    <a href="{{ route('agenda.edit', $item->id) }}" class="text-blue-600">Edit</a> |

                    <form action="{{ route('agenda.destroy', $item->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600" onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center p-4">
                    Data agenda belum tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
