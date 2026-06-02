-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 02 Jun 2026 pada 00.06
-- Versi server: 8.0.30
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kelulusan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `nilai_rata_rata` decimal(5,2) DEFAULT NULL,
  `status_lulus` enum('Lulus','Tidak Lulus') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `nisn`, `nama_siswa`, `nilai_rata_rata`, `status_lulus`) VALUES
(1, '10001', 'Ahmad Fauzi', 81.63, 'Lulus'),
(2, '10002', 'Siti Aminah', 83.64, 'Lulus'),
(3, '10003', 'Budi Santoso', 75.29, 'Lulus'),
(4, '10004', 'Dewi Lestari', 65.55, 'Tidak Lulus'),
(5, '10005', 'Eko Prasetyo', 79.86, 'Lulus'),
(6, '10006', 'Rina Wijaya', 66.65, 'Tidak Lulus'),
(7, '10007', 'Andi Pratama', 71.67, 'Tidak Lulus'),
(8, '10008', 'Maya Sari', 60.42, 'Tidak Lulus'),
(9, '10009', 'Fajar Hidayat', 65.07, 'Tidak Lulus'),
(10, '10010', 'Indah Permata', 84.11, 'Lulus'),
(11, '10011', 'Rizky Ramadhan', 89.35, 'Lulus'),
(12, '10012', 'Citra Kirana', 96.41, 'Lulus'),
(13, '10013', 'Gilang Dirga', 78.00, 'Lulus'),
(14, '10014', 'Nabila Putri', 78.79, 'Lulus'),
(15, '10015', 'Aditya Saputra', 61.92, 'Tidak Lulus'),
(16, '10016', 'Putri Amelia', 89.22, 'Lulus'),
(17, '10017', 'Dimas Wahyu', 86.36, 'Lulus'),
(18, '10018', 'Siska Indriani', 66.11, 'Tidak Lulus'),
(19, '10019', 'Hendra Gunawan', 87.51, 'Lulus'),
(20, '10020', 'Elsa Febrianti', 65.20, 'Tidak Lulus'),
(21, '10021', 'Bagus Setiawan', 79.46, 'Lulus'),
(22, '10022', 'Fitri Handayani', 65.72, 'Tidak Lulus'),
(23, '10023', 'Bayu Saputra', 68.19, 'Tidak Lulus'),
(24, '10024', 'Anisa Rahma', 83.82, 'Lulus'),
(25, '10025', 'Dedi Kurniawan', 78.52, 'Lulus'),
(26, '10026', 'Ratna Sari', 81.12, 'Lulus'),
(27, '10027', 'Yoga Pratama', 72.07, 'Tidak Lulus'),
(28, '10028', 'Tiara Oktavia', 94.97, 'Lulus'),
(29, '10029', 'Ilham Maulana', 84.63, 'Lulus'),
(30, '10030', 'Kartika Putri', 78.27, 'Lulus'),
(31, '10031', 'Kevin Sanjaya', 77.44, 'Lulus'),
(32, '10032', 'Larasati', 92.39, 'Lulus'),
(33, '10033', 'M. Ridwan', 93.64, 'Lulus'),
(34, '10034', 'Nina Marlina', 93.04, 'Lulus'),
(35, '10035', 'Okta Wijaya', 86.29, 'Lulus'),
(36, '10036', 'Puji Lestari', 92.30, 'Lulus'),
(37, '10037', 'Qori Ahadi', 66.64, 'Tidak Lulus'),
(38, '10038', 'Rendi Saputra', 72.31, 'Tidak Lulus'),
(39, '10039', 'Santi Dewi', 63.64, 'Tidak Lulus'),
(40, '10040', 'Taufik Hidayat', 79.25, 'Lulus'),
(41, '10041', 'Umi Kulsum', 69.35, 'Tidak Lulus'),
(42, '10042', 'Vina Amelia', 87.00, 'Lulus'),
(43, '10043', 'Wahyu Pratama', 90.96, 'Lulus'),
(44, '10044', 'Xena Anggraini', 95.80, 'Lulus'),
(45, '10045', 'Yusuf Mansur', 70.11, 'Tidak Lulus'),
(46, '10046', 'Zaskia Sungkar', 79.15, 'Lulus'),
(47, '10047', 'Agung Nugroho', 87.43, 'Lulus'),
(48, '10048', 'Bella Vista', 63.68, 'Tidak Lulus'),
(49, '10049', 'Candra Kirana', 72.11, 'Tidak Lulus'),
(50, '10050', 'Dinda Permata', 71.52, 'Tidak Lulus');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
