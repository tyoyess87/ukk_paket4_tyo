@extends('layouts.app')
@section('title', 'Data Buku')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1" style="font-weight: 700;">📚 Data Buku</h4>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Kelola data buku perpustakaan</p>
    </div>
    <a href="{{ route('admin.buku.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </a>
</div>

<!-- Search & Filter -->
<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('admin.buku.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Cari judul, pengarang, penerbit..." value="{{ request('search') }}">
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
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control form-control-custom" placeholder="Tahun" value="{{ request('tahun') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-warning-custom">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="custom-card">
    <div class="card-body-custom p-0">
        @if($bukus->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukus as $index => $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($buku->gambar)
                                    <img src="{{ Storage::url($buku->gambar) }}" alt="{{ $buku->judul }}" style="width: 40px; height: 50px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <div style="width: 40px; height: 50px; background: var(--dark-border); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--text-muted);">
                                        <i class="bi bi-book"></i>
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary);">{{ Str::limit($buku->judul, 35) }}</div>
                                    @if($buku->isbn)
                                    <small style="color: var(--text-muted);">ISBN: {{ $buku->isbn }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $buku->pengarang }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td><span class="badge-status badge-dipinjam">{{ $buku->kategori->nama_kategori ?? '-' }}</span></td>
                        <td>
                            <span style="font-weight: 700; color: {{ $buku->stok > 0 ? '#10B981' : '#F43F5E' }};">{{ $buku->stok }}</span>
                        </td>
                        <td>
                            <div class="btn-action-group">
                                <a href="{{ route('admin.buku.show', $buku) }}" class="btn-action view" title="Lihat"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn-action edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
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
        <div class="px-4 py-3">
            {{ $bukus->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-book"></i>
            <h5>Belum ada data buku</h5>
            <p>Klik tombol "Tambah Buku" untuk menambahkan buku baru</p>
        </div>
        @endif
    </div>
</div>
@endsection
