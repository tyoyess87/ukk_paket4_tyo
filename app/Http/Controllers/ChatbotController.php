<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function index()
    {
        return view('chatbot.index');
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = strtolower($request->message);
        $response = $this->processMessage($message);

        return response()->json($response);
    }

    private function processMessage(string $message): array
    {
        // Greeting patterns
        if (preg_match('/(halo|hai|hello|hi|hey|selamat|assalamualaikum)/i', $message)) {
            return [
                'text' => '👋 Halo! Saya Pustakawan Virtual. Saya bisa membantu Anda mencari buku di perpustakaan ini. Coba tanyakan seperti: "Cari buku pemrograman" atau "Buku tahun 2024"',
                'books' => [],
            ];
        }

        // Help patterns
        if (preg_match('/(bantu|help|cara|gimana|bagaimana|panduan)/i', $message)) {
            return [
                'text' => '📚 Saya bisa membantu Anda:\n\n• **Cari buku**: "Cari buku pemrograman web"\n• **Filter tahun**: "Buku tahun 2024"\n• **Total buku**: "Berapa jumlah buku?" atau "Total buku"\n• **Buku Terbaru**: "Tampilkan buku terbaru"\n• **Cari penulis**: "Buku karya Andrea Hirata"\n• **Lihat semua**: "Tampilkan semua buku"\n• **Stok buku**: "Stok buku pemrograman"',
                'books' => [],
            ];
        }

        // Count queries
        if (preg_match('/(berapa|jumlah|total).*buku/i', $message) || preg_match('/buku.*(ada berapa|berapa banyak)/i', $message)) {
            $totalBuku = Buku::count();
            $totalStok = Buku::sum('stok');
            return [
                'text' => "📊 Saat ini perpustakaan memiliki **{$totalBuku} judul buku** dengan total keseluruhan stok sebanyak **{$totalStok} eksemplar**.",
                'books' => [],
            ];
        }

        // Newest books queries
        if (preg_match('/(buku terbaru|baru saja|terkini|paling baru)/i', $message)) {
            $bukus = Buku::with('kategori')->orderBy('created_at', 'desc')->take(5)->get();
            $books = $bukus->map(function ($buku) {
                return [
                    'id' => $buku->id,
                    'judul' => $buku->judul,
                    'pengarang' => $buku->pengarang,
                    'tahun' => $buku->tahun_terbit,
                    'kategori' => $buku->kategori->nama_kategori ?? '-',
                    'stok' => $buku->stok,
                    'stok_info' => '🆕 Buku Baru!'
                ];
            })->toArray();

            return [
                'text' => "✨ Ini adalah **5 buku terbaru** yang ditambahkan ke perpustakaan kami:",
                'books' => $books,
            ];
        }

        // Process search query
        $query = Buku::with('kategori');
        $filters = [];

        // Extract year
        if (preg_match('/tahun\s*(\d{4})/', $message, $matches)) {
            $query->where('tahun_terbit', $matches[1]);
            $filters[] = "tahun terbit {$matches[1]}";
        }

        // Extract year range
        if (preg_match('/(\d{4})\s*[-–]\s*(\d{4})/', $message, $matches)) {
            $query->whereBetween('tahun_terbit', [$matches[1], $matches[2]]);
            $filters[] = "tahun {$matches[1]}-{$matches[2]}";
        }

        // Extract category
        $kategoris = Kategori::all();
        foreach ($kategoris as $kat) {
            if (stripos($message, strtolower($kat->nama_kategori)) !== false) {
                $query->where('kategori_id', $kat->id);
                $filters[] = "kategori {$kat->nama_kategori}";
                break;
            }
        }

        // Extract author keywords
        if (preg_match('/(karya|penulis|pengarang|oleh)\s+(.+?)(?:\s+tahun|\s+kategori|\s+terbit|$)/i', $message, $matches)) {
            $author = trim($matches[2]);
            $query->where('pengarang', 'like', "%{$author}%");
            $filters[] = "penulis \"{$author}\"";
        }

        // Extract book title / topic keywords
        $searchKeywords = $message;
        // Remove common words
        $stopWords = ['cari', 'carikan', 'buku', 'buku-buku', 'tentang', 'mengenai', 'yang', 'dan',
            'atau', 'di', 'dari', 'ke', 'untuk', 'dengan', 'ini', 'itu', 'ada', 'tidak',
            'tampilkan', 'lihat', 'tunjukkan', 'show', 'find', 'search', 'tolong', 'minta',
            'tahun', 'kategori', 'stok', 'karya', 'penulis', 'pengarang', 'oleh', 'terbit',
            'semua', 'all', 'saya', 'aku', 'mau', 'ingin', 'minta'];
        $words = explode(' ', $searchKeywords);
        $filteredWords = array_filter($words, function ($word) use ($stopWords) {
            return !in_array(strtolower(trim($word)), $stopWords) && strlen(trim($word)) > 1 && !is_numeric($word);
        });

        $keywords = implode(' ', $filteredWords);

        if (!empty(trim($keywords))) {
            $keywordArray = explode(' ', trim($keywords));
            $query->where(function ($q) use ($keywordArray) {
                foreach ($keywordArray as $kw) {
                    $kw = trim($kw);
                    if (strlen($kw) > 1) {
                        $q->where(function ($q2) use ($kw) {
                            $q2->where('judul', 'like', "%{$kw}%")
                               ->orWhere('pengarang', 'like', "%{$kw}%")
                               ->orWhere('penerbit', 'like', "%{$kw}%")
                               ->orWhere('deskripsi', 'like', "%{$kw}%");
                        });
                    }
                }
            });
            if (empty($filters)) {
                $filters[] = "kata kunci \"{$keywords}\"";
            }
        }

        // Show all books
        if (preg_match('/(semua|all|tampilkan semua|lihat semua|daftar)/i', $message)) {
            $query = Buku::with('kategori');
            $filters = ['semua buku'];
        }

        // Check stock
        $checkStock = preg_match('/(stok|stock|tersedia|available)/i', $message);

        $bukus = $query->take(10)->get();

        if ($bukus->isEmpty()) {
            $filterText = !empty($filters) ? ' dengan filter: ' . implode(', ', $filters) : '';
            return [
                'text' => "😔 Maaf, saya tidak menemukan buku{$filterText}. Coba gunakan kata kunci lain atau ketik \"bantu\" untuk melihat panduan pencarian.",
                'books' => [],
            ];
        }

        $filterText = !empty($filters) ? ' dengan filter: ' . implode(', ', $filters) : '';
        $text = "📖 Saya menemukan **{$bukus->count()} buku**{$filterText}:";

        if ($checkStock) {
            $text = "📦 Informasi stok buku{$filterText}:";
        }

        $books = $bukus->map(function ($buku) use ($checkStock) {
            $info = [
                'id' => $buku->id,
                'judul' => $buku->judul,
                'pengarang' => $buku->pengarang,
                'tahun' => $buku->tahun_terbit,
                'kategori' => $buku->kategori->nama_kategori ?? '-',
                'stok' => $buku->stok,
            ];

            if ($checkStock) {
                $info['stok_info'] = $buku->stok > 0
                    ? "✅ Tersedia ({$buku->stok} eksemplar)"
                    : "❌ Stok habis";
            }

            return $info;
        })->toArray();

        return [
            'text' => $text,
            'books' => $books,
        ];
    }
}
