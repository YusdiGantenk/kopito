@extends('admin.layout')

@section('title', 'Kelola Event')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-calendar-event"></i> Kelola Event</h3>
        <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Event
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
                            <th>Nama Event</th>
                            <th>Tanggal & Waktu</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-start">
                                    @if($event->foto_banner)
                                    <img src="{{ asset('storage/' . $event->foto_banner) }}" 
                                         alt="{{ $event->nama_event }}" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                    @endif
                                    <div>
                                        <strong>{{ $event->nama_event }}</strong>
                                        @if($event->deskripsi)
                                        <br>
                                        <small class="text-muted">{{ Str::limit($event->deskripsi, 50) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><strong>Mulai:</strong> {{ date('d M Y', strtotime($event->tanggal_mulai)) }}</div>
                                    @if($event->tanggal_selesai)
                                    <div><strong>Selesai:</strong> {{ date('d M Y', strtotime($event->tanggal_selesai)) }}</div>
                                    @endif
                                    @if($event->waktu_mulai)
                                    <div><strong>Jam:</strong> {{ date('H:i', strtotime($event->waktu_mulai)) }}
                                        @if($event->waktu_selesai)
                                        - {{ date('H:i', strtotime($event->waktu_selesai)) }}
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($event->lokasi)
                                <small>{{ Str::limit($event->lokasi, 30) }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.event.updateStatus', $event) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                                        <option value="aktif" {{ $event->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="selesai" {{ $event->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ $event->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.event.edit', $event) }}" class="btn btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.event.destroy', $event) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Yakin hapus event ini?')"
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
                                <i class="bi bi-calendar-x" style="font-size: 48px; color: #ddd;"></i>
                                <h5 class="mt-3">Belum ada event</h5>
                                <p class="text-muted">Tambahkan event untuk ditampilkan di website</p>
                                <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Event Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($events->count() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">Total: {{ $events->count() }} event</small>
                </div>
                <div>
                    {{ $events->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection