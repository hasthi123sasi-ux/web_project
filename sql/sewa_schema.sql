-- phpMyAdmin SQL Dump


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `theatre_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `event_type` varchar(50) DEFAULT NULL,
  `guests` int(11) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `theme` varchar(50) DEFAULT NULL,
  `theme_price` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `paypal_order_id` varchar(255) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `points_used` int(11) DEFAULT 0,
  `discount_amount` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `theatre_id`, `name`, `email`, `phone`, `booking_date`, `booking_time`, `total_price`, `created_at`, `status`, `event_type`, `guests`, `requirements`, `theme`, `theme_price`, `total_amount`, `payment_method`, `payment_status`, `paypal_order_id`, `paid_at`, `points_used`, `discount_amount`) VALUES
(52, 2, 6, NULL, NULL, NULL, '2025-12-19', '08:38:00', 4520.00, '2025-12-18 17:42:19', 'paid', 'movie', 40, 'jnkas', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-18 20:42:44', 0, 0.00),
(53, 2, 6, NULL, NULL, NULL, '2025-12-18', '12:07:00', 405.00, '2025-12-18 18:04:27', 'paid', 'birthday', 3, 'nA', 'Birthday', 75.00, NULL, 'paypal', 'paid', NULL, '2025-12-18 21:04:37', 0, 0.00),
(54, 2, 7, NULL, NULL, NULL, '2025-12-18', '12:12:00', 1325.00, '2025-12-18 18:09:53', 'paid', 'birthday', 5, 'no', 'Birthday', 75.00, NULL, 'paypal', 'paid', NULL, '2025-12-18 21:10:00', 0, 0.00),
(55, 2, 6, NULL, NULL, NULL, '2025-12-18', '21:12:00', 230.00, '2025-12-18 18:13:09', 'paid', 'birthday', 1, 'dsa', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-18 21:13:16', 0, 0.00),
(56, 2, 7, NULL, NULL, NULL, '2025-12-21', '07:37:00', 2600.00, '2025-12-21 16:38:29', 'paid', 'wedding', 10, 'lajnksdcm,', 'Romantic', 100.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 19:43:58', 0, 0.00),
(57, 2, 7, NULL, NULL, NULL, '2025-12-21', '07:46:00', 25080.00, '2025-12-21 16:46:57', 'paid', 'movie', 100, 'slkjnjm,a', 'Corporate', 80.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 19:47:23', 0, 0.00),
(58, 2, 7, NULL, NULL, NULL, '2025-12-21', '07:53:00', 25120.00, '2025-12-21 16:53:50', 'paid', 'movie', 100, 'ugkyfk', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 19:54:10', 0, 0.00),
(59, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:01:00', 14870.00, '2025-12-21 17:02:02', 'paid', 'corporate', 59, 'tydfiyu', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:02:18', 0, 0.00),
(60, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:12:00', 25120.00, '2025-12-21 17:12:53', 'paid', 'wedding', 100, 'fouyoguil', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:13:12', 0, 0.00),
(61, 2, 7, NULL, NULL, NULL, '2025-12-26', '08:22:00', 24830.00, '2025-12-21 17:23:04', 'paid', 'corporate', 99, 'sgrzdfxchvj,kb', 'Corporate', 80.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:26:36', 0, 0.00),
(62, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:29:00', 7620.00, '2025-12-21 17:29:42', 'paid', 'corporate', 30, 'arfgdrf', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:29:58', 0, 0.00),
(63, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:31:00', 25120.00, '2025-12-21 17:32:30', 'paid', 'movie', 100, 'arztyul', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:32:43', 0, 0.00),
(64, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:40:00', 24620.00, '2025-12-21 17:40:41', 'paid', 'corporate', 98, 'rdtfgyhijo', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:41:10', 0, 0.00),
(65, 2, 7, NULL, NULL, NULL, '2025-12-21', '08:48:00', 2620.00, '2025-12-21 17:49:18', 'paid', 'corporate', 10, 'wsdrftgyhujikol;', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 20:49:44', 0, 0.00),
(66, 2, 7, NULL, NULL, NULL, '2025-12-21', '10:03:00', 2620.00, '2025-12-21 19:03:58', 'paid', 'movie', 10, 'sdfghjkl', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 22:04:18', 0, 0.00),
(67, 2, 7, NULL, NULL, NULL, '2025-12-21', '10:25:00', 3870.00, '2025-12-21 19:26:03', 'paid', 'wedding', 15, 'asdfghjkl', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 22:26:29', 0, 0.00),
(68, 2, 7, NULL, NULL, NULL, '2025-12-21', '11:18:00', 2620.00, '2025-12-21 20:19:03', 'paid', 'wedding', 10, 'sdfghjkl', 'Christmas', 120.00, NULL, 'paypal', 'paid', NULL, '2025-12-21 23:19:14', 0, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `points_history`
--

CREATE TABLE `points_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `points_change` int(11) NOT NULL,
  `balance_after` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `points_history`
--

INSERT INTO `points_history` (`id`, `user_id`, `activity`, `points_change`, `balance_after`, `created_at`) VALUES
(5, 2, 'Points earned from booking #65', 262, 28128, '2025-12-21 17:49:44'),
(6, 2, 'Redeemed reward: €10 Discount', -500, 27628, '2025-12-21 19:02:54'),
(7, 2, 'Redeemed reward: €10 Discount', -500, 27128, '2025-12-21 19:03:01'),
(8, 2, 'Redeemed reward: €10 Discount', -500, 26628, '2025-12-21 19:03:05'),
(9, 2, 'Redeemed reward: €10 Discount', -500, 26128, '2025-12-21 19:03:11'),
(10, 2, 'Points earned from booking #66', 262, 26390, '2025-12-21 19:04:18'),
(11, 2, 'Redeemed reward: €50 Discount', -1800, 24590, '2025-12-21 19:05:41'),
(12, 2, 'Redeemed reward: €50 Discount', -1800, 22790, '2025-12-21 19:06:04'),
(13, 2, 'Redeemed reward: €50 Discount', -1800, 20990, '2025-12-21 19:06:08'),
(14, 2, 'Redeemed reward: €50 Discount', -1800, 19190, '2025-12-21 19:06:10'),
(15, 2, 'Redeemed reward: €50 Discount', -1800, 17390, '2025-12-21 19:06:13'),
(16, 2, 'Redeemed reward: €50 Discount', -1800, 15590, '2025-12-21 19:06:16'),
(17, 2, 'Redeemed reward: €50 Discount', -1800, 13790, '2025-12-21 19:06:16'),
(18, 2, 'Redeemed reward: €50 Discount', -1800, 11990, '2025-12-21 19:06:18'),
(19, 2, 'Redeemed reward: €50 Discount', -1800, 10190, '2025-12-21 19:06:20'),
(20, 2, 'Redeemed reward: €50 Discount', -1800, 8390, '2025-12-21 19:06:23'),
(21, 2, 'Redeemed reward: VIP Upgrade', -2000, 6390, '2025-12-21 19:06:28'),
(22, 2, 'Earned points from booking #67', 387, 6777, '2025-12-21 19:26:29'),
(23, 2, 'Redeemed reward: €10 Discount', -500, 6277, '2025-12-21 19:29:23'),
(24, 2, 'Redeemed reward: €10 Discount', -500, 5777, '2025-12-21 20:16:20'),
(25, 2, 'Earned points from booking #68', 262, 6039, '2025-12-21 20:19:14');

-- --------------------------------------------------------

--
-- Table structure for table `rewards`
--

CREATE TABLE `rewards` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cost` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rewards`
--

INSERT INTO `rewards` (`id`, `title`, `description`, `cost`) VALUES
(1, '€10 Discount', 'Get €10 off your next booking', 500),
(2, '€25 Discount', 'Save €25 on any booking', 1000),
(3, '€50 Discount', 'Enjoy €50 off your booking', 1800),
(4, 'VIP Upgrade', 'Upgrade to VIP theatre', 2000);

-- --------------------------------------------------------

--
-- Table structure for table `reward_history`
--

CREATE TABLE `reward_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` varchar(255) DEFAULT NULL,
  `points` int(11) DEFAULT NULL,
  `balance` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reward_points`
--

CREATE TABLE `reward_points` (
  `user_id` int(11) NOT NULL,
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reward_points_history`
--

CREATE TABLE `reward_points_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `points` int(11) NOT NULL,
  `type` enum('earn','redeem','adjust') NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward_points_history`
--

INSERT INTO `reward_points_history` (`id`, `user_id`, `booking_id`, `points`, `type`, `description`, `created_at`) VALUES
(1, 2, NULL, 500, 'redeem', 'Redeemed reward: €10 Discount', '2025-12-21 22:02:54'),
(2, 2, NULL, 500, 'redeem', 'Redeemed reward: €10 Discount', '2025-12-21 22:03:01'),
(3, 2, NULL, 500, 'redeem', 'Redeemed reward: €10 Discount', '2025-12-21 22:03:05'),
(4, 2, NULL, 500, 'redeem', 'Redeemed reward: €10 Discount', '2025-12-21 22:03:11'),
(5, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:05:41'),
(6, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:04'),
(7, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:08'),
(8, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:10'),
(9, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:13'),
(10, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:16'),
(11, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:16'),
(12, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:18'),
(13, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:20'),
(14, 2, NULL, 1800, 'redeem', 'Redeemed reward: €50 Discount', '2025-12-21 22:06:23'),
(15, 2, NULL, 2000, 'redeem', 'Redeemed reward: VIP Upgrade', '2025-12-21 22:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `theatres`
--

CREATE TABLE `theatres` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `duration_hours` int(11) DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theatres`
--

INSERT INTO `theatres` (`id`, `name`, `description`, `location`, `capacity`, `duration_hours`, `amenities`, `price`, `image`) VALUES
(6, 'New', '', 'here', 350, NULL, NULL, 110.00, NULL),
(7, 'All Stars', '', 'Paradise', 500, NULL, NULL, 250.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `booking_id`, `user_id`, `amount`, `method`, `status`, `reference`, `created_at`) VALUES
(1, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:08:17'),
(2, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:10:31'),
(3, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:11:28'),
(4, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:17:42'),
(5, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:18:03'),
(6, 27, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:20:57'),
(7, 33, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 10:33:09'),
(8, 37, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:35:41'),
(9, 37, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:37:12'),
(10, 37, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:38:39'),
(11, 37, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:40:40'),
(12, 39, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:48:30'),
(13, 43, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 11:58:57'),
(14, 51, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 17:17:34'),
(15, 52, 0, 0.00, 'paypal', 'success', NULL, '2025-12-18 17:42:44'),
(16, 53, 0, 405.00, 'paypal', 'success', NULL, '2025-12-18 18:04:37'),
(17, 54, 0, 1325.00, 'paypal', 'success', NULL, '2025-12-18 18:10:00'),
(18, 55, 0, 230.00, 'paypal', 'success', NULL, '2025-12-18 18:13:16'),
(19, 56, 0, 2600.00, 'paypal', 'success', NULL, '2025-12-21 16:43:58'),
(20, 57, 0, 25080.00, 'paypal', 'success', NULL, '2025-12-21 16:47:23'),
(21, 58, 0, 25120.00, 'paypal', 'success', NULL, '2025-12-21 16:54:10'),
(22, 59, 0, 14870.00, 'paypal', 'success', NULL, '2025-12-21 17:02:18'),
(23, 60, 0, 25120.00, 'paypal', 'success', NULL, '2025-12-21 17:13:12'),
(24, 61, 0, 24830.00, 'paypal', 'success', NULL, '2025-12-21 17:26:36'),
(25, 62, 0, 7620.00, 'paypal', 'success', NULL, '2025-12-21 17:29:58'),
(26, 63, 0, 25120.00, 'paypal', 'success', NULL, '2025-12-21 17:32:43'),
(27, 64, 0, 24620.00, 'paypal', 'success', NULL, '2025-12-21 17:41:10'),
(28, 65, 0, 2620.00, 'paypal', 'success', NULL, '2025-12-21 17:49:44'),
(29, 66, 0, 2620.00, 'paypal', 'success', NULL, '2025-12-21 19:04:18'),
(30, 67, 2, 3870.00, 'paypal', 'success', NULL, '2025-12-21 19:26:29'),
(31, 68, 2, 2620.00, 'paypal', 'success', NULL, '2025-12-21 20:19:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `role`, `points`) VALUES
(2, 'kyle kyle', 'jemkiarie1@gmail.com', '0706150251', '$2y$10$WcFrhzh9qKJAIc/ymO1OauWC6rIc7u83UVkDiKjE3wKvvvrJBreIC', '2025-12-05 10:30:10', 'admin', 6039),
(6, 'muhia njoroge', 'njoromuhia@gmail.com', '0714877212', '$2y$10$NS7vX1iK71aphbWGO/RpIOS7qP9jB1Uv.MwHfYQeq8.C7hwfEoRfm', '2025-12-06 14:09:53', 'user', 0),
(7, 'mikel arteta', 'jemkiarie4@gmail.com', '0712345678', '', '2025-12-14 12:02:02', 'user', 0),
(8, 'kyle kyle', 'john@example.com', '254798765432', '$2y$10$H.019TdUWuoAW0KvoZZgreGczRAUGYG/KDRfUYeXLOFiUy.B26Tlq', '2025-12-15 00:08:29', 'user', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_points`
--

CREATE TABLE `user_points` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `points` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `booking_id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_points`
--

INSERT INTO `user_points` (`id`, `user_id`, `points`, `created_at`, `booking_id`, `type`) VALUES
(12, 2, 12677, '2025-12-21 17:16:10', 0, 'initial'),
(13, 2, 15189, '2025-12-21 17:19:36', 0, 'initial'),
(14, 8, 860, '2025-12-21 17:19:36', 0, 'initial'),
(16, 2, 262, '2025-12-21 17:49:44', 0, 'earn'),
(17, 2, -500, '2025-12-21 19:02:54', 0, 'redeem'),
(18, 2, -500, '2025-12-21 19:03:01', 0, 'redeem'),
(19, 2, -500, '2025-12-21 19:03:05', 0, 'redeem'),
(20, 2, -500, '2025-12-21 19:03:11', 0, 'redeem'),
(21, 2, 262, '2025-12-21 19:04:18', 0, 'earn'),
(22, 2, -1800, '2025-12-21 19:05:41', 0, 'redeem'),
(23, 2, -1800, '2025-12-21 19:06:04', 0, 'redeem'),
(24, 2, -1800, '2025-12-21 19:06:08', 0, 'redeem'),
(25, 2, -1800, '2025-12-21 19:06:10', 0, 'redeem'),
(26, 2, -1800, '2025-12-21 19:06:13', 0, 'redeem'),
(27, 2, -1800, '2025-12-21 19:06:16', 0, 'redeem'),
(28, 2, -1800, '2025-12-21 19:06:16', 0, 'redeem'),
(29, 2, -1800, '2025-12-21 19:06:18', 0, 'redeem'),
(30, 2, -1800, '2025-12-21 19:06:20', 0, 'redeem'),
(31, 2, -1800, '2025-12-21 19:06:23', 0, 'redeem'),
(32, 2, -2000, '2025-12-21 19:06:28', 0, 'redeem'),
(33, 2, 387, '2025-12-21 19:26:29', 67, 'earned'),
(34, 2, -500, '2025-12-21 19:29:23', 0, 'redeem'),
(35, 2, -500, '2025-12-21 20:16:20', 0, 'redeem'),
(36, 2, 262, '2025-12-21 20:19:14', 68, 'earned');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `theatre_id` (`theatre_id`);

--
-- Indexes for table `points_history`
--
ALTER TABLE `points_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reward_history`
--
ALTER TABLE `reward_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reward_points`
--
ALTER TABLE `reward_points`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `reward_points_history`
--
ALTER TABLE `reward_points_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `theatres`
--
ALTER TABLE `theatres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_points`
--
ALTER TABLE `user_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `points_history`
--
ALTER TABLE `points_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reward_history`
--
ALTER TABLE `reward_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reward_points_history`
--
ALTER TABLE `reward_points_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `theatres`
--
ALTER TABLE `theatres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_points`
--
ALTER TABLE `user_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`theatre_id`) REFERENCES `theatres` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `points_history`
--
ALTER TABLE `points_history`
  ADD CONSTRAINT `points_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reward_points_history`
--
ALTER TABLE `reward_points_history`
  ADD CONSTRAINT `reward_points_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_points`
--
ALTER TABLE `user_points`
  ADD CONSTRAINT `user_points_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
