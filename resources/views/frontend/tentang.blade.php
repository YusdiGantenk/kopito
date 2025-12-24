@extends('frontend.layout')

@section('title', 'Tentang Kami - KOPITO Coffee')

@section('content')
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3" data-aos="fade-down">Tentang KOPITO</h1>
        <p class="lead" data-aos="fade-up">Kenalan lebih dekat dengan warung kopi favorit Anda</p>
    </div>
</section>

<!-- Tentang Kami -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="section-title mb-4">Siapa Kami?</h2>
                <p class="lead mb-4">{{ \App\Models\Setting::get('site_description') }}</p>
                <p>KOPITO Coffee berdiri dengan konsep unik yaitu menggabungkan dua hal yang disukai banyak orang: <strong>ngopi dan bermain PlayStation</strong>. Kami ingin menciptakan ruang yang nyaman untuk bersantai, berkumpul dengan teman, dan menikmati waktu luang.</p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="bi bi-cup-hot-fill" style="font-size: 200px; color: var(--primary);"></i>
                <i class="bi bi-plus" style="font-size: 50px; color: var(--primary); margin: 0 20px;"></i>
                <i class="bi bi-controller" style="font-size: 200px; color: var(--primary);"></i>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="bi bi-eye-fill" style="font-size: 60px; color: var(--primary);"></i>
                        </div>
                        <h3 class="text-center mb-4">Visi</h3>
                        <p class="text-center">{{ \App\Models\Setting::get('visi') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="bi bi-bullseye" style="font-size: 60px; color: var(--primary);"></i>
                        </div>
                        <h3 class="text-center mb-4">Misi</h3>
                        <p class="text-center">{{ \App\Models\Setting::get('misi') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Memilih KOPITO -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center section-title mb-5" data-aos="fade-up">Kenapa Memilih KOPITO?</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <i class="bi bi-cup-hot-fill" style="font-size: 60px; color: var(--primary);"></i>
                    <h4 class="mt-3">Kopi Berkualitas</h4>
                    <p>Racikan kopi pilihan dengan harga terjangkau</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <i class="bi bi-controller" style="font-size: 60px; color: var(--primary);"></i>
                    <h4 class="mt-3">Rental PS</h4>
                    <p>Bermain PlayStation sambil menikmati kopi</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center">
                    <i class="bi bi-people-fill" style="font-size: 60px; color: var(--primary);"></i>
                    <h4 class="mt-3">Tempat Nongkrong</h4>
                    <p>Suasana yang nyaman untuk bersantai</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);">
    <div class="container text-center text-white">
        <h2 class="display-5 fw-bold mb-4">Yuk, Mampir ke KOPITO!</h2>
        <p class="lead mb-4">Temukan pengalaman berbeda ngopi sambil main PS</p>
        <a href="{{ url('/lokasi') }}" class="btn btn-light btn-lg me-3">
            <i class="bi bi-geo-alt"></i> Lihat Lokasi
        </a>
        <a href="{{ url('/menu') }}" class="btn btn-outline-light btn-lg">
            <i class="bi bi-cup-straw"></i> Lihat Menu
        </a>
    </div>
</section>
@endsection