<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhereHas('buku', function ($q2) use ($search) {
                    $q2->where('judul', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $users = User::where('role', 'siswa')->get();
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('admin.transaksi.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->withErrors(['buku_id' => 'Stok buku habis!'])->withInput();
        }

        Peminjaman::create([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
            'catatan' => $request->catatan,
        ]);

        $buku->decrement('stok');

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi peminjaman berhasil dibuat!');
    }

    public function show(Peminjaman $transaksi)
    {
        $transaksi->load(['user', 'buku.kategori']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function kembalikan(Peminjaman $transaksi)
    {
        $transaksi->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now(),
        ]);

        $transaksi->buku->increment('stok');

        return redirect()->route('admin.transaksi.index')->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy(Peminjaman $transaksi)
    {
        if ($transaksi->status === 'dipinjam') {
            $transaksi->buku->increment('stok');
        }
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
