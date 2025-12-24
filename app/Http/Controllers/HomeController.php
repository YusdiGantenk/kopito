<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Galeri;
use App\Models\Event;
use App\Models\InfoOperasional;
use App\Models\JamOperasional;
use App\Models\Setting;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private const DEFAULT_PS_PRICE = 5000;
    private const DEFAULT_OPEN_TIME = '09:00';
    private const DEFAULT_CLOSE_TIME = '01:00';
    private const DEFAULT_BOOKING_PHONE = '085746327027';
    
    public function index()
    {
        // Popular Items
        $popularItems = Menu::where('kategori', 'minuman')
            ->where('status', 'tersedia')
            ->orderBy('urutan')
            ->limit(6)
            ->get();

        // PS Rental Info
        $psRental = InfoOperasional::where('judul', 'Rental PlayStation')->first();
        $psRental = $this->parsePsRentalInfo($psRental);

        // Categories
        $categories = [
            (object)[
                'slug' => 'menu-hot',
                'name' => 'Hot Drinks',
                'active_menu_items' => Menu::where('kategori', 'minuman')
                    ->where('status', 'tersedia')
                    ->get()
            ],
            (object)[
                'slug' => 'menu-drink',
                'name' => 'Cold Drinks',
                'active_menu_items' => Menu::where('kategori', 'minuman')
                    ->where('status', 'tersedia')
                    ->get()
            ],
            (object)[
                'slug' => 'snack',
                'name' => 'Snack & Food',
                'active_menu_items' => Menu::whereIn('kategori', ['makanan', 'snack'])
                    ->where('status', 'tersedia')
                    ->get()
            ]
        ];

        // Upcoming Events
        $upcomingEvents = Event::where('status', 'aktif')
            ->where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(3)
            ->get();

        // Galleries
        $galleries = Galeri::where('status', 'aktif')
            ->orderBy('urutan', 'asc')
            ->limit(6)
            ->get();

        return view('frontend.index', compact(
            'popularItems',
            'psRental',
            'categories',
            'upcomingEvents',
            'galleries'
        ));
    }

    public function about()
    {
        return view('frontend.tentang');
    }

    public function menu()
    {
        $menus = Menu::where('status', 'tersedia')
            ->orderBy('kategori')
            ->orderBy('urutan')
            ->get();
        
        $groupedMenus = $menus->groupBy('kategori');
        
        return view('frontend.menu', compact('groupedMenus'));
    }

    public function events()
    {
        $events = Event::where('status', 'aktif')
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(6);
        
        return view('frontend.event', compact('events'));
    }

    public function gallery()
    {
        $galleries = Galeri::where('status', 'aktif')
            ->orderBy('urutan', 'asc')
            ->paginate(12);
            
        return view('frontend.galeri', compact('galleries'));
    }

    public function contact()
    {
        return view('frontend.kontak');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email',
            'no_telepon' => 'nullable|max:20',
            'subjek' => 'required|max:150',
            'pesan' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'subjek.required' => 'Subjek wajib diisi',
            'pesan.required' => 'Pesan wajib diisi',
        ]);

        PesanKontak::create($validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }

    public function location()
    {
        // Jam Operasional
        $jamOperasional = JamOperasional::where('status', 'buka')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->get();
        
        if ($jamOperasional->isEmpty()) {
            $jamOperasional = collect([]);
        }
        
        // PS Rental Info
        $psRental = InfoOperasional::where('judul', 'Rental PlayStation')->first();
        $psRental = $this->parsePsRentalInfo($psRental);
        
        // Ambil semua data kontak dari InfoOperasional
        $infoOperasionals = InfoOperasional::where('status', 'aktif')
            ->orderBy('urutan')
            ->get();
        
        // Inisialisasi variabel dengan nilai default
        $alamat = 'Jl. Raya Ngasem, Besaran, Kec. Ngasem, Bojonegoro, Jawa Timur 62154';
        $whatsapp = '085746327027';
        $instagram = 'kopito.kopinplaystation';
        $googleMaps = 'https://maps.app.goo.gl/oy51n9J2i1FAxk81A';
        $phone = '';
        $email = '';
        
        // Extract data dari InfoOperasional
        foreach ($infoOperasionals as $info) {
            switch ($info->judul) {
                case 'Alamat KOPITO':
                    $alamat = $info->konten;
                    break;
                case 'WhatsApp':
                    $whatsapp = $info->konten;
                    break;
                case 'Instagram':
                    $instagram = $info->konten;
                    break;
                case 'Google Maps':
                    $googleMaps = $info->konten;
                    break;
                case 'Telepon':
                    $phone = $info->konten;
                    break;
                case 'Email':
                    $email = $info->konten;
                    break;
            }
        }
        
        // Ambil dari Settings (opsional)
        $settings = Setting::all()->pluck('value', 'key');
        
        // Override dengan data dari settings jika ada
        if (isset($settings['alamat'])) $alamat = $settings['alamat'];
        if (isset($settings['whatsapp'])) $whatsapp = $settings['whatsapp'];
        if (isset($settings['instagram'])) $instagram = $settings['instagram'];
        if (isset($settings['google_maps'])) $googleMaps = $settings['google_maps'];
        if (isset($settings['phone'])) $phone = $settings['phone'];
        if (isset($settings['email'])) $email = $settings['email'];
        
        // Jam operasional summary
        $openHours = '09.00 - 01.00 WIB';
        $openDays = 'Setiap Hari';
        
        return view('frontend.lokasi', compact(
            'jamOperasional',
            'psRental',
            'alamat',
            'whatsapp',
            'instagram',
            'googleMaps',
            'openHours',
            'openDays',
            'phone',
            'email'
        ));
    }

    private function parsePsRentalInfo($psRental)
    {
        if ($psRental && $psRental->konten) {
            $konten = json_decode($psRental->konten, true);
            $psRental->price_per_hour = $konten['harga_per_jam'] ?? self::DEFAULT_PS_PRICE;
            $psRental->open_time = $konten['jam_buka'] ?? self::DEFAULT_OPEN_TIME;
            $psRental->close_time = $konten['jam_tutup'] ?? self::DEFAULT_CLOSE_TIME;
            $psRental->games_list = $konten['games'] ?? [];
            $psRental->booking_available = $konten['booking_tersedia'] ?? true;
            $psRental->booking_phone = $konten['booking_wa'] ?? self::DEFAULT_BOOKING_PHONE;
        }
        
        return $psRental;
    }
}
