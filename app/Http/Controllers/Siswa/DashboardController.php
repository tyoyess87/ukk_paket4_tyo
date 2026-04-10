<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPinjam = Peminjaman::where('user_id', $user->id)->count();
        $sedangDipinjam = Peminjaman::where('user_id', $user->id)->where('status', 'dipinjam')->count();
        $sudahDikembalikan = Peminjaman::where('user_id', $user->id)->where('status', 'dikembalikan')->count();
        $terlambat = Peminjaman::where('user_id', $user->id)->where('status', 'terlambat')->count();

        $peminjamanAktif = Peminjaman::with('buku')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        $riwayat = Peminjaman::with('buku')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'totalPinjam', 'sedangDipinjam', 'sudahDikembalikan',
            'terlambat', 'peminjamanAktif', 'riwayat'
        ));
    }
}
