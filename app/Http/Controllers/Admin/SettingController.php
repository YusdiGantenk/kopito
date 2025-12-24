<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get();
        $groups = Setting::distinct()->pluck('group')->toArray();
        
        // return view('admin.setting.index', compact('settings', 'groups'));
        return "";
    }

    /**
     * Show the form for editing settings by group.
     */
    public function editGroup($group)
    {
        $settings = Setting::where('group', $group)->get();
        
        if ($settings->isEmpty()) {
            // return redirect()->route('admin.setting.index')
            //     ->with('error', 'Group pengaturan tidak ditemukan!');
                 return redirect()
                ->with('error', 'Group pengaturan tidak ditemukan!');
        }
        
        $groupNames = [
            'general' => 'Umum',
            'branding' => 'Branding',
            'contact' => 'Kontak',
            'social' => 'Sosial Media',
            'about' => 'Tentang',
            'ps' => 'PlayStation'
        ];
        
        $groupName = $groupNames[$group] ?? ucfirst($group);
        
        return view('admin.setting.edit-group', compact('settings', 'group', 'groupName'));
    }

    /**
     * Update settings by group.
     */
    public function updateGroup(Request $request, $group)
    {
        $settings = Setting::where('group', $group)->get();
        
        foreach ($settings as $setting) {
            $key = $setting->key;
            
            if ($request->has($key)) {
                $value = $request->input($key);
                
                // Handle file upload for image type
                if ($setting->type == 'image' && $request->hasFile($key)) {
                    // Delete old image if exists
                    if ($setting->value) {
                        Storage::disk('public')->delete($setting->value);
                    }
                    
                    // Store new image
                    $value = $request->file($key)->store('settings', 'public');
                }
                
                $setting->update(['value' => $value]);
            }
        }
        
        return redirect()->route('admin.setting.index')
            ->with('success', "Pengaturan {$group} berhasil diperbarui!");
    }

    /**
     * Create a new setting.
     */
    public function create()
    {
        $types = [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'number' => 'Number',
            'email' => 'Email',
            'url' => 'URL',
            'boolean' => 'Ya/Tidak',
            'image' => 'Gambar',
            'color' => 'Warna'
        ];
        
        $groups = [
            'general' => 'Umum',
            'branding' => 'Branding',
            'contact' => 'Kontak',
            'social' => 'Sosial Media',
            'about' => 'Tentang',
            'ps' => 'PlayStation'
        ];
        
        return view('admin.setting.create', compact('types', 'groups'));
    }

    /**
     * Store a newly created setting in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|unique:settings,key|max:50',
            'value' => 'nullable',
            'label' => 'required|max:100',
            'type' => 'required|in:text,textarea,number,email,url,boolean,image,color',
            'group' => 'required'
        ]);
        
        // Handle file upload if type is image
        if ($validated['type'] == 'image' && $request->hasFile('value')) {
            $validated['value'] = $request->file('value')->store('settings', 'public');
        }
        
        Setting::create($validated);
        
        return redirect()->route('admin.setting.index')
            ->with('success', 'Pengaturan berhasil ditambahkan!');
    }

    /**
     * Edit a single setting.
     */
    public function edit(Setting $setting)
    {
        $types = [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'number' => 'Number',
            'email' => 'Email',
            'url' => 'URL',
            'boolean' => 'Ya/Tidak',
            'image' => 'Gambar',
            'color' => 'Warna'
        ];
        
        $groups = [
            'general' => 'Umum',
            'branding' => 'Branding',
            'contact' => 'Kontak',
            'social' => 'Sosial Media',
            'about' => 'Tentang',
            'ps' => 'PlayStation'
        ];
        
        return view('admin.setting.edit', compact('setting', 'types', 'groups'));
    }

    /**
     * Update the specified setting.
     */
    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'value' => 'nullable',
            'label' => 'required|max:100',
            'type' => 'required|in:text,textarea,number,email,url,boolean,image,color',
            'group' => 'required'
        ]);
        
        // Handle file upload if type is image
        if ($validated['type'] == 'image' && $request->hasFile('value')) {
            // Delete old image if exists
            if ($setting->value) {
                Storage::disk('public')->delete($setting->value);
            }
            
            $validated['value'] = $request->file('value')->store('settings', 'public');
        }
        
        $setting->update($validated);
        
        return redirect()->route('admin.setting.index')
            ->with('success', 'Pengaturan berhasil diperbarui!');
    }

    /**
     * Remove the specified setting.
     */
    public function destroy(Setting $setting)
    {
        // Delete image file if exists
        if ($setting->type == 'image' && $setting->value) {
            Storage::disk('public')->delete($setting->value);
        }
        
        $setting->delete();
        
        return redirect()->route('admin.setting.index')
            ->with('success', 'Pengaturan berhasil dihapus!');
    }
}