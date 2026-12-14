-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 31, 2026 at 01:58 AM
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
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `Username` varchar(30) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`Username`, `Password`) VALUES
('Admin', '$2y$10$dD1NDvgSC2rMVvY3QTAf6e8ZsjDUySFBgXK/J8G0t4rgTt9HSi69G');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `ISBN` bigint(13) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Author` varchar(300) NOT NULL,
  `Description` text NOT NULL,
  `Image` varchar(100) DEFAULT NULL,
  `Price` float DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`ISBN`, `Title`, `Author`, `Description`, `Image`, `Price`, `Quantity`) VALUES
(9780063157170, 'Messi vs Ronaldo: One Rivalry, Two GOATs', 'Jonathan Clegg', 'A dual biography exploring the legendary careers of football’s greatest modern rivalry — Lionel Messi and Cristiano Ronaldo.', 'img/7 Messi vs Ronaldo One Rivalry Two GOATs.jpg', 4.9, 13),
(9780073523323, 'Database System Concepts', 'Abraham Silberschatz', 'Popular textbook for learning database fundamentals including relational models and SQL.', 'img/5 Database System Concepts.jpg', 15.9, 3),
(9780131103627, 'The C Programming Language', 'Brian W. Kernighan', 'Classic reference book for learning C programming, written by the language’s creators.', 'img/1 The C Programming Language.jpg', 5.7, 17),
(9780134093413, 'Computer Networking: A Top-Down Approach', 'James Kurose, Keith Ross', 'Widely used textbook that teaches networking concepts starting from the application layer.', 'img/6 Computer Networking A Top-Down Approach.jpg', 22.9, 0),
(9780262033848, 'Introduction to Algorithms', 'Thomas H. Cormen', 'Comprehensive book covering modern algorithms with a balance between theory and practice.', 'img/2 Introduction to Algorithms.jpg', 9.9, 25),
(9780393324815, 'Moneyball: The Art of Winning an Unfair Game', 'Michael Lewis', 'How data analytics and sabermetrics changed baseball and gave underdogs a new way to win.', 'img/8 Moneyball The Art of Winning an Unfair Game.jpg', 8.9, 20),
(9780439139601, 'Harry Potter and the Goblet of Fire', 'J.K. Rowling', 'Harry faces new magical challenges in the Triwizard Tournament at Hogwarts.', 'img/4 Harry Potter and the Goblet of Fire.jpg', 12.9, 17),
(9780596009205, 'Head First Java', 'Kathy Sierra', 'A visually rich guide to Java programming with engaging exercises and real-world examples.', 'img/3 Head First Java.jpg', 7.2, 13);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `Order_ID` int(11) NOT NULL,
  `ISBN` bigint(13) NOT NULL,
  `Price_per_unit` float NOT NULL,
  `Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`Order_ID`, `ISBN`, `Price_per_unit`, `Quantity`) VALUES
(7, 9780073523323, 15.9, 8),
(7, 9780131103627, 5.7, 10);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Order_ID` int(11) NOT NULL,
  `Username` varchar(30) NOT NULL,
  `Total_amount` float NOT NULL,
  `Order_date` date NOT NULL,
  `Shipping_address` varchar(255) NOT NULL,
  `Payment_method` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Order_ID`, `Username`, `Total_amount`, `Order_date`, `Shipping_address`, `Payment_method`, `status`) VALUES
(7, 'Test', 184.2, '2025-05-15', '123 8008', 'Cash on Delivery', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `pendingusers`
--

CREATE TABLE `pendingusers` (
  `Username` varchar(30) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Username` varchar(30) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Username`, `Password`) VALUES
('Test', '$2y$10$ewG3vroxOnvVPJBeUF0fjuD8KEhS5HHPzQ.2rAwGSysSRoGPOuB4.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`Username`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`ISBN`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`Order_ID`,`ISBN`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Order_ID`);

--
-- Indexes for table `pendingusers`
--
ALTER TABLE `pendingusers`
  ADD PRIMARY KEY (`Username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Order_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
