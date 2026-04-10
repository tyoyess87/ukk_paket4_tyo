@extends('layouts.app')
@section('title', 'Transaksi Peminjaman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1" style="font-weight: 700;">🔄 Transaksi Peminjaman</h4>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Kelola transaksi peminjaman buku</p>
    </div>
    <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Buat Transaksi
    </a>
</div>

<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-3">
            <div class="col-md-6">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Cari nama peminjam atau judul buku..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-custom">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-warning-custom"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="custom-card">
    <div class="card-body-custom p-0">
        @if($transaksis->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Dikembalikan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $index => $tr)
                    <tr>
                        <td>{{ $transaksis->firstItem() + $index }}</td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">{{ $tr->user->name ?? 'N/A' }}</div>
                            <small style="color: var(--text-muted);">{{ $tr->user->kelas ?? '' }}</small>
                        </td>
                        <td>{{ Str::limit($tr->buku->judul ?? 'N/A', 30) }}</td>
                        <td>{{ $tr->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $tr->tanggal_kembali->format('d M Y') }}</td>
                        <td>{{ $tr->tanggal_dikembalikan ? $tr->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                        <td><span class="badge-status badge-{{ $tr->status }}">{{ ucfirst($tr->status) }}</span></td>
                        <td>
                            <div class="btn-action-group">
                                @if($tr->status === 'dipinjam')
                                <form action="{{ route('admin.transaksi.kembalikan', $tr) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn-action view" title="Kembalikan" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.transaksi.destroy', $tr) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $transaksis->withQueryString()->links() }}</div>
        @else
        <div class="empty-state">
            <i class="bi bi-arrow-left-right"></i>
            <h5>Belum ada transaksi</h5>
            <p>Transaksi peminjaman akan muncul di sini</p>
        </div>
        @endif
    </div>
</div>
@endsection
