-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jan 27, 2026 at 11:14 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smartappli`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `category` enum('general','maintenance','event','urgent') DEFAULT NULL,
  `message` text DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `created_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `category`, `message`, `author`, `created_at`) VALUES
(3, 'fwwfw', 'urgent', 'fwfwfwfw', 'Manager', '2026-01-27'),
(4, 'Happy Birthday, Glyrah!', 'event', 'Greetings!\r\n\r\nHappy Birthday!', 'Manager', '2026-01-28');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_requests`
--

CREATE TABLE `maintenance_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `request_type` enum('plumbing','electrical','hvac','other') DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_requests`
--

INSERT INTO `maintenance_requests` (`id`, `user_id`, `request_type`, `priority`, `description`, `status`, `attachment`, `created_at`) VALUES
(5, 13, 'other', 'medium', 'efEW', 'pending', 'uploads/1769438139_Screenshot (191).png', '2026-01-26 22:35:39'),
(6, 13, 'other', 'medium', 'plumbing problem', 'pending', 'uploads/1769438453_Screenshot (192).png', '2026-01-26 22:40:53'),
(7, 13, 'other', 'medium', 'plumb', 'completed', 'uploads/1769438760_Screenshot (195).png', '2026-01-26 22:46:00'),
(10, 13, 'other', 'medium', 'rw34RFGEW', 'completed', 'uploads/1769441232_Screenshot (191).png', '2026-01-26 23:27:12'),
(11, 13, 'other', 'high', 'Sira si Reynmar Electrical', 'in_progress', 'uploads/1769487047_Screenshot (194).png', '2026-01-27 12:10:47'),
(13, 24, 'plumbing', 'urgent', 'tangina', 'completed', 'uploads/1769506520_ERD_FINALS.png', '2026-01-27 17:35:20'),
(14, 25, 'electrical', 'high', 'ggfggf', 'completed', 'uploads/1769519313_SIGNIFY_FLOWCHART - Page 1 (1).png', '2026-01-27 21:08:33'),
(15, 31, 'plumbing', 'urgent', 'iron got burned!', 'pending', 'uploads/1769541774_Screenshot (231).png', '2026-01-28 03:22:54'),
(17, 31, 'electrical', 'urgent', 'brown out!', 'completed', 'uploads/1769542541_Screenshot (191).png', '2026-01-28 03:35:41'),
(18, 30, 'plumbing', 'high', 'the plumb is plumbing!', 'pending', 'uploads/1769546008_Screenshot (191).png', '2026-01-28 04:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) DEFAULT NULL,
  `payment_type` varchar(100) DEFAULT 'Monthly Rent',
  `amount` decimal(10,2) DEFAULT NULL,
  `method` varchar(50) DEFAULT NULL,
  `status` enum('completed','pending','failed') DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `tenant_id`, `payment_type`, `amount`, `method`, `status`, `payment_date`, `notes`) VALUES
(68, 13, 'rent', 5000.00, 'Cash', 'completed', '2026-01-27', 'aneiopf'),
(69, 20, 'rent', 1.00, 'Cash', 'completed', '2026-01-27', ''),
(70, 10, 'rent', 1000.00, NULL, 'pending', '2026-01-27', NULL),
(71, 11, '', 5000.00, 'Cash', 'completed', '2026-01-27', NULL),
(72, 11, '', 5000.00, 'Cash', 'completed', '2026-01-27', NULL),
(73, 13, '', 5000.00, 'Cash', 'completed', '2026-01-27', NULL),
(74, 13, '', 5000.00, 'Cash', 'completed', '2026-01-27', NULL),
(75, 13, '', 4244.00, 'Cash', 'completed', '2026-01-27', NULL),
(76, 15, 'Monthly Rent', 50000.00, 'Cash', 'completed', '2026-01-27', NULL),
(77, 14, 'Monthly Rent', 1000.00, 'Cash', 'completed', '2026-01-27', NULL),
(78, 16, 'Monthly Rent', 25000.00, 'GCash', 'completed', '2026-01-27', NULL),
(79, 16, 'Monthly Rent', 5000.00, 'Cash', 'completed', '2026-01-27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(500) NOT NULL,
  `unit_number` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `monthly_rent` decimal(10,2) DEFAULT NULL,
  `status` enum('Active','Inactive','deleted') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `user_id`, `fullname`, `unit_number`, `password`, `monthly_rent`, `status`) VALUES
(10, 24, 'Reynmar Matuba', '10', '', 50000.00, 'Inactive'),
(11, 25, 'hhehehe', '14', '', 10000.00, 'Inactive'),
(12, 26, 'Glyrah', '18', '', 50000.00, 'Inactive'),
(13, 27, 'Reynmar Matuba', '1454', '', 10000.00, 'Inactive'),
(14, 29, 'Reynmar Matuba', '1', '', 500.00, 'Active'),
(15, 30, 'Glyrah Mendina', '2', '', 50000.00, 'Active'),
(16, 31, 'Carmela Millares', '3', '', 50000.00, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('manager','tenant') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `created_at`, `balance`) VALUES
(10, 'Manager', 'admin@gmail.com', '$2y$10$nOcUiEGvmNVNekLqU7DQ0uf3q1EejZJB2UmQIEynOqgv5Rxv8Yg7y', 'manager', '2026-01-25 18:57:33', 0.00),
(11, 'Bentoy', 'bentoy@gmail.com', '$2y$10$oWda0WFHQ2DMmJa2M3y0Mu9SvH58RmAXS0zDHTDUizDNJOJvt.mN.', 'tenant', '2026-01-26 06:19:56', 0.00),
(12, 'Glyrah Marie Mendina', 'gly@gmail.com', '$2y$10$ABLSjKpyQy3nwVSUclFoLOyfmTdzX2Ucn6jJtl9IjacG/JtC4GZiO', 'tenant', '2026-01-26 06:30:16', 0.00),
(13, 'karl', 'karl@gmail.com', '$2y$10$eblUMo3YlDoCfn96cUGow.wOr9rqG3ej40F.1Ohdvjt9e8va8KUyG', 'tenant', '2026-01-26 06:46:24', -6056.00),
(14, 'reynmar', 'rey@gmail.com', '$2y$10$UEzm3.AE17axidMkeAteI.HdLekkmMSkMDE8AgormrDgVJZ1A44Wi', 'tenant', '2026-01-26 08:19:18', 0.00),
(15, 'garr', '25-0231c@sgen.edu.ph', '$2y$10$JiMbzOf.WaFCv9KlKwxAA.qfoxXvICcBefQTCkt9vCZYwILrTWXWS', 'tenant', '2026-01-26 10:14:35', 0.00),
(16, '', '', '$2y$10$mIXVU0hDvuOy0WoaSBb8JOGqmvCrMYlb5mfyLoND7HdhysVmOWXDm', 'tenant', '2026-01-26 12:10:53', 0.00),
(18, 'Glyrah Marie Mendina', 'glyrah@gmail.com', '$2y$10$wHxFK7CVkV1FqXOEz4NzG.5TAT7.IgMEEOEqxygc0JHW547VT1ZUS', 'tenant', '2026-01-26 18:37:22', 0.00),
(20, 'riz', 'riz@gmail.com', '$2y$10$uOzO0R/44E/ob6qf6FRGO.9VHl.p1E5wTz3LwRvpGs85nfBE/UFnC', 'tenant', '2026-01-27 04:16:49', -1.00),
(23, 'Riziel', 'riziel@gmail.com', '$2y$10$A4AdSD4.pNj8cRoRepRG1OWvhioSmQo6QefAOGHGp0DO.y8JzGph.', 'tenant', '2026-01-27 04:28:08', 0.00),
(24, 'Reynmar Matuba', '23-0144c@sgen.edu.ph', '$2y$10$uPAjFXvorbJl12KVf6bmQ.i9iLWj.V8S/GGESBqYXSXICrrrqxtgS', 'manager', '2026-01-27 09:32:34', 0.00),
(25, 'hhehehe', 'reynmarcube@outlook.com', '$2y$10$doyO7/MJTXbddDCFz/siwOOAhvcfHsTQ/zBp4TU0TPtAJ2UsY/Qiy', 'tenant', '2026-01-27 12:54:18', 0.00),
(26, 'Glyrah', 'PROFESSOR.CUBE', '$2y$10$3m.5QzeNTrjghjwxBicNTuQwyeUKY7B1iZyDEzwuTB8Enc1ZwxmH.', 'tenant', '2026-01-27 13:02:29', 50000.00),
(27, 'Reynmar Matuba', 'manager@email.com', '$2y$10$GcvdL9F4BPqkUhBw/PVqhuJvMsHyi4x1RFANUVEVm99rBjmbRKgSu', 'tenant', '2026-01-27 16:12:08', -4244.00),
(29, 'Reynmar Matuba', 'reynmar@gmail.com', '$2y$10$TPPX42S5JhVdEU3elP2KMOPuxmQ6WMtz3q2jmvBZq7q3VrLAXpB7W', 'tenant', '2026-01-27 18:08:06', -500.00),
(30, 'Glyrah Mendina', 'mendina@gmail.com', '$2y$10$5ADULUFHYWU.sFwNF3ZxnuIpML1ZJ6BkgNonoapDFtKIv6JrB3pdC', 'tenant', '2026-01-27 18:09:17', 0.00),
(31, 'Carmela Millares', 'carmela@gmail.com', '$2y$10$LbmKMJq./t.xtvsHdpg65.JCRXec1GhmPX848T1GEVOZ2vHBWF4nG', 'tenant', '2026-01-27 19:20:57', 20000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`) USING BTREE;

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_user_fk` (`tenant_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tenants`
--
ALTER TABLE `tenants`
  ADD CONSTRAINT `tenants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
