-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Des 2026 pada 10.15
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `horizon_library`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` bigint(20) UNSIGNED NOT NULL,
  `id_pertemuan` bigint(20) UNSIGNED NOT NULL,
  `id_mahasiswa` bigint(20) UNSIGNED NOT NULL,
  `tanggal_absen` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id_absensi`, `id_pertemuan`, `id_mahasiswa`, `tanggal_absen`, `jam_masuk`, `jam_keluar`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-09-30', '08:00:00', NULL, 'Hadir', NULL, '2026-10-23 10:20:19', '2026-10-23 10:20:19'),
(2, 1, 4, '2026-09-30', '08:00:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(3, 1, 5, '2026-09-30', '08:01:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(4, 1, 6, '2026-09-30', '08:02:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(5, 1, 7, '2026-09-30', NULL, NULL, 'Izin', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(6, 1, 8, '2026-09-30', NULL, NULL, 'Sakit', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(7, 1, 9, '2026-09-30', NULL, NULL, 'Alpha', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(8, 1, 10, '2026-09-30', '08:06:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(9, 1, 11, '2026-09-30', '08:07:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(10, 1, 12, '2026-09-30', '08:08:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(11, 1, 13, '2026-09-30', NULL, NULL, 'Izin', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(12, 1, 14, '2026-09-30', NULL, NULL, 'Sakit', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(13, 1, 15, '2026-09-30', NULL, NULL, 'Alpha', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(14, 1, 16, '2026-09-30', '08:12:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(15, 1, 17, '2026-09-30', '08:13:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(16, 1, 18, '2026-09-30', '08:14:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(17, 1, 19, '2026-09-30', NULL, NULL, 'Izin', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(18, 1, 20, '2026-09-30', NULL, NULL, 'Sakit', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(19, 1, 21, '2026-09-30', NULL, NULL, 'Alpha', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(20, 1, 22, '2026-09-30', '08:18:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19'),
(21, 1, 23, '2026-09-30', '08:19:00', NULL, 'Hadir', NULL, '2026-10-23 10:14:19', '2026-10-23 10:14:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id_book` bigint(20) UNSIGNED NOT NULL,
  `id_category` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `tahun_terbit` smallint(5) UNSIGNED DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `book_type` varchar(255) NOT NULL DEFAULT 'fisik',
  `cover_path` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `digital_read_url` text DEFAULT NULL,
  `digital_pdf_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id_book`, `id_category`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `isbn`, `stok`, `created_at`, `updated_at`, `book_type`, `cover_path`, `deskripsi`, `digital_read_url`, `digital_pdf_url`) VALUES
(1, 1, 'Dasar-Dasar Pemrograman', 'Andi Setiawan', 'Informatika', 2024, '9786021234567', 5, NULL, '2026-09-30 07:52:59', 'fisik', NULL, NULL, NULL, NULL),
(2, 1, 'Belajar Database PostgreSQL', 'Budi Santoso', 'Elex Media', 2023, '9786027654321', 3, NULL, '2026-09-30 07:52:59', 'fisik', NULL, NULL, NULL, NULL),
(3, 2, 'Pengantar Pendidikan', 'Siti Rahma', 'Pustaka Ilmu', 2022, '9786029876543', 4, NULL, '2026-09-30 07:52:59', 'fisik', NULL, NULL, NULL, NULL),
(4, 1, 'Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', 'Prentice Hall', 2008, '9780132350884', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(5, 1, 'Database System Concepts', 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan', 'McGraw-Hill', 2019, '9780078022159', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(6, 1, 'Computer Networking: A Top-Down Approach', 'James F. Kurose, Keith W. Ross', 'Pearson', 2021, '9780136681557', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(7, 1, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', 'Pearson', 2020, '9780134610993', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(8, 2, 'Mathematics for Machine Learning', 'Marc Peter Deisenroth, A. Aldo Faisal, Cheng Soon Ong', 'Cambridge University Press', 2020, '9781108455145', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(9, 2, 'Management', 'Stephen P. Robbins, Mary Coulter', 'Pearson', 2020, '9780135581758', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(10, 2, 'Graphic Design: The New Basics', 'Ellen Lupton, Jennifer Cole Phillips', 'Princeton Architectural Press', 2015, '9781616893323', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'fisik', NULL, 'Data contoh katalog; verifikasi keberadaan koleksi dan stok fisik sebelum digunakan sebagai data operasional.', NULL, NULL),
(11, 1, 'Think Python: How to Think Like a Computer Scientist', 'Allen B. Downey', 'Green Tea Press', 2015, '9781491939369', 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'digital', NULL, 'Buku pemrograman Python gratis dengan lisensi Creative Commons Attribution-NonCommercial 3.0. Sumber resmi: Green Tea Press.', 'https://greenteapress.com/thinkpython2/html/index.html', 'https://greenteapress.com/thinkpython2/thinkpython2.pdf'),
(12, 1, 'Python for Everybody', 'Charles R. Severance', NULL, NULL, NULL, 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'digital', NULL, 'Buku pemrograman dan analisis data yang tersedia gratis dengan lisensi Creative Commons Attribution 4.0. PDF tidak dicantumkan; baca melalui situs resmi.', 'https://www.py4e.com/html3/', NULL),
(13, 2, 'Introductory Statistics 2e', 'Barbara Illowsky, Susan Dean', 'OpenStax', 2023, NULL, 0, '2026-10-23 05:53:56', '2026-10-23 05:53:56', 'digital', NULL, 'Buku statistik pengantar gratis dari OpenStax dengan lisensi terbuka. Tidak ada tautan PDF yang diverifikasi untuk katalog ini.', 'https://openstax.org/books/introductory-statistics-2e/pages/1-introduction', NULL),
(14, 4, 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'O\'Reilly Media', 2021, '9781492093824', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Data contoh katalog buku pemrograman web; verifikasi koleksi dan stok fisik sebelum dipakai sebagai inventaris.', NULL, NULL),
(15, 4, 'Introduction to Algorithms', 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein', 'MIT Press', 2022, '9780262046305', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi algoritma dan struktur data; data contoh katalog, stok belum diverifikasi.', NULL, NULL),
(16, 5, 'Fundamentals of Database Systems', 'Ramez Elmasri, Shamkant B. Navathe', 'Pearson', 2016, '9780133970777', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi konsep basis data relasional dan desain basis data; data contoh katalog.', NULL, NULL),
(17, 5, 'Designing Data-Intensive Applications', 'Martin Kleppmann', 'O\'Reilly Media', 2017, '9781449373320', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi sistem data terdistribusi, penyimpanan, replikasi, dan pemrosesan data; data contoh katalog.', NULL, NULL),
(18, 6, 'Computer Networks', 'Andrew S. Tanenbaum, David J. Wetherall', 'Pearson', 2011, '9780132126953', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi protokol dan arsitektur jaringan komputer; data contoh katalog, stok belum diverifikasi.', NULL, NULL),
(19, 7, 'Deep Learning', 'Ian Goodfellow, Yoshua Bengio, Aaron Courville', 'MIT Press', 2016, '9780262035613', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi pembelajaran mendalam dan dasar-dasar jaringan saraf; data contoh katalog.', NULL, NULL),
(20, 8, 'Management Information Systems: Managing the Digital Firm', 'Kenneth C. Laudon, Jane P. Laudon', 'Pearson', 2020, '9780135191798', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi sistem informasi manajemen dan transformasi digital organisasi; data contoh katalog.', NULL, NULL),
(21, 3, 'Alice’s Adventures in Wonderland', 'Lewis Carroll', 'Project Gutenberg', 1865, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Novel petualangan domain publik. Teks lengkap dapat dibaca gratis melalui Project Gutenberg.', 'https://www.gutenberg.org/cache/epub/11/pg11-images.html', NULL),
(22, 3, 'Pride and Prejudice', 'Jane Austen', 'Project Gutenberg', 1813, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Novel klasik domain publik. Teks lengkap dapat dibaca gratis melalui Project Gutenberg.', 'https://www.gutenberg.org/cache/epub/1342/pg1342-images.html', NULL),
(23, 3, 'The Adventures of Sherlock Holmes', 'Arthur Conan Doyle', 'Project Gutenberg', 1892, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Kumpulan cerita detektif domain publik. Teks lengkap dapat dibaca gratis melalui Project Gutenberg.', 'https://www.gutenberg.org/cache/epub/1661/pg1661-images.html', NULL),
(24, 3, 'Frankenstein; Or, The Modern Prometheus', 'Mary Wollstonecraft Shelley', 'Project Gutenberg', 1818, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Novel fiksi ilmiah klasik domain publik. Teks lengkap dapat dibaca gratis melalui Project Gutenberg.', 'https://www.gutenberg.org/cache/epub/84/pg84-images.html', NULL),
(25, 3, 'Great Expectations', 'Charles Dickens', 'Project Gutenberg', 1861, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Novel klasik tentang pertumbuhan dan kehidupan sosial, domain publik. Teks lengkap tersedia di Project Gutenberg.', 'https://www.gutenberg.org/cache/epub/1400/pg1400-images.html', NULL),
(26, 3, 'Petualangan di Perpustakaan Tua', 'Contoh Fiktif Horizon Library', 'Contoh Dokumen Horizon Library', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Contoh fiktif untuk demonstrasi katalog; bukan buku terbitan atau koleksi fisik terverifikasi. Cerita persahabatan dan petualangan mahasiswa.', NULL, NULL),
(27, 9, 'Mindset: The New Psychology of Success', 'Carol S. Dweck', 'Random House', 2006, '9780345472328', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi pengembangan pola pikir dan pembelajaran; data contoh katalog, stok belum diverifikasi.', NULL, NULL),
(28, 9, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989, '9780743269513', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Buku pengembangan kebiasaan dan efektivitas personal; data contoh katalog.', NULL, NULL),
(29, 14, 'The Elements of Style', 'William Strunk Jr., E. B. White', 'Pearson', 2000, '9780205309023', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Referensi ringkas penulisan bahasa Inggris; data contoh katalog, stok belum diverifikasi.', NULL, NULL),
(30, 14, 'A Brief History of Time', 'Stephen Hawking', 'Bantam', 1998, '9780553380163', 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'fisik', NULL, 'Bacaan pengantar kosmologi dan pengetahuan umum; data contoh katalog.', NULL, NULL),
(31, 13, 'Modul Praktikum Pemrograman Web', 'Tim Penyusun Contoh Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Contoh dokumen buatan sendiri untuk latihan dasar HTML, CSS, HTTP, dan Laravel. Bukan modul resmi mata kuliah.', '/digital-books/modul-praktikum-pemrograman-web.html', NULL),
(32, 13, 'Panduan Praktikum Basis Data', 'Tim Penyusun Contoh Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Contoh dokumen buatan sendiri berisi latihan ERD, normalisasi, dan SQL dasar. Bukan panduan resmi mata kuliah.', '/digital-books/panduan-praktikum-basis-data.html', NULL),
(33, 12, 'Panduan Ringkas Metode Penelitian Sistem Informasi', 'Tim Penyusun Contoh Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Contoh bahan belajar buatan sendiri tentang pertanyaan penelitian, metode, dan etika sitasi; bukan artikel jurnal terbitan.', '/digital-books/panduan-metode-penelitian.html', NULL),
(34, 10, 'Contoh Dokumen: Sistem Informasi Perpustakaan Kampus', 'Contoh Fiktif · Program Studi Teknologi Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan skripsi asli. Prodi Teknologi Informasi · 2026. Ringkasan: rancangan katalog, pencarian koleksi, dan alur peminjaman.', '/digital-books/contoh-skripsi-sistem-perpustakaan.html', NULL),
(35, 10, 'Contoh Dokumen: Aplikasi Manajemen Data Mahasiswa', 'Contoh Fiktif · Program Studi Sistem Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan tugas akhir asli. Prodi Sistem Informasi · 2026. Ringkasan: kebutuhan, rancangan data, dan evaluasi prototipe pengelolaan data mahasiswa.', '/digital-books/contoh-ta-manajemen-mahasiswa.html', NULL),
(36, 10, 'Contoh Dokumen: Aplikasi Konsultasi Pendidikan', 'Contoh Fiktif · Program Studi Teknologi Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan skripsi asli. Prodi Teknologi Informasi · 2026. Ringkasan: rancangan layanan konsultasi pendidikan dan aksesibilitas pengguna.', '/digital-books/contoh-skripsi-konsultasi-pendidikan.html', NULL),
(37, 10, 'Contoh Dokumen: Pengembangan Website Menggunakan Laravel', 'Contoh Fiktif · Program Studi Rekayasa Perangkat Lunak', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan tugas akhir asli. Prodi Rekayasa Perangkat Lunak · 2026. Ringkasan: implementasi prototipe web, pengujian fitur, dan batasan studi.', '/digital-books/contoh-ta-website-laravel.html', NULL),
(38, 10, 'Contoh Dokumen: Analisis dan Perancangan Sistem Informasi', 'Contoh Fiktif · Program Studi Sistem Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan tugas akhir asli. Prodi Sistem Informasi · 2026. Ringkasan: analisis proses, pemodelan kebutuhan, dan rancangan sistem.', '/digital-books/contoh-ta-analisis-sistem.html', NULL),
(39, 11, 'Contoh Dokumen: Laporan Magang Pengembangan Website', 'Contoh Fiktif · Program Studi Rekayasa Perangkat Lunak', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan laporan magang mahasiswa sebenarnya. Prodi Rekayasa Perangkat Lunak · 2026. Ringkasan: catatan kegiatan pengembangan website dan refleksi pembelajaran.', '/digital-books/contoh-laporan-magang-website.html', NULL),
(40, 11, 'Contoh Dokumen: Laporan Praktik Kerja Lapangan Bidang IT', 'Contoh Fiktif · Program Studi Teknologi Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan laporan PKL asli. Prodi Teknologi Informasi · 2026. Ringkasan: contoh struktur kegiatan dukungan TI, pembelajaran, dan evaluasi.', '/digital-books/contoh-laporan-pkl-it.html', NULL),
(41, 11, 'Contoh Dokumen: Laporan Kerja Praktik Analisis Sistem', 'Contoh Fiktif · Program Studi Sistem Informasi', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH DOKUMEN FIKTIF, bukan laporan kerja praktik asli. Prodi Sistem Informasi · 2026. Ringkasan: contoh observasi proses dan rekomendasi analisis sistem.', '/digital-books/contoh-laporan-kerja-praktik.html', NULL),
(42, 12, 'Contoh Artikel: Aksesibilitas Antarmuka Katalog Digital', 'Tim Penyusun Contoh Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'CONTOH ARTIKEL PEMBELAJARAN, bukan artikel jurnal peer-reviewed. Ringkasan: checklist aksesibilitas dasar untuk pencarian dan katalog digital.', '/digital-books/contoh-artikel-aksesibilitas.html', NULL),
(43, 13, 'Modul Praktikum Analisis Data dengan Python', 'Tim Penyusun Contoh Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Contoh dokumen buatan sendiri berisi langkah eksplorasi data, ringkasan statistik, dan interpretasi hasil; bukan modul resmi.', '/digital-books/modul-praktikum-analisis-data.html', NULL),
(44, 9, 'Contoh Fiksi: Satu Semester, Banyak Pelajaran', 'Contoh Fiktif Horizon Library', 'Horizon Library · Contoh Dokumen', 2026, NULL, 0, '2026-10-23 06:47:52', '2026-10-23 06:47:52', 'digital', NULL, 'Cerita pendek orisinal tentang manajemen waktu, kolaborasi, dan keseimbangan belajar; dibuat khusus sebagai bahan baca contoh.', '/digital-books/cerita-satu-semester.html', NULL),
(45, 4, 'The Pragmatic Programmer: Your Journey to Mastery', 'David Thomas, Andrew Hunt', 'Addison-Wesley Professional', 2019, '9780135957059', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Edisi ulang tahun ke-20 tentang praktik pemrograman, keterampilan profesional, dan pengembangan perangkat lunak. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(46, 4, 'Refactoring: Improving the Design of Existing Code', 'Martin Fowler', 'Addison-Wesley Professional', 2018, '9780134757599', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Edisi kedua yang membahas refactoring dan perbaikan desain kode secara bertahap. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(47, 4, 'Head First Design Patterns', 'Eric Freeman, Elisabeth Robson, Kathy Sierra, Bert Bates', 'O\'Reilly Media', 2021, '9781492078005', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Panduan pola desain perangkat lunak berorientasi objek, edisi kedua. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(48, 4, 'Effective Java', 'Joshua Bloch', 'Addison-Wesley Professional', 2018, '9780134685991', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Panduan praktik terbaik pemrograman Java, edisi ketiga. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(49, 8, 'Domain-Driven Design: Tackling Complexity in the Heart of Software', 'Eric Evans', 'Addison-Wesley Professional', 2003, '9780321125217', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Pendekatan pemodelan domain dan pengelolaan kompleksitas dalam pengembangan perangkat lunak. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(50, 1, 'Operating System Concepts', 'Abraham Silberschatz, Peter Baer Galvin, Greg Gagne', 'Wiley', 2021, '9781119800361', 5, '2026-10-23 07:04:10', '2026-10-23 07:21:09', 'fisik', NULL, 'Referensi konsep sistem operasi dan pengelolaan sumber daya komputer. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(51, 1, 'Computer Organization and Design: The Hardware/Software Interface, RISC-V Edition', 'David A. Patterson, John L. Hennessy', 'Morgan Kaufmann', 2020, '9780128203316', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Pengantar organisasi komputer dan antarmuka perangkat keras/perangkat lunak berbasis RISC-V. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(52, 4, 'The Linux Programming Interface', 'Michael Kerrisk', 'No Starch Press', 2010, '9781593272203', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Referensi pemrograman sistem Linux dan UNIX. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(53, 4, 'Compilers: Principles, Techniques, and Tools', 'Alfred V. Aho, Monica S. Lam, Ravi Sethi, Jeffrey D. Ullman', 'Pearson', 2006, '9780321486813', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Referensi teori compiler, analisis leksikal, parsing, dan penerjemahan program. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(54, 4, 'Computer Systems: A Programmer\'s Perspective', 'Randal E. Bryant, David R. O’Hallaron', 'Pearson', 2015, '9780134092669', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Pengantar sistem komputer dari perspektif pemrogram, edisi ketiga. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(55, 5, 'SQL Antipatterns: Avoiding the Pitfalls of Database Programming', 'Bill Karwin', 'Pragmatic Bookshelf', 2010, '9781934356555', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Pola kesalahan umum dalam desain dan pemrograman basis data beserta alternatifnya. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(56, 3, 'To Kill a Mockingbird', 'Harper Lee', 'Harper Perennial Modern Classics', 2006, '9780061120084', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya Harper Lee; edisi Harper Perennial Modern Classics. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(57, 3, 'Nineteen Eighty-Four', 'George Orwell', 'Signet Classics', 1950, '9780451524935', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel distopia karya George Orwell; katalog ini menggunakan edisi Signet Classics. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(58, 3, 'The Hobbit', 'J. R. R. Tolkien', 'Houghton Mifflin Harcourt', 2012, '9780547928227', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel fantasi petualangan karya J. R. R. Tolkien; edisi Houghton Mifflin Harcourt. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(59, 3, 'Dune', 'Frank Herbert', 'Ace Books', 1965, '9780441172719', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel fiksi ilmiah karya Frank Herbert; edisi Ace Books. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(60, 3, 'The Book Thief', 'Markus Zusak', 'Knopf Books for Young Readers', 2006, '9780375842207', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya Markus Zusak; edisi Knopf Books for Young Readers. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(61, 3, 'The Handmaid\'s Tale', 'Margaret Atwood', 'Anchor Books', 1998, '9780385490818', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya Margaret Atwood; edisi Anchor Books. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(62, 3, 'The Kite Runner', 'Khaled Hosseini', 'Riverhead Books', 2013, '9781594631931', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya Khaled Hosseini; edisi Riverhead Books. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(63, 3, 'The Alchemist', 'Paulo Coelho', 'HarperOne', 2014, '9780062315007', 4, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya Paulo Coelho; edisi HarperOne. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(64, 3, 'The Catcher in the Rye', 'J. D. Salinger', 'Little, Brown and Company', 1991, '9780316769488', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Novel karya J. D. Salinger; edisi Little, Brown and Company. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(65, 3, 'Jane Eyre', 'Charlotte Brontë', 'Penguin Classics', 2006, '9780141441146', 4, '2026-10-23 07:04:11', '2026-11-05 13:46:40', 'fisik', NULL, 'Novel karya Charlotte Brontë; edisi Penguin Classics. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(66, 9, 'Atomic Habits: An Easy & Proven Way to Build Good Habits & Break Bad Ones', 'James Clear', 'Avery', 2018, '9780735211292', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku James Clear tentang pembentukan kebiasaan dan perubahan perilaku. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(67, 14, 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, '9780374533557', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Daniel Kahneman tentang dua cara berpikir dan pengambilan keputusan. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(68, 9, 'Grit: The Power of Passion and Perseverance', 'Angela Duckworth', 'Scribner', 2016, '9781501111105', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Angela Duckworth tentang ketekunan dan pencapaian tujuan. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(69, 9, 'Man\'s Search for Meaning', 'Viktor E. Frankl', 'Beacon Press', 2006, '9780807014271', 5, '2026-10-23 07:04:11', '2026-10-23 07:21:09', 'fisik', NULL, 'Karya Viktor E. Frankl tentang pencarian makna dan pengalaman manusia. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(70, 14, 'The Design of Everyday Things', 'Don Norman', 'Basic Books', 2013, '9780465050659', 5, '2026-10-23 07:04:12', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Don Norman tentang desain berpusat pada manusia dan kegunaan benda sehari-hari. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(71, 9, 'How to Win Friends and Influence People', 'Dale Carnegie', 'Simon & Schuster', 1981, '9780671027032', 5, '2026-10-23 07:04:12', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Dale Carnegie tentang komunikasi dan hubungan antarmanusia. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(72, 9, 'The Power of Habit: Why We Do What We Do in Life and Business', 'Charles Duhigg', 'Random House', 2012, '9780812981605', 5, '2026-10-23 07:04:12', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Charles Duhigg tentang kebiasaan dalam kehidupan dan organisasi. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(73, 2, 'Educated: A Memoir', 'Tara Westover', 'Random House', 2018, '9780399590504', 5, '2026-10-23 07:04:12', '2026-11-05 13:47:41', 'fisik', NULL, 'Memoar Tara Westover tentang pendidikan dan perjalanan hidup. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(74, 14, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2015, '9780062316097', 5, '2026-10-23 07:04:12', '2026-10-23 07:21:09', 'fisik', NULL, 'Buku Yuval Noah Harari tentang sejarah manusia; edisi Harper. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL),
(75, 14, 'Factfulness: Ten Reasons We’re Wrong About the World—and Why Things Are Better Than You Think', 'Hans Rosling, Ola Rosling, Anna Rosling Rönnlund', 'Flatiron Books', 2018, '9781250107817', 4, '2026-10-23 07:04:12', '2026-11-05 14:36:44', 'fisik', NULL, 'Buku tentang cara membaca data dan memahami gambaran dunia berdasarkan fakta. Data simulasi; stok awal 5 eksemplar (bukan inventaris terverifikasi).', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `book_favorites`
--

CREATE TABLE `book_favorites` (
  `id_favorite` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_book` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `book_favorites`
--

INSERT INTO `book_favorites` (`id_favorite`, `id_user`, `id_book`, `created_at`, `updated_at`) VALUES
(1, 41, 65, '2026-11-05 13:46:34', '2026-11-05 13:46:34'),
(2, 41, 68, '2026-11-05 13:47:17', '2026-11-05 13:47:17'),
(3, 41, 44, '2026-11-09 01:38:42', '2026-11-09 01:38:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `book_reviews`
--

CREATE TABLE `book_reviews` (
  `id_review` bigint(20) UNSIGNED NOT NULL,
  `id_book` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `book_reviews`
--

INSERT INTO `book_reviews` (`id_review`, `id_book`, `id_user`, `rating`, `komentar`, `created_at`, `updated_at`, `is_hidden`) VALUES
(1, 68, 41, 5, 'bagus banget', '2026-11-05 13:47:10', '2026-11-05 13:47:10', 0),
(2, 44, 41, 5, 'Bagus banget sumpil', '2026-11-09 01:38:35', '2026-11-09 01:38:35', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `borrowings`
--

CREATE TABLE `borrowings` (
  `id_borrowing` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `returned_at` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'borrowed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `borrowings`
--

INSERT INTO `borrowings` (`id_borrowing`, `id_user`, `tanggal_pinjam`, `tanggal_kembali`, `returned_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-09-24', '2026-10-01', NULL, 'dipinjam', '2026-09-30 07:52:59', '2026-09-30 07:52:59'),
(2, 6, '2026-09-20', '2026-09-27', '2026-09-27', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(3, 7, '2026-09-21', '2026-09-28', '2026-09-29', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(4, 8, '2026-09-22', '2026-09-29', '2026-10-02', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(5, 9, '2026-09-23', '2026-09-30', '2026-09-30', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(6, 10, '2026-09-24', '2026-10-01', '2026-10-03', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(7, 11, '2026-09-25', '2026-10-02', '2026-10-06', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(8, 12, '2026-09-26', '2026-10-03', '2026-10-03', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(9, 13, '2026-09-27', '2026-10-04', '2026-10-09', 'dikembalikan', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(10, 14, '2026-10-18', '2026-10-25', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(11, 15, '2026-10-19', '2026-10-26', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(12, 16, '2026-10-20', '2026-10-27', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(13, 17, '2026-10-21', '2026-10-28', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(14, 18, '2026-10-22', '2026-10-29', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(15, 19, '2026-10-23', '2026-10-30', NULL, 'dipinjam', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(16, 20, '2026-10-01', '2026-10-08', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(17, 30, '2026-10-02', '2026-10-09', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(18, 31, '2026-10-03', '2026-10-10', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(19, 32, '2026-10-04', '2026-10-11', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(20, 33, '2026-10-05', '2026-10-12', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(21, 34, '2026-10-06', '2026-10-13', NULL, 'terlambat', '2026-10-23 10:13:51', '2026-10-23 10:13:51'),
(22, 41, '2026-11-05', '2026-11-12', '2026-11-05', 'dikembalikan', '2026-11-05 13:45:56', '2026-11-05 13:46:05'),
(23, 41, '2026-11-05', '2026-11-12', NULL, 'dipinjam', '2026-11-05 13:46:40', '2026-11-05 13:46:40'),
(24, 41, '2026-11-05', '2026-11-12', '2026-11-05', 'dikembalikan', '2026-11-05 13:47:35', '2026-11-05 13:47:41'),
(25, 41, '2026-11-05', '2026-11-12', NULL, 'dipinjam', '2026-11-05 14:36:44', '2026-11-05 14:36:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `borrowing_details`
--

CREATE TABLE `borrowing_details` (
  `id_detail` bigint(20) UNSIGNED NOT NULL,
  `id_borrowing` bigint(20) UNSIGNED NOT NULL,
  `id_book` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `borrowing_details`
--

INSERT INTO `borrowing_details` (`id_detail`, `id_borrowing`, `id_book`, `jumlah`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 1, 1, '2026-09-30 07:52:59', '2026-09-30 07:52:59', 'dipinjam'),
(2, 2, 1, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(3, 3, 45, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(4, 4, 46, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(5, 5, 47, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(6, 6, 48, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(7, 7, 49, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(8, 8, 50, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(9, 9, 51, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dikembalikan'),
(10, 10, 52, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(11, 11, 53, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(12, 12, 54, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(13, 13, 55, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(14, 14, 56, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(15, 15, 57, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'dipinjam'),
(16, 16, 58, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(17, 17, 59, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(18, 18, 60, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(19, 19, 61, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(20, 20, 62, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(21, 21, 63, 1, '2026-10-23 10:13:51', '2026-10-23 10:13:51', 'terlambat'),
(22, 22, 75, 1, '2026-11-05 13:45:56', '2026-11-05 13:46:05', 'dikembalikan'),
(23, 23, 65, 1, '2026-11-05 13:46:40', '2026-11-05 13:46:40', 'dipinjam'),
(24, 24, 73, 1, '2026-11-05 13:47:35', '2026-11-05 13:47:41', 'dikembalikan'),
(25, 25, 75, 1, '2026-11-05 14:36:44', '2026-11-05 14:36:44', 'dipinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('library_cache_0c5062d809bedb26c198bf8f14673b940d98768b', 'i:1;', 1796097007),
('library_cache_0c5062d809bedb26c198bf8f14673b940d98768b:timer', 'i:1796097006;', 1796097006),
('library_cache_1e5602d43b963d7a727338e5ef7761a5d607cc8c', 'i:1;', 1794449649),
('library_cache_1e5602d43b963d7a727338e5ef7761a5d607cc8c:timer', 'i:1794449649;', 1794449649),
('library_cache_5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796219714),
('library_cache_5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796219714;', 1796219714);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id_category` bigint(20) UNSIGNED NOT NULL,
  `nama_category` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id_category`, `nama_category`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Teknologi', 'Buku tentang teknologi dan komputer', '2026-09-30 07:52:58', '2026-09-30 07:52:58'),
(2, 'Pendidikan', 'Buku tentang pendidikan dan pembelajaran', '2026-09-30 07:52:58', '2026-09-30 07:52:58'),
(3, 'Novel', 'Buku cerita dan novel', '2026-09-30 07:52:58', '2026-09-30 07:52:58'),
(4, 'Pemrograman', 'Buku dan referensi pengembangan perangkat lunak', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(5, 'Basis Data', 'Referensi perancangan, implementasi, dan pengelolaan basis data', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(6, 'Jaringan Komputer', 'Buku dan modul jaringan komputer', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(7, 'Kecerdasan Buatan', 'Referensi kecerdasan buatan, pembelajaran mesin, dan data', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(8, 'Sistem Informasi', 'Analisis, perancangan, dan pengembangan sistem informasi', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(9, 'Pengembangan Diri', 'Bacaan motivasi dan pengembangan kemampuan mahasiswa', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(10, 'Skripsi & Tugas Akhir', 'Contoh dokumen akademik berlabel dan referensi tugas akhir', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(11, 'Magang & PKL', 'Contoh laporan magang, kerja praktik, dan PKL', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(12, 'Jurnal & Penelitian', 'Jurnal, artikel ilmiah, dan panduan penelitian', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(13, 'Modul Praktikum', 'Modul praktikum dan panduan pembelajaran perkuliahan', '2026-10-23 06:47:49', '2026-10-23 06:47:49'),
(14, 'Referensi Umum', 'Buku pengetahuan umum dan referensi lintas bidang', '2026-10-23 06:47:49', '2026-10-23 06:47:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `NIDN` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `id_user`, `NIDN`, `nama`, `prodi`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, '0012345678', 'Dosen Horizon', 'Teknik Informatika', 'Aktif', '2026-10-23 09:29:53', '2026-10-23 09:29:53'),
(2, 30, 'DEMO-DOSEN-001', 'Dr. Andi Pratama, M.Kom.', 'Teknik Informatika · Rekayasa Perangkat Lunak', 'Aktif', '2026-10-23 09:26:00', '2026-10-23 09:26:00'),
(3, 31, 'DEMO-DOSEN-002', 'Siti Rahmawati, M.Kom.', 'Teknik Informatika · Data Science', 'Aktif', '2026-10-23 09:26:02', '2026-10-23 09:26:02'),
(4, 32, 'DEMO-DOSEN-003', 'Budi Santoso, M.T.', 'Teknik Informatika · Jaringan Komputer', 'Aktif', '2026-10-23 09:26:04', '2026-10-23 09:26:04'),
(5, 33, 'DEMO-DOSEN-004', 'Rina Puspitasari, M.Kom.', 'Sistem Informasi · Analisis Sistem', 'Aktif', '2026-10-23 09:26:05', '2026-10-23 09:26:05'),
(6, 34, 'DEMO-DOSEN-005', 'Dedi Kurniawan, M.Kom.', 'Teknik Informatika · Kecerdasan Buatan', 'Aktif', '2026-10-23 09:26:06', '2026-10-23 09:26:06'),
(7, 35, 'DEMO-DOSEN-006', 'Nur Aisyah, M.T.', 'Teknik Informatika · Keamanan Siber', 'Aktif', '2026-10-23 09:26:08', '2026-10-23 09:26:08'),
(8, 36, 'DEMO-DOSEN-007', 'Agus Setiawan, M.Kom.', 'Sistem Informasi · Basis Data', 'Aktif', '2026-10-23 09:26:08', '2026-10-23 09:26:08'),
(9, 37, 'DEMO-DOSEN-008', 'Maya Lestari, M.Kom.', 'Teknik Informatika · Interaksi Manusia dan Komputer', 'Aktif', '2026-10-23 09:26:09', '2026-10-23 09:26:09'),
(10, 38, 'DEMO-DOSEN-009', 'Fajar Hidayat, M.T.', 'Teknik Informatika · Komputasi Awan', 'Aktif', '2026-10-23 09:26:11', '2026-10-23 09:26:11'),
(11, 39, 'DEMO-DOSEN-010', 'Dewi Anggraini, M.Kom.', 'Teknik Informatika · Pengolahan Citra', 'Aktif', '2026-10-23 09:26:13', '2026-10-23 09:26:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guestbook_visits`
--

CREATE TABLE `guestbook_visits` (
  `id_visit` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guestbook_visits`
--

INSERT INTO `guestbook_visits` (`id_visit`, `id_user`, `visited_at`, `created_at`, `updated_at`) VALUES
(1, 41, '2026-11-05 03:49:12', '2026-11-05 03:49:12', '2026-11-05 03:49:12'),
(2, 41, '2026-11-05 07:26:20', '2026-11-05 07:26:20', '2026-11-05 07:26:20'),
(3, 41, '2026-11-09 01:25:28', '2026-11-09 01:25:28', '2026-11-09 01:25:28'),
(4, 41, '2026-11-12 02:13:14', '2026-11-12 02:13:14', '2026-11-12 02:13:14'),
(5, 41, '2026-12-01 03:49:27', '2026-12-01 03:49:27', '2026-12-01 03:49:27'),
(6, 41, '2026-12-01 03:51:19', '2026-12-01 03:51:19', '2026-12-01 03:51:19'),
(7, 41, '2026-12-01 03:51:23', '2026-12-01 03:51:23', '2026-12-01 03:51:23'),
(8, 41, '2026-12-01 03:51:32', '2026-12-01 03:51:32', '2026-12-01 03:51:32'),
(9, 41, '2026-12-01 03:51:32', '2026-12-01 03:51:32', '2026-12-01 03:51:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `NIM` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `angkatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mahasiswa`, `id_user`, `NIM`, `prodi`, `angkatan`, `status`, `created_at`, `updated_at`, `nama`) VALUES
(1, 2, '20260001', 'Teknik Informatika', '2026', 'Aktif', '2026-09-30 07:52:59', '2026-09-30 07:52:59', 'Mahasiswa Horizon'),
(4, 6, '411275520124001', 'Teknik Informatika', '2024', 'Aktif', '2026-10-23 08:20:38', '2026-10-23 09:09:10', 'Alya Putri Ramadhani'),
(5, 7, '411275520124002', 'Sistem Informasi', '2023', 'Aktif', '2026-10-23 08:20:39', '2026-10-23 09:09:10', 'Bagas Pratama Wijaya'),
(6, 8, '411275520124003', 'Manajemen Informatika', '2025', 'Aktif', '2026-10-23 08:20:39', '2026-10-23 09:09:10', 'Citra Maharani'),
(7, 9, '411275520124004', 'Teknik Informatika', '2022', 'Aktif', '2026-10-23 08:20:39', '2026-10-23 09:09:10', 'Dimas Aditya Nugraha'),
(8, 10, '411275520124005', 'Sistem Informasi', '2024', 'Aktif', '2026-10-23 08:20:40', '2026-10-23 09:09:10', 'Eka Safitri Lestari'),
(9, 11, '411275520124006', 'Teknik Informatika', '2023', 'Aktif', '2026-10-23 08:20:41', '2026-10-23 09:09:10', 'Farhan Rizky Prakoso'),
(10, 12, '411275520124007', 'Manajemen Informatika', '2022', 'Aktif', '2026-10-23 08:20:42', '2026-10-23 09:09:10', 'Gita Ayu Permatasari'),
(11, 13, '411275520124008', 'Teknik Informatika', '2025', 'Aktif', '2026-10-23 08:20:44', '2026-10-23 09:09:10', 'Hafiz Ramadhan'),
(12, 14, '411275520124009', 'Sistem Informasi', '2023', 'Aktif', '2026-10-23 08:20:44', '2026-10-23 09:09:10', 'Intan Nur Aini'),
(13, 15, '411275520124010', 'Teknik Informatika', '2024', 'Aktif', '2026-10-23 08:20:46', '2026-10-23 09:09:10', 'Jovan Mahendra Putra'),
(14, 16, '411275520124011', 'Manajemen Informatika', '2025', 'Aktif', '2026-10-23 08:20:46', '2026-10-23 09:09:10', 'Kirana Sekar Wulandari'),
(15, 17, '411275520124012', 'Sistem Informasi', '2022', 'Aktif', '2026-10-23 08:20:47', '2026-10-23 09:09:10', 'Luthfi Akbar Firmansyah'),
(16, 18, '411275520124013', 'Teknik Informatika', '2023', 'Aktif', '2026-10-23 08:20:47', '2026-10-23 09:09:11', 'Maya Puspita Sari'),
(17, 19, '411275520124014', 'Manajemen Informatika', '2024', 'Aktif', '2026-10-23 08:20:48', '2026-10-23 09:09:11', 'Naufal Fadliansyah'),
(18, 20, '411275520124015', 'Sistem Informasi', '2025', 'Aktif', '2026-10-23 08:20:48', '2026-10-23 09:09:11', 'Oktavia Rahmawati'),
(19, 21, '411275520124016', 'Teknik Informatika', '2022', 'Aktif', '2026-10-23 08:20:48', '2026-10-23 09:09:11', 'Putra Bima Saputra'),
(20, 22, '411275520124017', 'Sistem Informasi', '2024', 'Aktif', '2026-10-23 08:20:49', '2026-10-23 09:09:11', 'Qonita Zahra Nabila'),
(21, 23, '411275520124018', 'Manajemen Informatika', '2023', 'Aktif', '2026-10-23 08:20:49', '2026-10-23 09:09:11', 'Rafi Dwi Kurniawan'),
(22, 24, '411275520124019', 'Teknik Informatika', '2025', 'Cuti', '2026-10-23 08:20:49', '2026-10-23 09:09:11', 'Salsabila Anindya Putri'),
(23, 25, '411275520124020', 'Sistem Informasi', '2022', 'Aktif', '2026-10-23 08:20:50', '2026-10-23 09:09:11', 'Teguh Arya Pamungkas'),
(24, 26, '411275520124021', 'Teknik Informatika', '2024', 'Aktif', '2026-10-23 08:20:51', '2026-10-23 09:09:11', 'Ulya Fitri Handayani'),
(25, 27, '411275520124022', 'Manajemen Informatika', '2023', 'Aktif', '2026-10-23 08:20:51', '2026-10-23 09:09:11', 'Vino Alfarizi'),
(26, 28, '411275520124023', 'Sistem Informasi', '2025', 'Aktif', '2026-10-23 08:20:51', '2026-10-23 09:09:11', 'Wulan Pertiwi Kusuma'),
(27, 29, '411275520124024', 'Teknik Informatika', '2022', 'Aktif', '2026-10-23 08:20:52', '2026-10-23 09:09:11', 'Yoga Prasetyo'),
(28, 41, '4112755201240012', 'S1 informatika', '2024', 'Aktif', '2026-10-27 22:27:02', '2026-10-27 22:27:02', 'AISYA ANGGRAINI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_24_033324_create_categories_table', 1),
(5, '2026_09_24_034015_create_books_table', 1),
(6, '2026_09_24_034153_add_library_fields_to_users_table', 1),
(7, '2026_09_24_034323_create_borrowings_table', 1),
(8, '2026_09_24_034513_create_borrowing_details_table', 1),
(9, '2026_09_30_131623_create_mahasiswa_table', 1),
(10, '2026_09_30_133721_table__mahasiswas', 1),
(11, '2026_09_30_140000_align_horizon_library_with_erd', 2),
(12, '2026_10_02_000000_drop_academic_tables', 3),
(13, '2026_10_02_010000_remove_course_schedule_tables', 3),
(14, '2026_10_23_000000_add_digital_book_fields_to_books_table', 4),
(15, '2026_10_28_000001_ensure_admin_account', 5),
(16, '2026_10_28_020000_create_book_reviews_table', 6),
(17, '2026_10_28_030000_add_profile_photo_to_users_table', 6),
(18, '2026_10_28_010100_create_book_favorites_table', 7),
(19, '2026_10_29_000100_add_attendance_session_fields_to_pertemuan_table', 7),
(20, '2026_10_28_010000_create_reservations_table', 8),
(21, '2026_11_05_000001_create_guestbook_visits_table', 8),
(22, '2026_11_05_000002_add_visibility_to_book_reviews_table', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('aisya.anggraini.fict@krw.horizon.ac.id', '$2y$12$XocRRMuS389oUshWTxfJm.3Hoe0fyU00q9Udy2YRWt.y0U0S9u2WO', '2026-11-09 01:20:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pertemuan`
--

CREATE TABLE `pertemuan` (
  `id_pertemuan` bigint(20) UNSIGNED NOT NULL,
  `session_name` varchar(255) DEFAULT NULL,
  `pertemuan_ke` tinyint(3) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'inactive',
  `qr_payload` text DEFAULT NULL,
  `kode_absensi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pertemuan`
--

INSERT INTO `pertemuan` (`id_pertemuan`, `session_name`, `pertemuan_ke`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `status`, `qr_payload`, `kode_absensi`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, '2026-09-30', NULL, NULL, 'active', NULL, NULL, '2026-09-30 07:53:00', '2026-11-04 06:36:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id_reservation` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_book` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `reservation_date` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('k8tvHnvflDBHkSuV99YUTTDpOf1mqym9LdG4wVfr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRE5oZHBDa0F0MzVueEthZE9VRTJmem9yTmRsU3dTMGhKZXI0cE5ZVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797325016),
('q0HlGt4omPa9LKqzTB5LKvuUZ7UxJdSFo6EN8VOE', 40, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibW9VRVJjeGlrR0FDTVpDRlhZQXVZZW02eWFlYW5BaG5iYkpHSDl4SyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9ndWVzdGJvb2svcXItY29kZS9wcmV2aWV3IjtzOjU6InJvdXRlIjtzOjIwOiJndWVzdGJvb2sucXIucHJldmlldyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQwO30=', 1796219911);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'member',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `profile_photo_path`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Library', 'admin1@gmail.com', NULL, NULL, '$2y$12$5ApNZ2B6AeJarUBXoFCbIu8O3wmsSEbQ25oFFvIkfDut8onuFGlUm', 'admin', NULL, '2026-09-30 07:52:59', '2026-09-30 07:52:59'),
(2, 'Mahasiswa Horizon', 'mahasiswa.horizon.fict@krw.horizon.ac.id', NULL, '2026-10-27 21:58:06', '$2y$12$HOkmgbpFtG5G.IOuMgeFXegaH33JcmcNdakstkRse6tyz8aj6soGK', 'member', NULL, '2026-09-30 07:52:59', '2026-10-27 21:58:06'),
(3, 'Dosen Horizon', 'dosen.horizon@krw.horizon.ac.id', NULL, '2026-10-27 21:58:07', '$2y$12$vzo6ZAdYhDJEfoMH78zDYuM86dxo4h6B8.h86I44PVN0CZqxH0GqW', 'dosen', NULL, '2026-09-30 07:52:59', '2026-10-27 21:58:07'),
(6, 'Alya Putri Ramadhani', 'alya.putri.ramadhani.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$fBO.ZepLZwTu1j7/8mqS5.zhgFhqQ8n4uHagpQhPcrOb.0zjEnsIW', 'member', NULL, '2026-10-23 08:20:38', '2026-10-23 10:41:51'),
(7, 'Bagas Pratama Wijaya', 'bagas.pratama.wijaya.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$BK7kamaeCHgqcBnG4ZrOPuo9EhgurH.wmc35gjhdfF5UnMS3hyfQC', 'member', NULL, '2026-10-23 08:20:39', '2026-10-23 10:41:51'),
(8, 'Citra Maharani', 'citra.maharani.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$7yWs/pRua.vwHHv/8m7DaOQfFi7/8O8n1hAhGvNd1dJsCURix3NGa', 'member', NULL, '2026-10-23 08:20:39', '2026-10-23 10:41:51'),
(9, 'Dimas Aditya Nugraha', 'dimas.aditya.nugraha.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$zr9qI6RE0isGiF3eOYtbTO0B.oGrdHWAGE9lf5pItD7f6ecf6BSc6', 'member', NULL, '2026-10-23 08:20:39', '2026-10-23 10:41:51'),
(10, 'Eka Safitri Lestari', 'eka.safitri.lestari.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$W.fNqU.OHo3/M8MB3zR.xegLBocK3nf1K4A/WcfDNZRQZtZcl1zoi', 'member', NULL, '2026-10-23 08:20:40', '2026-10-23 10:41:51'),
(11, 'Farhan Rizky Prakoso', 'farhan.rizky.prakoso.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$jQurSbLrpHmgKkByR.D49eGrYlQWZTM8HkpfdWBmxSL8LRIam7e32', 'member', NULL, '2026-10-23 08:20:41', '2026-10-23 10:41:51'),
(12, 'Gita Ayu Permatasari', 'gita.ayu.permatasari.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$MZ/eEbFbO7YjgRFG6Mq34uMnppE4v/7MODYdzHl1qp0bMRM/8xW1C', 'member', NULL, '2026-10-23 08:20:42', '2026-10-23 10:41:51'),
(13, 'Hafiz Ramadhan', 'hafiz.ramadhan.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$Ijjd.lAY25EJsbu8rC1ulOtOGmbTBYX/t6aic46/OXXw/rKpll4PG', 'member', NULL, '2026-10-23 08:20:44', '2026-10-23 10:41:51'),
(14, 'Intan Nur Aini', 'intan.nur.aini.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$2w2C6BW49z9Pot0cmLxAVeM2QZSpBTz/oL5TIexU0N7xoT6LL7Cwa', 'member', NULL, '2026-10-23 08:20:44', '2026-10-23 10:41:51'),
(15, 'Jovan Mahendra Putra', 'jovan.mahendra.putra.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$e268wfUo8G8Qw3Da8WRRJuQz8yAJHVfusg4HXA0t4hf.9avSXrwA.', 'member', NULL, '2026-10-23 08:20:45', '2026-10-23 10:41:51'),
(16, 'Kirana Sekar Wulandari', 'kirana.sekar.wulandari.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$V8nFziODU2CHHiKxauffJuTeWbKEBuLKwGRXPVcT1SRuUKvgLOd6a', 'member', NULL, '2026-10-23 08:20:46', '2026-10-23 10:41:51'),
(17, 'Luthfi Akbar Firmansyah', 'luthfi.akbar.firmansyah.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$kwnaiIB1NMK8dTv5LiDt7OGAipfA5KZAGNZYNL3JmpTNQLEeOU8WK', 'member', NULL, '2026-10-23 08:20:47', '2026-10-23 10:41:51'),
(18, 'Maya Puspita Sari', 'maya.puspita.sari.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$eUBhXQUbTyh5BK1D2iOZBOIbXGCzJtGvRt1WrbaR7ybjDBaVRDi3q', 'member', NULL, '2026-10-23 08:20:47', '2026-10-23 10:41:51'),
(19, 'Naufal Fadliansyah', 'naufal.fadliansyah.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$671PjvKE/tYm/wx8YqEt9uqm8yWRrpjwpSDfXLoS6sa1xXiGIEMSK', 'member', NULL, '2026-10-23 08:20:48', '2026-10-23 10:41:51'),
(20, 'Oktavia Rahmawati', 'oktavia.rahmawati.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$HgEj.ZNv6GS2oeQf92PZCOqLtLx0f9wD0U3doc0tOgwCJ.7Zvkys6', 'member', NULL, '2026-10-23 08:20:48', '2026-10-23 10:41:51'),
(21, 'Putra Bima Saputra', 'putra.bima.saputra.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$jw2QyJCG8SDI1MIEB5ozh.jlb0oNjx4eWolBP5bzMzpS7SIDu4j1u', 'member', NULL, '2026-10-23 08:20:48', '2026-10-23 10:41:51'),
(22, 'Qonita Zahra Nabila', 'qonita.zahra.nabila.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$MHeeJFEHk4NC2wA8EnQ6HOeWtyYpMKhX0cgMtpjYyRdQ8HYnnGMQi', 'member', NULL, '2026-10-23 08:20:49', '2026-10-23 10:41:51'),
(23, 'Rafi Dwi Kurniawan', 'rafi.dwi.kurniawan.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$J/jLqp9di2KgaCyDzmjwxesByBWPXA0S0T.Yd1OwtC6NcAhCqEw7a', 'member', NULL, '2026-10-23 08:20:49', '2026-10-23 10:41:51'),
(24, 'Salsabila Anindya Putri', 'salsabila.anindya.putri.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$rQj9bwI30PtTdN2nwYXsOumfURpwl0UZ19.9apRJN2oRq1npW9q9G', 'member', NULL, '2026-10-23 08:20:49', '2026-10-23 10:41:51'),
(25, 'Teguh Arya Pamungkas', 'teguh.arya.pamungkas.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$3vglz/i3OcYBDajn9yCEV.hi2BIk3l/jHZHvM7anjQaRXzk/Hz01q', 'member', NULL, '2026-10-23 08:20:50', '2026-10-23 10:41:51'),
(26, 'Ulya Fitri Handayani', 'ulya.fitri.handayani.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$9YNT1Z7EOgbrsH84OFi84eMa0Z.pyujs26DdgG8pt/sl9IcITWDom', 'member', NULL, '2026-10-23 08:20:51', '2026-10-23 10:41:51'),
(27, 'Vino Alfarizi', 'vino.alfarizi.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$FNATso.rAjPifcM6nlFm8upkorBnPKHkcnN3AZeGZ52cV9P6P2ayO', 'member', NULL, '2026-10-23 08:20:51', '2026-10-23 10:41:51'),
(28, 'Wulan Pertiwi Kusuma', 'wulan.pertiwi.kusuma.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$pVolLr2sNzbxZ3unLOqrZe.RF64NgFMQ4IsA0ozUn2iOPSfiJAKb2', 'member', NULL, '2026-10-23 08:20:51', '2026-10-23 10:41:51'),
(29, 'Yoga Prasetyo', 'yoga.prasetyo.fict@krw.horizon.ac.id', NULL, NULL, '$2y$12$Qui2GAS9GsOSGEWD6EUYGuUjX/7i4oh.7SEHRRG/Td01ana8bvmX.', 'member', NULL, '2026-10-23 08:20:52', '2026-10-23 10:41:51'),
(30, 'Dr. Andi Pratama, M.Kom.', 'andi.pratama@krw.horizon.ac.id', NULL, NULL, '$2y$12$FAiKhtbs5tdAMFkwBqxxh.VJoZsVPBq8d8rOxseYXQlcudCDQS04y', 'dosen', NULL, '2026-10-23 09:26:00', '2026-10-23 10:41:51'),
(31, 'Siti Rahmawati, M.Kom.', 'siti.rahmawati@krw.horizon.ac.id', NULL, NULL, '$2y$12$uwkmJOq1HlYOvVtIxLcqt.zk.64SjVHM.qsAwuIxPsUx5MSfx0vke', 'dosen', NULL, '2026-10-23 09:26:02', '2026-10-23 10:41:51'),
(32, 'Budi Santoso, M.T.', 'budi.santoso@krw.horizon.ac.id', NULL, NULL, '$2y$12$6RPGwUZXRt72jG/f5uHqFeZtI6ynjBJrN.u4LBj9azh7lNgl6mTxS', 'dosen', NULL, '2026-10-23 09:26:04', '2026-10-23 10:41:51'),
(33, 'Rina Puspitasari, M.Kom.', 'rina.puspitasari@krw.horizon.ac.id', NULL, NULL, '$2y$12$VuU2Jic5bIOirxqieSGPsunBWEneMq/mtpYs1ChI//QLAvGolpIoq', 'dosen', NULL, '2026-10-23 09:26:05', '2026-10-23 10:41:51'),
(34, 'Dedi Kurniawan, M.Kom.', 'dedi.kurniawan@krw.horizon.ac.id', NULL, NULL, '$2y$12$NKfrBa0G23V83.gvNnfMHe9DbEafRkmuNj.f.s81CtdZ4e1TpjpWm', 'dosen', NULL, '2026-10-23 09:26:06', '2026-10-23 10:41:51'),
(35, 'Nur Aisyah, M.T.', 'nur.aisyah@krw.horizon.ac.id', NULL, NULL, '$2y$12$JjmXFT7skwPP/tMGjP.5KesfGheMpDnygQmJrYwK6rzrYmYbdQuoG', 'dosen', NULL, '2026-10-23 09:26:08', '2026-10-23 10:41:51'),
(36, 'Agus Setiawan, M.Kom.', 'agus.setiawan@krw.horizon.ac.id', NULL, NULL, '$2y$12$KW/ZMj1KEbNQ8AopggTlbOFdz4ZmryCLvhnkULvMyikikcLVrpa12', 'dosen', NULL, '2026-10-23 09:26:08', '2026-10-23 10:41:51'),
(37, 'Maya Lestari, M.Kom.', 'maya.lestari@krw.horizon.ac.id', NULL, NULL, '$2y$12$Sbr60IXdUHw179R3xuaJKOr3G/uu560YcOzosBABqqzmfb.ETIj/2', 'dosen', NULL, '2026-10-23 09:26:09', '2026-10-23 10:41:51'),
(38, 'Fajar Hidayat, M.T.', 'fajar.hidayat@krw.horizon.ac.id', NULL, NULL, '$2y$12$iAUAXPsPRbMKcgeCw9Lro.pprzFKUIuvL0cPYG9J9A97qvlC/bFpW', 'dosen', NULL, '2026-10-23 09:26:11', '2026-10-23 10:41:51'),
(39, 'Dewi Anggraini, M.Kom.', 'dewi.anggraini@krw.horizon.ac.id', NULL, NULL, '$2y$12$ayKxWZbrrsDP91Nqj8gZc.IzzZKrkTfwgfvailG1xykeAvg1Ah7sC', 'dosen', NULL, '2026-10-23 09:26:13', '2026-10-23 10:41:51'),
(40, 'Admin Library', 'admin@krw.horizon.ac.id', 'profile-photos/xXSUyiBSvDyumyGN1RjVY8S5ctOA2RVcIuaDbVTM.jpg', '2026-10-27 21:58:05', '$2y$12$ezgs2c16LlpULF0gA6M2Cu5KuE2lw3dDt5Kl4XaKxdcg33FDZ7lDO', 'admin', NULL, '2026-10-23 11:08:17', '2026-11-05 17:37:38'),
(41, 'AISYA ANGGRAINI', 'aisya.anggraini.fict@krw.horizon.ac.id', 'profile-photos/QGsY6tv76CvFdmkJbFa6uXzixxgkKC7DlOWDjJrt.jpg', NULL, '$2y$12$bGH6r3UWwqJ1CP0EUmARpO.KKPDSCh7DG8QPhFmW99xaPuofyrsfG', 'member', NULL, '2026-10-27 22:27:02', '2026-11-09 01:24:07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD UNIQUE KEY `absensi_pertemuan_mahasiswa_unique` (`id_pertemuan`,`id_mahasiswa`),
  ADD KEY `absensi_id_mahasiswa_foreign` (`id_mahasiswa`);

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id_book`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`),
  ADD KEY `books_id_category_foreign` (`id_category`);

--
-- Indeks untuk tabel `book_favorites`
--
ALTER TABLE `book_favorites`
  ADD PRIMARY KEY (`id_favorite`),
  ADD UNIQUE KEY `book_favorites_id_user_id_book_unique` (`id_user`,`id_book`),
  ADD KEY `book_favorites_id_book_foreign` (`id_book`);

--
-- Indeks untuk tabel `book_reviews`
--
ALTER TABLE `book_reviews`
  ADD PRIMARY KEY (`id_review`),
  ADD UNIQUE KEY `book_reviews_id_book_id_user_unique` (`id_book`,`id_user`),
  ADD KEY `book_reviews_id_user_foreign` (`id_user`);

--
-- Indeks untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`id_borrowing`),
  ADD KEY `borrowings_id_user_foreign` (`id_user`);

--
-- Indeks untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `borrowing_details_id_borrowing_foreign` (`id_borrowing`),
  ADD KEY `borrowing_details_id_book_foreign` (`id_book`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_category`);

--
-- Indeks untuk tabel `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `dosen_nidn_unique` (`NIDN`),
  ADD KEY `dosen_id_user_foreign` (`id_user`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `guestbook_visits`
--
ALTER TABLE `guestbook_visits`
  ADD PRIMARY KEY (`id_visit`),
  ADD KEY `guestbook_visits_id_user_visited_at_index` (`id_user`,`visited_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD KEY `mahasiswa_id_user_foreign` (`id_user`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD PRIMARY KEY (`id_pertemuan`),
  ADD UNIQUE KEY `pertemuan_kode_absensi_unique` (`kode_absensi`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `reservations_id_user_foreign` (`id_user`),
  ADD KEY `reservations_id_book_foreign` (`id_book`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id_book` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT untuk tabel `book_favorites`
--
ALTER TABLE `book_favorites`
  MODIFY `id_favorite` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `book_reviews`
--
ALTER TABLE `book_reviews`
  MODIFY `id_review` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `id_borrowing` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  MODIFY `id_detail` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id_category` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id_dosen` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `guestbook_visits`
--
ALTER TABLE `guestbook_visits`
  MODIFY `id_visit` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mahasiswa` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `pertemuan`
--
ALTER TABLE `pertemuan`
  MODIFY `id_pertemuan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_id_mahasiswa_foreign` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_id_pertemuan_foreign` FOREIGN KEY (`id_pertemuan`) REFERENCES `pertemuan` (`id_pertemuan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_id_category_foreign` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `book_favorites`
--
ALTER TABLE `book_favorites`
  ADD CONSTRAINT `book_favorites_id_book_foreign` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_favorites_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `book_reviews`
--
ALTER TABLE `book_reviews`
  ADD CONSTRAINT `book_reviews_id_book_foreign` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_reviews_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  ADD CONSTRAINT `borrowings_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  ADD CONSTRAINT `borrowing_details_id_book_foreign` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON UPDATE CASCADE,
  ADD CONSTRAINT `borrowing_details_id_borrowing_foreign` FOREIGN KEY (`id_borrowing`) REFERENCES `borrowings` (`id_borrowing`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `guestbook_visits`
--
ALTER TABLE `guestbook_visits`
  ADD CONSTRAINT `guestbook_visits_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_id_book_foreign` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
