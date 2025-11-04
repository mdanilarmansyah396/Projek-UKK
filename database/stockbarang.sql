-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 21 Mar 2025 pada 03.49
-- Versi server: 8.4.3
-- Versi PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stockbarang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `autentikasi`
--

CREATE TABLE `autentikasi` (
  `iduser` int NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `autentikasi`
--

INSERT INTO `autentikasi` (`iduser`, `username`, `email`, `password`) VALUES
(20, 'M Danil', 'mdanil@gmail.com', '$2y$10$Voj6l02jF8QqVA5P6HKq1.YzxatxHNMt7q7PpArz1AEnCMRdk3gpy'),
(25, 'M Faisal', 'faisal@gmail.com', '$2y$10$eCEhmea2EbjR7xaDPXdpiOCyW1xOJRPs4E8kJwPW6QXWxhpCtaXO2'),
(32, 'Faiz', 'faiz@gmail.com', '$2y$10$tGbMOOgzu295t3UbNqQod.89Lz..jTdBGYPajd513ezSHKLmgZ3ym');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keluar`
--

CREATE TABLE `keluar` (
  `idkeluar` int NOT NULL,
  `idbarang` int NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ukuran` varchar(20) NOT NULL,
  `penerima` varchar(50) NOT NULL,
  `qty` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `keluar`
--

INSERT INTO `keluar` (`idkeluar`, `idbarang`, `tanggal`, `ukuran`, `penerima`, `qty`) VALUES
(14, 56, '2025-02-19 23:50:46', '2XL', 'Customer', 5),
(15, 57, '2025-03-19 23:51:09', '3XL', 'Toko A', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `masuk`
--

CREATE TABLE `masuk` (
  `idmasuk` int NOT NULL,
  `idbarang` int NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ukuran` varchar(20) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  `qty` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `masuk`
--

INSERT INTO `masuk` (`idmasuk`, `idbarang`, `tanggal`, `ukuran`, `keterangan`, `qty`) VALUES
(26, 56, '2025-02-19 23:49:00', '2XL', 'Konveksi', 10),
(27, 57, '2025-03-19 23:50:13', '3XL', 'Konveksi', 10),
(28, 56, '2025-03-20 02:34:00', '2XL', 'dari konveksi', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `idpeminjaman` int NOT NULL,
  `idbarang` int NOT NULL,
  `tanggalpinjam` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ukuran` varchar(30) NOT NULL,
  `qty` int NOT NULL,
  `peminjam` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`idpeminjaman`, `idbarang`, `tanggalpinjam`, `ukuran`, `qty`, `peminjam`, `status`) VALUES
(22, 56, '2025-03-19 23:54:25', '2XL', 2, 'Anak pkl', 'Kembali'),
(23, 56, '2025-03-20 02:34:36', '2XL', 1, 'Anak pkl', 'Kembali');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stock`
--

CREATE TABLE `stock` (
  `idbarang` int NOT NULL,
  `namabarang` varchar(50) NOT NULL,
  `ukuran` varchar(100) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `stock` int NOT NULL,
  `image` varchar(99) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `stock`
--

INSERT INTO `stock` (`idbarang`, `namabarang`, `ukuran`, `deskripsi`, `stock`, `image`) VALUES
(56, 'Kaos Navy', '2XL', 'Pakaian Pria', 30, 'd93b4aa0df5094b11770d5975c33cbba.webp'),
(57, 'Kaos Navy ', '3XL', 'Pakaian Pria', 23, 'fbfd1d229156029fd6230a86fd064ff6.webp'),
(58, 'Kaos Navy', '4XL', 'Pakaian Pria', 27, 'ad3bd4d31121d3a96fdd493e681a859c.webp'),
(59, 'Kaos Navy', '5XL', 'Pakaian Pria', 22, '57deaf3ef6e483db67be7d5657498223.webp'),
(60, 'Kaos Navy', '6XL', 'Pakaian Pria', 21, '6bf9ec7bdb5fee432a97181f25cfcf16.webp'),
(61, 'Kaos Navy', '7XL', 'Pakaian Pria', 17, '27284a82e87cda9544d8f799af9e3025.webp'),
(62, 'Kaos navy', '8XL', 'Pakaian Pria', 19, '9497674270c20256f5cb68f10e130e9e.webp'),
(63, 'Kaos Navy', '9XL', 'Pakaian Pria', 20, 'e7007c54fafe9aa70a0b2cd821d9c289.webp'),
(65, 'Kaos Coklat', '2XL', 'Pakaian Pria', 21, '4a7d4dd54bc793daace6e590f41aa1b1.webp'),
(66, 'Kaos Coklat', '3XL', 'Pakaian Pria', 15, '6ef7be9950e10b967c52a540aabff71c.webp'),
(67, 'Kaos Coklat', '4XL', 'Pakaian Pria', 21, '0b397d1cc197635b4ee70bbb05b04d52.webp'),
(68, 'Kaos Coklat', '5XL', 'Pakaian Pria', 23, 'cbf639adbd91c9214451962ba60ecd5b.webp'),
(69, 'Kaos Coklat', '6XL', 'Pakaian Pria', 21, '4c8b88c0b5c1ba8ef9f247a5ba2ebf4c.webp'),
(70, 'Kaos Coklat', '7XL', 'Pakaian Pria', 17, 'ea570a62056e50d961a68f1951a6eba9.webp'),
(71, 'Kaos Coklat ', '8XL', 'Pakaian Pria', 15, '62b1cfb3742955096a7d1186880089d3.webp'),
(72, 'Kaos Coklat', '9XL', 'Pakaian Pria', 23, 'df6c8ac647c5ea41f2cf3e606e24233e.webp'),
(73, 'Kaos Coklat', '10XL', 'Pakaian Pria', 18, 'fa4284e5084ed3015df14b55accfdc91.webp'),
(74, 'Kaos Hitam', '2XL', 'Pakaian Pria', 20, '7360958fce9750b041fdf4c6a7912e95.webp'),
(75, 'Kaos Hitam', '3XL', 'Pakaian Pria', 24, '7df58bfc62860782618a8a3002367d5d.webp'),
(76, 'Kaos Hitam', '4XL', 'Pakaian Pria', 22, 'b45067a757a90f7b40ed2317a85c3a39.webp'),
(77, 'Kaos Hitam', '5XL', 'Pakaian Pria', 21, '16258986074e641e6649e84a428ae13c.webp'),
(78, 'Kaos Hitam', '6XL', 'Pakaian Pria', 23, 'cae3aad0a4fc9dd5e2f8e28adae326b8.webp'),
(79, 'Kaos Hitam', '7XL', 'Pakaian Pria', 15, '737825fa8c22ba7e211d098dc426ab7a.webp'),
(80, 'Kaos Hitam', '8XL', 'Pakaian Pria', 25, '7d55a4e2c08bcfadef666ed157631185.webp'),
(81, 'Kaos Hitam', '9XL', 'Pakaian Pria', 13, 'cba1bc41b9ce67a1de455427b3028d5c.webp'),
(82, 'Kaos Hitam', '10XL', 'Pakian Pria', 21, 'cbf254e089565ff9176396bcb29b4359.webp'),
(83, 'Kaos Hijau Army', '2XL', 'Pakaian Pria', 14, '28e5788239b61e5bd0bcbed8ebdc1226.webp'),
(84, 'Kaos Hijau Army', '3XL', 'Pakaian Pria', 23, 'f9ae7738881b65fbcdd77843e4f40125.webp'),
(85, 'Kaos Hijau Army', '4XL', 'Pakian Pria', 13, 'e30713066e3597de0c32294a201743ae.webp'),
(86, 'Kaos Hijau Army', '5XL', 'Pakaian Pria', 14, '0e411fdd60c9a60c2f46d8f1499ec729.webp'),
(87, 'Kaos Hijau Army', '6XL', 'Pakaian Pria', 23, '56a35ce3597d3b092a972b057e5f95e0.webp'),
(88, 'Kaos Hijau Army', '7XL', 'Pakaian Pria', 22, 'eafebaae692493615386b7d34ae3aecc.webp'),
(89, 'Kaos Hijau Army', '8XL', 'Pakaian Pria', 22, '2bba5772d61293c0cfd1da0e635dd331.webp'),
(90, 'Kaos Hijau Army', '9XL', 'Pakian Pria', 21, 'c1954a79f8c6f94c8faf483b01e5e604.webp'),
(91, 'Kaos Hijau Army', '10XL', 'Pakaian Pria', 21, '0ff071b8c3a7776eeafd0ce333b4923b.webp'),
(92, 'penghapus', '2cm', 'ala tulis', 20, NULL),
(93, 'Kaos Navy ', '10XL', 'Pakian Pria', 12, '9e8930542bb0f1e46169d85008654c7f.webp');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `autentikasi`
--
ALTER TABLE `autentikasi`
  ADD PRIMARY KEY (`iduser`);

--
-- Indeks untuk tabel `keluar`
--
ALTER TABLE `keluar`
  ADD PRIMARY KEY (`idkeluar`),
  ADD KEY `idbarang` (`idbarang`);

--
-- Indeks untuk tabel `masuk`
--
ALTER TABLE `masuk`
  ADD PRIMARY KEY (`idmasuk`),
  ADD KEY `idbarang` (`idbarang`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`idpeminjaman`),
  ADD KEY `idbarang` (`idbarang`);

--
-- Indeks untuk tabel `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`idbarang`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `autentikasi`
--
ALTER TABLE `autentikasi`
  MODIFY `iduser` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `keluar`
--
ALTER TABLE `keluar`
  MODIFY `idkeluar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `masuk`
--
ALTER TABLE `masuk`
  MODIFY `idmasuk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `idpeminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `stock`
--
ALTER TABLE `stock`
  MODIFY `idbarang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keluar`
--
ALTER TABLE `keluar`
  ADD CONSTRAINT `keluar_ibfk_1` FOREIGN KEY (`idbarang`) REFERENCES `stock` (`idbarang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `masuk`
--
ALTER TABLE `masuk`
  ADD CONSTRAINT `masuk_ibfk_1` FOREIGN KEY (`idbarang`) REFERENCES `stock` (`idbarang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`idbarang`) REFERENCES `stock` (`idbarang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
