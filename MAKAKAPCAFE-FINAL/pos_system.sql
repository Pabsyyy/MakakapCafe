-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 04:43 PM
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
-- Database: `pos_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `stock`) VALUES
(1, 'Espresso (Single)', 85.00, 99),
(2, 'Espresso (Double)', 120.00, 100),
(3, 'Americano', 95.00, 100),
(4, 'Cappuccino', 135.00, 100),
(5, 'Café Latte', 145.00, 100),
(6, 'Flat White', 145.00, 100),
(7, 'Macchiato', 135.00, 100),
(8, 'Mocha', 155.00, 100),
(9, 'Cortado', 125.00, 100),
(10, 'Affogato', 165.00, 100),
(11, 'Brewed Coffee (Hot)', 75.00, 99),
(12, 'Brewed Coffee (Iced)', 85.00, 99),
(13, 'Pour-Over Coffee', 125.00, 100),
(14, 'French Press', 135.00, 100),
(15, 'Cold Brew', 105.00, 100),
(16, 'Caramel Latte', 165.00, 100),
(17, 'Vanilla Latte', 165.00, 100),
(18, 'Hazelnut Latte', 165.00, 100),
(19, 'White Mocha', 175.00, 100),
(20, 'Spanish Latte', 175.00, 98),
(21, 'Honey Almond Latte', 185.00, 100),
(22, 'Salted Caramel Mocha', 185.00, 100),
(23, 'Iced Americano', 105.00, 100),
(24, 'Iced Latte', 155.00, 100),
(25, 'Iced Mocha', 165.00, 100),
(26, 'Iced Caramel Macchiato', 165.00, 100),
(27, 'Iced Vanilla Latte', 165.00, 100),
(28, 'Frappé Mocha', 175.00, 100),
(29, 'Frappé Caramel', 175.00, 100),
(30, 'Frappé Vanilla', 175.00, 100),
(31, 'Frappé Matcha', 185.00, 100),
(32, 'Cold Brew with Milk', 125.00, 100),
(33, 'Nitro Cold Brew', 135.00, 100),
(34, 'Matcha Latte (Hot)', 155.00, 100),
(35, 'Matcha Latte (Iced)', 165.00, 93),
(36, 'Chai Latte', 145.00, 100),
(37, 'Hot Chocolate', 125.00, 100),
(38, 'Milk Tea', 125.00, 99),
(39, 'Thai Milk Tea', 135.00, 100),
(40, 'Iced Lemon Tea', 105.00, 100),
(41, 'Fruit Tea (Peach)', 125.00, 100),
(42, 'Fruit Tea (Lychee)', 125.00, 100),
(43, 'Fruit Tea (Mango)', 125.00, 100),
(44, 'Smoothie (Strawberry)', 155.00, 100),
(45, 'Smoothie (Mango)', 155.00, 100),
(46, 'Smoothie (Banana)', 155.00, 100),
(47, 'Fresh Orange Juice', 135.00, 100),
(48, 'Fresh Apple Juice', 135.00, 100),
(49, 'Croissant (Butter)', 65.00, 49),
(50, 'Croissant (Chocolate)', 75.00, 50),
(51, 'Croissant (Ham & Cheese)', 95.00, 50),
(52, 'Muffin (Blueberry)', 55.00, 50),
(53, 'Muffin (Chocolate)', 55.00, 50),
(54, 'Muffin (Banana)', 55.00, 50),
(55, 'Donut', 45.00, 50),
(56, 'Chocolate Chip Cookie', 35.00, 50),
(57, 'Oatmeal Raisin Cookie', 35.00, 50),
(58, 'Brownie', 65.00, 46),
(59, 'Cinnamon Roll', 75.00, 50),
(60, 'Bagel (Plain)', 45.00, 48),
(61, 'Bagel with Cream Cheese', 75.00, 49),
(62, 'Bagel with Smoked Salmon', 115.00, 50),
(63, 'BLT Sandwich', 125.00, 30),
(64, 'Chicken Panini', 135.00, 30),
(65, 'Avocado Toast', 105.00, 30),
(66, 'Garlic Bread', 65.00, 30),
(67, 'Cheese Toast', 55.00, 30),
(68, 'Cheesecake (Classic)', 95.00, 20),
(69, 'Cheesecake (Blueberry)', 105.00, 20),
(70, 'Cheesecake (Oreo)', 105.00, 19),
(71, 'Tiramisu', 115.00, 100),
(72, 'Chocolate Cake', 95.00, 20),
(73, 'Carrot Cake', 95.00, 20),
(74, 'Vanilla Cupcake', 65.00, 30),
(75, 'Chocolate Cupcake', 65.00, 30),
(76, 'Chocolate Pudding', 55.00, 30),
(77, 'Vanilla Mousse', 65.00, 30);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `order_number`, `total`, `payment_method`, `payment_amount`, `change_amount`, `created_at`) VALUES
(1, 'ORD-20251113-9523', 495.00, 'Cash', 500.00, 5.00, '2025-11-13 13:13:53'),
(2, 'ORD-20251113-1562', 415.00, 'Cash', 450.00, 35.00, '2025-11-13 13:17:40'),
(3, 'ORD-20251113-6682', 460.00, 'Cash', 500.00, 40.00, '2025-11-13 13:30:06'),
(4, 'ORD-20251113-3817', 520.00, 'Cash', 1000.00, 480.00, '2025-11-13 13:34:25'),
(5, 'ORD-20251113-0453', 520.00, 'Cash', 700.00, 180.00, '2025-11-13 13:36:39'),
(6, 'ORD-20251113-2929', 535.00, 'Cash', 600.00, 65.00, '2025-11-13 13:48:01'),
(7, 'ORD-20251113-9133', 165.00, 'Card', 200.00, 35.00, '2025-11-13 13:53:16'),
(8, 'ORD-20251117-1686', 75.00, 'Cash', 100.00, 25.00, '2025-11-17 15:22:03'),
(9, 'ORD-20251117-3812', 45.00, 'Cash', 50.00, 5.00, '2025-11-17 15:41:59');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 11, 1, 75.00),
(2, 1, 38, 1, 125.00),
(3, 1, 58, 1, 65.00),
(4, 1, 71, 2, 115.00),
(5, 2, 7, 1, 135.00),
(6, 2, 35, 1, 165.00),
(7, 2, 71, 1, 115.00),
(8, 3, 35, 2, 165.00),
(9, 3, 49, 1, 65.00),
(10, 3, 58, 1, 65.00),
(11, 4, 20, 1, 175.00),
(12, 4, 35, 1, 165.00),
(13, 4, 58, 1, 65.00),
(14, 4, 71, 1, 115.00),
(15, 5, 20, 1, 175.00),
(16, 5, 35, 1, 165.00),
(17, 5, 58, 1, 65.00),
(18, 5, 71, 1, 115.00),
(19, 6, 7, 1, 135.00),
(20, 6, 12, 1, 85.00),
(21, 6, 35, 1, 165.00),
(22, 6, 60, 1, 45.00),
(23, 6, 70, 1, 105.00),
(24, 7, 35, 1, 165.00),
(25, 8, 61, 1, 75.00),
(26, 9, 60, 1, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'cashier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
