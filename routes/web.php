<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PeminjamanController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Buku CRUD
    Route::resource('/buku', BukuController::class)->names('buku');

    // Kategori CRUD
    Route::resource('/kategori', KategoriController::class)->names('kategori')->except(['create', 'show', 'edit']);

    // Anggota CRUD
    Route::resource('/anggota', AnggotaController::class)->except(['show'])->names('anggota');

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::put('/transaksi/{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');
    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

// Siswa Routes
Route::prefix('siswa')->middleware(['auth', 'siswa'])->name('siswa.')->group(function () {
    Route::get('/katalog', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [PeminjamanController::class, 'katalog'])->name('katalog');
    Route::post('/pinjam', [PeminjamanController::class, 'pinjam'])->name('pinjam');
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('riwayat');
    Route::put('/kembalikan/{peminjaman}', [PeminjamanController::class, 'kembalikan'])->name('kembalikan');
});

// Chatbot Routes (accessible by all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
});
