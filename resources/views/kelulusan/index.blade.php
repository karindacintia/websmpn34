@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-6">
<h1 class="text-xl font-bold mb-4">Cek Kelulusan</h1>

<form method="POST" action="{{ route('kelulusan.cari') }}">
@csrf
<input type="text" name="nisn" placeholder="Masukkan NISN" class="w-full border p-2 mb-3">
<button class="bg-green-600 text-white px-4 py-2">Cari</button>
</form>

@if(isset($data))
<div class="mt-4 p-4 bg-gray-100 rounded">
    <p><b>Nama:</b> {{ $data->nama }}</p>
    <p><b>Status:</b> {{ $data->status }}</p>
    <p><b>Tahun Kelulusan:</b> {{ $data->tahun }}</p>
</div>
@endif

@if(request()->isMethod('post') && !isset($data))
<div class="mt-4 p-4 bg-red-100 text-red-700 rounded">
    Data tidak ditemukan.
</div>
@endif
</div>
@endsection
