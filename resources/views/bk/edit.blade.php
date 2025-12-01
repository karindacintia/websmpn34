@extends('layouts.app')

@section('title', 'Edit BK')

@section('content')
<div class="max-w-3xl mx-auto mt-6 bg-white shadow p-6 rounded">

    <h1 class="text-xl font-bold mb-4">Edit Informasi BK</h1>

    <form action="{{ route('bk.update', $bk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block">Judul</label>
        <input type="text" name="judul" value="{{ $bk->judul }}" class="w-full p-2 border rounded mb-4">

        <label class="block">Deskripsi</label>
        <textarea name="deskripsi" class="w-full p-2 border rounded mb-4">{{ $bk->deskripsi }}</textarea>

        <label class="block">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $bk->tanggal }}" class="w-full p-2 border rounded mb-4">

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>

</div>
@endsection
