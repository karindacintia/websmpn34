<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::latest()->get();
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        return view('absensi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'tanggal' => 'required',
            'status' => 'required',
        ]);

        Absensi::create($request->all());

        return redirect()->route('absensi.index')
               ->with('success', 'Absensi berhasil disimpan');
    }

    public function destroy($id)
    {
        Absensi::findOrFail($id)->delete();
        return redirect()->route('absensi.index')
               ->with('success', 'Data berhasil dihapus');
    }
}

