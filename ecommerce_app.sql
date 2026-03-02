-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2026 at 12:08 AM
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
-- Database: `ecommerce_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `delivery_address` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `delivery_address`, `total_price`, `order_date`) VALUES
(1, 'Peter Beausejour', 'beausejourpeter@gmail.com', 'Delmas 60 rue emeric', 90.00, '2026-03-01 21:17:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `unit_price`) VALUES
(1, 1, 11, 'Ceinture Classique Luxe', 2, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`) VALUES
(1, 'Ombre Nomade', 145.00, 'Parfum intense et sophistiqué aux notes boisées et ambrées. Idéal pour les occasions spéciales et les personnalités affirmées.', '012xbbqtxe.webp'),
(2, 'imagination', 130.00, 'Fragrance fraîche et lumineuse aux accents d’agrumes et de thé noir. Parfait pour un usage quotidien élégant.', 'imagination.JPG'),
(3, 'Stallion 53', 89.99, 'Parfum masculin puissant aux notes épicées et cuirées. Conçu pour laisser une empreinte mémorable.', 'stallion53.jpg'),
(4, 'Versace The Dreamer', 95.00, 'Eau de toilette iconique aux notes florales et orientales. Un classique intemporel pour homme moderne.', 'versace.jpg'),
(5, 'Soulier Stacy Adams', 120.00, 'Soulier habillé en cuir raffiné avec finition élégante. Idéal pour événements formels et réunions professionnelles.', 'stacyadams.jpg'),
(6, 'Le Milano Aldo', 110.00, 'Chaussure habillée moderne au design italien épuré. Confortable et parfaite pour un style business chic.', 'aldo.jpg'),
(7, 'Nike Air Force One', 135.00, 'Tennis iconique au design intemporel. Confort optimal et style urbain polyvalent.', 'airforce.jpg'),
(8, 'Adidas New Balance Edition', 125.00, 'Chaussure sportive alliant confort et performance. Adaptée à la marche et au style casual.', 'new-balance-m990gl5-1_1200x1200.webp'),
(9, 'Montre Executive Black', 150.00, 'Montre élégante avec bracelet en acier noir. Parfaite pour compléter un look professionnel.', 'images.jfif'),
(10, 'Sac Premium Leather', 180.00, 'Sac en cuir véritable avec compartiments multiples. Idéal pour travail et déplacements.', 'images1.jpg'),
(11, 'Ceinture Classique Luxe', 45.00, 'Ceinture en cuir véritable avec boucle métallique résistante. Élément indispensable pour tenue formelle.', 'Ceinture.jpg');

--
-- Indexes for dumped tables
--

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
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
