<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function katalog(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $bukus = $query->orderBy('judul', 'asc')->paginate(12);
        $kategoris = Kategori::all();

        return view('siswa.katalog', compact('bukus', 'kategoris'));
    }

    public function pinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('error', 'Maaf, stok buku ini habis.');
        }

        // Check if already borrowing this book
        $existing = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum dikembalikan.');
        }

        // Max 3 books at a time
        $activeBorrows = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->count();

        if ($activeBorrows >= 3) {
            return back()->with('error', 'Anda sudah meminjam 3 buku. Kembalikan salah satu terlebih dahulu.');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return back()->with('success', 'Buku "' . $buku->judul . '" berhasil dipinjam! Harap kembalikan dalam 7 hari.');
    }

    public function riwayat(Request $request)
    {
        $query = Peminjaman::with('buku')
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjamans = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('siswa.riwayat', compact('peminjamans'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $status = now()->gt($peminjaman->tanggal_kembali) ? 'terlambat' : 'dikembalikan';

        $peminjaman->update([
            'status' => $status,
            'tanggal_dikembalikan' => now(),
        ]);

        $peminjaman->buku->increment('stok');

        $message = $status === 'terlambat'
            ? 'Buku dikembalikan (terlambat). Harap perhatikan batas waktu pengembalian.'
            : 'Buku berhasil dikembalikan. Terima kasih!';

        return back()->with('success', $message);
    }
}
