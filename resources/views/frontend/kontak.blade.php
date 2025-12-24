@extends('frontend.layout')

@section('title', 'Kontak - KOPITO Coffee')

@section('content')
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
        <p class="lead">Butuh bantuan? Silakan hubungi kami</p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Left Column: Contact Info -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="section-title mb-4">Info Kontak</h2>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <!-- Address -->
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-geo-alt-fill" style="font-size: 24px; color: var(--primary);"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Alamat</h5>
                                <p class="mb-0">{{ \App\Models\Setting::get('alamat') }}</p>
                                <a href="{{ route('location') }}" class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="bi bi-map me-1"></i> Lihat Peta & Jam Operasional
                                </a>
                            </div>
                        </div>
                        
                        <!-- WhatsApp -->
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-whatsapp" style="font-size: 24px; color: #25D366;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>WhatsApp</h5>
                                <p class="mb-1">{{ \App\Models\Setting::get('whatsapp') }}</p>
                                @php
                                    $whatsapp = \App\Models\Setting::get('whatsapp') ?? '085746327027';
                                    // Bersihkan nomor: hapus semua karakter kecuali angka
                                    $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
                                    
                                    // Pastikan ada kode negara (+62 untuk Indonesia)
                                    if (substr($cleanWhatsapp, 0, 1) === '0') {
                                        $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
                                    } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                                        $cleanWhatsapp = '62' . $cleanWhatsapp;
                                    }
                                    
                                    // Pesan default yang lebih sederhana
                                    $waMessage = urlencode("Halo KOPITO Coffee, saya ingin bertanya.");
                                @endphp
                                
                                <small class="d-block text-muted mb-2">Format: +{{ $cleanWhatsapp }}</small>
                                
                                <a href="https://wa.me/{{ $cleanWhatsapp }}?text={{ $waMessage }}" 
                                   target="_blank" class="btn btn-sm btn-success mt-1">
                                    <i class="bi bi-whatsapp"></i> Chat Sekarang
                                </a>
                               
                            </div>
                        </div>
                        
                        <!-- Instagram -->
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-instagram" style="font-size: 24px; color: #E4405F;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Instagram</h5>
                                <a href="https://www.instagram.com/psknkpt?igsh=MXJiMGh0cG5tMXlxcw={{ \App\Models\Setting::get('instagram') }}" 
                                   target="_blank" class="btn btn-sm btn-danger mt-1">
                                    <i class="bi bi-instagram"></i> Follow Kami
                                </a>
                            </div>
                        </div>
                        
                        <!-- Operating Hours -->
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock" style="font-size: 24px; color: var(--primary);"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Jam Operasional</h5>
                                <p class="mb-1">{{ \App\Models\Setting::get('open_hours') }}</p>
                                <small class="text-muted">{{ \App\Models\Setting::get('open_days') }}</small>
                                <a href="{{ route('location') }}" class="btn btn-outline-secondary btn-sm d-block mt-2">
                                    <i class="bi bi-clock-history me-1"></i> Lihat Detail Jam Operasional
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Contact -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Kontak Cepat</h5>
                        <p>Butuh info cepat? Gunakan kontak berikut:</p>
                        
                        <div class="d-grid gap-2">
                            @php
                                $whatsapp = \App\Models\Setting::get('whatsapp') ?? '085746327027';
                                // Bersihkan dan format nomor
                                $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
                                
                                // Tambahkan kode negara
                                if (substr($cleanWhatsapp, 0, 1) === '0') {
                                    $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
                                } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                                    $cleanWhatsapp = '62' . $cleanWhatsapp;
                                }
                                
                                // Pesan yang lebih pendek dan aman
                                $waMessage = urlencode("Halo KOPITO, saya mau tanya tentang produk Anda.");
                            @endphp
                            
                            <a href="https://wa.me/{{ $cleanWhatsapp }}?text={{ $waMessage }}" 
                               class="btn btn-success" target="_blank" id="whatsappButton">
                                <i class="bi bi-whatsapp me-2"></i> Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Rental PlayStation -->
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Rental PlayStation</h2>
                
                <!-- Main PS Rental Info -->
                @if(isset($psRental) && $psRental)
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="bi bi-controller" style="font-size: 4rem; color: #CD853F;"></i>
                            <h3 class="text-primary mt-3 mb-1">Rp {{ number_format($psRental->price_per_hour, 0, ',', '.') }}/jam</h3>
                            <p class="text-muted">Harga per jam</p>
                        </div>
                        
                        <!-- Operating Hours -->
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock-fill" style="font-size: 24px; color: var(--primary);"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Jam Sewa PlayStation</h5>
                                <p class="mb-0">{{ $psRental->open_time }} - {{ $psRental->close_time }} WIB</p>
                                <small class="text-muted">Setiap Hari</small>
                            </div>
                        </div>
                        
                        <!-- Game List -->
                        @if(!empty($psRental->games_list))
                        <div class="mb-4">
                            <h5><i class="bi bi-controller me-2"></i> Game Tersedia</h5>
                            <div class="row g-2">
                                @foreach($psRental->games_list as $game)
                                <div class="col-6 col-md-4">
                                    <div class="border p-2 rounded text-center">
                                        <i class="bi bi-joystick me-1"></i> {{ $game }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <!-- Booking Button -->
                        @if($psRental->booking_available)
                        <div class="text-center mt-4">
                            @php
                                // Gunakan nomor WhatsApp dari setting atau default
                                $bookingPhone = $psRental->booking_phone ?? \App\Models\Setting::get('whatsapp') ?? '085746327027';
                                $cleanBookingPhone = preg_replace('/[^0-9]/', '', $bookingPhone);
                                
                                // Format nomor dengan kode negara
                                if (substr($cleanBookingPhone, 0, 1) === '0') {
                                    $cleanBookingPhone = '62' . substr($cleanBookingPhone, 1);
                                } elseif (substr($cleanBookingPhone, 0, 2) !== '62') {
                                    $cleanBookingPhone = '62' . $cleanBookingPhone;
                                }
                                
                                // Pesan booking yang lebih sederhana
                                $bookingMessage = urlencode("Halo KOPITO, saya mau booking PlayStation untuk " . date('d-m-Y'));
                            @endphp
                            
                            <a href="https://wa.me/{{ $cleanBookingPhone }}?text={{ $bookingMessage }}" 
                               class="btn btn-success btn-lg" target="_blank" id="psBookingButton">
                                <i class="bi bi-whatsapp me-2"></i> Booking PlayStation via WhatsApp
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                <!-- Fallback jika tidak ada data PS Rental -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="bi bi-controller" style="font-size: 4rem; color: #CD853F;"></i>
                            <h3 class="text-primary mt-3 mb-1">Rp 5.000 - 10.000/jam</h3>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <i style="font-size: 24px; color: var(--primary);"></i>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            @php
                                $whatsapp = \App\Models\Setting::get('whatsapp') ?? '085746327027';
                                $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
                                
                                // Format nomor dengan kode negara
                                if (substr($cleanWhatsapp, 0, 1) === '0') {
                                    $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
                                } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                                    $cleanWhatsapp = '62' . $cleanWhatsapp;
                                }
                                
                                $psMessage = urlencode("Halo KOPITO, saya mau booking PlayStation untuk " . date('d-m-Y'));
                            @endphp
                            
                            <a href="https://wa.me/{{ $cleanWhatsapp }}?text={{ $psMessage }}" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="bi bi-whatsapp me-2"></i> Booking PlayStation via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- PS Rental Features -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Fasilitas PlayStation</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-controller text-primary" style="font-size: 1.5rem;"></i>
                                    <h6 class="mt-2 mb-1">PS3</h6>
                                    <small class="text-muted">Console terbaru</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-tv text-warning" style="font-size: 1.5rem;"></i>
                                    <h6 class="mt-2 mb-1">TV Besar</h6>
                                    <small class="text-muted">HD Resolution</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ... (style tetap sama) ... */
</style>

@section('scripts')
<script>
// Debug WhatsApp links
document.addEventListener('DOMContentLoaded', function() {
    // Cek semua link WhatsApp
    const whatsappLinks = document.querySelectorAll('a[href*="wa.me"]');
    
    whatsappLinks.forEach(link => {
        console.log('WhatsApp Link:', link.href);
        
        // Tambahkan event untuk cek error
        link.addEventListener('click', function(e) {
            const url = this.href;
            
            // Cek jika URL valid
            if (!url.includes('wa.me/') || url.split('wa.me/')[1].length < 5) {
                e.preventDefault();
                alert('Nomor WhatsApp tidak valid. Silakan hubungi admin.');
            }
        });
    });
    
    // WhatsApp button hover effect
    document.querySelectorAll('.btn-success').forEach(button => {
        button.addEventListener('mouseenter', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'scale(1.1)';
                icon.style.transition = 'transform 0.3s ease';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'scale(1)';
            }
        });
    });
    
    // Feature boxes hover effect
    document.querySelectorAll('.border.rounded').forEach(box => {
        box.addEventListener('mouseenter', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'scale(1.2)';
                icon.style.transition = 'transform 0.3s ease';
            }
        });
        
        box.addEventListener('mouseleave', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'scale(1)';
            }
        });
    });
});
</script>
@endsection
@endsection