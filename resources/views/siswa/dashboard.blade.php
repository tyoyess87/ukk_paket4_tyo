@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
<div class="mb-4">
    <h4 style="font-weight: 700;">Selamat Datang, {{ auth()->user()->name }}! 👋</h4>
    <p style="color: var(--text-muted); font-size: 14px;">Kelas: {{ auth()->user()->kelas ?? '-' }} | No. Anggota: {{ auth()->user()->no_anggota ?? '-' }}</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-1">
            <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="stat-value">{{ $totalPinjam }}</div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-3">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value">{{ $sedangDipinjam }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-2">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value">{{ $sudahDikembalikan }}</div>
            <div class="stat-label">Dikembalikan</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-4">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="stat-value">{{ $terlambat }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Peminjaman Aktif -->
    <div class="col-lg-7">
        <div class="custom-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-book me-2" style="color: #F59E0B;"></i>Buku yang Sedang Dipinjam</h5>
                <a href="{{ route('siswa.katalog') }}" class="btn btn-sm btn-primary-custom">Pinjam Buku</a>
            </div>
            <div class="card-body-custom">
                @forelse($peminjamanAktif as $p)
                <div class="d-flex justify-content-between align-items-start {{ !$loop->last ? 'mb-3 pb-3' : '' }}" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--dark-border);' : '' }}">
                    <div class="d-flex gap-3">
                        @if($p->buku && $p->buku->gambar)
                            <div style="width: 48px; height: 64px; border-radius: 10px; overflow: hidden; flex-shrink: 0;">
                                <img src="{{ Storage::url($p->buku->gambar) }}" alt="{{ $p->buku->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @else
                            <div style="width: 48px; height: 48px; background: var(--gradient-1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: white; flex-shrink: 0;">
                                <i class="bi bi-book-half"></i>
                            </div>
                        @endif
                        <div>
                            <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 2px;">{{ $p->buku->judul ?? 'N/A' }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                Dipinjam: {{ $p->tanggal_pinjam->format('d M Y') }} |
                                Batas: <span style="color: {{ now()->gt($p->tanggal_kembali) ? '#F43F5E' : '#F59E0B' }}; font-weight: 600;">{{ $p->tanggal_kembali->format('d M Y') }}</span>
                            </div>
                            @if(now()->gt($p->tanggal_kembali))
                            <span style="font-size: 11px; color: #F43F5E; font-weight: 600;">⚠️ Sudah melewati batas!</span>
                            @else
                            <span style="font-size: 11px; color: #10B981;">{{ now()->diffInDays($p->tanggal_kembali) }} hari tersisa</span>
                            @endif
                        </div>
                    </div>
                    <form action="{{ route('siswa.kembalikan', $p) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success-custom btn-sm">
                            <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                        </button>
                    </form>
                </div>
                @empty
                <div class="empty-state" style="padding: 40px 20px;">
                    <i class="bi bi-inbox" style="font-size: 48px;"></i>
                    <h5>Tidak ada buku yang dipinjam</h5>
                    <p>Kunjungi katalog untuk meminjam buku!</p>
                    <a href="{{ route('siswa.katalog') }}" class="btn btn-primary-custom mt-2">Lihat Katalog</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Riwayat Terbaru -->
    <div class="col-lg-5">
        <div class="custom-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-clock-history me-2"></i>Riwayat Terbaru</h5>
                <a href="{{ route('siswa.riwayat') }}" style="color: var(--primary-light); font-size: 13px; text-decoration: none;">Lihat Semua →</a>
            </div>
            <div class="card-body-custom">
                @forelse($riwayat as $r)
                <div class="d-flex justify-content-between align-items-center {{ !$loop->last ? 'mb-3 pb-3' : '' }}" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--dark-border);' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        @if($r->buku && $r->buku->gambar)
                            <img src="{{ Storage::url($r->buku->gambar) }}" alt="{{ $r->buku->judul }}" style="width: 32px; height: 42px; object-fit: cover; border-radius: 6px;">
                        @else
                            <div style="width: 32px; height: 42px; background: var(--dark-border); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 14px; color: var(--text-muted);">
                                <i class="bi bi-book"></i>
                            </div>
                        @endif
                        <div>
                            <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">{{ Str::limit($r->buku->judul ?? 'N/A', 25) }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $r->tanggal_pinjam->format('d M Y') }}</div>
                        </div>
                    </div>
                    <span class="badge-status badge-{{ $r->status }}" style="font-size: 10px;">{{ ucfirst($r->status) }}</span>
                </div>
                @empty
                <div class="text-center py-3" style="color: var(--text-muted); font-size: 13px;">
                    Belum ada riwayat peminjaman
                </div>
                @endforelse
            </div>
        </div>

        <!-- Quick Chatbot CTA -->
        <div class="custom-card mt-4" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(124, 58, 237, 0.2)); border-color: rgba(79, 70, 229, 0.3);">
            <div class="card-body-custom text-center">
                <div style="font-size: 40px; margin-bottom: 12px;">🤖</div>
                <h5 style="font-weight: 700; margin-bottom: 8px;">Chatbot Pustakawan AI</h5>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">Cari buku dengan bahasa alami!<br>Contoh: "Cari buku pemrograman web tahun 2024"</p>
                <a href="{{ route('chatbot') }}" class="btn btn-primary-custom">
                    <i class="bi bi-chat-dots me-1"></i> Mulai Chat
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
