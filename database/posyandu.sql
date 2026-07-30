-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Feb 2025 pada 12.24
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `posyandu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `idadmin` int(11) NOT NULL,
  `nama` text NOT NULL,
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`idadmin`, `nama`, `username`, `email`, `password`) VALUES
(1, 'admin1', 'admin', 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `anak`
--

CREATE TABLE `anak` (
  `idanak` int(11) NOT NULL,
  `idorangtua` int(11) NOT NULL,
  `nik` text NOT NULL,
  `nama` text NOT NULL,
  `tempatlahir` text NOT NULL,
  `tanggallahir` text NOT NULL,
  `jeniskelamin` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `anak`
--

INSERT INTO `anak` (`idanak`, `idorangtua`, `nik`, `nama`, `tempatlahir`, `tanggallahir`, `jeniskelamin`) VALUES
(1, 1, '21345', 'Budi', 'Jakarta', '2025-01-26', 'Laki-laki'),
(2, 2, '4213213', 'Ani', 'Jakarta', '2024-08-04', 'Perempuan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `idartikel` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `foto` text NOT NULL,
  `judul` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`idartikel`, `tanggal`, `isi`, `foto`, `judul`) VALUES
(8, '2025-02-03', '<p>-</p>\r\n', 'sajira_farm_keripik_pangsit_-_keripik_bawang_-_250_gram_-_full01_rkumne21.avif', 'Artikel2'),
(9, '2025-02-02', '<p>-</p>\r\n', 'Saireri_Ilustrasi-Sarjana_Pexels.jpeg', 'Artikel1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dinkes`
--

CREATE TABLE `dinkes` (
  `iddinkes` int(11) NOT NULL,
  `nama` text NOT NULL,
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `alamat` text NOT NULL,
  `nohp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `dinkes`
--

INSERT INTO `dinkes` (`iddinkes`, `nama`, `username`, `email`, `password`, `alamat`, `nohp`) VALUES
(1, 'Dinkes', 'dinkes', 'dinkes@gmail.com', 'dinkes', '-', '0843211321');

-- --------------------------------------------------------

--
-- Struktur dari tabel `imunisasi`
--

CREATE TABLE `imunisasi` (
  `idimunisasi` int(11) NOT NULL,
  `idanak` int(11) NOT NULL,
  `tanggalimunisasi` date NOT NULL,
  `jenisimunisasi` text NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `imunisasi`
--

INSERT INTO `imunisasi` (`idimunisasi`, `idanak`, `tanggalimunisasi`, `jenisimunisasi`, `status`) VALUES
(2, 1, '2025-02-09', 'BCG', 'Sudah'),
(3, 2, '2025-02-11', 'BCG', 'Sudah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `idjadwal` int(11) NOT NULL,
  `idposyandu` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jammulai` time NOT NULL,
  `jamselesai` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`idjadwal`, `idposyandu`, `tanggal`, `jammulai`, `jamselesai`) VALUES
(1, 1, '2025-02-11', '08:00:00', '12:00:00'),
(2, 1, '2025-02-21', '08:00:00', '12:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kader`
--

CREATE TABLE `kader` (
  `idkader` int(11) NOT NULL,
  `nama` text NOT NULL,
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `alamat` text NOT NULL,
  `jabatan` text NOT NULL,
  `nohp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kader`
--

INSERT INTO `kader` (`idkader`, `nama`, `username`, `email`, `password`, `alamat`, `jabatan`, `nohp`) VALUES
(1, 'Kader Teratai 2', 'kader', 'kader@gmail.com', 'kader', '-', 'Ketua', '08121321321');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `idkegiatan` int(11) NOT NULL,
  `judul` text NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`idkegiatan`, `judul`, `isi`, `tanggal`, `foto`) VALUES
(1, 'Kegiatan 1', '<p>Isi Kegiatan 1</p>\r\n', '2025-02-10', 'seragam1.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orangtua`
--

CREATE TABLE `orangtua` (
  `idorangtua` int(11) NOT NULL,
  `nama` text NOT NULL,
  `nik` text NOT NULL,
  `jeniskelamin` text NOT NULL,
  `alamat` text NOT NULL,
  `nohp` text NOT NULL,
  `email` text NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Tidak Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `orangtua`
--

INSERT INTO `orangtua` (`idorangtua`, `nama`, `nik`, `jeniskelamin`, `alamat`, `nohp`, `email`, `username`, `password`, `status`) VALUES
(1, 'Arnewati', '11223456', 'Perempuan', '-', '098411321', 'arnewati@gmail.com', 'arnewati', 'arnewati', 'Aktif'),
(2, 'Ami', '1234511223344', 'Perempuan', '-', '082412321354321', 'ami@gmail.com', 'ami', 'ami', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `perkembangan`
--

CREATE TABLE `perkembangan` (
  `idperkembangan` int(11) NOT NULL,
  `idanak` int(11) NOT NULL,
  `idposyandu` int(11) NOT NULL,
  `bb` text NOT NULL,
  `tb` text NOT NULL,
  `jenis` text NOT NULL,
  `keterangan` text NOT NULL,
  `tanggal` date NOT NULL,
  `usia` text NOT NULL,
  `foto` text NOT NULL,
  `status_gizi` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `perkembangan`
--

INSERT INTO `perkembangan` (`idperkembangan`, `idanak`, `idposyandu`, `bb`, `tb`, `jenis`, `keterangan`, `tanggal`, `usia`, `foto`, `status_gizi`) VALUES
(1, 1, 1, '6', '66', 'Vaksin', '-', '2025-02-08', '3', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(2, 1, 1, '5.8', '65', '', 'Vaksin', '2025-01-10', '', 'potong-rambut_ratio-16x9.jpg', 'Sangat Kurus'),
(3, 1, 1, '6.2', '66', '', 'Kontrol', '2025-02-01', '', 'potong-rambut_ratio-16x9.jpg', 'Kurus'),
(4, 1, 1, '6.8', '67', '', 'Vaksin', '2025-02-15', '', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(5, 1, 1, '7.2', '68', '', 'Kontrol', '2025-03-01', '', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(6, 1, 1, '8.5', '70', '', 'Imunisasi', '2025-04-05', '', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(7, 1, 1, '9.0', '72', '', 'Kontrol', '2025-05-10', '', 'potong-rambut_ratio-16x9.jpg', 'Gemuk'),
(8, 1, 1, '10.5', '74', '', 'Vaksin', '2025-06-20', '', 'potong-rambut_ratio-16x9.jpg', 'Obesitas'),
(9, 2, 1, '5.5', '64', '-', 'Vaksin', '2025-01-10', '3', 'potong-rambut_ratio-16x9.jpg', 'Kurus'),
(10, 2, 1, '6.0', '65', '-', 'Kontrol', '2025-02-01', '4', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(11, 2, 1, '6.5', '66', '-', 'Vaksin', '2025-02-15', '5', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(12, 2, 1, '7.0', '67', '-', 'Kontrol', '2025-03-01', '6', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(13, 2, 1, '8.0', '69', '-', 'Imunisasi', '2025-04-05', '7', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(14, 2, 1, '8.8', '71', ' -', 'Kontrol', '2025-05-10', '8', 'potong-rambut_ratio-16x9.jpg', 'Normal'),
(15, 2, 1, '10.2', '73', '-', 'Vaksin', '2025-06-20', '9', 'potong-rambut_ratio-16x9.jpg', 'Normal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `posyandu`
--

CREATE TABLE `posyandu` (
  `idposyandu` int(11) NOT NULL,
  `judul` text NOT NULL,
  `deskripsi` text NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_kader` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `posyandu`
--

INSERT INTO `posyandu` (`idposyandu`, `judul`, `deskripsi`, `alamat`, `jumlah_kader`) VALUES
(1, 'Posyandu Melati', '', 'Jl. AAA', '1'),
(2, 'Teratai I', '', 'Jl. BBB', '1'),
(3, 'Teratai II', '', 'Jl. CCC', '1'),
(4, 'Posyandu Mawar', '', 'Jl. DDD', '1'),
(5, 'Bunga Tanjung I', '', 'Jl. EEE', '1'),
(6, 'Bunga Tanjung II', '', 'Jl. FFF', '1'),
(7, 'Anggrek I', '', 'Jl. GGG', '1'),
(8, 'Anggrek II', '', 'Jl. HHH', '1'),
(9, 'Posyandu Asoka', '', 'Jl. III', '1'),
(10, 'Posyandu Dahlia', '', 'Jl. JJJ', '1'),
(11, 'Posyandu Kamboja', '', 'Jl. KKK', '1'),
(12, 'Posyandu Sehati', '', 'Jl. LLL', '1');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`idadmin`);

--
-- Indeks untuk tabel `anak`
--
ALTER TABLE `anak`
  ADD PRIMARY KEY (`idanak`);

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`idartikel`);

--
-- Indeks untuk tabel `dinkes`
--
ALTER TABLE `dinkes`
  ADD PRIMARY KEY (`iddinkes`);

--
-- Indeks untuk tabel `imunisasi`
--
ALTER TABLE `imunisasi`
  ADD PRIMARY KEY (`idimunisasi`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`idjadwal`);

--
-- Indeks untuk tabel `kader`
--
ALTER TABLE `kader`
  ADD PRIMARY KEY (`idkader`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`idkegiatan`);

--
-- Indeks untuk tabel `orangtua`
--
ALTER TABLE `orangtua`
  ADD PRIMARY KEY (`idorangtua`);

--
-- Indeks untuk tabel `perkembangan`
--
ALTER TABLE `perkembangan`
  ADD PRIMARY KEY (`idperkembangan`);

--
-- Indeks untuk tabel `posyandu`
--
ALTER TABLE `posyandu`
  ADD PRIMARY KEY (`idposyandu`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `idadmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `anak`
--
ALTER TABLE `anak`
  MODIFY `idanak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `idartikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `dinkes`
--
ALTER TABLE `dinkes`
  MODIFY `iddinkes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `imunisasi`
--
ALTER TABLE `imunisasi`
  MODIFY `idimunisasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `idjadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kader`
--
ALTER TABLE `kader`
  MODIFY `idkader` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `idkegiatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `orangtua`
--
ALTER TABLE `orangtua`
  MODIFY `idorangtua` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `perkembangan`
--
ALTER TABLE `perkembangan`
  MODIFY `idperkembangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `posyandu`
--
ALTER TABLE `posyandu`
  MODIFY `idposyandu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
