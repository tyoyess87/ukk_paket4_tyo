@extends('layouts.app')
@section('title', 'Buat Transaksi')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.transaksi.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Transaksi
    </a>
</div>

<div class="custom-card" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="bi bi-plus-circle me-2"></i>Buat Transaksi Peminjaman</h5>
    </div>
    <div class="card-body-custom">
        <form method="POST" action="{{ route('admin.transaksi.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label-custom">Peminjam (Siswa) *</label>
                    <select name="user_id" class="form-select form-select-custom" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->kelas }} ({{ $user->no_anggota }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label-custom">Buku *</label>
                    <select name="buku_id" class="form-select form-select-custom" required>
                        <option value="">Pilih Buku</option>
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                {{ $buku->judul }} (Stok: {{ $buku->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Tanggal Pinjam *</label>
                    <input type="date" name="tanggal_pinjam" class="form-control form-control-custom" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Tanggal Kembali *</label>
                    <input type="date" name="tanggal_kembali" class="form-control form-control-custom" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label-custom">Catatan</label>
                    <textarea name="catatan" class="form-control form-control-custom" rows="2">{{ old('catatan') }}</textarea>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg"></i> Buat Transaksi</button>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-warning-custom ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
