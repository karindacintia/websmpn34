<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BeritaController extends Controller
{
    
    public function index(): View
    {
        $beritas = Berita::latest()->paginate(10);
        return view('berita.index', compact('beritas'));
    }

    public function create(): View
    {
        return view('berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'is_anonymous' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_anonymous')) {
            $validated['penulis'] = 'Anonymous';
        }

        Berita::create($validated);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $berita): View
    {

        $berita->increment('views');

        $relatedBerita = Berita::where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->latest()
            ->take(2)
            ->get();

        return view('berita.show', compact('berita', 'relatedBerita'));
    }

    public function edit(Berita $berita): View
    {
        return view('berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'is_anonymous' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_anonymous')) {
            $validated['penulis'] = 'Anonymous';
        }

        $berita->update($validated);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $berita->delete();

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function byKategori(string $kategori): View
    {
        $beritas = Berita::where('kategori', $kategori)->latest()->paginate(10);
        $kategoriName = ucfirst($kategori);

        return view('berita.kategori', compact('beritas', 'kategoriName'));
    }
}
