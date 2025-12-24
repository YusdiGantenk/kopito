<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class PesanKontakController extends Controller
{
    /**
     * Display a listing of the contact messages.
     */
    public function index(Request $request)
    {
        $query = PesanKontak::query();
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        $pesans = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $statuses = ['baru' => 'Baru', 'dibaca' => 'Dibaca', 'dibalas' => 'Dibalas', 'selesai' => 'Selesai'];
        
        return view('admin.pesankontak.index', compact('pesans', 'statuses'));
    }

    /**
     * Display the specified contact message.
     */
    public function show(PesanKontak $pesanKontak)
    {
        // Mark as read jika masih baru
        if ($pesanKontak->status == 'baru') {
            $pesanKontak->update([
                'status' => 'dibaca',
                'dibaca_pada' => now()
            ]);
        }
        
        return view('admin.pesankontak.show', compact('pesanKontak'));
    }

    /**
     * Update the specified contact message status.
     */
    public function updateStatus(Request $request, PesanKontak $pesanKontak)
    {
        $request->validate([
            'status' => 'required|in:baru,dibaca,dibalas,selesai'
        ]);
        
        $pesanKontak->update([
            'status' => $request->status,
            'dibaca_pada' => $request->status == 'dibaca' ? now() : $pesanKontak->dibaca_pada
        ]);
        
        return back()->with('success', 'Status pesan berhasil diperbarui!');
    }

    /**
     * Remove the specified contact message from storage.
     */
    public function destroy(PesanKontak $pesanKontak)
    {
        $pesanKontak->delete();
        
        return redirect()->route('admin.pesankontak.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }

    /**
     * Export contact messages to CSV.
     */
    public function export(Request $request)
    {
        $pesans = PesanKontak::all();
        
        $fileName = 'pesan-kontak-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
        ];
        
        $callback = function() use ($pesans) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, ['ID', 'Nama', 'Email', 'No Telepon', 'Subjek', 'Pesan', 'Status', 'Tanggal']);
            
            // Data CSV
            foreach ($pesans as $pesan) {
                fputcsv($file, [
                    $pesan->id,
                    $pesan->nama,
                    $pesan->email,
                    $pesan->no_telepon,
                    $pesan->subjek,
                    $pesan->pesan,
                    $pesan->status,
                    $pesan->created_at
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}