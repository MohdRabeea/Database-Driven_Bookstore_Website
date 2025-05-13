-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 07:30 PM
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

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `ISPN` bigint(13) NOT NULL,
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

INSERT INTO `books` (`ISPN`, `Title`, `Author`, `Description`, `Image`, `Price`, `Quantity`) VALUES
(9780063157170, 'Messi vs Ronaldo: One Rivalry, Two GOATs', 'Jonathan Clegg, Joshua Robinson', 'A dual biography exploring the legendary careers of football’s greatest modern rivalry — Lionel Messi and Cristiano Ronaldo.', 'img\\7 Messi vs Ronaldo One Rivalry Two GOATs.jpg', 1.9, 1),
(9780073523323, 'Database System Concepts', 'Abraham Silberschatz, Henry Korth, S. Sudarshan', 'Popular textbook for learning database fundamentals including relational models and SQL.', 'img\\5 Database System Concepts.jpg', 15.9, 2),
(9780131103627, 'The C Programming Language', 'Brian W. Kernighan, Dennis M. Ritchie', 'Classic reference book for learning C programming, written by the language’s creators.', 'img\\1 The C Programming Language.jpg', 5, 10),
(9780134093413, 'Computer Networking: A Top-Down Approach', 'James Kurose, Keith Ross', 'Widely used textbook that teaches networking concepts starting from the application layer.', 'img\\6 Computer Networking A Top-Down Approach.jpg', 22.9, 8),
(9780262033848, 'Introduction to Algorithms', 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein', 'Comprehensive book covering modern algorithms with a balance between theory and practice.', 'img\\2 Introduction to Algorithms.jpg', 9.9, 4),
(9780439139601, 'Harry Potter and the Goblet of Fire', 'J.K. Rowling', 'Harry faces new magical challenges in the Triwizard Tournament at Hogwarts.', 'img\\4 Harry Potter and the Goblet of Fire.jpg', 12.2, 5),
(9780596009205, 'Head First Java', 'Kathy Sierra, Bert Bates', 'A visually rich guide to Java programming with engaging exercises and real-world examples.', 'img\\3 Head First Java.jpg', 7.2, 3);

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
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`ISPN`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
