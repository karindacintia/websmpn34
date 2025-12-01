@extends('layouts.app')

@section('title', 'Bimbingan Konseling')

@section('content')
<div class="max-w-4xl mx-auto mt-6">

    <h1 class="text-2xl font-bold mb-4">Informasi Bimbingan Konseling</h1>

    <a href="{{ route('bk.create') }}" 
       class="px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Informasi</a>

    <div class="mt-6 bg-white shadow p-4 rounded">
        @foreach ($bks as $bk)
        <div class="border-b py-3">
            <h3 class="text-lg font-semibold">{{ $bk->judul }}</h3>
            <p class="text-gray-600 text-sm">{{ $bk->tanggal }}</p>
            <p class="mt-2">{{ $bk->deskripsi }}</p>

            <div class="mt-2">
                <a href="{{ route('bk.edit', $bk->id) }}" class="text-blue-600">Edit</a>

                <form action="{{ route('bk.destroy', $bk->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 ml-3" onclick="return confirm('Hapus data ini?')">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
