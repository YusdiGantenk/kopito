<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - KOPITO Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary: #CD853F;
            --sidebar-width: 250px;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .sidebar {
            min-height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #2c2013 0%, var(--primary) 100%);
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            overflow-y: auto;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        
        .navbar {
            margin-left: var(--sidebar-width);
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
    </style>
    
    @yield('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="p-4 text-center border-bottom border-secondary">
        <h4 class="mb-0"><i class="bi bi-cup-hot-fill"></i> KOPITO</h4>
        <small>Admin Panel</small>
    </div>
    
    <nav class="nav flex-column mt-3">
        <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link {{ Request::is('admin/menu*') ? 'active' : '' }}" href="{{ route('admin.menu.index') }}">
            <i class="bi bi-cup-straw"></i> Menu
        </a>
        <a class="nav-link {{ Request::is('admin/galeri*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
            <i class="bi bi-images"></i> Galeri
        </a>
        <a class="nav-link {{ Request::is('admin/event*') ? 'active' : '' }}" href="{{ route('admin.event.index') }}">
            <i class="bi bi-calendar-event"></i> Event
        </a>
        <a class="nav-link {{ Request::is('admin/infooperasional*') ? 'active' : '' }}" href="{{ route('admin.infooperasional.index') }}">
            <i class="bi bi-info-circle"></i> Info Operasional
        </a>
        <!-- <a class="nav-link {{ Request::is('admin/pesankontak*') ? 'active' : '' }}" href="{{ route('admin.pesankontak.index') }}">
            <i class="bi bi-envelope"></i> Pesan Kontak
        </a>
        <a class="nav-link {{ Request::is('admin/setting*') ? 'active' : '' }}" href="{{ route('admin.setting.index') }}">
            <i class="bi bi-gear"></i> Pengaturan
        </a> -->
    </nav>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light px-4">
    <div class="container-fluid">
        <h5 class="mb-0">@yield('title')</h5>
        
        <div class="d-flex align-items-center">
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ auth('admin')->user()->nama_lengkap }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Content -->
@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>