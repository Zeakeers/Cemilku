-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2022 at 09:30 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wengsite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `email` varchar(225) NOT NULL,
  `nama_user` varchar(225) NOT NULL,
  `telpon` varchar(20) DEFAULT NULL,
  `password` varchar(50) NOT NULL,
  `alamat` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`email`, `nama_user`, `telpon`, `password`, `alamat`) VALUES
('ahmadzaqi@gmail.com', 'jaki', '085454', '12345', 'pwdwdwda');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id_cart` int(100) NOT NULL,
  `id_users` int(100) NOT NULL,
  `id_products` int(100) NOT NULL,
  `name_products` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id_cart`, `id_users`, `id_products`, `name_products`, `price`, `quantity`, `image`) VALUES
(91, 4, 3, 'Keripik Singkong (Original)', 20000, 1, 'produk2.png'),
(92, 4, 1, 'keripik singkong (pedas)', 20000, 1, 'singkong.jpg'),
(124, 8, 3, 'Keripik Singkong (Original)', 20000, 3, 'produk2.png');

-- --------------------------------------------------------

--
-- Table structure for table `detail_orders`
--

CREATE TABLE `detail_orders` (
  `quantity` int(225) DEFAULT NULL,
  `sub_total` int(10) DEFAULT NULL,
  `id_products` int(100) DEFAULT NULL,
  `id_orders` int(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_orders`
--

INSERT INTO `detail_orders` (`quantity`, `sub_total`, `id_products`, `id_orders`) VALUES
(1, 20000, 3, 88),
(1, 20000, 3, 88),
(1, 20000, 3, 90),
(1, 20000, 1, 90),
(1, 20000, 3, 91),
(1, 20000, 1, 91),
(1, 20000, 3, 92),
(1, 20000, 1, 92),
(1, 15000, 2, 92),
(1, 20000, 3, 93),
(1, 20000, 1, 93),
(1, 20000, 3, 94),
(1, 20000, 1, 94),
(1, 15000, 2, 95),
(1, 20000, 3, 95),
(3, 0, 3, 96),
(1, 0, 3, 97),
(1, 0, 1, 97),
(2, 20000, 3, 98),
(3, 20000, 1, 98),
(1, 0, 3, 99),
(1, 0, 1, 99),
(1, 0, 3, 100),
(1, 0, 3, 101),
(1, 0, 1, 101);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id_orders` int(100) NOT NULL,
  `nama_user` varchar(225) NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(225) NOT NULL,
  `method` varchar(50) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `id_users` int(100) NOT NULL,
  `total_products` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id_orders`, `nama_user`, `number`, `email`, `address`, `method`, `total_price`, `placed_on`, `payment_status`, `id_users`, `total_products`) VALUES
(78, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 60000, '2022-12-20', 'diproses', 4, 'Keripik Singkong (Original) (20000 x 1) </br> keripik singkong (pedas) (20000 x 1) - rempeyek udang (20000 x 1) - '),
(79, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'pre order', 60000, '2022-12-20', 'pending', 4, 'Keripik Singkong (Original) (20000 x 1) - keripik singkong (pedas) (20000 x 1) - rempeyek udang (20000 x 1) - '),
(80, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'pre order', 60000, '2022-12-20', 'pending', 4, 'Keripik Singkong (Original) (20000 x 1) - keripik singkong (pedas) (20000 x 1) - rempeyek udang (20000 x 1) - '),
(81, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-21', 'pending', 5, 'keripik singkong (pedas) (20000 x 1) - Keripik Singkong (Original) (20000 x 1) - '),
(82, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-21', 'pending', 5, 'keripik singkong (pedas) (20000 x 1) - Keripik Singkong (Original) (20000 x 1) - '),
(83, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-21', 'pending', 5, 'keripik singkong (pedas) (20000 x 1) - Keripik Singkong (Original) (20000 x 1) - '),
(84, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 95000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 2) </br> Keripik Pisang (original) (15000 x 1) </br> keripik singkong (pedas) (20000 x 2) </br> '),
(85, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 95000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 2) </br> Keripik Pisang (original) (15000 x 1) </br> keripik singkong (pedas) (20000 x 2) </br> '),
(86, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 95000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 2) </br> Keripik Pisang (original) (15000 x 1) </br> keripik singkong (pedas) (20000 x 2) </br> '),
(87, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 40000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 1) </br> keripik singkong (pedas) (20000 x 1) </br> '),
(88, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 40000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 1) </br> keripik singkong (pedas) (20000 x 1) </br> '),
(89, 'adi', '0895434322', 'dadi66033@gmail.com', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353', 'cash on delivery', 40000, '2022-12-22', 'pending', 4, 'Keripik Singkong (Original) (20000 x 1) </br> keripik singkong (pedas) (20000 x 1) </br> '),
(90, 'haha', '25312783', 'haha@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 40000, '2022-12-23', 'pending', 7, 'Keripik Singkong (Original) (20000 x 1) </br> keripik singkong (pedas) (20000 x 1) </br> '),
(91, 'haha', '25312783', 'haha@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 40000, '2022-12-23', 'pending', 7, '</br>Keripik Singkong (Original) (20000 x 1) </br> </br>keripik singkong (pedas) (20000 x 1) </br> '),
(92, 'haha', '25312783', 'haha@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 55000, '2022-12-23', 'pending', 7, '</br>Keripik Singkong (Original) (20000 x 1) </br> </br>keripik singkong (pedas) (20000 x 1) </br> </br>Keripik Pisang (original) (15000 x 1) </br> '),
(93, 'haha', '25312783', 'haha@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 40000, '2022-12-23', 'pending', 7, '</br>Keripik Singkong (Original) (20000 x 1) </n> </br>keripik singkong (pedas) (20000 x 1) </n> '),
(94, 'Revansa', '612176253', 'Revansa@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 40000, '2022-12-23', 'pending', 8, '</br>Keripik Singkong (Original) (20000 x 1) </n> </br>keripik singkong (pedas) (20000 x 1) </n> '),
(95, 'Revansa', '612176253', 'Revansa@gmail.com', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419', 'cash on delivery', 50000, '2022-12-23', 'diproses', 8, '</br>Keripik Pisang (original) (15000 x 2) </n> </br>Keripik Singkong (Original) (20000 x 1) </n> '),
(96, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-29', 'pending', 5, '</br>keripik singkong (pedas) (20000 x 1) </n> </br>Keripik Singkong (Original) (20000 x 1) </n> '),
(97, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-29', 'pending', 5, '</br>Keripik Singkong (Original) (20000 x 1) </n> </br>keripik singkong (pedas) (20000 x 1) </n> '),
(98, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 100000, '2022-12-29', 'pending', 5, '</br>Keripik Singkong (Original) (20000 x 2) </n> </br>keripik singkong (pedas) (20000 x 3) </n> '),
(99, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-29', 'pending', 5, '</br>Keripik Singkong (Original) (20000 x 1) </n> </br>keripik singkong (pedas) (20000 x 1) </n> '),
(100, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 20000, '2022-12-29', 'pending', 5, '</br>Keripik Singkong (Original) (20000 x 1) </n> '),
(101, 'ade', '3342324', 'revansaade@gmail.com', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563', 'cash on delivery', 40000, '2022-12-29', 'diproses', 5, '</br>Keripik Singkong (Original) (20000 x 1) </n> </br>keripik singkong (pedas) (20000 x 1) </n> ');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id_products` int(100) NOT NULL,
  `name_products` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `Deskripsi` text NOT NULL,
  `image` text DEFAULT NULL,
  `email` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id_products`, `name_products`, `category`, `price`, `Deskripsi`, `image`, `email`) VALUES
(1, 'keripik singkong (pedas)', 'keripik singkong', 20000, 'mantap enak dan bergiji', 'singkong.jpg', 'ahmadzaqi@gmail.com'),
(2, 'Keripik Pisang (original)', 'keripik pisang', 15000, 'Keripik pisang adalah makanan yang terbuat dari pisang yang diiris tipis kemudian digoreng dengan menggunakan tepung yang telah dibumbui. Biasanya rasanya adalah asin dengan aroma bawang yang gurih Makanan ini tersebar hampir merata di seluruh Indonesia, khususnya di Pulau Jawa dan Sumatra.', 'keripik-pisang1.jpg', 'ahmadzaqi@gmail.com'),
(3, 'Keripik Singkong (Original)', 'keripik singkong', 20000, 'Keripik singkong adalah salah satu jenis makanan ringan yang banyak disukai oleh konsumen. Harganya yang murah dan rasanya yang renyah membuat banyak orang menjadikannya sebagai alternatif ketika waktu santai bersama keluarga atau rekan-rekan. Seiring dengan banyaknya permintaan konsumen, maka keripik singkong mulai tersedia berbagai rasa.', 'produk2.png', 'ahmadzaqi@gmail.com'),
(4, 'rempeyek udang', 'rempeyek', 20000, 'terbuat dari udang pilihan yang masih fresh yang baru ditangkap dari laut', 'udang.jpg', 'ahmadzaqi@gmail.com'),
(5, 'keripik tempe (original)', 'keripik tempe ', 20000, 'Keripik tempe adalah salah satu jenis olahan makanan dari bahan tempe kedelai yang digoreng tipis dan dicampur dengan bumbu rempah serta bahan bahan lainnya. ', 'produk-4.jpg', 'ahmadzaqi@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int(100) NOT NULL,
  `nama_user` varchar(225) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `nama_user`, `email`, `number`, `password`, `address`) VALUES
(1, 'zaqi', 'ahmad@gmail.com', '2333', '123', 'kefef'),
(4, 'adi', 'dadi66033@gmail.com', '0895434322', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'jl. soetoyo, girirejo, Loceret, Nganjuk - 434353'),
(5, 'ade', 'revansaade@gmail.com', '3342324', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'jl. soetoyo No. 13, kramat, Nganjuk, Nganjuk - 644563'),
(6, 'adeku', 'aderev123@gmail.com', '08554654512', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'nin aja dulu, keramat, Nganjuk, Nganjuk - 648512'),
(7, 'haha', 'haha@gmail.com', '25312783', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419'),
(8, 'Revansa', 'Revansa@gmail.com', '612176253', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'jln wilis III no 67, Kramat, Nganjuk, Nganjuk - 64419');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id_cart`),
  ADD KEY `id_users` (`id_users`),
  ADD KEY `id_products` (`id_products`);

--
-- Indexes for table `detail_orders`
--
ALTER TABLE `detail_orders`
  ADD KEY `id_products` (`id_products`,`id_orders`),
  ADD KEY `id_orders` (`id_orders`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_orders`),
  ADD KEY `id_users` (`id_users`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id_products`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id_cart` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_orders` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id_products` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`);

--
-- Constraints for table `detail_orders`
--
ALTER TABLE `detail_orders`
  ADD CONSTRAINT `detail_orders_ibfk_1` FOREIGN KEY (`id_orders`) REFERENCES `orders` (`id_orders`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_orders_ibfk_2` FOREIGN KEY (`id_products`) REFERENCES `products` (`id_products`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`email`) REFERENCES `admin` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
