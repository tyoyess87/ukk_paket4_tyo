@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-1">
            <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
            <div class="stat-value">{{ $totalBuku }}</div>
            <div class="stat-label">Total Buku</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-2">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value">{{ $totalAnggota }}</div>
            <div class="stat-label">Total Anggota</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-3">
            <div class="stat-icon"><i class="bi bi-arrow-left-right"></i></div>
            <div class="stat-value">{{ $totalPeminjaman }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card gradient-4">
            <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="stat-value">{{ $bukuDipinjam }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card" style="border-left: 4px solid #10B981;">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: var(--gradient-2); width: 42px; height: 42px; font-size: 18px; margin-bottom: 0;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <div class="stat-value" style="font-size: 24px;">{{ $totalStok }}</div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card" style="border-left: 4px solid #F43F5E;">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: linear-gradient(135deg, #F43F5E, #DC2626); width: 42px; height: 42px; font-size: 18px; margin-bottom: 0;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <div class="stat-value" style="font-size: 24px;">{{ $terlambat }}</div>
                    <div class="stat-label">Terlambat</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Peminjaman Terbaru -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</h5>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-primary-custom">Lihat Semua</a>
            </div>
            <div class="card-body-custom p-0">
                @if($peminjamanTerbaru->count() > 0)
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamanTerbaru as $p)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: var(--gradient-1); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white;">
                                        {{ strtoupper(substr($p->user->name ?? 'N', 0, 2)) }}
                                    </div>
                                    <span>{{ $p->user->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>{{ Str::limit($p->buku->judul ?? 'N/A', 30) }}</td>
                            <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td><span class="badge-status badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum ada peminjaman</h5>
                    <p>Data peminjaman akan muncul di sini</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Buku Populer -->
    <div class="col-lg-4">
        <div class="custom-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-star-fill me-2" style="color: #F59E0B;"></i>Buku Populer</h5>
            </div>
            <div class="card-body-custom">
                @forelse($bukuPopuler as $index => $buku)
                <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-3' : '' }}" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--dark-border);' : '' }}">
                    <div style="width: 36px; height: 36px; background: {{ ['var(--gradient-1)', 'var(--gradient-2)', 'var(--gradient-3)', 'var(--gradient-4)', 'linear-gradient(135deg, #06B6D4, #3B82F6)'][$index] }}; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; color: white; flex-shrink: 0;">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">{{ Str::limit($buku->judul, 25) }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $buku->peminjamans_count }}x dipinjam</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-3" style="color: var(--text-muted);">
                    <i class="bi bi-book" style="font-size: 32px;"></i>
                    <p class="mt-2 mb-0" style="font-size: 13px;">Belum ada data</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Quick Chatbot CTA -->
        <div class="custom-card mt-4" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(124, 58, 237, 0.2)); border-color: rgba(79, 70, 229, 0.3);">
            <div class="card-body-custom text-center">
                <div style="font-size: 40px; margin-bottom: 12px;">🤖</div>
                <h5 style="font-weight: 700; margin-bottom: 8px;">Chatbot Pustakawan AI</h5>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">Uji coba pencarian buku dengan bahasa alami di sini!</p>
                <a href="{{ route('chatbot') }}" class="btn btn-primary-custom">
                    <i class="bi bi-chat-dots me-1"></i> Buka Chatbot
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
