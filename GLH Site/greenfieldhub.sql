-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2026 at 03:51 PM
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
-- Database: `greenfieldhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `orderDate` datetime NOT NULL DEFAULT current_timestamp(),
  `deliveryType` enum('delivery','collect') NOT NULL,
  `userAddress` varchar(255) DEFAULT NULL,
  `timeSlot` varchar(50) DEFAULT NULL,
  `totalPrice` decimal(10,2) NOT NULL,
  `paymentStatus` enum('paid','pending','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productid` int(11) NOT NULL,
  `productName` varchar(255) NOT NULL,
  `productDescription` text NOT NULL,
  `productPrice` decimal(10,2) NOT NULL,
  `stockLevel` int(11) NOT NULL DEFAULT 0,
  `allergenInfo` varchar(255) NOT NULL,
  `ingredientInfo` text NOT NULL,
  `nutritionInfo` text DEFAULT NULL,
  `productImage` varchar(255) NOT NULL DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productid`, `productName`, `productDescription`, `productPrice`, `stockLevel`, `allergenInfo`, `ingredientInfo`, `nutritionInfo`, `productImage`) VALUES
(1, 'Organic Carrots', 'Fresh carrots grown locally', 1.99, 19, 'None', 'Carrot (100%)', 'Energy: 41 kcal per 100g', 'product1.jpg'),
(2, 'Free-Range Eggs (12)', 'Fresh free-range eggs from local hens', 3.50, 45, 'Eggs', 'Eggs (100%)', 'Energy: 155 kcal per 100g', 'product2.jpg'),
(3, 'Organic Whole Milk (1L)', 'Fresh organic whole milk from grass-fed cows', 1.80, 31, 'Milk', 'Whole Milk (100%)', 'Energy: 61 kcal per 100ml', 'product3.jpg'),
(4, 'Sourdough Bread', 'Traditional sourdough bread baked fresh daily', 3.20, 18, 'Gluten (Wheat)', 'Flour, Water, Salt, Natural Yeast', 'Energy: 230 kcal per 100g', 'product4.jpg'),
(5, 'Seasonal Vegetables Box', 'A mixed box of seasonal organic vegetables', 12.00, 25, 'None', 'Variety of seasonal vegetables', 'Energy varies by item', 'product5.jpg'),
(6, 'Strawberry Jam (300g)', 'Homemade jam using locally grown strawberries', 4.00, 16, 'None', 'Strawberries, Sugar, Lemon Juice', 'Energy: 250 kcal per 100g', 'product6.jpg'),
(7, 'Honey (500g)', 'Raw, unfiltered honey from local hives', 6.50, 15, 'None', '100% Raw Honey', 'Energy: 304 kcal per 100g', 'product7.jpg'),
(8, 'Apple Juice (1L)', 'Freshly pressed apple juice with no added sugar', 2.80, 30, 'None', '100% Apples', 'Energy: 46 kcal per 100ml', 'product8.jpg'),
(9, 'Beef Mince (500g)', 'Grass-fed beef mince from local farms', 5.50, 22, 'None', '100% Beef', 'Energy: 250 kcal per 100g', 'product9.jpg'),
(10, 'Pork Sausages (6 pack)', 'Handmade sausages using traditional recipes', 4.80, 28, 'None', 'Pork, Salt, Herbs', 'Energy: 300 kcal per 100g', 'product10.jpg'),
(11, 'Cheddar Cheese (200g)', 'Mature cheddar cheese from local dairy farms', 3.90, 10, 'Milk', 'Cheddar Cheese (Milk)', 'Energy: 402 kcal per 100g', 'product11.jpg'),
(12, 'Tomato Soup (500ml)', 'Homemade tomato soup using fresh local tomatoes', 3.20, 26, 'None', 'Tomatoes, Onion, Garlic, Herbs', 'Energy: 40 kcal per 100g', 'product12.jpg'),
(14, 'test product', 'test description', 0.50, 99, '', '', NULL, 'test.png'),
(15, 'Tester', 'tester', 0.99, 55, 'tester', 'tester', 'tester', 'test.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `userEmail` varchar(255) NOT NULL,
  `userName` varchar(100) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `role` enum('customer','producer') NOT NULL DEFAULT 'customer',
  `dateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `firstName`, `lastName`, `userEmail`, `userName`, `passwordHash`, `role`, `dateCreated`) VALUES
(1, 'jack', 'jack', 'jack@jack.jack', 'jack', '$2y$10$MFRUq6nhCMkelceih.DvKek8rCskG7EOQhh/pNeskqYqu74kLnVSe', 'customer', '2026-03-26 14:16:16'),
(3, 'erik', 'erik', 'erik@erik.erik', 'erik', '$2y$10$SejiFf/CERC4DzUtRgSdWuZ.7OQsGknf2ThVuxAjeD2qaiDesSs7m', 'customer', '2026-03-26 16:12:54'),
(5, 'Admin', 'User', 'admin@example.com', 'admin', '$2y$10$rNrjm4h9JISlnz73rkNHOebUYJZbogrrr6cZGdjLICciaX30l3APa', 'producer', '2026-03-30 10:44:36'),
(6, 'Will', 'Stevie', 'WillStevie@email.com', 'will', '$2y$10$95iQBiXunEex8FwZIo9TF.vpbXd2yZztHxaobmxpGGYH9mP5AYEqe', 'customer', '2026-04-02 10:23:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `fk_orders_user` (`userID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `userEmail` (`userEmail`),
  ADD UNIQUE KEY `userName` (`userName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
