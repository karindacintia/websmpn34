@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            📋 Data Absensi Siswa
        </h1>

        <a href="{{ route('absensi.create') }}"
           class="inline-flex items-center justify-center gap-2
                  bg-blue-600 hover:bg-blue-700
                  text-white font-medium
                  px-5 py-2.5 rounded-lg shadow">
            ➕ Tambah Absensi
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-100 text-gray-800 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-center">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3 text-center">Tanggal</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($absensis as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-center">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3 font-medium">
                        {{ $a->nama }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $a->kelas }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        {{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        @php
                            $statusClasses = match($a->status) {
                                'Hadir' => 'bg-green-100 text-green-700',
                                'Izin' => 'bg-blue-100 text-blue-700',
                                'Sakit' => 'bg-yellow-100 text-yellow-700',
                                default => 'bg-red-100 text-red-700',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                            {{ $a->status }}
                        </span>
                    </td>

                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('absensi.destroy', $a->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus data ini?')"
                              class="inline-block">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700
                                       text-white text-xs font-semibold
                                       px-3 py-1.5 rounded-md shadow">
                                🗑 Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        Data absensi belum tersedia.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
