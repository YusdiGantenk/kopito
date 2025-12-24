<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the menus.
     */
    public function index()
    {
        $menus = Menu::orderBy('kategori')->orderBy('urutan')->get();
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new menu.
     */
    public function create()
    {
        $categories = ['minuman' => 'Minuman', 'makanan' => 'Makanan', 'snack' => 'Snack', 'paket' => 'Paket'];
        return view('admin.menu.create', compact('categories'));
    }

    /**
     * Store a newly created menu in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|max:100',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:minuman,makanan,snack,paket',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,habis,tidak_aktif',
            'urutan' => 'nullable|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified menu.
     */
    public function edit(Menu $menu)
    {
        $categories = ['minuman' => 'Minuman', 'makanan' => 'Makanan', 'snack' => 'Snack', 'paket' => 'Paket'];
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    /**
     * Update the specified menu in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|max:100',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:minuman,makanan,snack,paket',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,habis,tidak_aktif',
            'urutan' => 'nullable|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Remove the specified menu from storage.
     */
    public function destroy(Menu $menu)
    {
        // Hapus foto jika ada
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Update menu availability status.
     */
    public function updateStatus(Request $request, Menu $menu)
    {
        $request->validate([
            'status' => 'required|in:tersedia,habis,tidak_aktif'
        ]);

        $menu->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status menu berhasil diupdate',
            'status' => $request->status
        ]);
    }
}