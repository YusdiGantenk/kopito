@extends('frontend.layout')

@section('title', 'Beranda - KOPITO Coffee')

@section('content')
<!-- Hero Banner -->
<section class="hero-banner position-relative overflow-hidden" 
         style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'); 
                background-size: cover; 
                background-position: center;">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center min-vh-80 py-5">
            <div class="col-lg-6 text-white">
                <h4 class="h2 fw-bold mb-6">KOPITO Coffee</h4>
                <h2 class="h3 mb-3" style="color: #FFEBCD;">Kopi & PlayStation</h2>
                <p class="lead mb-5">
                    Nikmati sensasi berbeda dengan kopi premium dan pengalaman gaming 
                    PlayStation terbaik di Bojonegoro.
                </p>
               <div class="d-flex flex-wrap gap-3">
    <a href="{{ route('menu') }}" class="btn btn-primary btn-lg px-4 py-3" style="background-color: #CD853F; border-color: #CD853F; border-radius: 0.5rem;">
        <i class="bi bi-cup-straw me-2"></i> Lihat Menu
    </a>
    <a href="{{ route('location') }}" class="btn btn-lg px-4 py-3" style="background-color: #2c2013; border-color: #2c2013; color: white; border-radius: 0.5rem;">
        <i class="bi bi-geo-alt me-2"></i> Kunjungi Kami
    </a>
</div>
    <!-- Down Arrow Indicator -->
    <div class="position-absolute bottom-0 start-0 end-0 text-center pb-4" style="z-index: 2;">
        <a href="#categories" class="text-white text-decoration-none">
            <i class="bi bi-chevron-down" style="font-size: 2rem;"></i>
        </a>
    </div>
</section>

<!-- Promo/Features Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4">
            <!-- Quality Coffee Feature -->
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-cup text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">Kopi Berkualitas</h5>
                        <p class="text-muted mb-0">Racikan kopi terbaik dengan cita rasa khas</p>
                    </div>
                </div>
            </div>
            
            <!-- PlayStation Rental Feature -->
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-controller text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">Rental PlayStation</h5>
                        <p class="text-muted mb-0">Game lengkap dengan harga terjangkau</p>
                    </div>
                </div>
            </div>
            
            <!-- Opening Hours Feature -->
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-clock text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">Buka Setiap Hari</h5>
                        <p class="text-muted mb-0">09.00 - 01.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 <!-- Popular Items Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Menu Terpopuler</h2>
            <p class="text-muted">Pilihan terbaik dari KOPITO</p>
        </div>
        <div class="row g-4">
            @forelse($popularItems as $item)
            <div class="col-6 col-md-3">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <!-- Product Image -->
                    <div class="position-relative overflow-hidden" style="height: 180px;">
                        @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" 
                             class="card-img-top h-100 w-100" 
                             alt="{{ $item->nama_menu }}" 
                             style="object-fit: cover;">
                        @else
                        <!-- Default Image Placeholder -->
                        <div class="h-100 w-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="bi bi-cup text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                    </div>
                    
                    <!-- Product Info -->
                    <div class="card-body text-center">
                        <h5 class="card-title mb-2">{{ $item->nama_menu }}</h5>
                        
                        @if($item->deskripsi)
                        <p class="card-text text-muted small mb-2">
                            {{ Str::limit($item->deskripsi, 50) }}
                        </p>
                        @endif
                        
                        <!-- Price Only (Cart button removed) -->
                        <div class="text-center">
                            <span class="h5 text-primary">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <!-- Empty State -->
            <div class="col-12 text-center py-5">
                <i class="bi bi-cup text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada menu tersedia</h5>
            </div>
            @endforelse
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-5">
            <a href="{{ route('menu') }}" class="btn btn-primary px-4 py-3">
                <i class="bi bi-menu-button-wide me-2"></i> Lihat Semua Menu
            </a>
        </div>
    </div>
</section>

<!-- PlayStation Rental Section -->
@if($psRental)
<section class="py-5 bg-white">
    <div class="container">
        <!-- Title Centered -->
        <div class="text-center mb-5">
            <h2 class="section-title">Rental PlayStation</h2>
            <p class="text-muted">Sewa PlayStation dengan harga terjangkau</p>
        </div>
        
        <div class="row align-items-center">
            <!-- Rental Info (Kiri) -->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="mb-4">
                    <h3 class="text-primary mb-4">
                        <i class="bi bi-coin me-2"></i> 
                        Rp {{ number_format($psRental->price_per_hour, 0, ',', '.') }} / jam
                    </h3>
                    
                    <!-- Operating Hours -->
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-clock text-primary me-3" style="font-size: 1.2rem;"></i>
                        <div>
                            <strong>Jam Operasional:</strong> 
                            {{ $psRental->open_time }} - {{ $psRental->close_time }}
                        </div>
                    </div>
                    <!-- Available Games -->
                     @if(!empty($psRental->games_list))
                     <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-controller me-2"></i> Game Tersedia:
                        </h5>
                        <div class="row g-2">
                            @php
                            // Reorder games manually untuk menempatkan GTA San Andreas di baris kedua
                             $orderedGames = [];
                             $games = is_array($psRental->games_list) ? $psRental->games_list : explode(',', $psRental->games_list);
                             //Cari index GTA San Andreas
                             $gtaIndex = array_search('GTA San Andreas', $games);
                             
                             if ($gtaIndex !== false) {
                                // Pindahkan GTA San Andreas ke akhir array
                                $gtaGame = $games[$gtaIndex];
                                unset($games[$gtaIndex]);
                                $games[] = $gtaGame;
                            }
                            $games = array_values($games); // Reset index
                            @endphp
                            @foreach($games as $game)
                            <div class="col-4 col-sm-2">
                                <div class="border p-2 rounded text-center">
                                    <i class="bi bi-joystick me-1"></i> 
                                    <span class="d-block small">{{ trim($game) }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                
                @php
                    $whatsapp = \App\Models\Setting::get('whatsapp', '085746327027');
                    $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
                    if (substr($cleanWhatsapp, 0, 1) === '0') {
                        $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
                    } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                        $cleanWhatsapp = '62' . $cleanWhatsapp;
                    }
                @endphp
                
                <a href="https://wa.me/{{ $cleanWhatsapp }}?text=Halo%20KOPITO,%20saya%20mau%20boking%20ps%20" 
                   class="btn btn-success btn-lg" target="_blank">
                    <i class="bi bi-whatsapp"></i> BOKING VIA WhatsApp
                </a>
            </div>
            
            <!-- PlayStation Icon/Gambar (Kanan - Sejajar dengan konten) -->
            <div class="col-lg-5">
                <div class="d-flex justify-content-center">
                    <div class="position-relative" style="max-width: 300px;">
                        <!-- Ikon PlayStation -->
                        <i class="bi bi-controller d-block" style="font-size: 15rem; color: #f0f0f0;"></i>
                        
                        <!-- Teks overlay di tengah ikon -->
                        <div class="position-absolute top-50 start-50 translate-middle text-center">
                            <h3 class="text-primary mb-1">Sewa PS</h3>
                            <p class="text-muted mb-1">Mulai dari</p>
                            <h2 class="text-primary">Rp 5K/Jam</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Events Section -->
@if($upcomingEvents->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Event & Promo</h2>
            <p class="text-muted">Jangan lewatkan event menarik dari KOPITO</p>
        </div>
        
        <div class="row g-4">
            @foreach($upcomingEvents as $event)
            <div class="col-md-4">
                <div class="card event-card h-100 border-0 shadow-sm overflow-hidden">
                    <!-- Event Banner -->
                    <div class="position-relative" style="height: 200px;">
                        @if($event->foto_banner)
                        <img src="{{ asset('storage/' . $event->foto_banner) }}" 
                             class="card-img-top h-100 w-100" 
                             alt="{{ $event->nama_event }}" 
                             style="object-fit: cover;">
                        @else
                        <!-- Default Event Banner -->
                        <div class="h-100 w-100 bg-primary d-flex align-items-center justify-content-center">
                            <i class="bi bi-calendar-event text-white" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                        <!-- Event Date Badge -->
                        <div class="position-absolute top-0 start-0 m-3">
                            <div class="bg-white rounded-3 p-2 text-center shadow-sm">
                                <div class="fw-bold text-primary">
                                    {{ date('d', strtotime($event->tanggal_mulai)) }}
                                </div>
                                <div class="small">
                                    {{ date('M', strtotime($event->tanggal_mulai)) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Event Details -->
                    <div class="card-body">
                        <h5 class="card-title mb-3">{{ $event->nama_event }}</h5>
                        
                        <!-- Event Time -->
                        <div class="d-flex align-items-center text-muted small">
                            <i class="bi bi-clock me-2"></i>
                            <span>{{ date('H:i', strtotime($event->waktu_mulai)) }} WIB</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Events Button -->
        <div class="text-center mt-5">
            <a href="{{ route('frontend.events') }}" class="btn btn-primary px-4 py-3">
                <i class="bi bi-calendar3 me-2"></i> Lihat Semua Event
            </a>
        </div>
    </div>
</section>
@endif

<!-- Gallery Preview Section -->
@if($galleries->count() > 0)
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri KOPITO</h2>
            <p class="text-muted">Suasana nyaman untuk nongkrong & gaming</p>
        </div>
        
        <div class="row g-3">
            @foreach($galleries->take(6) as $gallery)
            <div class="col-6 col-md-4 col-lg-2">
                <!-- Gallery Thumbnail -->
                <div class="gallery-item position-relative overflow-hidden rounded-3" 
                     style="height: 150px;">
                    @if($gallery->foto)
                    <img src="{{ asset('storage/' . $gallery->foto) }}" 
                         class="w-100 h-100" 
                         alt="{{ $gallery->judul }}"
                         style="object-fit: cover; transition: transform 0.3s ease;"
                         data-bs-toggle="modal" 
                         data-bs-target="#galleryModal{{ $gallery->id }}">
                    @else
                    <!-- Default Gallery Placeholder -->
                    <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                    </div>
                    @endif
                    
                    <!-- Hover Overlay -->
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                         style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s ease;">
                        <i class="bi bi-zoom-in text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                
                <!-- Gallery Modal -->
                <div class="modal fade" id="galleryModal{{ $gallery->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $gallery->judul }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                @if($gallery->foto)
                                <img src="{{ asset('storage/' . $gallery->foto) }}" 
                                     class="img-fluid rounded mb-3" 
                                     alt="{{ $gallery->judul }}"
                                     style="max-height: 60vh; object-fit: contain;">
                                @endif
                                
                                @if($gallery->deskripsi)
                                <p class="mb-0">{{ $gallery->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Gallery Button -->
        <div class="text-center mt-5">
            <a href="{{ route('frontend.gallery') }}" class="btn btn-primary px-4 py-3">
                <i class="bi bi-images me-2"></i> Lihat Semua Foto
            </a>
        </div>
    </div>
</section>
@endif

<!-- Custom Styles -->
<style>
/* Hero Banner Adjustments */
.hero-banner {
    min-height: 90vh;
    display: flex;
    align-items: center;
    margin-top: -76px; /* Offset untuk fixed navbar */
    padding-top: 76px; /* Padding untuk fixed navbar */
}

.min-vh-80 {
    min-height: 80vh;
}

/* Category Cards */
.category-card {
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-10px);
}

.category-card:hover .card-img-top {
    transform: scale(1.1);
}

/* Product Cards */
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

/* Event Cards */
.event-card {
    transition: transform 0.3s ease;
}

.event-card:hover {
    transform: translateY(-5px);
}

/* Gallery Items */
.gallery-item:hover img {
    transform: scale(1.1);
}

.gallery-item:hover > div:last-child {
    opacity: 1 !important;
}

/* PlayStation Icon Effect */
.bi-controller {
    transition: transform 0.3s ease;
}

.bi-controller:hover {
    transform: rotate(15deg);
}

/* Section Title Styling */
.section-title {
    position: relative;
    display: inline-block;
    padding-bottom: 10px;
}

.section-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: #CD853F; /* Coffee color */
}
</style>

<!-- JavaScript Section -->
@section('scripts')
<script>
// Gallery hover effect
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        const img = this.querySelector('img');
        if (img) {
            img.style.transform = 'scale(1.1)';
        }
    });
    
    item.addEventListener('mouseleave', function() {
        const img = this.querySelector('img');
        if (img) {
            img.style.transform = 'scale(1)';
        }
    });
});

// Smooth scroll for down arrow
document.querySelector('a[href="#categories"]').addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
        window.scrollTo({
            top: target.offsetTop - 100,
            behavior: 'smooth'
        });
    }
});

// Product add to cart functionality
document.querySelectorAll('.btn-outline-primary').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const productName = this.closest('.product-card').querySelector('.card-title').textContent;
        
        // Here you can add cart functionality
        alert(`Menambahkan ${productName} ke keranjang`);
    });
});
</script>
@endsection

@endsection