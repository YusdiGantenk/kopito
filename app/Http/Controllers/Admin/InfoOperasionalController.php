<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InfoOperasional;
use Illuminate\Http\Request;

class InfoOperasionalController extends Controller
{
    /**
     * Display a listing of operational info.
     */
    public function index()
    {
        $infos = InfoOperasional::orderBy('urutan')->get();
        return view('admin.infooperasional.index', compact('infos'));
    }

    /**
     * Show the form for creating a new operational info.
     */
    public function create()
    {
        $jenisOptions = [
            'alamat' => 'Alamat',
            'kontak' => 'Kontak',
            'sosial_media' => 'Sosial Media',
            'tentang_kami' => 'Tentang Kami',
            'lainnya' => 'Lainnya'
        ];
        
        $iconOptions = [
            'geo-alt' => 'Lokasi',
            'phone' => 'Telepon',
            'whatsapp' => 'WhatsApp',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'mail' => 'Email',
            'info' => 'Info',
            'controller' => 'PlayStation',
            'clock' => 'Jam',
            'map' => 'Peta'
        ];
        
        return view('admin.infooperasional.create', compact('jenisOptions', 'iconOptions'));
    }

    /**
     * Store a newly created operational info in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_info' => 'required|in:alamat,kontak,sosial_media,tentang_kami,lainnya',
            'judul' => 'required|max:100',
            'konten' => 'required',
            'icon' => 'required',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        InfoOperasional::create($validated);

        return redirect()->route('admin.infooperasional.index')
            ->with('success', 'Info operasional berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified operational info.
     */
    public function edit($id) // PERUBAHAN: Tambahkan parameter $id
    {
        $infoOperasional = InfoOperasional::findOrFail($id); // PERUBAHAN: Ambil data berdasarkan ID
        
        $jenisOptions = [
            'alamat' => 'Alamat',
            'kontak' => 'Kontak',
            'sosial_media' => 'Sosial Media',
            'tentang_kami' => 'Tentang Kami',
            'lainnya' => 'Lainnya'
        ];
        
        $iconOptions = [
            'geo-alt' => 'Lokasi',
            'phone' => 'Telepon',
            'whatsapp' => 'WhatsApp',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'mail' => 'Email',
            'info' => 'Info',
            'controller' => 'PlayStation',
            'clock' => 'Jam',
            'map' => 'Peta'
        ];
        
        return view('admin.infooperasional.edit', compact('infoOperasional', 'jenisOptions', 'iconOptions'));
    }

    /**
     * Update the specified operational info in storage.
     */
    public function update(Request $request, $id) // PERUBAHAN: Tambahkan parameter $id
    {
        $infoOperasional = InfoOperasional::findOrFail($id); // PERUBAHAN: Ambil data berdasarkan ID
        
        $validated = $request->validate([
            'jenis_info' => 'required|in:alamat,kontak,sosial_media,tentang_kami,lainnya',
            'judul' => 'required|max:100',
            'konten' => 'required',
            'icon' => 'required',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $infoOperasional->update($validated);

        return redirect()->route('admin.infooperasional.index')
            ->with('success', 'Info operasional berhasil diperbarui!');
    }

    /**
     * Remove the specified operational info from storage.
     */
    public function destroy($id) // PERUBAHAN: Tambahkan parameter $id
    {
        $infoOperasional = InfoOperasional::findOrFail($id); // PERUBAHAN: Ambil data berdasarkan ID
        $infoOperasional->delete();

        return redirect()->route('admin.infooperasional.index')
            ->with('success', 'Info operasional berhasil dihapus!');
    }

    /**
     * Update operational info status.
     */
    public function updateStatus(Request $request, $id) // PERUBAHAN: Tambahkan parameter $id
    {
        $infoOperasional = InfoOperasional::findOrFail($id); // PERUBAHAN: Ambil data berdasarkan ID
        
        $request->validate([
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $infoOperasional->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status info berhasil diupdate',
            'status' => $request->status
        ]);
    }
}