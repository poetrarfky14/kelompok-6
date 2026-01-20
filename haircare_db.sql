-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 03:23 AM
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
-- Database: `haircare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `capster_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` varchar(10) NOT NULL,
  `layanan` varchar(100) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `status` enum('pending','selesai','dibatalkan') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `capster_id`, `nama`, `tanggal`, `jam`, `layanan`, `keluhan`, `status`) VALUES
(1, 1, 1, 'Muhammad rafi', '2026-01-21', '09:00', 'Haircut Regular', 'taper fade', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `capsters`
--

CREATE TABLE `capsters` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `keahlian` varchar(100) NOT NULL,
  `bio` text NOT NULL,
  `pengalaman` int(11) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `jadwal` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `capsters`
--

INSERT INTO `capsters` (`id`, `nama`, `keahlian`, `bio`, `pengalaman`, `rating`, `foto`, `jadwal`, `created_at`) VALUES
(1, 'Bahlil', 'Specialist Fade & Undercut', 'Expert dalam teknik fade modern dan styling klasik. Telah menangani lebih dari 5000+ pelanggan dengan tingkat kepuasan tinggi.', 8, 4.9, 'images.jpeg', 'Senin - Jumat, 09:00 - 21:00', '2026-01-19 07:36:25'),
(2, 'Zulkifi Has', 'Master Classic Haircut', 'Ahli dalam gaya rambut klasik dan modern. Berpengalaman di berbagai barbershop internasional di Singapura dan Malaysia.', 12, 5.0, 'images (1).jpeg', 'Selasa - Sabtu, 10:00 - 20:00', '2026-01-19 07:36:25'),
(5, 'Uya Kuya', 'Low Fade & Coloring Hair', 'Menyala Rambutkuu', 1, 4.0, 'images (2).jpeg', 'Selasa - Sabtu, 10:00 - 20:00', '2026-01-19 11:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `nama_pembeli`, `email`, `telepon`, `alamat`, `metode_pembayaran`, `total_harga`, `status`, `created_at`) VALUES
(5, 1, 'andi', 'andi@gmail.com', '08253542567', 'phg', 'COD', 20000, 'pending', '2026-01-19 07:57:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `nama_produk`, `harga`, `qty`, `subtotal`) VALUES
(6, 5, 12, 'hair tonic', 20000, 1, 20000);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `rating` float DEFAULT 5,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama`, `harga`, `stok`, `deskripsi`, `gambar`, `rating`, `created_at`) VALUES
(13, 'Hair Tonic Premium', 150, 20, 'CAVE Hair Tonic \r\n\r\nmemiliki manfaat utama:\r\n\r\n\r\n\r\nMenutrisi rambut sehabis keramas, memperkuat akar rambut agar tidak mudah rontok, dan menjaga kelembaban rambut sehingga tidak cepat kering dan rusak.  CAVE Hair Tonic mengoptimalkan cara kerja CAVE Hair shampoo untuk memperkuat dan menyuburkan rambut dengan lebih efektif. \r\n\r\n\r\n\r\nIngredients:\r\n\r\nKandungan utama dalam CAVE Hair Shampoo: Biotin & Candlenut oil\r\n\r\n\r\n\r\nPeran penting biotin untuk merangsang pertumbuhan rambut baru, menutrisi rambut dan mencegah kerontokan. Minyak kemiri berfungsi memperkuat akar rambut, membuatnya lebih tebal dan bervolume. \r\n\r\nSangat direkomendasikan untuk digunakan secara bersamaan dengan CAVE Hair Shampoo untuk hasil yang lebih optimal\r\n\r\n\r\n\r\nCara pakai CAVE Hair Tonic:\r\n\r\nUntuk hasil maksimal, gunakan setelah keramas dengan CAVE Hair Shampoo. Setelah rambut setengah kering, semprotkan hair tonic secukupnya di kulit kepala hingga merata. Pijat kulit kepala secara lembut untuk mengoptimalkan penyerapan hair tonic. Biarkan hair tonic menyerap pada kulit kepala dan tidak perlu dibilas. Gunakan hair tonic 2-3 kali seminggu.\r\n\r\n\r\n\r\nVolume:\r\n\r\n150 ml\r\n\r\nTelah LULUS BPOM: NA 18211000018 ', 'id-11134207-7rbk3-m7tlhvugkexu36@resize_w900_nl.webp', 5, '2026-01-19 11:22:18'),
(14, 'Vitamin Hair Oil', 120, 20, 'OFFICIAL RESELLER\r\n\r\n100% ORIGINAL \r\n\r\n\r\n\r\nHair Oil Original - New Formula:\r\n\r\n\r\n\r\nKey ingredients: ApiscalpTM & Vitamin E\r\n\r\nHair oil menggunakan formula yang dibuat dengan bahan-bahan natural dan kompleks terpilih untuk membuat rambut sehat, bebas dari rontok dan ketombe. Formula ini dilengkapi ApiscalpTM dan Vitamin E yang dapat mengurangi masalah rambut secara lebih efektif, menguatkan kulit kepala & batang rambut. Formula baru didukung juga dengan rosemary essential oil, lavender essential oil, virgin coconut oil, and castor oil untuk menjaga kesehatan rambut.\r\n\r\nManfaat:\r\n\r\n1. Membantu menyehatkan kulit kepala.\r\n\r\n2. Memperkuat akar rambut.\r\n\r\n3. Mengurangi kerontokan terutama kebotakan dini.\r\n\r\n4. Membantu menumbuhkan dan menebalkan rambut.\r\n\r\n5. Mengurangi ketombe.\r\n\r\n6. Menghaluskan dan memperbaiki rambut rusak.\r\n\r\n7. Menyehatkan helaian rambut.\r\n\r\n\r\n\r\nMenggunakan bahan alami & organik. BPOM certified. Aman digunakan ibu hamil dan ibu menyusui.\r\n\r\nIsi: 60ml\r\n\r\n\r\n\r\nPAO: Baik digunakan 12 bulan setelah botol dibuka\r\n\r\nNA18231001705\r\n\r\n\r\n\r\nCara Penggunaan:\r\n\r\nDalam keadaan rambut kering, tap hair oil di akar rambut lalu ratakan ke seluruh kulit kepala hingga ujung rambut, diamkan selama minimal 30 menit dan maksimal 10 jam sebelum keramas, bilas dengan air dan shampoo.\r\n\r\n', 'id-11134207-7rbk4-majdmz6uq6s93f.webp', 5, '2026-01-19 11:25:16'),
(15, 'Hair Mask Intensive', 180, 20, 'Lab On Hair - Hair Mask\r\n\r\n\r\n\r\nExp : 2027-2028\r\n\r\n\r\n\r\nBPOM: NA11231000352\r\n\r\nNetto: 250 gr\r\n\r\n\r\n\r\nLab on Hair Hair Mask mengandung bahan seperti Keratin untuk membuat rambut tampak sehat berkilau dan mencegah rambut kusut bercabang. Argan Oil dapat membantu untuk memperbaiki kelembaban rambut. Shea Butter untuk menutrisi dan merawat kondisi rambut. Sedangkan, Jojoba Seed Oil untuk menjaga kesehatan rambut. Diformulasikan sebagai solusi untuk mencegah rambut kusut dan bercabang.\r\n\r\n\r\n\r\nMANFAAT\r\n\r\n- Membuat rambut tampak sehat berkilau\r\n\r\n- Merawat kondisi rambut\r\n\r\n- Mencegah rambut kusut dan bercabang\r\n\r\n\r\n\r\nCARA PENGGUNAAN\r\n\r\nGunakan 2-3 kali seminggu setelah keramas, dengan fokus pada helai rambut. Tutup dengan handuk basah atau tanpa penutup. Biarkan meresap sepenuhnya selama 15 hingga 20 menit dan bilas.\r\n\r\n\r\n\r\nHERO INGREDIENTS \r\n\r\n1. Keratin\r\n\r\n- Membuat rambut tampak sehat berkilau\r\n\r\n- Mencegah rambut kusut bercabang\r\n\r\n\r\n\r\n2. Argan Oil\r\n\r\n- Memperbaiki kelembaban rambut\r\n\r\n\r\n\r\n3. Shea Butter\r\n\r\n- Menutrisi rambut\r\n\r\n- Merawat kondisi rambut\r\n\r\n\r\n\r\n4. Jojoba Seed Oil\r\n\r\n- Menjaga kesehatan rambut\r\n\r\n\r\n\r\n\r\n\r\nINGREDIENTS\r\n\r\nAqua, cetearyl alcohol, cetyl alcohol, steartrimonium chloride, C11-13 isoparaffin, behenamidopropyl dimethylamine, dimethicone, amodimethicone, bis-aminopropyl dimethicone, parfum, cyclopentasiloxane, alcohol, dimethiconol, PEG-20 stearate, hydroxyethylcellulose, linoleamidopropyl PG-dimonium chloride phosphate dimethicone, benzyl alcohol, phenoxyethanol, lysine thiazolidine carboxylate, trideceth-12, polylysine, lactic acid, cetrimonium chloride, benzoic acid, sodium benzoate, sorbic acid, butyrospermum parkii (shea) butter, sodium hyaluronate, tocopherol, ceramide NP, butylene glycol, cocodimoniumhydroxypropyl hydrolyzed keratin, rosmarinus officinalis (rosemary) leaf extract, hydrolyzed wheat protein, argania spinosa kernel oil, simmondsia chinensis (jojoba) seed oil, artemisia annua extract, myrothamnus flabellifolia leaf extract, polygonum multiflorum extract, hypericum perforatum extract, dehydroacetic acid, potassium sorbate, glycerin.', 'id-11134207-7ra0o-mbe8gocrxhw6c5@resize_w900_nl.webp', 5, '2026-01-19 11:27:43'),
(16, 'Hair Sea Salt Spray', 95, 60, '\r\n\r\n\r\n\r\nProduct Description:\r\n\r\n\r\n\r\nCreate voluminous tussled styles similar to how you would look like at the beach! \'Formulated with naturally-derived dry powder hair styling ingredients and sea minerals\r\n\r\n\r\n\r\n\'\r\n\r\n\r\n\r\n\'Formulated with mineral ingredients derived from seawater (SEA SALT, SEA SILT EXTRACT)\r\n\r\n\r\n\r\n\'Easily create styles with volume and rough movement that look like you have just been swimming in the sea. \r\n\r\n\r\n\r\nFormulated with mineral ingredients derived from sea water.\r\n\r\n\r\n\r\nProduct Usage:\r\n\r\n\r\n\r\n1) Spray an appropriate amount (around 10-15 pushes) on the entire hair.\r\n\r\n\r\n\r\n2)Spread by hand and style hair form.\r\n\r\n\r\n\r\n3)Blow-dry to increase hair volume\r\n\r\n\r\n\r\nDo not brush or comb dry hair after styling as white specks may occur.\r\n\r\n\r\n\r\nProduct Warning:\r\n\r\n\r\n\r\n● Stop using if irritation occurs. \r\n\r\n\r\n\r\n●Do not spray into eyes. In case of contact with eyes, immediately wash with water.\r\n\r\n\r\n\r\n● Keep out of reach of children.', 'id-11134207-7r98w-lymhsp5memeg93resize_w900_nl.webp', 5, '2026-01-19 11:40:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@haircare.com', '$2y$10$kJMYhqv3mQOUFcpc.v9DueeavkCtEi4g2omjK04Bfict0vOndy2dK', 'admin'),
(2, 'user', 'user@haircare.com', '$2y$10$KT/LBfrD5yT5/Y9TX4QUa.JG7I1Yd3yeyo.id8uLeQc4abAt9EzIi', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `capster_id` (`capster_id`);

--
-- Indexes for table `capsters`
--
ALTER TABLE `capsters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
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
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `capsters`
--
ALTER TABLE `capsters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
