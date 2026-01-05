-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Jan 2026 pada 16.48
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
-- Database: `balabah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$uFLeQK5SGjnXAqNfGDnMWO6vVSGf71vtEFQgQOfIBq60QbuGkaAb6', '2025-07-09 17:15:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `price` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `availability_status` enum('tersedia','habis') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `category`, `image`, `created_at`, `availability_status`) VALUES
(16, 'Mie Goyeng Jadoel', 'Indomie goreng ala balabah', 9000, 'Makanan', 'IMG_8017.JPG', '2026-01-04 13:22:22', 'tersedia'),
(18, 'Mie Kuah Jadoel', 'Indomie rebus ala balabah', 9000, 'Makanan', 'mirebus.jpg', '2026-01-04 13:25:47', 'tersedia'),
(19, 'Seblak Jadoel', 'Seblak klasik bercita rasa pedas gurih yang bikin nagih, dengan kerupuk kenyal dan bumbu khas ala jaman dulu.', 10000, 'Makanan', 'IMG_8015.JPG', '2026-01-04 13:29:14', 'tersedia'),
(20, 'Nasi Telor Dadar', 'Nasi hangat dengan telur dadar gurih dan lembut, disajikan sederhana namun nikmat.', 12000, 'Makanan', 'nasidadar.jpeg', '2026-01-04 13:30:44', 'tersedia'),
(21, 'Roti Kebakaran', 'Roti hangat dengan tekstur renyah di luar dan lembut di dalam, dipadukan dengan isian manis', 10000, 'Snack', 'IMG_8019.JPG', '2026-01-04 13:32:43', 'tersedia'),
(22, 'Pisang Kebakaran', 'Pisang manis yang dipanggang hingga harum, dengan tekstur lembut dan rasa legit.', 10000, 'Snack', 'pisangbkr.jpeg', '2026-01-04 13:35:41', 'tersedia'),
(23, 'Kentang Goreng', 'Kentang renyah di luar dan lembut di dalam, disajikan hangat dengan rasa gurih', 10000, 'Snack', 'kentang.jpeg', '2026-01-04 13:37:34', 'tersedia'),
(24, 'Kopi Susu Gula Aren \"M\"', 'Perpaduan kopi nikmat dengan susu creamy dan manis alami gula aren', 10000, 'Minuman', 'kopsus.jpg', '2026-01-04 13:40:57', 'tersedia'),
(26, 'Americano \"M\"', 'Seduhan kopi hitam dengan rasa bold dan aroma khas, ringan namun tetap nikmat untuk penikmat kopi tanpa gula', 7000, 'Minuman', 'americano.png', '2026-01-04 13:51:29', 'tersedia'),
(27, 'Kopi Liong \"S\"', 'Kopi hitam khas dengan aroma kuat dan rasa autentik, disajikan sederhana untuk penikmat kopi tradisional', 5000, 'Minuman', 'kopiliong.jpg', '2026-01-04 13:53:46', 'tersedia'),
(28, 'Extra Telur', 'Tambah ke menu (catatan)', 3000, 'Topping', 'tlor.jpg', '2026-01-04 14:00:15', 'tersedia'),
(29, 'Double Mie', 'Pilih opsi jika ingin mie double', 3000, 'Topping', 'indomi.jpg', '2026-01-04 14:03:18', 'tersedia'),
(30, 'Ekstra Kornet', 'Tambah ke menu (catatan)', 3000, 'Topping', 'kornet.jpg', '2026-01-04 14:05:13', 'tersedia'),
(31, 'Cheese', 'Tambah ke minuman (catatan)', 2000, 'Topping', 'keju.jpg', '2026-01-04 14:07:41', 'tersedia'),
(32, 'Boba', 'Tambah ke minuman (catatan)', 2000, 'Topping', 'boba.jpg', '2026-01-04 14:08:48', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` int(11) NOT NULL,
  `status` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `catatan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `code`, `customer_name`, `order_date`, `total`, `status`, `catatan`) VALUES
(28, 'SUN743841', 'aa', '2025-11-16 11:32:23', 22000, 'paid', ''),
(29, 'SUN428750', 'dimas', '2025-11-24 10:33:48', 12000, 'pending', ''),
(30, 'SUN863240', 'aa', '2025-11-24 13:27:43', 15000, 'pending', ''),
(31, 'SUN901524', 'dimas', '2025-11-24 13:28:21', 30000, 'cancelled', ''),
(32, 'SUN249757', 'w', '2025-11-25 04:00:47', 26000, 'paid', ''),
(33, 'SUN078489', 'a', '2025-11-25 13:24:38', 15000, 'pending', 'ga pedes'),
(34, 'SUN114057', 'dimas', '2026-01-05 14:25:14', 10000, 'paid', 'aa'),
(38, 'SUN735914', 'a', '2026-01-05 14:35:35', 9000, 'cancelled', 'aa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `orders_id` int(11) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `orders_id`, `menu_name`, `price`, `quantity`) VALUES
(38, 28, 'Sunshine Platter', 22000, 1),
(39, 29, 'Thai Tea', 12000, 1),
(40, 30, 'Chicken Ricebowl', 15000, 1),
(41, 31, 'Chicken Ricebowl', 15000, 2),
(42, 32, 'Kopi Susu Gula Aren', 13000, 2),
(43, 33, 'Chicken Ricebowl', 15000, 1),
(44, 34, 'Roti Kebakaran', 10000, 1),
(45, 38, 'Mie Kuah Jadoel', 9000, 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`orders_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`orders_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
