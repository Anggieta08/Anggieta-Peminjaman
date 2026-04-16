-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Apr 2026 pada 22.31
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
-- Database: `ukk2026_anggieta_septiany_effendi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat`
--

CREATE TABLE `alat` (
  `id_alat` varchar(15) NOT NULL,
  `id_kategori` varchar(15) NOT NULL,
  `nama_alat` varchar(15) NOT NULL,
  `spesifikasi` varchar(15) NOT NULL,
  `gambar_alat` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat`
--

INSERT INTO `alat` (`id_alat`, `id_kategori`, `nama_alat`, `spesifikasi`, `gambar_alat`, `qty`) VALUES
('a1', 'K1', 'Mouse', 'Logitec', 'Logitec.jpg', -36),
('b2', '2', 'Keyboard', 'Rexus', '', 20),
('K1', '2', 'Komputer', 'HP', '', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat_masuk`
--

CREATE TABLE `alat_masuk` (
  `id_masuk` varchar(15) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `id_alat` varchar(15) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `alat_masuk`
--
DELIMITER $$
CREATE TRIGGER `TRG_Tambah_Stop_Alat_Masuk` AFTER INSERT ON `alat_masuk` FOR EACH ROW UPDATE alat
SET qty = qty + NEW.qty
WHERE id_alat = NEW.id_alat
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` varchar(15) NOT NULL,
  `nama_kategori` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
('2', 'penerangan'),
('K1', 'Alat Input');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log`
--

CREATE TABLE `log` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log`
--

INSERT INTO `log` (`id_log`, `id_user`, `aktivitas`, `tanggal`) VALUES
(1, 1, 'Menambah user', '2026-04-15 13:45:36'),
(2, 1, 'Mengedit user', '2026-04-15 13:45:46'),
(3, 1, 'Menghapus user', '2026-04-15 13:45:49'),
(4, 1, 'Menghapus alat: mic', '2026-04-15 14:00:11'),
(5, 1, 'Menghapus kategori: ', '2026-04-15 14:04:20'),
(6, 1, 'Menghapus kategori: Proyektor', '2026-04-15 14:06:41'),
(7, 3, 'Mengajukan peminjaman', '2026-04-15 14:15:23'),
(8, 2, 'Menyetujui peminjaman ID P378', '2026-04-15 14:28:24'),
(9, 2, 'Menyetujui peminjaman ID P315', '2026-04-15 14:28:25'),
(10, 1, 'Menambah user', '2026-04-15 14:49:17'),
(11, 1, 'Menghapus user: Logan', '2026-04-15 14:49:22'),
(12, 1, 'Menghapus alat: lampu', '2026-04-15 14:50:10'),
(13, 1, 'Menghapus kategori: tanahp', '2026-04-15 14:51:57'),
(14, 1, 'Mengedit user', '2026-04-15 23:30:59'),
(15, 1, 'Menambah user', '2026-04-15 23:32:59'),
(16, 1010, 'Mengajukan peminjaman', '2026-04-16 03:03:21'),
(17, 2, 'Menyetujui peminjaman ID P884', '2026-04-16 03:04:04'),
(18, 1010, 'Mengajukan peminjaman', '2026-04-16 03:07:42'),
(19, 2, 'Menyetujui peminjaman ID P269', '2026-04-16 03:07:58'),
(20, 3, 'Mengajukan peminjaman', '2026-04-16 03:09:29'),
(21, 2, 'Menyetujui peminjaman ID P646', '2026-04-16 03:10:52'),
(22, 1, 'Mengedit user', '2026-04-16 03:56:59'),
(23, 1, 'Menambah user', '2026-04-16 03:57:30'),
(24, 1, 'Menghapus alat: Lampu', '2026-04-16 03:59:39'),
(25, 1010, 'Mengajukan peminjaman', '2026-04-16 04:00:20'),
(26, 2, 'Menyetujui peminjaman ID P483', '2026-04-16 04:00:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` varchar(15) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `id_alat` varchar(15) NOT NULL,
  `qty` int(11) NOT NULL,
  `id_user` varchar(15) NOT NULL,
  `kondisi_akhir` varchar(15) NOT NULL,
  `status` enum('menunggu','disetujui','dipinjam','dikembalikan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `tgl_pinjam`, `tgl_kembali`, `id_alat`, `qty`, `id_user`, `kondisi_akhir`, `status`) VALUES
('P269', '2026-04-16', '2026-04-18', 'a1', 10, '1010', '', 'dikembalikan'),
('P315', '2026-04-15', '2026-04-17', 'a1', 1, '3', '', 'dikembalikan'),
('P378', '2026-04-15', '2026-04-16', 'a1', 1, '3', '', 'dikembalikan'),
('P483', '2026-04-16', '2026-04-17', 'K1', 3, '1010', '', 'dipinjam'),
('P646', '2026-04-16', '2026-04-20', 'a1', 25, '3', '', 'dikembalikan'),
('P884', '2026-04-16', '2026-04-17', 'a1', 5, '1010', '', 'dikembalikan');

--
-- Trigger `peminjaman`
--
DELIMITER $$
CREATE TRIGGER `TRG_Kurangi_Stok_Peminjaman` AFTER UPDATE ON `peminjaman` FOR EACH ROW IF NEW.status = 'dipinjam' AND
OLD.status <> 'dipinjam' THEN
UPDATE alat
SET qty = qty - NEW.qty
WHERE id_alat = NEW.id_alat;
END if
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` varchar(15) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pass` varchar(15) NOT NULL,
  `role` enum('admin','petugas','peminjam','') NOT NULL,
  `nama_lengkap` varchar(15) NOT NULL,
  `identitas` varchar(255) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `pass`, `role`, `nama_lengkap`, `identitas`, `no_hp`, `foto`) VALUES
('1', 'Anggieta', '1234', 'admin', 'Anggietaaa', 'Pelajar', '08123456789', NULL),
('1010', 'Logan', '2222', 'peminjam', 'Logannn', 'pelajar', '09090909', NULL),
('2', 'Gita', '0808', 'petugas', 'Gita', 'cantik', '0908987970', NULL),
('3', 'Arinka', '1111', 'peminjam', 'apawe', 'pelajar', '43242424234', NULL),
('8', 'Bunga', '8080', 'admin', 'Bunga P', 'Pelajar', '808080', NULL),
('P2', 'Flora', '8181', 'petugas', 'Flora P.', 'Petugas', '121212', NULL),
('R8', 'Rizal', '1109', 'peminjam', 'Ropik N.F', 'Pelajar', '07070707', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id_alat`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `alat_masuk`
--
ALTER TABLE `alat_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `id_alat` (`id_alat`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `log`
--
ALTER TABLE `log`
  ADD PRIMARY KEY (`id_log`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_alat` (`id_alat`),
  ADD KEY `peminjaman_ibfk_2` (`id_user`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `log`
--
ALTER TABLE `log`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `alat_masuk`
--
ALTER TABLE `alat_masuk`
  ADD CONSTRAINT `alat_masuk_ibfk_1` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
