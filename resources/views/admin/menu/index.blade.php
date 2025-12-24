@extends('admin.layout')

@section('title', 'Kelola Menu')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-menu-button-wide"></i> Kelola Menu</h3>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Menu
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($menu->foto)
                                    <img src="{{ asset('storage/' . $menu->foto) }}" 
                                         alt="{{ $menu->nama_menu }}" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                    @else
                                    <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 5px; margin-right: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image" style="font-size: 24px; color: #ccc;"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $menu->nama_menu }}</strong>
                                        @if($menu->deskripsi)
                                        <br>
                                        <small class="text-muted">{{ Str::limit($menu->deskripsi, 50) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeColors = [
                                        'minuman' => 'info',
                                        'makanan' => 'success', 
                                        'snack' => 'warning',
                                        'paket' => 'primary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $badgeColors[$menu->kategori] ?? 'secondary' }}">
                                    {{ ucfirst($menu->kategori) }}
                                </span>
                            </td>
                            <td><strong>Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong></td>
                            <td>
                                <form action="{{ route('admin.menu.updateStatus', $menu) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                                        <option value="tersedia" {{ $menu->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="habis" {{ $menu->status == 'habis' ? 'selected' : '' }}>Habis</option>
                                        <option value="tidak_aktif" {{ $menu->status == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.menu.edit', $menu) }}" class="btn btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Yakin hapus menu ini?')"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-menu-button" style="font-size: 48px; color: #ddd;"></i>
                                <h5 class="mt-3">Belum ada menu</h5>
                                <p class="text-muted">Tambahkan menu baru untuk ditampilkan</p>
                                <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Menu Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($menus->count() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">Total: {{ $menus->count() }} menu</small>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection