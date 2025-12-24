@extends('frontend.layout')

@section('title', 'Menu - KOPITO Coffee')

@section('content')

<!-- Hero - Sama dengan lokasi.blade.php -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Menu Kami</h1>
        <p class="lead">Pilihan kopi, minuman & makanan terbaik</p>
    </div>
</section>

<!-- Menu Content -->
<section class="py-4 bg-light">
    <div class="container">

        <!-- Filter - Versi Sederhana -->
        <div class="text-center mb-5">
            <div class="btn-group-custom">
                <button class="btn-filter active" data-filter="all">Semua Menu</button>
                @foreach($groupedMenus as $kategori => $menus)
                <button class="btn-filter" data-filter="{{ $kategori }}">
                    {{ ucfirst($kategori) }}
                </button>
                @endforeach
            </div>
        </div>
        @foreach($groupedMenus as $kategori => $menus)
        <div class="menu-category" data-category="{{ $kategori }}">
            <!-- Judul kategori menggunakan style yang sama dengan lokasi.blade.php -->
            <h2 class="section-title mb-4">
                <i class="bi bi-cup-hot-fill me-2"></i>{{ ucfirst($kategori) }}
            </h2>

            <div class="row g-4">
                @foreach($menus as $menu)
                <div class="col-6 col-md-3">
                    <div class="card product-card h-100 border-0 shadow-sm">

                        <!-- IMAGE 3:4 -->
                        <div class="card-img ratio-3-4">
                            @if($menu->foto)
                                <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama_menu }}">
                            @else
                                <div class="no-image">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                            @endif
                        </div>

                        <!-- BODY -->
                        <div class="card-body text-center">
                            <h5 class="card-title mb-2">{{ $menu->nama_menu }}</h5>

                            <!-- Price -->
                            <div class="text-center mb-3">
                                <span class="h5 text-primary">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- WhatsApp Button -->
                            @if($menu->status === 'tersedia')
                                @php
                                    $wa = preg_replace('/[^0-9]/','', \App\Models\Setting::get('whatsapp','085746327027'));
                                    $wa = substr($wa,0,1)=='0' ? '62'.substr($wa,1) : $wa;
                                    $msg = urlencode("Halo KOPITO, saya mau pesan ".$menu->nama_menu);
                                @endphp
                                <a href="https://wa.me/{{ $wa }}?text={{ $msg }}"
                                   target="_blank" class="btn btn-success w-100">
                                   <i class="bi bi-whatsapp me-1"></i> Pesan Sekarang
                                </a>
                            @else
                                <span class="badge bg-secondary">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

    </div>
</section>

@endsection

@section('styles')
<style>
/* FILTER */
.btn-group-custom{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    justify-content:center;
}
.btn-filter{
    border:2px solid #CD853F;
    background:#fff;
    color:#2c2013;
    padding:6px 14px;
    border-radius:50px;
    font-size:.85rem;
    font-weight:600;
    cursor:pointer;
}
.btn-filter.active{
    background:#2c2013;
    color:#fff;
}
.btn-filter .badge{
    background:#CD853F;
    font-size:.65rem;
}

/* CATEGORY */
.menu-category{margin-bottom:2.5rem;}
/* Style judul kategori sama dengan lokasi.blade.php */
.section-title {
    position: relative;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-size: 2rem;
    font-weight: 700;
    color: #CD853F;
}
.section-title i {
    color: #CD853F;
}

/* CARD - sama dengan index */
.product-card{
    border-radius:10px;
    overflow:hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

/* IMAGE 3:4 - Tetap utuh */
.ratio-3-4{
    aspect-ratio:3/4;
    overflow:hidden;
}
.ratio-3-4 img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.no-image{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f1f1f1;
    font-size:3rem;
    color:#aaa;
}

/* BODY - sama dengan index */
.card-body{
    padding: 1rem;
}

/* CARD TITLE - sama dengan index */
.card-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

/* Price styling - sama dengan index */
.text-primary {
    color: #0d6efd !important;
}
.h5 {
    font-size: 1.25rem;
    font-weight: 500;
}

/* RESPONSIVE */
@media(max-width:576px){
    .section-title {
        font-size: 1.5rem;
    }
    .card-title{
        font-size: 0.9rem;
    }
    .h5 {
        font-size: 1.1rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.btn-filter').forEach(btn=>{
    btn.addEventListener('click',()=>{
        document.querySelectorAll('.btn-filter').forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.filter;
        document.querySelectorAll('.menu-category').forEach(cat=>{
            cat.style.display = (filter==='all'||cat.dataset.category===filter)?'block':'none';
        });
    });
});
</script>
@endsection
