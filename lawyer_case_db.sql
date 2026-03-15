-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 11, 2026 at 09:59 AM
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
-- Database: `lawyer_case_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `billings`
--

CREATE TABLE `billings` (
  `id` int(11) NOT NULL,
  `case_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('Unpaid','Paid','Partial') DEFAULT 'Unpaid',
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billings`
--

INSERT INTO `billings` (`id`, `case_id`, `amount`, `date`, `due_date`, `status`, `note`, `created_at`) VALUES
(1, 1, 1500.00, '2023-10-15', NULL, 'Paid', 'Initial retainer fee.', '2026-03-11 06:44:06'),
(2, 2, 5000.00, '2023-11-01', NULL, 'Partial', 'First half of project fee.', '2026-03-11 06:44:06'),
(3, 3, 750.50, '2023-11-10', NULL, 'Unpaid', 'Final invoice for services rendered.', '2026-03-11 06:44:06'),
(4, 4, 2500.00, '2026-03-06', '2026-03-11', 'Unpaid', 'Test billing for today due date notification', '2026-03-11 07:26:56'),
(5, 5, 1250.00, '2026-03-09', '2026-03-11', 'Partial', 'Test partial billing for today due date notification', '2026-03-11 07:26:56'),
(6, 4, 5000.00, '2026-03-11', '2026-03-21', 'Unpaid', 'Test future billing', '2026-03-11 07:26:56'),
(7, 4, 2500.00, '2026-03-06', '2026-03-11', 'Unpaid', 'Test billing for today due date notification', '2026-03-11 07:30:01'),
(8, 5, 1250.00, '2026-03-09', '2026-03-11', 'Partial', 'Test partial billing for today due date notification', '2026-03-11 07:30:01'),
(9, 4, 5000.00, '2026-03-11', '2026-03-21', 'Unpaid', 'Test future billing', '2026-03-11 07:30:01');

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `case_number` varchar(100) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_phone` varchar(20) DEFAULT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `court` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Open','In Progress','Closed') DEFAULT 'Open',
  `assigned_staff_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `title`, `case_number`, `client_name`, `client_phone`, `client_email`, `court`, `description`, `status`, `assigned_staff_id`, `start_date`, `end_date`, `created_at`) VALUES
(1, 'Smith v. Jones Property Dispute', 'C-2023-001', 'John Smith', '123-456-7890', 'john@example.com', 'District Court', 'Dispute over property boundary lines.', 'Open', 3, NULL, NULL, '2026-03-11 06:44:06'),
(2, 'TechCorp Merger', 'C-2023-045', 'TechCorp Inc.', '987-654-3210', 'contact@techcorp.com', 'High Court', 'Legal consulting for upcoming merger.', 'In Progress', 4, NULL, NULL, '2026-03-11 06:44:06'),
(3, 'Doe Family Law', 'C-2022-890', 'Jane Doe', '555-444-3333', 'jane@example.com', 'Family Court', 'Divorce proceedings and child custody.', 'Closed', 3, NULL, NULL, '2026-03-11 06:44:06'),
(4, 'Estate of H. Potter', 'C-2023-112', 'Harry Potter', '888-999-0000', 'harry@example.com', 'Probate Court', 'Estate execution and will reading.', 'Open', NULL, NULL, NULL, '2026-03-11 06:44:06'),
(5, 'Copyright Infringement: Music', 'C-2023-156', 'Best Records', '222-333-4444', 'legal@bestrecords.com', 'Federal Court', 'Suing for unlicensed use of music tracks.', 'In Progress', 5, NULL, NULL, '2026-03-11 06:44:06');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `case_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `case_id`, `user_id`, `amount`, `description`, `date`, `created_at`) VALUES
(1, 2, 4, 200.00, 'Travel to client HQ', '2023-10-25', '2026-03-11 06:44:06'),
(2, 1, 3, 45.00, 'Court filing fees', '2023-10-30', '2026-03-11 06:44:06'),
(3, 2, NULL, 120.00, 'Office Supplies', '2023-11-05', '2026-03-11 06:44:06');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `case_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `priority` enum('Low','Medium','High') DEFAULT 'Medium',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `case_id`, `title`, `description`, `assigned_to`, `status`, `priority`, `due_date`, `created_at`) VALUES
(1, 2, 'Draft Initial Contract', 'Prepare the first draft of the merger contract.', 4, 'In Progress', 'High', '2023-11-15', '2026-03-11 06:44:06'),
(2, 1, 'Client Meeting Review', 'Review findings from the last client meeting.', 3, 'Pending', 'Medium', '2023-11-20', '2026-03-11 06:44:06'),
(3, 3, 'File Motion to Dismiss', 'File the paperwork with the court.', 3, 'Completed', 'High', '2023-10-01', '2026-03-11 06:44:06'),
(4, 5, 'Research Copyright Precedents', 'Look into past rulings on similar cases.', 5, 'Pending', 'Low', '2023-12-05', '2026-03-11 06:44:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '123', 'admin', '123456789', '2026-01-24 06:55:14'),
(2, 'staff', 'staff@gmail.com', '123', 'staff', '98765431', '2026-01-24 06:55:14'),
(3, 'Alice Lawyer', 'alice@lawyer.com', 'staff123', 'staff', '111-222-3333', '2026-03-11 06:44:06'),
(4, 'Bob Consultant', 'bob@lawyer.com', 'staff123', 'staff', '444-555-6666', '2026-03-11 06:44:06'),
(5, 'Charlie Associate', 'charlie@lawyer.com', 'staff123', 'staff', '777-888-9999', '2026-03-11 06:44:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `billings`
--
ALTER TABLE `billings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_id` (`case_id`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_number` (`case_number`),
  ADD KEY `assigned_staff_id` (`assigned_staff_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_id` (`case_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_id` (`case_id`),
  ADD KEY `assigned_to` (`assigned_to`);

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
-- AUTO_INCREMENT for table `billings`
--
ALTER TABLE `billings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `billings`
--
ALTER TABLE `billings`
  ADD CONSTRAINT `billings_ibfk_1` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cases`
--
ALTER TABLE `cases`
  ADD CONSTRAINT `cases_ibfk_1` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
