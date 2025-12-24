<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index()
    {
        $events = Event::orderBy('tanggal_mulai', 'desc')->paginate(10);
        return view('admin.event.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('admin.event.create');
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_event' => 'required|max:150',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'nullable',
            'waktu_selesai' => 'nullable|after:waktu_mulai',
            'lokasi' => 'nullable|max:200',
            'status' => 'required|in:aktif,selesai,dibatalkan',
            'foto_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['created_by'] = Auth::guard('admin')->id();

        if ($request->hasFile('foto_banner')) {
            $validated['foto_banner'] = $request->file('foto_banner')->store('events', 'public');
        }

        Event::create($validated);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        return view('admin.event.edit', compact('event'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'nama_event' => 'required|max:150',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'nullable',
            'waktu_selesai' => 'nullable|after:waktu_mulai',
            'lokasi' => 'nullable|max:200',
            'status' => 'required|in:aktif,selesai,dibatalkan',
            'foto_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto_banner')) {
            // Hapus foto lama jika ada
            if ($event->foto_banner) {
                Storage::disk('public')->delete($event->foto_banner);
            }
            $validated['foto_banner'] = $request->file('foto_banner')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        // Hapus foto banner jika ada
        if ($event->foto_banner) {
            Storage::disk('public')->delete($event->foto_banner);
        }

        $event->delete();

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil dihapus!');
    }

    /**
     * Update event status.
     */
    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:aktif,selesai,dibatalkan'
        ]);

        $event->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status event berhasil diupdate',
            'status' => $request->status
        ]);
    }
}