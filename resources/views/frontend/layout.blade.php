<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kopi & PlayStation')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #CD853F;
            --secondary: #FFEBCD;
            --dark: #2c2013;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: white !important;
            letter-spacing: 2px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--secondary) !important;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            color: white;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,101.3C1248,85,1344,75,1392,69.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') center/cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        /* Section Styles */
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary);
        }
        
        /* Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        
        /* Menu Card */
        .menu-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .menu-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            transform: translateX(5px);
        }
        
        .menu-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 12px 35px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #b8732e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(205, 133, 63, 0.3);
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            color: white;
            padding: 50px 0 20px;
        }
        
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--secondary);
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin: 0 5px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background: var(--secondary);
            color: var(--dark) !important;
            transform: translateY(-3px);
        }
        
        /* WhatsApp Float Button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.5);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            background: #128C7E;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <!-- Logo Anda -->
                <img src="{{ asset('images/kopito-logo.jpg') }}"
                     alt="Logo Kopito" 
                     class="me-2 rounded-circle"
                     style="height: 50px; width: 50px; object-fit: cover; border: 2px solid white;">
            </a>
            <div>
                <h4 class="fw-bold" style="font-size: 1.6rem; color: white !important;">KOPITO</h4>
                <small class="text-white-50">Coffee & PlayStation</small>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('tentang') ? 'active' : '' }}" href="{{ url('/tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('menu') ? 'active' : '' }}" href="{{ url('/menu') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('event*') ? 'active' : '' }}" href="{{ url('/event') }}">Event</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('galeri') ? 'active' : '' }}" href="{{ url('/galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('lokasi') ? 'active' : '' }}" href="{{ url('/lokasi') }}">Lokasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('kontak') ? 'active' : '' }}" href="{{ url('/kontak') }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <!-- Logo Lingkaran -->
                        <img src="{{ asset('images/kopito-logo.jpg') }}" 
                             alt="KOPITO Coffee" 
                             class="me-3 rounded-circle"
                             style="height: 50px; width: 50px; object-fit: cover; border: 2px solid white;">
                        
                        <!-- Teks KOPITO -->
                        <div>
                            <h4 class="fw-bold" style="font-size: 1.6rem; color: white !important;">KOPITO</h4>
                            <small class="text-white-50">Coffee & PlayStation</small>
                        </div>
                    </div>
                    <p>{{ \App\Models\Setting::get('site_description', 'KOPITO adalah warung kopi yang menggabungkan kenikmatan kopi dengan keseruan bermain PlayStation.') }}</p>
                    <div class="social-icons mt-3">
                        @php
                            // Ambil dan format nomor WhatsApp
                            $whatsapp = \App\Models\Setting::get('whatsapp', '085746327027');
                            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
                            
                            // Tambahkan kode negara
                            if (substr($cleanWhatsapp, 0, 1) === '0') {
                                $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
                            } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                                $cleanWhatsapp = '62' . $cleanWhatsapp;
                            }
                            
                            // Ambil dan format username Instagram
                            $instagram = \App\Models\Setting::get('instagram', 'psknkpt');
                            $instagram = str_replace('@', '', $instagram);
                            $instagram = explode('?', $instagram)[0]; // Hapus parameter
                            $instagram = trim($instagram);
                        @endphp
                        
                        <!-- WhatsApp -->
                        <a href="https://wa.me/{{ $cleanWhatsapp }}?text=Halo%20KOPITO,%20saya%20mau%20tanya..." 
                           target="_blank" title="Chat WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/psknkpt?igsh=MXJiMGh0cG5tMXlxcw={{ \App\Models\Setting::get('instagram') }}" 
                           target="_blank" title="Follow Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        
                        <!-- Google Maps -->
                        <a href="https://maps.app.goo.gl/CYEH3uzpCWezBkVZ8" 
                           target="_blank" title="Lokasi Google Maps">
                            <i class="bi bi-geo-alt-fill"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">Jam Operasional</h5>
                    <p><i class="bi bi-clock"></i> {{ \App\Models\Setting::get('open_hours', '09.00 - 01.00 WIB') }}</p>
                    <p><i class="bi bi-calendar3"></i> {{ \App\Models\Setting::get('open_days', 'Setiap Hari') }}</p>
                    <h5 class="mt-4">Kontak</h5>
                    <p><i class="bi bi-telephone"></i> {{ \App\Models\Setting::get('whatsapp', '085746327027') }}</p>
                    <p><i class="bi bi-instagram"></i>psknkpt</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">Alamat</h5>
                    <p><i class="bi bi-geo-alt"></i> {{ \App\Models\Setting::get('alamat', 'Jl. Raya Ngasem, Besaran, Kec. Ngasem, Bojonegoro, Jawa Timur 62154') }}</p>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2)">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} KOPITO Coffee. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    @php
        // Format pesan WhatsApp
        $waMessage = urlencode("Halo KOPITO, saya mau bertanya...");
    @endphp
    
    <a href="https://wa.me/{{ $cleanWhatsapp ?? '6285746327027' }}?text={{ $waMessage }}" 
       class="whatsapp-float" target="_blank" title="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Debug untuk WhatsApp links
        document.addEventListener('DOMContentLoaded', function() {
            // Cek semua WhatsApp links
            const waLinks = document.querySelectorAll('a[href*="wa.me"]');
            waLinks.forEach(link => {
                console.log('WhatsApp Link:', link.href);
                
                // Validasi saat klik
                link.addEventListener('click', function(e) {
                    const url = this.href;
                    if (!url.includes('wa.me/')) {
                        e.preventDefault();
                        alert('Link WhatsApp tidak valid. Silakan coba lagi nanti.');
                    }
                });
            });
            
            // Cek Instagram links
            const igLinks = document.querySelectorAll('a[href*="instagram.com"]');
            igLinks.forEach(link => {
                console.log('Instagram Link:', link.href);
            });
        });
    </script>
    @yield('scripts')
</body>
</html>