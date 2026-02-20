-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 07:09 PM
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
-- Database: `db_ams`
--

-- --------------------------------------------------------

--
-- Table structure for table `budget_deductions`
--

CREATE TABLE `budget_deductions` (
  `deduction_id` int(11) NOT NULL,
  `department_id` varchar(200) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `amount_deducted` decimal(10,2) DEFAULT NULL,
  `deduction_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `budget_deductions`
--

INSERT INTO `budget_deductions` (`deduction_id`, `department_id`, `trip_id`, `amount_deducted`, `deduction_date`) VALUES
(1, 'gmotlalepuo@gmail.com', 24, 498.75, '2025-04-23 14:43:34'),
(2, 'alisha@gmail.com', 30, 558.33, '2025-04-30 14:42:10'),
(3, 'alisha@gmail.com', 30, 558.33, '2025-04-30 15:26:02'),
(4, 'alisha@gmail.com', 33, 163.85, '2025-04-30 16:21:23'),
(5, 'alisha@gmail.com', 35, 756.34, '2025-04-30 16:40:58'),
(6, 'alisha@gmail.com', 36, 474.29, '2025-04-30 16:57:27'),
(7, 'alisha@gmail.com', 36, 474.29, '2025-04-30 16:58:42'),
(8, 'alisha@gmail.com', 36, 474.29, '2025-04-30 16:59:00'),
(9, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:00:39'),
(10, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:01:56'),
(11, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:03:27'),
(12, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:04:30'),
(13, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:04:44'),
(14, 'alisha@gmail.com', 36, 474.29, '2025-04-30 17:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `company_name` varchar(300) NOT NULL,
  `manager` varchar(300) NOT NULL,
  `dept_name` varchar(300) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `budget` decimal(20,2) NOT NULL DEFAULT 0.00,
  `location` varchar(300) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `company_name`, `manager`, `dept_name`, `email`, `budget`, `location`, `created_at`, `updated_at`) VALUES
(2, 'Gaborone City Counsil', 'Alisha Ngake', 'Human Resources', 'alisha@gmail.com', 13694.54, 'Gaborone', '2025-04-30 17:06:59', '2025-02-20 03:01:38'),
(3, 'Lobatse Town Council', 'Garenosi Motlalepuo', 'Department Of Roads and Safety', 'gmotlalepuo@gmail.com', 238503.75, 'Lobatse', '2025-04-23 14:43:34', '2025-04-16 09:00:18');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(300) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` int(11) NOT NULL,
  `message` varchar(7000) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Garenosi Motlalepuo', 'gmotlalepuo@gmail.com', 75432223, 'Tried zipping a 10MB file but it refused to send.', '2025-04-15 14:17:43', '2025-03-12 05:36:01'),
(2, 'Alisha Ngake', 'alisha@gmail.com', 74219688, 'Testing Submissions', '2025-04-15 13:34:24', '2025-04-15 13:34:24');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_resets_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_costs`
--

CREATE TABLE `trip_costs` (
  `cost_id` int(11) NOT NULL,
  `trip_id` int(11) DEFAULT NULL,
  `manager_email` varchar(200) NOT NULL,
  `trip_purpose` varchar(200) DEFAULT NULL,
  `destination` varchar(200) DEFAULT NULL,
  `passenger_count` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `make` varchar(100) NOT NULL,
  `model` varchar(200) NOT NULL,
  `reason` varchar(500) DEFAULT 'N/A',
  `registration_number` varchar(11) NOT NULL,
  `distance_km` decimal(6,2) DEFAULT NULL,
  `fuel_efficiency` decimal(5,2) DEFAULT NULL,
  `total_fuel_cost` decimal(10,2) DEFAULT NULL,
  `total_maintenance_cost` decimal(10,2) DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `final_decision` varchar(100) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trip_costs`
--

INSERT INTO `trip_costs` (`cost_id`, `trip_id`, `manager_email`, `trip_purpose`, `destination`, `passenger_count`, `vehicle_id`, `make`, `model`, `reason`, `registration_number`, `distance_km`, `fuel_efficiency`, `total_fuel_cost`, `total_maintenance_cost`, `total_cost`, `final_decision`, `created_at`, `updated_at`) VALUES
(21, 36, 'alisha@gmail.com', 'Community Outreach', 'palapye', 4, 26, 'Toyota', 'Coaster', 'N/A', 'B313BCP', 40.00, 1.40, 414.29, 60.00, 474.29, 'approved', '2025-04-30 16:56:37', '2025-04-30 17:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `trip_requests`
--

CREATE TABLE `trip_requests` (
  `trip_id` int(11) NOT NULL,
  `supervisor_id` varchar(100) NOT NULL,
  `department_id` int(11) NOT NULL,
  `trip_purpose` text DEFAULT NULL,
  `vehicle_description` varchar(100) NOT NULL DEFAULT 'Sedan',
  `from_location` varchar(200) NOT NULL DEFAULT 'Garobone',
  `return_date` date DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `passenger_count` int(11) NOT NULL,
  `distance_km` decimal(6,2) DEFAULT NULL,
  `request_date` date DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `supervisor_decision` varchar(100) NOT NULL DEFAULT 'pending',
  `cost` decimal(10,2) DEFAULT 0.00,
  `vehicle_id` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trip_requests`
--

INSERT INTO `trip_requests` (`trip_id`, `supervisor_id`, `department_id`, `trip_purpose`, `vehicle_description`, `from_location`, `return_date`, `destination`, `passenger_count`, `distance_km`, `request_date`, `status`, `supervisor_decision`, `cost`, `vehicle_id`, `created_at`, `updated_at`) VALUES
(35, 'alisha@gmail.com', 2, 'visitw', 'Sedan', 'gaborone', '2025-04-29', 'palapye', 4, 300.00, '2025-05-01', 'approved', 'approved', 756.34, '44', '2025-04-30 16:38:28', '2025-04-30 16:40:58'),
(36, 'alisha@gmail.com', 2, 'Community Outreach', 'Mini Bus', 'lejwe', '2025-05-01', 'palapye', 4, 40.00, '2025-05-01', 'approved', 'approved', 474.29, '26', '2025-04-30 16:56:37', '2025-04-30 17:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `f_name` varchar(191) DEFAULT NULL,
  `l_name` varchar(300) NOT NULL,
  `company_name` varchar(300) NOT NULL,
  `dept` varchar(200) DEFAULT 'Department  of Roads and Safety',
  `email_verified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(191) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_role` varchar(200) DEFAULT 'customer',
  `file` varchar(300) DEFAULT NULL,
  `gender` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `f_name`, `l_name`, `company_name`, `dept`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `user_role`, `file`, `gender`) VALUES
(89, 'alisha@gmail.com', 'Alisha', 'Ngake', 'Gaborone City Council', 'Department  of Roads and Safety', '2025-04-14 09:23:20', '$2y$10$mmBVt1OS6BEGNvVWz4CnoOa71YRg4Bv.wgElWTf1rn.HSJgpviG3q', NULL, '2025-04-13 10:39:20', '2025-04-13 10:39:20', 'supervisor', 'Alisha20250413123920.jpg', 'female'),
(90, 'gmotlalepuo@gmail.com', 'Garenosi', 'Motlalepuo', 'Lobatse Town Council', 'Department of Surveys', '2025-04-23 14:48:25', '$2y$10$HyzxEkoyMuUUoQTPB.5Pf.97zaIPOdkW1IoyXQvQIf2T42epd5g2W', '0odqBb98epeVMtZ9EIsDjtwolIawsRmBGvRRrtYWqRTbcRFYQu7O3kNotc8O', '2025-04-16 08:39:47', '2025-04-20 12:23:22', 'supervisor', 'Garenosi20250416103946.jpg', 'male'),
(1, 'info@admin.co.bw', 'Admin', 'CEDA', 'Citizen Entrepreneur Development Agency', 'Department  of Roads and Safety', '2025-02-20 03:01:38', '$2y$10$OB1h.iOVpiKGIGxjo7GvNulM4lhnNFB5/DRAeuJt9tXCEHyrdmEQi', NULL, '2025-02-20 03:01:38', '2025-02-20 03:01:38', 'admin', NULL, 'N/A'),
(88, 'maikutlo98@gmail.com', 'Pearl', 'Maikutlo', 'Company 1', 'Department  of Roads and Safety', '2025-04-14 09:25:49', '$2y$10$mmBVt1OS6BEGNvVWz4CnoOa71YRg4Bv.wgElWTf1rn.HSJgpviG3q', NULL, '2025-02-20 03:01:38', '2025-02-20 03:01:38', 'employee', 'Pearl20210721195327.jpg', 'female');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `vehicle_id` int(11) NOT NULL,
  `registration_number` varchar(50) NOT NULL,
  `make` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `type` varchar(100) NOT NULL DEFAULT 'Sedan',
  `passenger_capacity` int(11) NOT NULL,
  `fuel_efficiency` decimal(5,2) DEFAULT NULL,
  `maintenance_cost_per_km` decimal(5,2) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`vehicle_id`, `registration_number`, `make`, `model`, `year`, `type`, `passenger_capacity`, `fuel_efficiency`, `maintenance_cost_per_km`, `availability`, `created_at`, `updated_at`) VALUES
(1, 'B231BAF', 'Toyota', 'Landcruiser', 2010, 'SUV Off-Road', 5, 2.00, 120.00, 0, '2025-04-14 08:20:37', '2025-04-30 11:52:09'),
(2, 'B261AAF', 'Toyota', 'Quantum', 2008, 'Mini Bus', 16, 1.20, 20.00, 0, '2025-04-14 08:20:37', '2025-04-15 13:55:43'),
(3, 'B201BNH', 'Isuzu', 'D4D ', 2012, 'Sedan', 5, 1.40, 70.00, 0, '2025-04-14 08:20:37', '2025-04-15 13:43:58'),
(6, 'B877BMK', 'Toyota', 'Corolla', 2011, 'Sedan', 5, 0.65, 19.00, 0, '2025-04-14 08:20:37', '2025-04-30 15:41:38'),
(7, 'B201BAA', 'Toyota', 'Quantum', 2018, 'Mini Bus', 16, 0.95, 23.00, 1, '2025-04-16 10:29:26', '2025-04-16 10:29:26'),
(9, 'B298BAJ', 'Toyota', 'Landcruiser', 2010, 'SUV Off-Road', 2, 4.00, 120.00, 0, '2025-04-14 08:20:37', '2025-04-30 09:50:05'),
(11, 'B111BAF', 'Toyota', 'Scania', 2008, 'Bus', 58, 1.20, 12.00, 1, '2025-04-14 08:20:37', '2025-04-15 13:55:43'),
(13, 'B211BVD', 'Toyota', 'Sprinter', 2018, 'Mini Bus', 18, 1.25, 18.00, 1, '2025-04-16 10:29:26', '2025-04-16 10:29:26'),
(14, 'B301BCD', 'Nissan', 'X-Trail', 2015, 'SUV Off-Road', 5, 1.80, 50.00, 0, '2025-04-29 23:38:27', '2025-04-30 12:15:51'),
(15, 'B302BCE', 'Toyota', 'Hilux', 2016, 'Sedan', 5, 1.30, 60.00, 0, '2025-04-29 23:38:27', '2025-04-30 09:18:17'),
(16, 'B303BCF', 'Hyundai', 'H1', 2019, 'Mini Bus', 18, 1.10, 22.00, 1, '2025-04-29 23:38:27', '2025-04-29 23:38:27'),
(17, 'B304BCG', 'Mercedes-Benz', 'Sprinter', 2020, 'Mini Bus', 22, 1.50, 25.00, 0, '2025-04-29 23:38:27', '2025-04-30 14:34:13'),
(18, 'B305BCH', 'Scania', 'Touring', 2017, 'Bus', 60, 1.10, 10.00, 1, '2025-04-29 23:38:27', '2025-04-29 23:38:27'),
(19, 'B306BCI', 'Ford', 'Everest', 2016, 'SUV Off-Road', 5, 2.10, 55.00, 0, '2025-04-29 23:38:38', '2025-04-30 10:13:27'),
(20, 'B307BCJ', 'Mazda', 'CX-5', 2018, 'SUV Off-Road', 5, 1.70, 45.00, 1, '2025-04-29 23:38:38', '2025-04-29 23:38:38'),
(21, 'B308BCK', 'Kia', 'Sorento', 2020, 'SUV Off-Road', 5, 1.85, 48.00, 0, '2025-04-29 23:38:38', '2025-04-30 12:06:40'),
(22, 'B309BCL', 'Honda', 'Civic', 2017, 'Sedan', 5, 0.60, 20.00, 1, '2025-04-29 23:38:38', '2025-04-29 23:38:38'),
(23, 'B310BCM', 'Chevrolet', 'Aveo', 2014, 'Sedan', 5, 0.75, 18.00, 0, '2025-04-29 23:38:38', '2025-04-30 10:19:07'),
(24, 'B311BCN', 'Volkswagen', 'Polo', 2015, 'Sedan', 5, 0.70, 17.00, 0, '2025-04-29 23:38:38', '2025-04-30 12:05:54'),
(25, 'B312BCO', 'Hyundai', 'Elantra', 2016, 'Sedan', 5, 0.65, 19.00, 0, '2025-04-29 23:38:38', '2025-04-29 23:38:38'),
(26, 'B313BCP', 'Toyota', 'Coaster', 2012, 'Mini Bus', 22, 1.40, 28.00, 0, '2025-04-29 23:38:38', '2025-04-30 16:56:37'),
(27, 'B314BCQ', 'Nissan', 'Civilian', 2019, 'Mini Bus', 22, 1.35, 26.00, 1, '2025-04-29 23:38:38', '2025-04-29 23:38:38'),
(28, 'B315BCR', 'MAN', 'Lion’s Coach', 2021, 'Bus', 60, 1.00, 9.00, 1, '2025-04-29 23:38:38', '2025-04-29 23:38:38'),
(29, 'B316BCS', 'Mitsubishi', 'Outlander', 2019, 'SUV Off-Road', 5, 1.90, 52.00, 0, '2025-04-29 23:38:48', '2025-04-30 12:02:54'),
(30, 'B317BCT', 'Subaru', 'Forester', 2017, 'SUV Off-Road', 5, 1.75, 50.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(31, 'B318BCU', 'Renault', 'Koleos', 2018, 'SUV Off-Road', 5, 1.80, 47.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(32, 'B319BCV', 'Peugeot', '5008', 2020, 'SUV Off-Road', 5, 1.70, 49.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(33, 'B320BCW', 'Daihatsu', 'Terios', 2014, 'SUV Off-Road', 5, 2.00, 51.00, 0, '2025-04-29 23:38:48', '2025-04-30 11:56:15'),
(34, 'B321BCX', 'Toyota', 'Hiace', 2015, 'Mini Bus', 18, 1.25, 25.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(35, 'B322BCY', 'Iveco', 'Daily Minibus', 2021, 'Mini Bus', 22, 1.15, 27.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(36, 'B323BCZ', 'Mercedes-Benz', 'Sprinter', 2020, 'Mini Bus', 22, 1.10, 30.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(37, 'B324BDA', 'Volvo', '7900 Electric', 2022, 'Bus', 55, 0.80, 6.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(38, 'B325BDB', 'Scania', 'Citywide', 2018, 'Bus', 58, 1.10, 10.00, 1, '2025-04-29 23:38:48', '2025-04-29 23:38:48'),
(39, 'KDA123A', 'Toyota', 'Hiace', 2018, 'minibus', 14, 10.50, 3.20, 1, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(40, 'KDE456B', 'Nissan', 'Civilian', 2019, 'bus', 29, 7.80, 4.50, 1, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(41, 'KDF789C', 'Mitsubishi', 'Rosa', 2020, 'bus', 25, 8.00, 4.00, 0, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(42, 'KDG321D', 'Subaru', 'Outback', 2021, 'suv-off road', 5, 11.50, 2.80, 1, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(43, 'KDH654E', 'Toyota', 'Land Cruiser', 2022, 'suv-off road', 7, 9.00, 3.90, 1, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(44, 'KDI987F', 'Honda', 'Accord', 2021, 'sedan', 5, 14.20, 2.10, 0, '2025-04-30 17:55:50', '2025-04-30 16:38:28'),
(45, 'KDJ111G', 'Mazda', 'CX-5', 2020, 'suv-off road', 5, 12.30, 2.70, 0, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(46, 'KDK222H', 'Hyundai', 'Elantra', 2019, 'sedan', 5, 15.00, 1.90, 0, '2025-04-30 17:55:50', '2025-04-30 15:59:01'),
(47, 'KDL333J', 'Ford', 'Transit', 2018, 'minibus', 12, 9.50, 3.50, 1, '2025-04-30 17:55:50', '2025-04-30 17:55:50'),
(48, 'KDM444K', 'Chevrolet', 'Express', 2023, 'bus', 30, 6.50, 5.00, 0, '2025-04-30 17:55:50', '2025-04-30 16:18:14'),
(49, 'B 431 BDF', 'Toyota', 'Hiace', 2018, 'minibus', 14, 10.50, 3.20, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(50, 'B 564 FGF', 'Nissan', 'Civilian', 2019, 'bus', 29, 7.80, 4.50, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(51, 'B567GFH', 'Mitsubishi', 'Rosa', 2020, 'bus', 25, 8.00, 4.00, 0, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(52, 'B 563 BDR', 'Subaru', 'Outback', 2021, 'suv-off road', 5, 11.50, 2.80, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(53, 'B 875 BHF', 'Toyota', 'Land Cruiser', 2022, 'suv-off road', 7, 9.00, 3.90, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(54, 'B 698 BKO', 'Honda', 'Accord', 2021, 'sedan', 5, 14.20, 2.10, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(55, 'B 875 FGH', 'Mazda', 'CX-5', 2020, 'suv-off road', 5, 12.30, 2.70, 0, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(56, 'B 098 GDT', 'Hyundai', 'Elantra', 2019, 'sedan', 5, 15.00, 1.90, 0, '2025-04-30 17:57:30', '2025-04-30 16:34:53'),
(57, 'B 567 GHD', 'Ford', 'Transit', 2018, 'minibus', 12, 9.50, 3.50, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30'),
(58, 'B 675 GFR', 'Chevrolet', 'Express', 2023, 'bus', 30, 6.50, 5.00, 1, '2025-04-30 17:57:30', '2025-04-30 17:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_bookings`
--

CREATE TABLE `vehicle_bookings` (
  `booking_id` int(11) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `vehicle_id` varchar(500) NOT NULL,
  `booking_status` enum('pending-approval','accepted','rejected','confirmed') DEFAULT 'pending-approval',
  `approval_date` date DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_bookings`
--

INSERT INTO `vehicle_bookings` (`booking_id`, `trip_id`, `vehicle_id`, `booking_status`, `approval_date`, `created_at`, `updated_at`) VALUES
(2, 36, '26', 'accepted', '2025-04-30', '2025-04-30 19:06:59', '2025-04-30 19:06:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `budget_deductions`
--
ALTER TABLE `budget_deductions`
  ADD PRIMARY KEY (`deduction_id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `trip_id` (`trip_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `trip_costs`
--
ALTER TABLE `trip_costs`
  ADD PRIMARY KEY (`cost_id`),
  ADD KEY `trip_id` (`trip_id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- Indexes for table `trip_requests`
--
ALTER TABLE `trip_requests`
  ADD PRIMARY KEY (`trip_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`,`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`);

--
-- Indexes for table `vehicle_bookings`
--
ALTER TABLE `vehicle_bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `trip_id` (`trip_id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `budget_deductions`
--
ALTER TABLE `budget_deductions`
  MODIFY `deduction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `trip_costs`
--
ALTER TABLE `trip_costs`
  MODIFY `cost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `trip_requests`
--
ALTER TABLE `trip_requests`
  MODIFY `trip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `vehicle_bookings`
--
ALTER TABLE `vehicle_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
