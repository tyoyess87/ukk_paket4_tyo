@extends('layouts.app')
@section('title', 'Tambah Anggota')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.anggota.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Anggota
    </a>
</div>

<div class="custom-card" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="bi bi-person-plus me-2"></i>Tambah Anggota Baru</h5>
    </div>
    <div class="card-body-custom">
        <form method="POST" action="{{ route('admin.anggota.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label-custom">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control form-control-custom" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Email *</label>
                    <input type="email" name="email" class="form-control form-control-custom" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Kelas *</label>
                    <select name="kelas" class="form-select form-select-custom" required>
                        <option value="">Pilih Kelas</option>
                        @foreach(['X RPL 1','X RPL 2','XI RPL 1','XI RPL 2','XII RPL 1','XII RPL 2'] as $kls)
                            <option value="{{ $kls }}" {{ old('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Password *</label>
                    <input type="password" name="password" class="form-control form-control-custom" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Telepon</label>
                    <input type="text" name="telepon" class="form-control form-control-custom" value="{{ old('telepon') }}">
                </div>
                <div class="col-12">
                    <label class="form-label-custom">Alamat</label>
                    <textarea name="alamat" class="form-control form-control-custom" rows="2">{{ old('alamat') }}</textarea>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-warning-custom ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
