@extends('layouts.app')
@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1" style="font-weight: 700;">📋 Riwayat Peminjaman</h4>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Daftar semua peminjaman buku Anda</p>
    </div>
    <a href="{{ route('siswa.katalog') }}" class="btn btn-primary-custom">
        <i class="bi bi-book"></i> Pinjam Buku
    </a>
</div>

<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('siswa.riwayat') }}" class="row g-3">
            <div class="col-md-8">
                <select name="status" class="form-select form-select-custom">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('siswa.riwayat') }}" class="btn btn-warning-custom"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="custom-card">
    <div class="card-body-custom p-0">
        @if($peminjamans->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Dikembalikan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamans as $index => $p)
                    <tr>
                        <td>{{ $peminjamans->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($p->buku && $p->buku->gambar)
                                    <img src="{{ Storage::url($p->buku->gambar) }}" alt="{{ $p->buku->judul }}" style="width: 40px; height: 50px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <div style="width: 40px; height: 50px; background: var(--dark-border); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--text-muted);">
                                        <i class="bi bi-book"></i>
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary);">{{ Str::limit($p->buku->judul ?? 'N/A', 35) }}</div>
                                    <small style="color: var(--text-muted);">{{ $p->buku->pengarang ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $p->tanggal_kembali->format('d M Y') }}</td>
                        <td>{{ $p->tanggal_dikembalikan ? $p->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                        <td><span class="badge-status badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                        <td>
                            @if($p->status === 'dipinjam')
                            <form action="{{ route('siswa.kembalikan', $p) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success-custom btn-sm">
                                    <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                </button>
                            </form>
                            @else
                            <span style="color: var(--text-muted); font-size: 13px;">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $peminjamans->withQueryString()->links() }}</div>
        @else
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <h5>Belum ada riwayat</h5>
            <p>Riwayat peminjaman buku Anda akan muncul di sini</p>
        </div>
        @endif
    </div>
</div>
@endsection
