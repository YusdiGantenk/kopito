<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Display a listing of the galleries.
     */
    public function index()
    {
        $galeris = Galeri::orderBy('urutan')->orderBy('created_at', 'desc')->paginate(12);
        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Show the form for creating a new gallery.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Store a newly created gallery in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:100',
            'deskripsi' => 'nullable',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif'
            // Kategori dihapus dari validasi
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $validated['uploaded_by'] = Auth::guard('admin')->id();

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto berhasil ditambahkan ke galeri!');
    }

    /**
     * Show the form for editing the specified gallery.
     */
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        
        return view('admin.galeri.edit', compact('galeri'));
    }

    /**
     * Update the specified gallery in storage.
     */
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);
        
        $validated = $request->validate([
            'judul' => 'required|max:100',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif'
            // Kategori dihapus dari validasi
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }
            $validated['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto berhasil diperbarui!');
    }

    /**
     * Remove the specified gallery from storage.
     */
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        
        // Hapus foto dari storage
        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto berhasil dihapus dari galeri!');
    }

    /**
     * Update gallery status.
     */
    public function updateStatus(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $galeri->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status foto berhasil diupdate',
            'status' => $request->status
        ]);
    }
}