@extends('layouts.app')
@section('title', 'Data Anggota')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1" style="font-weight: 700;">👥 Data Anggota</h4>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Kelola data anggota perpustakaan</p>
    </div>
    <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-person-plus"></i> Tambah Anggota
    </a>
</div>

<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('admin.anggota.index') }}" class="row g-3">
            <div class="col-md-8">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Cari nama, email, kelas, no anggota..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-warning-custom"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="custom-card">
    <div class="card-body-custom p-0">
        @if($anggotas->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>No. Anggota</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggotas as $index => $anggota)
                    <tr>
                        <td>{{ $anggotas->firstItem() + $index }}</td>
                        <td><span style="font-weight: 600; color: var(--primary-light);">{{ $anggota->no_anggota ?? '-' }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 32px; height: 32px; background: var(--gradient-2); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white;">
                                    {{ strtoupper(substr($anggota->name, 0, 2)) }}
                                </div>
                                <span style="font-weight: 600; color: var(--text-primary);">{{ $anggota->name }}</span>
                            </div>
                        </td>
                        <td>{{ $anggota->email }}</td>
                        <td><span class="badge-status badge-dipinjam">{{ $anggota->kelas ?? '-' }}</span></td>
                        <td>{{ $anggota->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="btn-action-group">
                                <a href="{{ route('admin.anggota.edit', $anggota) }}" class="btn-action edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.anggota.destroy', $anggota) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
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
        <div class="px-4 py-3">{{ $anggotas->withQueryString()->links() }}</div>
        @else
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <h5>Belum ada data anggota</h5>
            <p>Klik tombol "Tambah Anggota" untuk menambahkan anggota baru</p>
        </div>
        @endif
    </div>
</div>
@endsection
