@extends('layouts.app')
@section('title', 'Detail Transaksi')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.transaksi.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Transaksi
    </a>
</div>

<div class="custom-card" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="bi bi-receipt me-2"></i>Detail Transaksi #{{ $transaksi->id }}</h5>
        <span class="badge-status badge-{{ $transaksi->status }}">{{ ucfirst($transaksi->status) }}</span>
    </div>
    <div class="card-body-custom">
        <div class="row g-4">
            <div class="col-md-6">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Peminjam</div>
                <div style="font-weight: 600; color: var(--text-primary);">{{ $transaksi->user->name ?? 'N/A' }}</div>
                <small style="color: var(--text-muted);">{{ $transaksi->user->kelas ?? '' }} | {{ $transaksi->user->no_anggota ?? '' }}</small>
            </div>
            <div class="col-md-6">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Buku</div>
                <div style="font-weight: 600; color: var(--text-primary);">{{ $transaksi->buku->judul ?? 'N/A' }}</div>
                <small style="color: var(--text-muted);">{{ $transaksi->buku->pengarang ?? '' }}</small>
            </div>
            <div class="col-md-4">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Tanggal Pinjam</div>
                <div style="font-weight: 600; color: var(--text-primary);">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</div>
            </div>
            <div class="col-md-4">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Batas Kembali</div>
                <div style="font-weight: 600; color: var(--text-primary);">{{ $transaksi->tanggal_kembali->format('d M Y') }}</div>
            </div>
            <div class="col-md-4">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Dikembalikan</div>
                <div style="font-weight: 600; color: var(--text-primary);">{{ $transaksi->tanggal_dikembalikan ? $transaksi->tanggal_dikembalikan->format('d M Y') : '-' }}</div>
            </div>
            @if($transaksi->catatan)
            <div class="col-12">
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px;">Catatan</div>
                <div style="color: var(--text-secondary);">{{ $transaksi->catatan }}</div>
            </div>
            @endif
        </div>

        @if($transaksi->status === 'dipinjam')
        <div class="mt-4 pt-4" style="border-top: 1px solid var(--dark-border);">
            <form action="{{ route('admin.transaksi.kembalikan', $transaksi) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success-custom"><i class="bi bi-check-circle me-1"></i> Konfirmasi Pengembalian</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
