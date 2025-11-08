-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2025 at 06:33 AM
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
-- Database: `order_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `AddCustomer` (IN `customerName` VARCHAR(100), IN `customerEmail` VARCHAR(100), IN `customerAddress` VARCHAR(255), IN `customerContactNo` VARCHAR(15))   BEGIN
    INSERT INTO customers (name, email, address, contact_no)
    VALUES (customerName, customerEmail, customerAddress, customerContactNo);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `view_customers` ()   BEGIN
Select * from customers;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `view_drums` ()   BEGIN
Select * from drums;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `view_flavors` ()   BEGIN
select * from flavors;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `view_flavorss` ()   BEGIN
 SELECT flavor_id, flavor_name, flavor_image FROM flavors;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `view_orders` ()   BEGIN
	select orders.order_id, customers.name, flavors.flavor_name, drums.size, quantity, total_price, deliver_schedule, delivery_place,status  from orders
    join 
    customers on orders.customer_id = customers.customer_id
    join
    flavors on orders.flavor_id = flavors.flavor_id
    join
    drums on orders.drum_id = drums.drum_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `date_registered` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `username`, `password`, `email`, `address`, `contact_no`, `date_registered`) VALUES
(41, 'Joemar', 'joemar123', 'joemar123', 'joemar@gmail.com', 'bangbang', '09123456789', '2025-05-04 00:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `drums`
--

CREATE TABLE `drums` (
  `drum_id` int(11) NOT NULL,
  `size` enum('small','medium','large') NOT NULL,
  `price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drums`
--

INSERT INTO `drums` (`drum_id`, `size`, `price`) VALUES
(11, 'large', 3000),
(12, 'small', 2000),
(13, 'medium', 2500);

-- --------------------------------------------------------

--
-- Table structure for table `flavors`
--

CREATE TABLE `flavors` (
  `flavor_id` int(11) NOT NULL,
  `flavor_name` varchar(45) DEFAULT NULL,
  `flavor_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flavors`
--

INSERT INTO `flavors` (`flavor_id`, `flavor_name`, `flavor_image`) VALUES
(2, 'Mango', NULL),
(8, 'choco', NULL),
(9, 'ube', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `flavor_id` int(11) NOT NULL,
  `drum_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` double NOT NULL,
  `tax_amount` decimal(10,2) DEFAULT NULL,
  `deliver_schedule` datetime NOT NULL,
  `delivery_place` varchar(45) NOT NULL,
  `status` enum('pending','preparing','preparing','out for delivery','delivered','cancelled','out for delivery') NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `flavor_id`, `drum_id`, `quantity`, `total_price`, `tax_amount`, `deliver_schedule`, `delivery_place`, `status`, `payment_method`) VALUES
(51, 41, 2, 13, 1, 2575, 75.00, '2025-05-05 08:00:00', 'bangbang', 'delivered', 'cash_on_delivery');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `drums`
--
ALTER TABLE `drums`
  ADD PRIMARY KEY (`drum_id`);

--
-- Indexes for table `flavors`
--
ALTER TABLE `flavors`
  ADD PRIMARY KEY (`flavor_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_flavor_id` (`flavor_id`),
  ADD KEY `fk_drum_id` (`drum_id`),
  ADD KEY `fk_customer` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `drums`
--
ALTER TABLE `drums`
  MODIFY `drum_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `flavors`
--
ALTER TABLE `flavors`
  MODIFY `flavor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_drum_id` FOREIGN KEY (`drum_id`) REFERENCES `drums` (`drum_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
