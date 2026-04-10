<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => 'admin123',
            'role' => 'admin',
            'no_anggota' => 'ADM001',
        ]);

        // Create Students
        $siswaData = [
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@siswa.com', 'kelas' => 'XII RPL 1', 'no_anggota' => 'ANG001'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@siswa.com', 'kelas' => 'XII RPL 1', 'no_anggota' => 'ANG002'],
            ['name' => 'Budi Santoso', 'email' => 'budi@siswa.com', 'kelas' => 'XI RPL 2', 'no_anggota' => 'ANG003'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@siswa.com', 'kelas' => 'XI RPL 2', 'no_anggota' => 'ANG004'],
            ['name' => 'Rizki Pratama', 'email' => 'rizki@siswa.com', 'kelas' => 'X RPL 1', 'no_anggota' => 'ANG005'],
        ];

        foreach ($siswaData as $siswa) {
            User::create(array_merge($siswa, [
                'password' => 'siswa123',
                'role' => 'siswa',
            ]));
        }

        // Create Categories
        $categories = [
            'Pemrograman', 'Jaringan Komputer', 'Desain Grafis',
            'Basis Data', 'Matematika', 'Bahasa Indonesia',
            'Bahasa Inggris', 'Fisika', 'Sejarah', 'Seni Budaya',
        ];

        foreach ($categories as $cat) {
            Kategori::create(['nama_kategori' => $cat]);
        }

        // Create Books
        $books = [
            ['judul' => 'Pemrograman Web dengan PHP & MySQL', 'pengarang' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2023, 'kategori_id' => 1, 'stok' => 5, 'deskripsi' => 'Buku lengkap tentang pemrograman web menggunakan PHP dan database MySQL untuk pemula hingga mahir.', 'isbn' => '978-602-01-0001-1'],
            ['judul' => 'Belajar JavaScript Modern', 'pengarang' => 'Ricky Pratama', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2024, 'kategori_id' => 1, 'stok' => 3, 'deskripsi' => 'Panduan lengkap belajar JavaScript ES6+ dengan contoh proyek nyata.', 'isbn' => '978-602-01-0002-2'],
            ['judul' => 'Laravel 11: Framework PHP Terbaik', 'pengarang' => 'Eko Kurniawan', 'penerbit' => 'Informatika', 'tahun_terbit' => 2024, 'kategori_id' => 1, 'stok' => 4, 'deskripsi' => 'Belajar framework Laravel dari dasar hingga mahir dengan studi kasus.', 'isbn' => '978-602-01-0003-3'],
            ['judul' => 'Pemrograman Python untuk Data Science', 'pengarang' => 'Dian Sari', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2023, 'kategori_id' => 1, 'stok' => 6, 'deskripsi' => 'Menguasai Python untuk analisis data dan machine learning.', 'isbn' => '978-602-01-0004-4'],
            ['judul' => 'React & Next.js Development', 'pengarang' => 'Agus Wijaya', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2024, 'kategori_id' => 1, 'stok' => 2, 'deskripsi' => 'Membangun aplikasi web modern dengan React dan Next.js.', 'isbn' => '978-602-01-0005-5'],
            ['judul' => 'Jaringan Komputer & Internet', 'pengarang' => 'Andrew S. Tanenbaum', 'penerbit' => 'Pearson', 'tahun_terbit' => 2022, 'kategori_id' => 2, 'stok' => 3, 'deskripsi' => 'Buku referensi tentang konsep jaringan komputer dan protokol internet.', 'isbn' => '978-602-01-0006-6'],
            ['judul' => 'Administrasi Server Linux', 'pengarang' => 'Onno W. Purbo', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2023, 'kategori_id' => 2, 'stok' => 4, 'deskripsi' => 'Panduan lengkap administrasi server berbasis Linux.', 'isbn' => '978-602-01-0007-7'],
            ['judul' => 'Cisco CCNA: Routing & Switching', 'pengarang' => 'Todd Lammle', 'penerbit' => 'Wiley', 'tahun_terbit' => 2023, 'kategori_id' => 2, 'stok' => 2, 'deskripsi' => 'Persiapan ujian sertifikasi Cisco CCNA terlengkap.', 'isbn' => '978-602-01-0008-8'],
            ['judul' => 'Desain Grafis dengan Adobe Photoshop', 'pengarang' => 'Hendi Hendratman', 'penerbit' => 'Informatika', 'tahun_terbit' => 2022, 'kategori_id' => 3, 'stok' => 5, 'deskripsi' => 'Belajar desain grafis profesional dengan Adobe Photoshop.', 'isbn' => '978-602-01-0009-9'],
            ['judul' => 'UI/UX Design: Prinsip & Praktik', 'pengarang' => 'Rina Maharani', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2024, 'kategori_id' => 3, 'stok' => 3, 'deskripsi' => 'Panduan mendesain user interface dan user experience yang memukau.', 'isbn' => '978-602-01-0010-0'],
            ['judul' => 'Database MySQL: Teori & Praktik', 'pengarang' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2022, 'kategori_id' => 4, 'stok' => 4, 'deskripsi' => 'Pengantar database relasional dengan MySQL dari nol.', 'isbn' => '978-602-01-0011-1'],
            ['judul' => 'MongoDB: Database NoSQL Modern', 'pengarang' => 'Kristopher Sandoval', 'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'kategori_id' => 4, 'stok' => 2, 'deskripsi' => 'Belajar database NoSQL dengan MongoDB untuk aplikasi modern.', 'isbn' => '978-602-01-0012-2'],
            ['judul' => 'Matematika Diskrit untuk Ilmu Komputer', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun_terbit' => 2021, 'kategori_id' => 5, 'stok' => 6, 'deskripsi' => 'Buku teks matematika diskrit yang relevan dengan ilmu komputer.', 'isbn' => '978-602-01-0013-3'],
            ['judul' => 'Statistika & Probabilitas', 'pengarang' => 'Walpole', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2020, 'kategori_id' => 5, 'stok' => 3, 'deskripsi' => 'Dasar-dasar statistika dan probabilitas untuk mahasiswa teknik.', 'isbn' => '978-602-01-0014-4'],
            ['judul' => 'Tata Bahasa Indonesia Baku', 'pengarang' => 'Hasan Alwi', 'penerbit' => 'Balai Pustaka', 'tahun_terbit' => 2019, 'kategori_id' => 6, 'stok' => 5, 'deskripsi' => 'Referensi tata bahasa Indonesia yang baku dan benar.', 'isbn' => '978-602-01-0015-5'],
            ['judul' => 'English Grammar in Use', 'pengarang' => 'Raymond Murphy', 'penerbit' => 'Cambridge', 'tahun_terbit' => 2023, 'kategori_id' => 7, 'stok' => 4, 'deskripsi' => 'Buku grammar bahasa Inggris terlengkap untuk semua level.', 'isbn' => '978-602-01-0016-6'],
            ['judul' => 'Fisika Dasar Universitas', 'pengarang' => 'Halliday & Resnick', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2021, 'kategori_id' => 8, 'stok' => 3, 'deskripsi' => 'Fisika dasar untuk mahasiswa sains dan teknik.', 'isbn' => '978-602-01-0017-7'],
            ['judul' => 'Sejarah Indonesia Modern', 'pengarang' => 'M.C. Ricklefs', 'penerbit' => 'Gadjah Mada University Press', 'tahun_terbit' => 2020, 'kategori_id' => 9, 'stok' => 4, 'deskripsi' => 'Sejarah Indonesia dari abad 13 hingga era modern.', 'isbn' => '978-602-01-0018-8'],
            ['judul' => 'Seni Rupa Nusantara', 'pengarang' => 'Mikke Susanto', 'penerbit' => 'DictiArt Lab', 'tahun_terbit' => 2022, 'kategori_id' => 10, 'stok' => 2, 'deskripsi' => 'Eksplorasi seni rupa Indonesia dari tradisional hingga kontemporer.', 'isbn' => '978-602-01-0019-9'],
            ['judul' => 'HTML & CSS: Design and Build Websites', 'pengarang' => 'Jon Duckett', 'penerbit' => 'Wiley', 'tahun_terbit' => 2023, 'kategori_id' => 1, 'stok' => 5, 'deskripsi' => 'Panduan visual untuk belajar HTML dan CSS dari nol.', 'isbn' => '978-602-01-0020-0'],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }

        // Create some sample transactions
        $sampleTransactions = [
            ['user_id' => 2, 'buku_id' => 1, 'tanggal_pinjam' => now()->subDays(5), 'tanggal_kembali' => now()->addDays(2), 'status' => 'dipinjam'],
            ['user_id' => 2, 'buku_id' => 3, 'tanggal_pinjam' => now()->subDays(10), 'tanggal_kembali' => now()->subDays(3), 'tanggal_dikembalikan' => now()->subDays(2), 'status' => 'dikembalikan'],
            ['user_id' => 3, 'buku_id' => 6, 'tanggal_pinjam' => now()->subDays(3), 'tanggal_kembali' => now()->addDays(4), 'status' => 'dipinjam'],
            ['user_id' => 4, 'buku_id' => 9, 'tanggal_pinjam' => now()->subDays(14), 'tanggal_kembali' => now()->subDays(7), 'tanggal_dikembalikan' => now()->subDays(5), 'status' => 'terlambat'],
            ['user_id' => 5, 'buku_id' => 2, 'tanggal_pinjam' => now()->subDays(2), 'tanggal_kembali' => now()->addDays(5), 'status' => 'dipinjam'],
        ];

        foreach ($sampleTransactions as $trans) {
            Peminjaman::create($trans);
        }
    }
}
