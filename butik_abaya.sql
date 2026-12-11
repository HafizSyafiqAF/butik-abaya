-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 06:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `butik_abaya`
--

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `channel` enum('website','whatsapp','instagram') DEFAULT 'website',
  `message` text NOT NULL,
  `bot_reply` text DEFAULT NULL,
  `status` enum('new','replied') DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `replied_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `user_id`, `name`, `email`, `channel`, `message`, `bot_reply`, `status`, `created_at`, `replied_at`) VALUES
(1, 0, 'Guest', NULL, 'website', 'halo ka aku mau tanya', 'Halo Kak! Selamat datang di Butik Abaya. Aku siap membantu Kakak. Ada yang bisa aku bantu terkait abaya (model, bahan, ukuran, cara pakai), cara order di website ini, atau info pengiriman dan pembayaran? Silakan Kakak tanyakan ya.', 'replied', '2025-12-02 08:09:49', '2025-12-02 08:09:51'),
(2, 0, 'Guest', NULL, 'website', 'cara pesennya gimana ya', 'Hai kak, aku bantu jelaskan ya. Untuk pemesanan, kakak bisa lihat katalog abaya kami di halaman \"Katalog\" website.\n\nSetelah menemukan abaya yang disukai, klik \"Lihat Detail\" untuk melihat deskripsi produk, lalu klik tombol \"Pesan via WhatsApp\" untuk langsung terhubung dengan admin kami. Atau, kakak juga bisa chat admin kami langsung melalui tombol WhatsApp yang ada di website ya.', 'replied', '2025-12-02 08:09:57', '2025-12-02 08:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(50) DEFAULT NULL,
  `status` enum('pending','paid','processing','finished','shipped','cancelled') DEFAULT 'pending',
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `status`, `total`, `created_at`) VALUES
(1, 3, 'ORD-20251202065351-280', 'cancelled', 29999999, '2025-12-02 06:53:51'),
(2, 3, 'ORD-20251202065610-802', 'finished', 350000, '2025-12-02 06:56:10'),
(5, 3, 'ORD-20251202105436-556', 'finished', 800000, '2025-12-02 10:54:36'),
(6, 3, 'ORD-20251202105802-177', 'shipped', 800000, '2025-12-02 10:58:02'),
(7, 3, 'ORD-20251202114327-710', 'processing', 800000, '2025-12-02 11:43:27'),
(8, 3, 'ORD-20251202114411-621', 'paid', 800000, '2025-12-02 11:44:11'),
(9, 9, 'ORD-20251204084300-305', 'finished', 988777, '2025-12-04 07:43:00'),
(10, 9, 'ORD-20251204173949-552', 'finished', 750000, '2025-12-04 16:39:49'),
(11, 9, 'ORD-20251204175253-264', 'cancelled', 500000, '2025-12-04 16:52:53'),
(12, 9, 'ORD-20251204175325-283', 'processing', 650000, '2025-12-04 16:53:25'),
(13, 9, 'ORD-20251204175336-577', 'paid', 700500, '2025-12-04 16:53:36'),
(14, 9, 'ORD-20251204175603-925', 'processing', 800000, '2025-12-04 16:56:03'),
(15, 9, 'ORD-20251204175614-201', 'shipped', 870000, '2025-12-04 16:56:14'),
(16, 9, 'ORD-20251204175628-688', 'shipped', 650000, '2025-12-04 16:56:28'),
(17, 9, 'ORD-20251205082240-648', 'processing', 600000, '2025-12-05 07:22:40'),
(18, 9, 'ORD-20251205100502-364', 'processing', 870000, '2025-12-05 09:05:02'),
(19, 9, 'ORD-20251205101429-843', 'paid', 820000, '2025-12-05 09:14:29'),
(20, 10, 'ORD-20251205161054-415', 'paid', 755000, '2025-12-05 15:10:54');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `custom_size` text DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `size`, `custom_size`, `qty`, `price`) VALUES
(2, 2, 2, 'XL', 'XL', 1, 350000),
(3, 5, 5, 'Custom', 'Custom', 1, 800000),
(4, 6, 5, 'L', 'L', 1, 800000),
(5, 7, 5, 'L', 'L', 1, 800000),
(6, 8, 5, 'S', 'S', 1, 800000),
(7, 9, 9, 'L', 'L', 1, 988777),
(8, 10, 10, 'M', 'M', 1, 750000),
(9, 11, 2, 'S', 'S', 1, 500000),
(10, 12, 11, 'Custom', 'LD: 45 PB: 150 ', 1, 650000),
(11, 13, 12, 'L', 'L', 1, 700500),
(12, 14, 5, 'M', 'M', 1, 800000),
(13, 15, 8, 'S', 'S', 1, 870000),
(14, 16, 11, 'XL', 'XL', 1, 650000),
(15, 17, 13, 'M', 'M', 1, 600000),
(16, 18, 8, 'S', 'S', 1, 870000),
(17, 19, 15, 'S', 'S', 1, 820000),
(18, 20, 14, 'M', 'M', 1, 755000);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `size_option` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `size_option`, `image`, `created_at`) VALUES
(2, 'Abaya Hitam Premium', 'Abaya hitam bahan premium, jatuh dan tidak menerawang. Cocok untuk acara formal maupun harian.', 350000, 'S, M, L, XL', 'batik1.jpg', '2025-12-01 19:22:53'),
(5, 'batik coklat', 'batik coklat keren', 800000, 'S, M, L, XL', '1764620699_blouse semi blazer.jpg', '2025-12-01 20:24:59'),
(8, 'batik putih', 'batik putih keren ', 870000, 'S, M, L, XL', '1764667357_download (5).jpg', '2025-12-02 09:22:37'),
(9, 'batik kuning', 'batik ', 988777, 'S, M, L, XL', '1764667482_KebaYa.jpg', '2025-12-02 09:24:42'),
(10, 'Abaya [New Collection]', 'Abaya premium', 750000, 'S, M, L, XL', '1764917780_abaya koleksi terbaru.jpg', '2025-12-04 10:18:24'),
(11, 'Abaya Pink', 'Abaya premium', 650000, 'S, M, L, XL', '1764866782_abaya pink.jpg', '2025-12-04 16:46:22'),
(12, 'Abaya Biru', 'Abaya premium', 700500, 'S, M, L', '1764866835_abaya.jpg', '2025-12-04 16:47:15'),
(13, 'Abaya Putih', 'Abaya premium', 600000, 'S, M, L, XL', '1764917183_abaya putih.jpg', '2025-12-05 06:46:23'),
(14, 'Set Scarf', 'Scarf premium', 755000, 'S, M, L, XL', '1764917737_set scarf.jpg', '2025-12-05 06:46:59'),
(15, 'Set Khimar', 'Khimar premium', 820000, 'S, M, L, XL', '1764917717_set khimar.jpg', '2025-12-05 06:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `username` varchar(60) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `address`, `postal_code`, `role`, `created_at`) VALUES
(3, 'Daffa Jhon', 'JonBEM', 'daffa@gmail.com', '$2y$10$KrIR/8Bqu81262owDuwEdOsnkhlWjleWPIirW5SL0CgJjdsDtA6e2', NULL, NULL, NULL, 'customer', '2025-11-27 10:32:42'),
(7, 'dodo', 'dodo', 'dodo@gmail.com', '$2y$10$d.tWWxg13JUd6YlPvLfgfuiFH.Xm8x5icHiTBnmtFbmSSBb32sSLu', NULL, NULL, NULL, 'admin', '2025-11-30 07:09:01'),
(8, 'jarijt', 'jarjit', 'jarjit123@gmail.com', '$2y$10$4kxPEHbCN/pVLg8x0Nt9aOXp/0/LYuo9RWWQJzCcV0hHOzgDP9xYG', NULL, NULL, NULL, 'admin', '2025-12-01 19:11:51'),
(9, 'Abcd', 'abcd', 'abcd@gmail.com', '$2y$10$VYQ6PpGmy5B0qJiEnqe.A.ZGSudxwJJUrqsH7U8UnulZ6dElbDWG2', '081234567890', 'Jl. Tamansari', '12345', 'admin', '2025-12-04 07:42:22'),
(10, 'Halo', 'halo123', 'halo@gmail.com', '$2y$10$nu9YcENARXVo.4Tq3wkrqebCtocmAbVo.p2v/BYZvPHpscZImATyW', NULL, NULL, NULL, 'customer', '2025-12-05 15:09:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
