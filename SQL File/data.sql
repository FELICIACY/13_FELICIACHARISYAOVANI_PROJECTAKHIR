-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 17 Nov 2025 pada 02.13
-- Versi server: 8.0.43
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `rumah`
--

CREATE TABLE `rumah` (
  `id_rumah` int NOT NULL,
  `tiperumah` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `luasbangunan` int NOT NULL,
  `luastanah` int NOT NULL,
  `kamartidur` int NOT NULL,
  `kamarmandi` int NOT NULL,
  `tipelantai` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `harga` bigint NOT NULL,
  `fullyfurnished` enum('YES','NO') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rumah`
--

INSERT INTO `rumah` (`id_rumah`, `tiperumah`, `luasbangunan`, `luastanah`, `kamartidur`, `kamarmandi`, `tipelantai`, `harga`, `fullyfurnished`) VALUES
(7, 'Cluster Premium 2 Lantai', 350, 400, 4, 4, 'Homogeneous Tile 80x80 (Utama) & Kayu Jati Solid (KT)', 8500000000, 'NO'),
(8, 'Resort Style Villa 1 Lantai', 220, 500, 3, 3, 'Marmer Italia (Ruang Tamu) & Keramik Motif Kayu (KT)', 4700000000, 'YES'),
(9, 'Rumah Tinggal 2 Lantai', 100, 84, 3, 2, 'Keramik Premium 60x60', 950000000, 'NO');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nisn` int NOT NULL,
  `alamat` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama`, `nisn`, `alamat`) VALUES
(6, 'Felicia', 2020070515, 'Griya Babatan Mukti');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namadepan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namabelakang` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`username`, `namadepan`, `namabelakang`, `email`, `password`) VALUES
('1', '1', '1', '1@gmail.com', '$2y$10$0d/mL/oDwDvuQbocTY4F4eE3ngvo6gmepSXfkuF4N0yQ5aEvOytT.'),
('FeliciaCY', 'Felicia', 'Yaovani', '2020070515@student.pppkpetra.sch.id', '$2y$10$R2pUU9c9AQ7iNYD7Qj0Yt.4klFpOkYVicIdzWEgOdw8pIkLW3TdNy');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `rumah`
--
ALTER TABLE `rumah`
  ADD PRIMARY KEY (`id_rumah`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `rumah`
--
ALTER TABLE `rumah`
  MODIFY `id_rumah` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
