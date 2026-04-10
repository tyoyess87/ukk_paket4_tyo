@extends('layouts.app')
@section('title', 'Detail Buku')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.buku.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Buku
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-book me-2"></i>Detail Buku</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-warning-custom btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <div class="row g-4">
                    <div class="col-12">
                        <h3 style="font-weight: 800; color: var(--text-primary); margin-bottom: 8px;">{{ $buku->judul }}</h3>
                        <span class="badge-status badge-dipinjam">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                    </div>
                    <div class="col-md-6">
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Pengarang</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">{{ $buku->pengarang }}</div>
                        </div>
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Penerbit</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">{{ $buku->penerbit }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Tahun Terbit</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">{{ $buku->tahun_terbit }}</div>
                        </div>
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">ISBN</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">{{ $buku->isbn ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Deskripsi</div>
                        <div style="font-size: 14px; color: var(--text-secondary); line-height: 1.7;">{{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="custom-card mb-4">
            <div class="card-body-custom text-center">
                @if($buku->gambar)
                    <div style="width: 120px; height: 160px; border-radius: 12px; overflow: hidden; margin: 0 auto 16px;">
                        <img src="{{ Storage::url($buku->gambar) }}" alt="{{ $buku->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @else
                    <div style="width: 80px; height: 80px; background: var(--gradient-1); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 36px; color: white; margin: 0 auto 16px;">
                        <i class="bi bi-book-half"></i>
                    </div>
                @endif
                <div style="font-size: 36px; font-weight: 800; color: {{ $buku->stok > 0 ? '#10B981' : '#F43F5E' }};">{{ $buku->stok }}</div>
                <div style="font-size: 13px; color: var(--text-muted);">Stok Tersedia</div>
            </div>
        </div>

        <div class="custom-card">
            <div class="card-header-custom">
                <h5 style="font-size: 14px;"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
            </div>
            <div class="card-body-custom">
                @forelse($buku->peminjamans->take(5) as $p)
                <div class="d-flex justify-content-between align-items-center {{ !$loop->last ? 'mb-3 pb-3' : '' }}" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--dark-border);' : '' }}">
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">{{ $p->user->name ?? 'N/A' }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $p->tanggal_pinjam->format('d M Y') }}</div>
                    </div>
                    <span class="badge-status badge-{{ $p->status }}" style="font-size: 10px;">{{ ucfirst($p->status) }}</span>
                </div>
                @empty
                <div class="text-center py-3" style="color: var(--text-muted); font-size: 13px;">
                    Belum ada riwayat peminjaman
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
