-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Jan 2023 pada 07.43
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_datamining`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `login_regis`
--

CREATE TABLE `login_regis` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `passlogin` varchar(50) NOT NULL,
  `usertype` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `login_regis`
--

INSERT INTO `login_regis` (`id_user`, `nama_user`, `username`, `passlogin`, `usertype`) VALUES
(1, 'admin', 'admin', 'admin', 'admin'),
(2, 'Agung Ginantoro Abi Andini', 'agung', '12345', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mhs_baru`
--

CREATE TABLE `mhs_baru` (
  `kode_pmb` int(11) NOT NULL,
  `periode_pmb` varchar(5) DEFAULT NULL,
  `jumlah_pmb` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `mhs_baru`
--

INSERT INTO `mhs_baru` (`kode_pmb`, `periode_pmb`, `jumlah_pmb`) VALUES
(16, '2017', 9287),
(20, '2018', 10302),
(30, '2019', 9392),
(32, '2020', 8842),
(39, '2021', 8134);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `login_regis`
--
ALTER TABLE `login_regis`
  ADD PRIMARY KEY (`id_user`);

--
-- Indeks untuk tabel `mhs_baru`
--
ALTER TABLE `mhs_baru`
  ADD PRIMARY KEY (`kode_pmb`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `login_regis`
--
ALTER TABLE `login_regis`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `mhs_baru`
--
ALTER TABLE `mhs_baru`
  MODIFY `kode_pmb` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
