<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'siswa')->count();
        $totalPeminjaman = Peminjaman::count();
        $bukuDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalStok = Buku::sum('stok');
        $terlambat = Peminjaman::where('status', 'terlambat')->count();

        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $bukuPopuler = Buku::withCount('peminjamans')
            ->orderBy('peminjamans_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalAnggota', 'totalPeminjaman',
            'bukuDipinjam', 'totalStok', 'terlambat',
            'peminjamanTerbaru', 'bukuPopuler'
        ));
    }
}
