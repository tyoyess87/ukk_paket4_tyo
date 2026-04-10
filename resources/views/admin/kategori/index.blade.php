@extends('layouts.app')
@section('title', 'Data Kategori Buku')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1" style="font-weight: 700;">🏷️ Data Kategori</h4>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Kelola kategori buku perpustakaan</p>
    </div>
    <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </button>
</div>

@if(session('error'))
    <div class="alert alert-custom alert-danger-custom mb-4" id="alertError">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ session('error') }}
        <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.remove()" style="font-size: 12px;"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-custom alert-danger-custom mb-4">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.remove()" style="font-size: 12px;"></button>
    </div>
@endif

<!-- Search -->
<div class="custom-card mb-4">
    <div class="card-body-custom">
        <form method="GET" action="{{ route('admin.kategori.index') }}" class="row g-3 align-items-center">
            <div class="col-md-9">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Cari nama kategori..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-warning-custom">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="custom-card">
    <div class="card-body-custom p-0">
        @if($kategoris->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategoris as $index => $kategori)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $index }}</td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">{{ $kategori->nama_kategori }}</div>
                        </td>
                        <td>
                            <span class="badge-status badge-dikembalikan">{{ $kategori->bukus_count ?? 0 }} Buku</span>
                        </td>
                        <td>
                            <div class="btn-action-group">
                                <button type="button" class="btn-action edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $kategori->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $kategori->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="background: var(--dark-card); border: 1px solid var(--dark-border);">
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title" style="font-weight: 700;">Edit Kategori</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label-custom">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" class="form-control form-control-custom" value="{{ $kategori->nama_kategori }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 pt-0">
                                        <button type="button" class="btn btn-secondary" style="border-radius: 10px; padding: 10px 20px; font-weight: 600;" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">
            {{ $kategoris->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-tags"></i>
            <h5>Belum ada data kategori</h5>
            <p>Klik tombol "Tambah Kategori" untuk menambahkan kategori baru</p>
        </div>
        @endif
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: var(--dark-card); border: 1px solid var(--dark-border);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title" style="font-weight: 700;">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-custom">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control form-control-custom" placeholder="Masukkan nama kategori" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-secondary" style="border-radius: 10px; padding: 10px 20px; font-weight: 600;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
