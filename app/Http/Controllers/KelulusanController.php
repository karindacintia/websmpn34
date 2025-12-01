<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class KelulusanController extends Controller
{
    public function index()
    {
        return view('kelulusan.index'); 
    }

    public function cari(Request $request)
    {
        $request->validate([
            'nisn' => 'required'
        ]);

        $data = Siswa::where('nisn', $request->nisn)->first();

        return view('kelulusan.index', compact('data'));
    }
}
