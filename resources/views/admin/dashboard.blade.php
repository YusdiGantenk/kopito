<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kopito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%);
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 5px;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .content {
            padding: 20px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        .stat-card i {
            font-size: 40px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="sidebar-sticky pt-3">
                    <h4 class="text-center mb-4">
                        <i class="bi bi-cup-hot"></i> KOPITO Admin
                    </h4>
                    
                    <!-- User Info -->
                    <div class="text-center mb-4">
                        <div class="mb-2">
                            <i class="bi bi-person-circle" style="font-size: 50px;"></i>
                        </div>
                        <h6>{{ auth('admin')->user()->nama_lengkap ?? 'Admin' }}</h6>
                        <small>{{ auth('admin')->user()->email ?? 'admin@kopito.com' }}</small>
                    </div>
                    
                    <hr>
                    
                    <!-- Navigation -->
                    <nav class="nav flex-column">
                        <a href="{{ route('admin.dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.menu.index') }}" class="{{ Request::is('admin/menu*') ? 'active' : '' }}">
                            <i class="bi bi-menu-button-wide"></i> Menu
                        </a>
                        <a href="{{ route('admin.event.index') }}" class="{{ Request::is('admin/event*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-event"></i> Event
                        </a>
                        <a href="{{ route('admin.galeri.index') }}" class="{{ Request::is('admin/galeri*') ? 'active' : '' }}">
                            <i class="bi bi-images"></i> Galeri
                        </a>
                        <!-- <a href="{{ route('admin.pesankontak.index') }}" class="{{ Request::is('admin/pesankontak*') ? 'active' : '' }}">
                            <i class="bi bi-envelope"></i> Pesan Kontak
                        </a> -->
                        <a href="{{ route('admin.infooperasional.index') }}" class="{{ Request::is('admin/infooperasional*') ? 'active' : '' }}">
                            <i class="bi bi-info-circle"></i> Info Operasional
                        </a>
                        <!-- <a href="{{ route('admin.setting.index') }}" class="{{ Request::is('admin/setting*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i> Pengaturan
                        </a> -->
                        
                        <hr>
                        
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light w-100">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Dashboard Admin KOPITO</h3>
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Lihat Website
                    </a>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="text-center">
                                <i class="bi bi-menu-button-wide"></i>
                                <h4>{{ \App\Models\Menu::count() }}</h4>
                                <p>Total Menu</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <div class="text-center">
                                <i class="bi bi-images"></i>
                                <h4>{{ \App\Models\Galeri::count() }}</h4>
                                <p>Foto Galeri</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <div class="text-center">
                                <i class="bi bi-calendar-event"></i>
                                <h4>{{ \App\Models\Event::where('status', 'aktif')->count() }}</h4>
                                <p>Event Aktif</p>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <div class="text-center">
                                <i class="bi bi-envelope"></i>
                                <h4>{{ \App\Models\PesanKontak::where('status', 'baru')->count() }}</h4>
                                <p>Pesan Baru</p>
                            </div>
                        </div>
                    </div> -->
                </div>
                
                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary w-100">
                                            <i class="bi bi-plus-circle"></i> Tambah Menu
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('admin.event.create') }}" class="btn btn-success w-100">
                                            <i class="bi bi-plus-circle"></i> Tambah Event
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('admin.galeri.create') }}" class="btn btn-info w-100">
                                            <i class="bi bi-plus-circle"></i> Tambah Foto
                                        </a>
                                    </div>
                                    <!-- <div class="col-md-3 mb-3">
                                        <a href="{{ route('admin.pesankontak.index') }}" class="btn btn-warning w-100">
                                            <i class="bi bi-envelope-check"></i> Lihat Pesan
                                        </a>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Menu Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach(\App\Models\Menu::latest()->take(5)->get() as $menu)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>{{ $menu->nama_menu }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $menu->kategori }} • Rp {{ number_format($menu->harga, 0, ',', '.') }}</small>
                                            </div>
                                            <span class="badge bg-{{ $menu->status == 'tersedia' ? 'success' : 'danger' }}">
                                                {{ $menu->status }}
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Pesan Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach(\App\Models\PesanKontak::latest()->take(5)->get() as $pesan)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>{{ $pesan->nama }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pesan->subjek }}</small>
                                            </div>
                                            <span class="badge bg-{{ $pesan->status == 'baru' ? 'warning' : 'info' }}">
                                                {{ $pesan->status }}
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                
                <!-- Footer -->
                <footer class="mt-4 pt-3 border-top text-center">
                    <small class="text-muted">KOPITO Admin Panel &copy; {{ date('Y') }} | v1.0</small>
                </footer>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>