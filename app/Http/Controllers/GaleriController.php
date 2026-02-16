<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource (Public).
     */
    public function publicIndex()
    {
        $galeris = Galeri::query()->latest()->paginate(18);
        return view('galeri.index', compact('galeris'));
    }

    /**
     * Display a listing of the resource (Admin).
     */
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        // Upload image
        $imagePath = $request->file('image')->store('galeri', 'public');

        // Simpan data galeri
        Galeri::create([
            'image' => $imagePath,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Galeri $galeri)
    {
        return view('admin.galeri.show', compact('galeri'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $updateData = [
            'caption' => $validated['caption'] ?? null,
        ];

        // Update image jika ada file baru
        if ($request->hasFile('image')) {
            // Hapus image lama
            if ($galeri->image && Storage::disk('public')->exists($galeri->image)) {
                Storage::disk('public')->delete($galeri->image);
            }
            // Simpan image baru
            $image = $request->file('image');
            $updateData['image'] = $image->store('galeri', 'public');
        }

        $galeri->update($updateData);

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Galeri $galeri)
    {
        // Hapus image
        if ($galeri->image && Storage::disk('public')->exists($galeri->image)) {
            Storage::disk('public')->delete($galeri->image);
        }

        // Hapus data galeri
        $galeri->delete();

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil dihapus.');
    }
}
