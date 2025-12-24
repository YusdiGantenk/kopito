@extends('frontend.layout')

@section('title', 'Event & Kegiatan - KOPITO Coffee')

@section('content')
<!-- Page Header -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3" data-aos="fade-down">Event & Kegiatan</h1>
        <p class="lead" data-aos="fade-up">Ikuti event seru dan menarik di KOPITO Coffee</p>
    </div>
</section>

<!-- Events List -->
<section class="py-5">
    <div class="container">
        @if($events->count() > 0)
        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="card h-100 shadow-sm event-card">
                    @if($event->foto_banner)
                    <img src="{{ asset('storage/' . $event->foto_banner) }}" 
                         class="card-img-top" 
                         alt="{{ $event->nama_event }}" 
                         style="height: 200px; object-fit: cover; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                    @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                        <i class="bi bi-calendar-event" style="font-size: 3rem; color: var(--primary);"></i>
                    </div>
                    @endif
                    
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2 text-muted small">
                            <i class="bi bi-calendar me-2"></i>
                            <span>{{ date('d M Y', strtotime($event->tanggal_mulai)) }}</span>
                            
                            @if($event->waktu_mulai)
                            <i class="bi bi-clock ms-3 me-2"></i>
                            <span>{{ date('H:i', strtotime($event->waktu_mulai)) }} WIB</span>
                            @endif
                        </div>
                        
                        <h5 class="card-title">{{ $event->nama_event }}</h5>
                    </div>
                    
                    <div class="card-footer bg-transparent border-top-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">
                                <i class="bi bi-person-circle me-1"></i> Admin
                            </span>
                            
                            @if($event->status == 'aktif')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i> Aktif
                            </span>
                            @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle me-1"></i> Tidak Aktif
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
        <div class="mt-5" data-aos="fade-up">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if($events->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>
                    @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $events->previousPageUrl() }}" rel="prev">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    @endif

                    {{-- Pagination Numbers --}}
                    @for($i = 1; $i <= $events->lastPage(); $i++)
                    <li class="page-item {{ $events->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $events->url($i) }}">{{ $i }}</a>
                    </li>
                    @endfor

                    {{-- Next Page Link --}}
                    @if($events->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $events->nextPageUrl() }}" rel="next">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    @else
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif
        
        @else
        <div class="text-center py-5" data-aos="fade-up">
            <div class="py-5">
                <i class="bi bi-calendar-x" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">Belum ada event saat ini</h4>
                <p class="text-muted">Nantikan event menarik dari KOPITO Coffee!</p>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4">Ada Pertanyaan Tentang Event?</h2>
        <p class="lead mb-4">Hubungi kami untuk informasi lebih lanjut</p>
        @php
            $whatsapp = \App\Models\Setting::get('whatsapp', '085746327027');
            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
            if (substr($cleanWhatsapp, 0, 1) === '0') {
                $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
            } elseif (substr($cleanWhatsapp, 0, 2) !== '62') {
                $cleanWhatsapp = '62' . $cleanWhatsapp;
            }
        @endphp
        <a href="https://wa.me/{{ $cleanWhatsapp }}?text=Halo%20KOPITO,%20saya%20mau%20tanya%20tentang%20Event%20yang%20mau%20datang?" 
           class="btn btn-success btn-lg" target="_blank">
            <i class="bi bi-whatsapp"></i> Chat WhatsApp
        </a>
    </div>
</section>

<style>
.event-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 0.5rem;
}

.event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.event-card:hover .card-img-top {
    transform: scale(1.05);
}

.page-item.active .page-link {
    background-color: var(--primary);
    border-color: var(--primary);
}

.page-link {
    color: var(--primary);
}

.page-link:hover {
    color: var(--primary-dark);
}
</style>
@endsection