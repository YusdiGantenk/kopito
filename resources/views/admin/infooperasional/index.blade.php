@extends('admin.layout')

@section('title', 'Info Operasional')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-info-circle"></i> Info Operasional</h3>
        <a href="{{ route('admin.infooperasional.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Info
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    <div class="row">
        @foreach($infos as $info)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">
                                <i class="bi bi-{{ $info->icon }}"></i> {{ $info->judul }}
                            </h5>
                            <small class="text-muted">
                                <span class="badge bg-{{ $info->jenis_info == 'alamat' ? 'primary' : ($info->jenis_info == 'kontak' ? 'success' : ($info->jenis_info == 'sosial_media' ? 'danger' : 'info')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $info->jenis_info)) }}
                                </span>
                                <span class="badge bg-{{ $info->status == 'aktif' ? 'success' : 'secondary' }} ms-1">
                                    {{ $info->status }}
                                </span>
                            </small>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <!-- PERUBAHAN: Menggunakan $info->id -->
                            <a href="{{ route('admin.infooperasional.edit', $info->id) }}" class="btn btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.infooperasional.destroy', $info->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Yakin hapus info ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card-text">
                        @if($info->jenis_info == 'lainnya' && $info->judul == 'Rental PlayStation')
                            @php
                                $konten = json_decode($info->konten, true);
                            @endphp
                            @if($konten)
                            <div class="mb-2">
                                <strong>Harga:</strong> Rp {{ number_format($konten['harga_per_jam'] ?? 0, 0, ',', '.') }}/jam
                            </div>
                            <div class="mb-2">
                                <strong>Jam:</strong> {{ $konten['jam_buka'] ?? '' }} - {{ $konten['jam_tutup'] ?? '' }}
                            </div>
                            <div class="mb-2">
                                <strong>Booking WA:</strong> {{ $konten['booking_wa'] ?? '' }}
                            </div>
                            @if(isset($konten['games']) && count($konten['games']) > 0)
                            <div>
                                <strong>Games:</strong>
                                <ul class="mb-0 ps-3 small">
                                    @foreach(array_slice($konten['games'], 0, 3) as $game)
                                    <li>{{ $game }}</li>
                                    @endforeach
                                    @if(count($konten['games']) > 3)
                                    <li>...dan {{ count($konten['games']) - 3 }} lainnya</li>
                                    @endif
                                </ul>
                            </div>
                            @endif
                            @endif
                        @else
                            {!! nl2br(e($info->konten)) !!}
                        @endif
                    </div>
                    
                    <div class="mt-3">
                        <!-- PERUBAHAN: Menggunakan $info->id -->
                        <form action="{{ route('admin.infooperasional.updateStatus', $info->id) }}" method="POST" class="d-inline">
                            @csrf
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="aktif" {{ $info->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $info->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    @if($infos->count() === 0)
    <div class="text-center py-5">
        <i class="bi bi-info-square" style="font-size: 80px; color: #ddd;"></i>
        <h4 class="mt-3">Belum ada info operasional</h4>
        <p class="text-muted">Tambahkan info seperti alamat, kontak, dan sosial media</p>
        <a href="{{ route('admin.infooperasional.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Info Pertama
        </a>
    </div>
    @endif
</div>
@endsection