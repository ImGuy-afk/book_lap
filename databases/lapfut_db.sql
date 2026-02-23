-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Feb 2026 pada 14.49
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
-- Database: `lapfut_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@gmail.com', '1', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_lapangan` int(11) NOT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `status_pembayaran` enum('belum','menunggu','sudah') DEFAULT 'belum',
  `dibuat_oleh` varchar(20) DEFAULT 'user',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `qr_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `id_user`, `id_lapangan`, `tanggal_booking`, `jam_mulai`, `jam_selesai`, `total_bayar`, `status`, `status_pembayaran`, `dibuat_oleh`, `bukti_pembayaran`, `created_at`, `qr_image`) VALUES
(47, 20, 11, '2025-11-29', '06:00:00', '10:00:00', 1400000.00, 'confirmed', 'sudah', 'user', 'bukti_1764333220_561.png', '2025-11-28 12:33:18', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(11) NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `ukuran` varchar(100) DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jenis` enum('indoor','outdoor') NOT NULL,
  `harga_per_jam` decimal(10,2) NOT NULL,
  `qr_image` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','maintenance') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `nama_lapangan`, `ukuran`, `fasilitas`, `alamat`, `jenis`, `harga_per_jam`, `qr_image`, `gambar`, `status`) VALUES
(1, 'UrbanKick Arena', '22 × 13 m', 'Ruang ganti\r\nPenerangan LED merata\r\nArea Parkir\r\nToilet\r\nKantin', 'Jl. Merdeka No. 123, Jakarta', 'indoor', 130000.00, 'images/qr/qr1.png', 'arena_a.png', 'tersedia'),
(3, 'Galaxy Futsal Hall', '24 × 14 m', 'Ruang ganti\r\nPenerangan LED merata\r\nArea duduk penonton\r\nArea Parkir\r\nToilet\r\nKantin', 'Mranggen, Pandeyan, Grogol, Sukoharjo Regency, Central Java 57552', 'indoor', 150000.00, 'images/qr/qr1.png', 'arena_c.jpg', 'tersedia'),
(4, 'Sunstrike Arena', '26 × 15 m', 'Net anti-angin di sekeliling lapangan\r\nSistem pencahayaan LED\r\nSky Lounge\r\nArea parkir\r\nToilet', 'Jl. Sanggrahan - Embarkasi No.2, Potrowanen, Donohudan, Kec. Ngemplak, Kabupaten Boyolali, Jawa Tengah 57375', 'outdoor', 190000.00, 'images/qr/qr1.png', 'arena_d.jpg', 'tersedia'),
(5, 'TropiKick Ground', '25 × 15 m', 'Net anti-angin di sekeliling lapangan\r\nSistem pencahayaan LED\r\nSky Lounge\r\nArea parkir\r\nToilet', 'Jl. Embarkasi H., Plalangan, Klodran, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57172', 'outdoor', 180000.00, 'images/qr/qr1.png', 'arena_e.jpg', 'tersedia'),
(6, 'Aurora Field', '27 × 15 m', 'Tribun penonton\r\nRuang ganti full-AC\r\nPenerangan LED spotlight\r\nLounge outdoor premium\r\nKamera CCTV\r\nArea parkir\r\nToilet', 'Jl. Adi Sumarmo, Plalangan, Klodran, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57137', 'outdoor', 200000.00, 'images/qr/qr1.png', 'arena_f.jpg', 'tersedia'),
(7, 'Arena Luxora', '25 × 15 m', 'Tribun penonton\r\nRuang ganti & shower\r\nSistem pencahayaan LED 360°\r\nAC full\r\nSound system premium\r\nCafé mini\r\nArea lounge\r\nArea parkir', 'Jl. Baturan Raya, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171', 'indoor', 250000.00, 'images/qr/qr1.png', 'arena_g.jpg', 'tersedia'),
(8, 'Platinum Court', '25 × 15 m', 'Tribun elegan dengan kursi empuk\r\nLocker pribadi pemain\r\nRuang VIP & ruang meeting kecil\r\nCafé dan merchandise corner\r\nSistem pendingin udara & aroma diffuser\r\nArea parkir\r\nToilet', 'Jl. Fajar Indah Raya, Jajar, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57144', 'indoor', 250000.00, 'images/qr/qr1.png', 'arena_h.jpg', 'tersedia'),
(9, 'Velocity Dome', '26 × 16 m', 'Tribun penonton\r\nRuang ganti & shower\r\nSistem pencahayaan LED 360°\r\nPapan skor digital\r\nAC full\r\nCafé mini\r\nArea lounge\r\nArea parkir\r\nSistem ventilasi otomatis', 'Jl. Dr. Rajiman, Pajang, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57146', 'indoor', 280000.00, 'images/qr/qr1.png', 'arena_i.jpg', 'tersedia'),
(10, 'Asphalt Court', '20 × 12 m', 'Dinding beton tinggi (tanpa net)\r\nBangku semen & mural dinding', 'Jl. Tirtorejo Utara No.12, Pajang, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57146', 'outdoor', 50000.00, 'images/qr/qr1.png', 'arena_j.jpg', 'tersedia'),
(11, 'The Grand Pitch', '28 × 16 m', 'Tribun besar\r\nArea konferensi media / press room\r\nRuang pelatih & pemain\r\nRuang fisioterapi dan shower air panas\r\nRuang komentator\r\nParkir luas + VIP access', 'Jl. Sidomukti Utara III No.14, Pajang, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57146', 'indoor', 350000.00, 'images/qr/qr1.png', 'arena_k.jpg', 'tersedia'),
(12, 'DesaBall Field', '23 × 14 m', 'Net anti-angin di sekeliling lapangan\r\nRuang ganti multifungsi\r\nSistem pencahayaan LED\r\nSky Lounge\r\nArea parkir\r\nToilet', 'Jl. Bratan, Pajang, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57146', 'outdoor', 125000.00, 'images/qr/qr1.png', 'arena_l.jpg', 'tersedia'),
(13, 'Scandinavian Luxury Minimalism', '25m x 16m', 'AC\r\nToilet', 'Dsn. Potrowanen, Sanggrahan, Donohudan, Kec. Ngemplak, Kabupaten Boyolali, Jawa Tengah', 'indoor', 210000.00, 'images/qr/qr1.png', '1763878636_2886.jpg', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `sender` enum('user','admin') NOT NULL,
  `receiver` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `tanggal_kirim` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `id_user`, `sender`, `receiver`, `message`, `is_read`, `tanggal_kirim`) VALUES
(26, 17, 'admin', 'user', 'tes', 0, '2025-11-27 20:42:27'),
(27, 17, 'user', 'admin', 'ya', 1, '2025-11-27 20:43:00'),
(28, 17, 'user', 'admin', 'halo', 1, '2025-11-27 20:59:48'),
(29, 20, 'user', 'admin', 'tes', 1, '2025-11-28 19:33:53'),
(30, 20, 'admin', 'user', 'hi', 0, '2025-11-28 19:35:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `foto`, `banner`, `email`, `no_telp`, `alamat`, `role`, `created_at`) VALUES
(11, 'Rizky', '123456', 'Rizky-Kun', 'FOTO_1764169861_106.jpg', 'BANNER_1764169861_665.png', 'dowjones@gmail.com', NULL, NULL, 'user', '2025-11-26 14:56:13'),
(17, 'Mirza', '123456', 'Mirza Alvaro', 'FOTO_1764251005_537.jpg', 'BANNER_1764251005_918.png', 'm@gmail.com', NULL, NULL, 'user', '2025-11-27 13:38:09'),
(20, 'MuhMirza', '654321', 'Mirza Alvaro', 'FOTO_1764333255_275.jpg', 'BANNER_1764333255_927.png', 'Mirza@gmail.com', NULL, NULL, 'user', '2025-11-28 12:32:20'),
(21, 'Muh Mirza', '$2y$10$tKC8KjhHU/anZvxEi1GFKe.b8ujg44YsEPnJlBBCba/p5sX7p9iyC', '', NULL, NULL, 'almir7601@gmail.com', NULL, NULL, 'user', '2025-11-28 12:38:12');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messages_users` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
