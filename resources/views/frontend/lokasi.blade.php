@extends('frontend.layout')

@section('title', 'Lokasi - KOPITO Coffee')

@section('content')
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Lokasi & Jam Operasional</h1>
        <p class="lead">Temukan kami di sini</p>
    </div>
</section>

<!-- Google Maps & Info -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <!-- Judul Lokasi Kami -->
                <h2 class="section-title mb-4">
                    <i class="bi bi-geo-alt-fill me-2"></i>Lokasi Kami
                </h2>
                
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0 overflow-hidden rounded-3">
                        <!-- Google Maps Embed -->
                        <div class="ratio ratio-16x9">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3957.932315164065!2d111.7626156!3d-7.2485441!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79d50052d8ffed%3A0xb42df470471c6446!2sKOPITO%20KOPI%20DAN%20RENTAL%20PS!5e0!3m2!1sid!2sid!4v1766207639190!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
                
                <!-- Address -->
                <div class="p-4 bg-light rounded-3">
                    <h5 class="d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i> 
                        Alamat
                    </h5>
                    <p class="mb-3 fs-5">{{ $alamat ?? 'Jl. Raya Ngasem, Besaran, Kec. Ngasem, Bojonegoro, Jawa Timur 62154' }}</p>
                    
                    <a href="https://maps.app.goo.gl/CYEH3uzpCWezBkVZ8" target="_blank" class="btn btn-primary px-4">
                        <i class="bi bi-map me-2"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Judul Jam Operasional -->
                <h2 class="section-title mb-4">
                    <i class="bi bi-clock-fill me-2"></i>Jam Operasional
                </h2>
                
                
                        
                        <!-- Detail Jam per Hari -->
                        <h5 class="mb-3">Detail Jam Buka</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Hari</th>
                                        <th class="text-center">Jam Buka</th>
                                        <th class="text-center">Jam Tutup</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                    @endphp
                                    @foreach($days as $day)
                                    <tr>
                                        <td class="fw-medium">{{ $day }}</td>
                                        <td class="text-center">09:00</td>
                                        <td class="text-center">01:00</td>
                                        <td class="text-center">
                                            <span class="badge bg-success rounded-pill px-3 py-2">Buka</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Info Tambahan -->
                        <div class="mt-4 p-3 bg-light rounded-3">
                            <h6><i class="bi bi-exclamation-circle text-warning me-2"></i> Catatan:</h6>
                            <ul class="mb-0">
                                <li>Jam operasional dapat berubah pada hari libur nasional</li>
                                <li>Untuk reservasi atau informasi lebih lanjut, hubungi kami</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Style untuk section-title sesuai dengan layout -->
<style>
/* Style untuk judul Lokasi Kami dan Jam Operasional */
.section-title {
    position: relative;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-size: 2rem;
    font-weight: 700;
    color:  #CD853F; /* Warna default, bisa diganti */
}

.section-title i {
    color: #CD853F; /* Warna untuk icon */
}

/* Jika Anda ingin judul berwarna #CD853F seperti di halaman kontak */
.section-title.primary {
    color: #CD853F;
}

/* Atau jika ingin border bawah seperti di halaman kontak */
.section-title.with-border {
    border-bottom: 3px solid #CD853F;
    padding-bottom: 10px;
    display: inline-block;
}

/* Untuk konsistensi dengan button */
.btn-primary {
    background-color: #CD853F;
    border-color: #CD853F;
}

.btn-primary:hover {
    background-color: #b37436;
    border-color: #b37436;
}

.text-primary {
    color: #CD853F !important;
}

/* Jika layout Anda sudah punya style untuk .section-title, hapus style di atas dan gunakan ini saja */
</style>
@endsection