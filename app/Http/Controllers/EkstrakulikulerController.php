<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakulikuler;
use Illuminate\Http\Request;

class EkstrakulikulerController extends Controller
{
    public function index()
    {
        $ekstrakulikulers = Ekstrakulikuler::all();
        return view('ekstrakulikuler.index', compact('ekstrakulikulers'));
    }

    public function create()
    {
        return view('ekstrakulikuler.create');
    }

    public function store(Request $request)
    {
        Ekstrakulikuler::create($request->all());
        return redirect()->route('ekstrakulikuler.index');
    }

    public function edit($id)
    {
        $ekstrakulikuler = Ekstrakulikuler::findOrFail($id);
        return view('ekstrakulikuler.edit', compact('ekstrakulikuler'));
    }

    public function update(Request $request, $id)
    {
        $ekstrakulikuler = Ekstrakulikuler::findOrFail($id);
        $ekstrakulikuler->update($request->all());

        return redirect()->route('ekstrakulikuler.index');
    }
}
