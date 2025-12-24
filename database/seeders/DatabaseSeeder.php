<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key check untuk truncate
        Schema::disableForeignKeyConstraints();
        
        echo "🔄 Starting KOPITO Seeder...\n";

        // ============================================
        // 1. HAPUS DATA LAMA (dengan hati-hati)
        // ============================================
        echo "🔄 Clearing old data...\n";
        
        // Hapus dalam urutan yang aman (child tables first)
        DB::table('pesan_kontaks')->truncate();
        DB::table('galeris')->truncate();
        DB::table('events')->truncate();
        DB::table('menus')->truncate();
        DB::table('info_operasionals')->truncate();
        DB::table('jam_operasionals')->truncate();
        DB::table('settings')->truncate();
        DB::table('admins')->truncate();
        
        Schema::enableForeignKeyConstraints();

        // ============================================
        // 2. SEED ADMIN
        // ============================================
        echo "🔄 Seeding Admin...\n";
        
        // Cek struktur tabel admin terlebih dahulu
        if (Schema::hasTable('admins')) {
            $adminData = [
                'username' => 'kopitocoffe',
                'password' => Hash::make('kopitocoffe1974'),
                'nama_lengkap' => 'Administrator KOPITO',
                'email' => 'admin@kopito.com',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Cek kolom untuk menghindari error
            $columns = Schema::getColumnListing('admins');
            $filteredData = array_intersect_key($adminData, array_flip($columns));
            
            DB::table('admins')->insert($filteredData);
        } else {
            echo "⚠️  Tabel 'admins' tidak ditemukan. Silakan jalankan migrasi terlebih dahulu.\n";
        }

        // ============================================
        // 3. SEED MENU KOPITO (Dari Dokumen)
        // ============================================
        echo "🔄 Seeding Menu KOPITO...\n";
        
        $menus = [
            // Hot Drinks
            ['nama_menu' => 'Kopi Khotok', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Kopi khas KOPITO', 'urutan' => 1],
            ['nama_menu' => 'Teh', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Teh hangat/dingin', 'urutan' => 2],
            ['nama_menu' => 'Wedang Jahe', 'kategori' => 'minuman', 'harga' => 6000, 'deskripsi' => 'Wedang jahe hangat', 'urutan' => 3],
            ['nama_menu' => 'Chocolatos', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Minuman coklat hangat', 'urutan' => 4],
            ['nama_menu' => 'Energen', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Sereal bergizi', 'urutan' => 5],
            ['nama_menu' => 'Tora Moka', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Kopi torabika moka', 'urutan' => 6],
            ['nama_menu' => 'Kapal Api', 'kategori' => 'minuman', 'harga' => 4000, 'deskripsi' => 'Kopi kapal api spesial', 'urutan' => 7],
            ['nama_menu' => 'Goday', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Minuman energy', 'urutan' => 8],
            
            // Cold Drinks
            ['nama_menu' => 'Josua', 'kategori' => 'minuman', 'harga' => 6000, 'deskripsi' => 'Minuman soda jeruk', 'urutan' => 9],
            ['nama_menu' => 'Bima Susu', 'kategori' => 'minuman', 'harga' => 6000, 'deskripsi' => 'Susu segar Bima', 'urutan' => 10],
            ['nama_menu' => 'Jos', 'kategori' => 'minuman', 'harga' => 4000, 'deskripsi' => 'Minuman soda', 'urutan' => 11],
            ['nama_menu' => 'Bima', 'kategori' => 'minuman', 'harga' => 4000, 'deskripsi' => 'Minuman soda Bima', 'urutan' => 12],
            ['nama_menu' => 'Nutrisari', 'kategori' => 'minuman', 'harga' => 4000, 'deskripsi' => 'Minuman sari buah', 'urutan' => 13],
            ['nama_menu' => 'Pop Ice', 'kategori' => 'minuman', 'harga' => 5000, 'deskripsi' => 'Es pop berbagai rasa', 'urutan' => 14],
            ['nama_menu' => 'Kopi Susu Gula Aren', 'kategori' => 'minuman', 'harga' => 10000, 'deskripsi' => 'Kopi susu dengan gula aren', 'urutan' => 15],
            ['nama_menu' => 'Es Mojito', 'kategori' => 'minuman', 'harga' => 10000, 'deskripsi' => 'Mojito segar', 'urutan' => 16],
            
            // Makanan & Snack
            ['nama_menu' => 'Mie Level', 'kategori' => 'makanan', 'harga' => 10000, 'deskripsi' => 'Mie dengan level pedas', 'urutan' => 17],
            ['nama_menu' => 'Indomie', 'kategori' => 'makanan', 'harga' => 6000, 'deskripsi' => 'Indomie goreng/kuah', 'urutan' => 18],
            ['nama_menu' => 'Indomie Nyemek', 'kategori' => 'makanan', 'harga' => 10000, 'deskripsi' => 'Indomie setengah kuah', 'urutan' => 19],
            ['nama_menu' => 'Cemilan Serba', 'kategori' => 'snack', 'harga' => 2000, 'deskripsi' => 'Aneka cemilan', 'urutan' => 20],
            ['nama_menu' => 'Pisang Kebung', 'kategori' => 'snack', 'harga' => 10000, 'deskripsi' => 'Pisang goreng khas', 'urutan' => 21],
        ];
        
        foreach ($menus as $menu) {
            DB::table('menus')->insert(array_merge($menu, [
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ============================================
        // 4. SEED INFO OPERASIONAL (Termasuk Rental PS)
        // ============================================
        echo "🔄 Seeding Info Operasional...\n";
        
        DB::table('info_operasionals')->insert([
            [
                'jenis_info' => 'lainnya',
                'judul' => 'Rental PlayStation',
                'konten' => json_encode([
                    'harga_per_jam' => 5000,
                    'jam_buka' => '09:00',
                    'jam_tutup' => '01:00',
                    'games' => [
                        'Gembox Pet',
                        'Bigbox Pet', 
                        'Naruto',
                        'Call of Duty',
                        'Basara 3',
                        'GTA San Andreas',
                        'GTA 5',
                        'MotoGP'
                    ],
                    'booking_wa' => '085746327027',
                    'booking_tersedia' => true
                ]),
                'icon' => 'controller',
                'urutan' => 1,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_info' => 'alamat',
                'judul' => 'Alamat KOPITO',
                'konten' => 'Jl. Raya Ngasem, Besaran, Kec. Ngasem, Bojonegoro, Jawa Timur 62154',
                'icon' => 'geo-alt',
                'urutan' => 2,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_info' => 'kontak',
                'judul' => 'WhatsApp',
                'konten' => '085746327027',
                'icon' => 'whatsapp',
                'urutan' => 3,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_info' => 'sosial_media',
                'judul' => 'Instagram',
                'konten' => 'kopito.kopinplaystation',
                'icon' => 'instagram',
                'urutan' => 4,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_info' => 'kontak',
                'judul' => 'Google Maps',
                'konten' => 'https://maps.app.goo.gl/oy51n9J2i1FAxk81A',
                'icon' => 'map',
                'urutan' => 5,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // ============================================
        // 5. SEED JAM OPERASIONAL
        // ============================================
        echo "🔄 Seeding Jam Operasional...\n";
        
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        foreach ($days as $index => $day) {
            DB::table('jam_operasionals')->insert([
                'hari' => $day,
                'jam_buka' => '09:00:00',
                'jam_tutup' => '01:00:00',
                'status' => 'buka',
                'keterangan' => 'Buka setiap hari',
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ============================================
        // 6. SEED SETTINGS
        // ============================================
        echo "🔄 Seeding Settings...\n";
        
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'KOPITO Coffee', 'label' => 'Nama Website', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Kopin & PlayStation', 'label' => 'Tagline', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'KOPITO adalah warung kopi yang menggabungkan kenikmatan kopi dengan keseruan bermain PlayStation.', 'label' => 'Deskripsi Website', 'type' => 'textarea', 'group' => 'general'],
            
            // Branding Colors
            ['key' => 'primary_color', 'value' => '#CD853F', 'label' => 'Warna Primer (Peru)', 'type' => 'text', 'group' => 'branding'],
            ['key' => 'secondary_color', 'value' => '#FFEBCD', 'label' => 'Warna Sekunder (BlanchedAlmond)', 'type' => 'text', 'group' => 'branding'],
            
            // About
            ['key' => 'visi', 'value' => 'Menjadi warung kopi lokal yang berkembang dan dipercaya, menghadirkan inovasi rasa dan layanan yang profesional.', 'label' => 'Visi', 'type' => 'textarea', 'group' => 'about'],
            ['key' => 'misi', 'value' => 'Menciptakan ruang yang ramah, santai, dan hangat untuk pelanggan.', 'label' => 'Misi', 'type' => 'textarea', 'group' => 'about'],
            
            // Contact
            ['key' => 'alamat', 'value' => 'Jl. Raya Ngasem, Besaran, Kec. Ngasem, Bojonegoro, Jawa Timur 62154', 'label' => 'Alamat', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'whatsapp', 'value' => '085746327027', 'label' => 'WhatsApp', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'instagram', 'value' => 'kopito.kopinplaystation', 'label' => 'Instagram', 'type' => 'text', 'group' => 'social'],
            ['key' => 'google_maps', 'value' => 'https://maps.app.goo.gl/oy51n9J2i1FAxk81A', 'label' => 'Google Maps URL', 'type' => 'text', 'group' => 'contact'],
            
            // Hours
            ['key' => 'open_hours', 'value' => '09.00 - 01.00 WIB', 'label' => 'Jam Operasional', 'type' => 'text', 'group' => 'general'],
            ['key' => 'open_days', 'value' => 'Setiap Hari', 'label' => 'Hari Buka', 'type' => 'text', 'group' => 'general'],
            
            // Additional
            ['key' => 'maintenance_mode', 'value' => 'false', 'label' => 'Mode Maintenance', 'type' => 'boolean', 'group' => 'general'],
            ['key' => 'site_logo', 'value' => null, 'label' => 'Logo Website', 'type' => 'image', 'group' => 'general'],
        ];
        
        foreach ($settings as $setting) {
            DB::table('settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ============================================
        // 7. SEED GALERI
        // ============================================
        echo "🔄 Seeding Galeri...\n";
        
        $galeriItems = [
            ['judul' => 'Suasana KOPITO', 'deskripsi' => 'Interior nyaman KOPITO Coffee', 'kategori' => 'interior'],
            ['judul' => 'Area PlayStation', 'deskripsi' => 'Area rental PlayStation yang lengkap', 'kategori' => 'fasilitas'],
            ['judul' => 'Menu Minuman', 'deskripsi' => 'Aneka minuman kopi dan teh', 'kategori' => 'menu'],
            ['judul' => 'Snack Khas', 'deskripsi' => 'Cemilan dan makanan ringan', 'kategori' => 'menu'],
            ['judul' => 'Acara Turnamen', 'deskripsi' => 'Momen turnamen PlayStation', 'kategori' => 'event'],
            ['judul' => 'Pelayanan Ramah', 'deskripsi' => 'Staff melayani dengan senyuman', 'kategori' => 'aktivitas'],
            ['judul' => 'Malam di KOPITO', 'deskripsi' => 'Suasana KOPITO di malam hari', 'kategori' => 'interior'],
            ['judul' => 'Kopi Special', 'deskripsi' => 'Proses pembuatan kopi khas', 'kategori' => 'menu'],
        ];
        
        foreach ($galeriItems as $index => $item) {
            DB::table('galeris')->insert(array_merge($item, [
                'foto' => 'galeri/placeholder-' . ($index + 1) . '.jpg', // Ganti dengan path yang sesuai
                'urutan' => $index + 1,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ============================================
        // 8. SEED EVENTS
        // ============================================
        echo "🔄 Seeding Events...\n";
        
        DB::table('events')->insert([
            [
                'nama_event' => 'Grand Opening KOPITO',
                'deskripsi' => 'Peresmian pembukaan KOPITO Coffee dengan berbagai promo menarik untuk semua menu.',
                'tanggal_mulai' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'tanggal_selesai' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '01:00:00',
                'lokasi' => 'KOPITO Coffee, Jl. Raya Ngasem, Bojonegoro',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_event' => 'Weekend Tournament PS',
                'deskripsi' => 'Turnamen PlayStation setiap weekend dengan hadiah voucher minuman gratis untuk pemenang.',
                'tanggal_mulai' => Carbon::now()->next('Saturday')->format('Y-m-d'),
                'tanggal_selesai' => Carbon::now()->next('Sunday')->format('Y-m-d'),
                'waktu_mulai' => '19:00:00',
                'waktu_selesai' => '23:00:00',
                'lokasi' => 'KOPITO Coffee',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_event' => 'Promo Happy Hour',
                'deskripsi' => 'Diskon 20% untuk semua minuman pada jam 2-5 sore setiap hari Senin-Jumat.',
                'tanggal_mulai' => Carbon::now()->startOfWeek()->format('Y-m-d'),
                'tanggal_selesai' => Carbon::now()->addMonths(3)->format('Y-m-d'),
                'waktu_mulai' => '14:00:00',
                'waktu_selesai' => '17:00:00',
                'lokasi' => 'KOPITO Coffee',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // ============================================
        // 9. SAMPLE PESAN KONTAK (Optional)
        // ============================================
        echo "🔄 Seeding Sample Pesan Kontak...\n";
        
        // DB::table('pesan_kontaks')->insert([
        //     [
        //         'nama' => 'Budi Santoso',
        //         'email' => 'budi@example.com',
        //         'no_telepon' => '081234567890',
        //         'subjek' => 'Booking PlayStation',
        //         'pesan' => 'Apakah bisa booking PlayStation untuk besok jam 7 malam?',
        //         'status' => 'baru',
        //         'created_at' => now()->subDays(2),
        //         'updated_at' => now()->subDays(2),
        //     ],
        //     [
        //         'nama' => 'Siti Aminah',
        //         'email' => 'siti@example.com',
        //         'no_telepon' => '082345678901',
        //         'subjek' => 'Pertanyaan Menu',
        //         'pesan' => 'Apakah ada menu untuk anak-anak?',
        //         'status' => 'dibaca',
        //         'dibaca_pada' => now()->subDay(),
        //         'created_at' => now()->subDays(3),
        //         'updated_at' => now()->subDay(),
        //     ],
        // ]);

        // // ============================================
        // // COMPLETION MESSAGE
        // // ============================================
        // echo "\n✅ KOPITO Seeding completed successfully!\n";
        // echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        // echo "📊 STATISTIK DATA:\n";
        // echo "   • Menu: " . DB::table('menus')->count() . " items\n";
        // echo "   • Info Operasional: " . DB::table('info_operasionals')->count() . " items\n";
        // echo "   • Jam Operasional: " . DB::table('jam_operasionals')->count() . " hari\n";
        // echo "   • Galeri: " . DB::table('galeris')->count() . " foto\n";
        // echo "   • Events: " . DB::table('events')->count() . " event\n";
        // echo "   • Settings: " . DB::table('settings')->count() . " pengaturan\n";
        // echo "   • Pesan Kontak: " . DB::table('pesan_kontaks')->count() . " sample\n";
        // echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        // echo "🔑 LOGIN ADMIN PANEL:\n";
        // echo "   👤 Username: admin\n";
        // echo "   🔑 Password: admin123\n";
        // echo "   📧 Email: admin@kopito.com\n";
        // echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        // echo "🌐 WEBSITE: http://localhost:8000\n";
        // echo "🔧 ADMIN PANEL: http://localhost:8000/admin\n";
        // echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}