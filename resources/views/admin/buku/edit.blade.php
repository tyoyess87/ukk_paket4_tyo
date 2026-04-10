@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.buku.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Buku
    </a>
</div>

<div class="custom-card" style="max-width: 800px;">
    <div class="card-header-custom">
        <h5><i class="bi bi-pencil-square me-2"></i>Edit Buku</h5>
    </div>
    <div class="card-body-custom">
        <form method="POST" action="{{ route('admin.buku.update', $buku) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label-custom">Judul Buku *</label>
                    <input type="text" name="judul" class="form-control form-control-custom" value="{{ old('judul', $buku->judul) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Pengarang *</label>
                    <input type="text" name="pengarang" class="form-control form-control-custom" value="{{ old('pengarang', $buku->pengarang) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Penerbit *</label>
                    <input type="text" name="penerbit" class="form-control form-control-custom" value="{{ old('penerbit', $buku->penerbit) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-custom">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" class="form-control form-control-custom" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-custom">Kategori *</label>
                    <select name="kategori_id" class="form-select form-select-custom" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-custom">Stok *</label>
                    <input type="number" name="stok" class="form-control form-control-custom" value="{{ old('stok', $buku->stok) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">ISBN</label>
                    <input type="text" name="isbn" class="form-control form-control-custom" value="{{ old('isbn', $buku->isbn) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Gambar Buku (Biarkan kosong jika tidak diubah)</label>
                    <input type="file" name="gambar" class="form-control form-control-custom" accept="image/jpeg,image/png,image/jpg">
                    @if($buku->gambar)
                        <div class="mt-2">
                            <span style="font-size: 12px; color: var(--text-muted);">Gambar saat ini:</span><br>
                            <img src="{{ Storage::url($buku->gambar) }}" alt="Gambar Buku" style="height: 60px; border-radius: 6px; margin-top: 4px;">
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label-custom">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-custom" rows="3">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-lg"></i> Update Buku
                    </button>
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-warning-custom ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
