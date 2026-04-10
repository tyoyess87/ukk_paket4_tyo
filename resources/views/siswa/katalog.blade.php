@extends('layouts.app')
@section('title', 'Katalog Buku')

@section('content')
<div class="mb-4">
    <h4 style="font-weight: 700;">📚 Katalog Buku</h4>
    <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Temukan dan pinjam buku yang kamu butuhkan</p>
</div>

<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('siswa.katalog') }}" class="row g-3">
            <div class="col-md-7">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Cari judul, pengarang, atau penerbit..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-custom">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('siswa.katalog') }}" class="btn btn-warning-custom"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($bukus as $buku)
    <div class="col-lg-4 col-md-6">
        <div class="custom-card h-100" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
            <div class="card-body-custom d-flex flex-column">
                <div class="d-flex gap-3 mb-3">
                    @if($buku->gambar)
                        <div style="width: 60px; height: 80px; border-radius: 10px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{ Storage::url($buku->gambar) }}" alt="{{ $buku->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @else
                        <div style="width: 60px; height: 80px; background: var(--gradient-1); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: white; flex-shrink: 0;">
                            <i class="bi bi-book"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h6 style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px; font-size: 14px;">{{ Str::limit($buku->judul, 40) }}</h6>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $buku->pengarang }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $buku->penerbit }} · {{ $buku->tahun_terbit }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge-status badge-dipinjam" style="font-size: 11px;">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                    <span style="font-size: 13px; font-weight: 700; color: {{ $buku->stok > 0 ? '#10B981' : '#F43F5E' }};">
                        <i class="bi bi-box-seam me-1"></i>Stok: {{ $buku->stok }}
                    </span>
                </div>

                @if($buku->deskripsi)
                <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
                    {{ Str::limit($buku->deskripsi, 100) }}
                </p>
                @endif

                <div class="mt-auto">
                    @if($buku->stok > 0)
                    <form action="{{ route('siswa.pinjam') }}" method="POST" onsubmit="return confirm('Pinjam buku \'{{ addslashes($buku->judul) }}\'?')">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit" class="btn btn-primary-custom w-100 justify-content-center">
                            <i class="bi bi-journal-arrow-down"></i> Pinjam Buku
                        </button>
                    </form>
                    @else
                    <button class="btn btn-danger-custom w-100" disabled style="opacity: 0.6;">
                        <i class="bi bi-x-circle me-1"></i> Stok Habis
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="custom-card">
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <h5>Buku tidak ditemukan</h5>
                <p>Coba ubah kata kunci pencarian Anda</p>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($bukus->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $bukus->withQueryString()->links() }}
</div>
@endif
@endsection

@section('styles')
<style>
    .col-lg-4 .custom-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
    }
</style>
@endsection
