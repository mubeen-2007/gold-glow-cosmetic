-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2025 at 12:30 AM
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
-- Database: `jenny_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `password`) VALUES
(6, 'Muhammad Mubeen', 'mubeen_admin', 'admin123'),
(8, 'Muhammad Mubeen', 'admin123', '3a431f5c31163237255be1e937bf8dbddc556a86'),
(9, 'admin', 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `product_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `product_count`) VALUES
(1, 'Cosmetic', 7),
(2, 'Jewellery', 6);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `work_phone` varchar(20) DEFAULT NULL,
  `cell_phone` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `address`, `work_phone`, `cell_phone`, `dob`, `category`, `remarks`, `created_at`) VALUES
(13, 'Muhammad Anees', 'anees@gmail.com', 'Metro star gate', '03223674281', '999999999', '2025-07-01', 'Cosmetic', 'thank you for your time', '2025-06-30 22:08:18'),
(14, 'Ayesha Khan', 'ayesha.khan@gmail.com', 'House 12, Gulshan-e-Iqbal, Karachi', '021-1234567', '0300-1234567', '1995-05-12', 'Cosmetic', 'Frequent buyer', '2025-07-01 21:46:10'),
(15, 'Bilal Ahmed', 'bilal.ahmed@yahoo.com', 'Flat 5, PECHS Block 2, Karachi', '021-2345678', '0321-2345678', '1990-08-22', 'Cosmetic', 'Loyal customer', '2025-07-01 21:47:50'),
(16, 'Saima Tariq', 'saima.tariq@gmail.com', 'House 77, DHA Phase 6, Lahore', '021-3456789', '0333-3456789', '1987-03-30', 'Cosmetic', '30/03/1987 client', '2025-07-01 21:49:30'),
(17, 'Asad Mehmood', 'asad.mehmood@hotmail.com', '10th Street, Satellite Town, Rawalpindi	', '021-4567890', '0345-4567890', '1992-10-10', 'Jewellery', 'Prefers home delivery', '2025-07-01 21:51:18'),
(18, 'Sarah Malik', 'sarah.malik@gmail.com', 'House 5, Model Town, Lahore', '021-5678901', '0302-5678901', '1984-02-14', 'Jewellery', 'Makeup lover', '2025-07-01 21:53:26'),
(19, 'Imran Qureshi	', 'imran.q@gmail.com', 'Block C, North Nazimabad, Karachi', '021-6789012', '0303-6789012	', '1985-01-01', 'Jewellery', 'Buys monthly', '2025-07-01 21:54:58'),
(20, 'Fatima Raza', 'fatima.raza@yahoo.com', 'Street 8, University Town, Peshawar', '021-7890123', '0312-7890123	', '1991-07-25', 'Cosmetic', 'Cosmetic	Special discounts', '2025-07-01 22:14:00'),
(21, 'Hamza Siddiqui', 'hamza.sid@hotmail.com', 'House 20, F-10 Markaz, Islamabad', '021-8901234', '0301-8901234', '1993-11-18', 'Jewellery', 'Bulk orders', '2025-07-01 22:15:33'),
(22, 'Rabia Javed', 'rabia.javed@gmail.com', 'Street 3, Askari Colony, Multan', '021-9012345', '0346-9012345', '1998-09-05', 'Cosmetic', 'Loyal repeat buyer', '2025-07-01 22:17:06'),
(23, 'Kamran Sheikh', 'kamran.sheikh@gmail.com', 'Gulberg II, Main Blvd, Lahore	', '021-0123456', '0315-0123456', '1994-12-28', 'Cosmetic', 'Prefers online pay', '2025-07-01 22:18:27');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_date`) VALUES
(10, 13, '2025-06-30 22:08:18'),
(11, 14, '2025-07-01 21:46:11'),
(12, 15, '2025-07-01 21:47:50'),
(13, 16, '2025-07-01 21:49:30'),
(14, 17, '2025-07-01 21:51:18'),
(15, 18, '2025-07-01 21:53:26'),
(16, 19, '2025-07-01 21:54:58'),
(17, 20, '2025-07-01 22:14:00'),
(18, 21, '2025-07-01 22:15:33'),
(19, 22, '2025-07-01 22:17:06'),
(20, 23, '2025-07-01 22:18:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(13, 10, 12, 20),
(14, 10, 13, 1),
(15, 11, 12, 150),
(16, 12, 13, 132),
(17, 13, 15, 110),
(18, 14, 14, 95),
(19, 15, 16, 84),
(20, 16, 17, 80),
(21, 17, 18, 60),
(22, 18, 19, 54),
(23, 19, 20, 50),
(24, 20, 21, 45);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category_id`) VALUES
(12, 'Sweet Touch London Matte Lipstick', 'Sweet Touch London Lipstick in a captivating shade. Its rich, creamy formula glides on smoothly for comfortable wear all day.', 222.00, 'lipstick1.png', 1),
(13, 'Colorist 7 Day Gel Shine Nail Paint ', 'Enjoy long-lasting wear without chipping for up to seven days.', 350.00, 'paint1.png', 1),
(14, 'Sterling Silver Adjustable Zircon Diamond Ring', 'Its exquisite brilliance offers the captivating sparkle of a diamond, and its adjustable design ensures a perfect fit for any occasion.', 1999999.00, '12.png', 2),
(15, 'LAMEL GLOW Highlighter', 'Achieve a radiant, luminous glow with LAMEL GLOW Highlighter, designed to illuminate your best features.', 550.00, 'high1.png', 1),
(16, 'Gold Plated Chain Necklace', 'This elegant gold-plated chain features a unique, symbolic accent, adding a touch of auspicious beauty to any ensemble. Perfect for daily wear or as a cherished gift, it offers both classic style and subtle charm.', 50000.00, '3.png', 2),
(17, 'Emerald Green Kundan Style Necklace Set', 'Elevate your traditional look with this exquisite Kundan-style necklace and earring set in striking emerald green. Intricate detailing and rich colors make it perfect for festive occasions.', 20099.00, 'emrld.png', 2),
(18, 'Facial Whitening Scrub', 'Skin lightening scrub foam effectively lifts away impurities and surface cells to help reduce surface melanin build-up and leaves skin looking more radiant & brighter.', 895.00, 'Scrub.png', 1),
(19, 'Golden Star Pendant', 'This Golden Star Pendant is a beautiful piece of jewelry made of yellow gold and decorated with star-shaped gold charms.', 50000.00, 'star.png', 2),
(20, 'Cle De Peau Radiant Red Lip Gloss 8 Fire Ruby', 'Cle De Peau Radiant Lip Gloss Sheer Colour 8 Fire Ruby\r\n\r\nAchieve sheer luscious vibrant colour with this unique and captivating long lasting lip gloss from Cle De Peau Beaute.', 2500.00, 'gloss.png', 1),
(21, 'Velvet Mat Kajal Eyepencil Color: Eye pencil	', 'Deborah Milano unveils its latest innovation: the Velvet Mat Kajal Pencil with a formula free of ingredients of animal origin that gives an intense and magnetic look.', 2599.00, 'Kajal.png', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
