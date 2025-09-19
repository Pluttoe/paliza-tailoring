-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2023 at 11:17 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `paliza_tailoring`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `contact_number` varchar(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role_id` varchar(200) NOT NULL,
  `is_block` tinyint(4) NOT NULL,
  `profile` tinyint(4) NOT NULL DEFAULT 0,
  `has_id` tinyint(4) NOT NULL DEFAULT 1,
  `date_joined` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `user_id`, `firstname`, `middlename`, `lastname`, `gender`, `contact_number`, `email`, `address`, `password`, `role_id`, `is_block`, `profile`, `has_id`, `date_joined`) VALUES
(1, '653eade9-5046-11ee-9f3e-088fc30176f9', 'Paliza', 'Tailoring', 'Admin', 'Female', '09322550100', 'paliza.tailoring@gmail.com', 'Sugcad, Polangui, Albay', '$2y$10$Pu7Ttpirxmz9fu.MDrIsbuH1UsrdGQZ0fIEpr6y0RDXIBHMr.2/bW', 'ef538a03-5045-11ee-9f3e-088fc30176f9', 0, 0, 0, '2023-09-11 03:53:18'),
(11, '43af4d00-3a38-4e73-8da8-0cd8360cfbd2', 'Raymond', 'Republica', 'Reblando', 'Male', '09871827182', 'raymondreblando1219@gmail.com', 'Camagong, Oas, Albay', '$2y$10$mP0qYA6vWAh56NBEGnAfe.pKsAcs7onRuKE.FSQW7F3p7a4FlCb7.', 'ef539711-5045-11ee-9f3e-088fc30176f9', 0, 0, 1, '2023-12-03 10:18:11'),
(12, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'Reggie', 'Republica', 'Reblando', 'Male', '09761726716', 'reggiereblando123@gmail.com', 'Camagong, Oas, Albay', '$2y$10$KduaRCEXW98ly40tn/gPbuRjTocsT1wCQ72I1e1FVOqV3Z7ckLaae', 'ef539711-5045-11ee-9f3e-088fc30176f9', 0, 0, 1, '2023-12-04 06:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL,
  `notif_id` varchar(200) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `notif_type` varchar(50) NOT NULL,
  `notif_status` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `notif_id`, `user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES
(1, '3361b7ea-5093-4c71-b926-4cd294db9f8b', '43af4d00-3a38-4e73-8da8-0cd8360cfbd2', 'd5a08cf3-e5fc-4baa-ba68-2144b7113b0d', 'New Order', 'Read', '2023-12-03 11:27:54'),
(2, '20c76a8e-a9f3-42b9-8ae9-e60a3c2b0e46', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'New Order', 'Read', '2023-12-04 06:07:08'),
(3, '9259ec62-cdcd-44e0-9d61-6b95bfc08e7b', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'Payment Sent', 'Read', '2023-12-04 06:20:55'),
(4, 'd31155a9-fda8-4894-a23c-8ccd552dd217', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'a36c6192-61f4-4b30-a1fd-059f3241d829', 'New Order', 'Read', '2023-12-04 07:15:50'),
(5, 'a7d1fd93-6043-437d-8ba9-f7f4d08c79f7', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', 'New Order', 'Read', '2023-12-04 07:35:18'),
(6, 'be25a11d-1a18-48d7-87b5-09cbbd2aa283', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'a36c6192-61f4-4b30-a1fd-059f3241d829', 'Payment Sent', 'Read', '2023-12-04 07:36:52'),
(7, '2624b6f2-64db-4755-a033-4cf66c828040', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', 'Payment Sent', 'Read', '2023-12-04 07:37:57'),
(8, '57f40b2f-9981-45c2-bdb5-ee40a1ea4530', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '27cc3363-2111-4933-8da3-d9c73d54ee5c', 'New Order', 'Read', '2023-12-09 10:08:44'),
(9, '51818235-792c-4d43-bffb-a201842f26b4', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '27cc3363-2111-4933-8da3-d9c73d54ee5c', 'Payment Sent', 'Read', '2023-12-09 10:37:57');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `message_id` varchar(200) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(11) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `reply` varchar(1000) NOT NULL,
  `message_status` varchar(30) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `notif_type` varchar(50) NOT NULL,
  `notif_status` varchar(30) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES
(1, '43af4d00-3a38-4e73-8da8-0cd8360cfbd2', 'd5a08cf3-e5fc-4baa-ba68-2144b7113b0d', 'Order Declined', 'Unread', '2023-12-03 12:02:14'),
(2, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'Set Amount', 'Unread', '2023-12-04 06:19:14'),
(3, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'Order Confirmed', 'Unread', '2023-12-04 06:22:46'),
(4, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'a36c6192-61f4-4b30-a1fd-059f3241d829', 'Set Amount', 'Unread', '2023-12-04 07:36:11'),
(5, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'a36c6192-61f4-4b30-a1fd-059f3241d829', 'Order Confirmed', 'Unread', '2023-12-04 07:37:06'),
(6, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', 'Set Amount', 'Unread', '2023-12-04 07:37:30'),
(7, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', 'Order Confirmed', 'Unread', '2023-12-04 07:38:10'),
(8, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'Ongoing', 'Unread', '2023-12-04 07:38:58'),
(9, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', 'a36c6192-61f4-4b30-a1fd-059f3241d829', 'Ongoing', 'Unread', '2023-12-04 07:39:31'),
(10, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', 'Completed', 'Unread', '2023-12-04 07:40:34'),
(11, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '27cc3363-2111-4933-8da3-d9c73d54ee5c', 'Set Amount', 'Unread', '2023-12-09 10:35:39'),
(12, 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '27cc3363-2111-4933-8da3-d9c73d54ee5c', 'Order Confirmed', 'Unread', '2023-12-09 10:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `order_no` varchar(30) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `contact_number` varchar(11) NOT NULL,
  `deadline` date NOT NULL,
  `amount` int(11) NOT NULL,
  `paid_amount` int(11) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `referrence_no` varchar(50) NOT NULL,
  `order_type` varchar(30) NOT NULL,
  `labor_type` varchar(50) NOT NULL,
  `package_type` varchar(50) NOT NULL,
  `bottom_type` varchar(50) NOT NULL,
  `school` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `order_no`, `user_id`, `customer_name`, `gender`, `contact_number`, `deadline`, `amount`, `paid_amount`, `payment_method`, `referrence_no`, `order_type`, `labor_type`, `package_type`, `bottom_type`, `school`, `quantity`, `order_status`, `date_created`) VALUES
(1, 'd5a08cf3-e5fc-4baa-ba68-2144b7113b0d', '846097', '43af4d00-3a38-4e73-8da8-0cd8360cfbd2', '', '', '', '0000-00-00', 0, 0, '', '', 'Craft', 'Labor with materials', 'Pair', 'Pants', 'BUPC', 2, 'Declined', '2023-12-03 11:27:54'),
(2, '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', '274914', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '', '', '', '2024-01-04', 900, 900, 'GCash', '11090902111', 'Craft', 'Labor with materials', 'Tops only', '', 'BUPC', 2, 'Completed', '2023-12-04 06:07:08'),
(3, 'a36c6192-61f4-4b30-a1fd-059f3241d829', '831965', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '', '', '', '0000-00-00', 600, 600, 'GCash', '02901920192121', 'Craft', 'Labor only', 'Bottoms only', 'Pants', 'OCC', 2, 'Ongoing', '2023-12-04 07:15:50'),
(4, '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', '460348', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '', '', '', '0000-00-00', 900, 900, 'GCash', '1090920121', 'Craft', 'Labor with materials', 'Tops only', '', 'PCC', 2, 'Confirmed', '2023-12-04 07:35:18'),
(5, '27cc3363-2111-4933-8da3-d9c73d54ee5c', '480396', 'd6cf4aa8-8689-45c3-9570-7b73349d53da', '', '', '', '2023-12-31', 800, 800, 'GCash', '10009091872', 'Craft', 'Labor only', 'Pair', 'Mini Skirt', 'OCC', 2, 'Confirmed', '2023-12-09 10:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_bottom_measurement`
--

CREATE TABLE `order_bottom_measurement` (
  `id` int(11) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `bottom_waist` varchar(50) NOT NULL,
  `hips` varchar(50) NOT NULL,
  `thigh` varchar(50) NOT NULL,
  `ankle` varchar(50) NOT NULL,
  `bottom_length` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_bottom_measurement`
--

INSERT INTO `order_bottom_measurement` (`id`, `order_id`, `bottom_waist`, `hips`, `thigh`, `ankle`, `bottom_length`, `date_created`) VALUES
(1, 'd5a08cf3-e5fc-4baa-ba68-2144b7113b0d', '17cm', '18cm', '19cm', '20cm', '21cm', '2023-12-03 11:27:54'),
(2, 'a36c6192-61f4-4b30-a1fd-059f3241d829', '12cm', '13cm', '14cm', '15cm', '16cm', '2023-12-04 07:15:50'),
(3, '27cc3363-2111-4933-8da3-d9c73d54ee5c', '14cm', '15cm', '16cm', '17cm', '18cm', '2023-12-09 10:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_top_measurement`
--

CREATE TABLE `order_top_measurement` (
  `id` int(11) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `bust` varchar(50) NOT NULL,
  `top_waist` varchar(50) NOT NULL,
  `shoulder_width` varchar(50) NOT NULL,
  `sleeve_length` varchar(50) NOT NULL,
  `armhole` varchar(50) NOT NULL,
  `neck` varchar(50) NOT NULL,
  `top_length` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_top_measurement`
--

INSERT INTO `order_top_measurement` (`id`, `order_id`, `bust`, `top_waist`, `shoulder_width`, `sleeve_length`, `armhole`, `neck`, `top_length`, `date_created`) VALUES
(1, 'd5a08cf3-e5fc-4baa-ba68-2144b7113b0d', '16cm', '17cm', '18cm', '19cm', '20cm', '21cm', '22cm', '2023-12-03 11:27:54'),
(2, '9a99f1fd-8597-4d30-815b-9b5f26fddaa8', '11cm', '12cm', '13cm', '14cm', '15cm', '16cm', '17cm', '2023-12-04 06:07:08'),
(3, '10b05e4d-5ad9-48fb-841b-1eccf0ebabe8', '12cm', '13cm', '14cm', '15cm', '16cm', '17cm', '18cm', '2023-12-04 07:35:18'),
(4, '27cc3363-2111-4933-8da3-d9c73d54ee5c', '12cm', '13cm', '14cm', '15cm', '16cm', '17cm', '18cm', '2023-12-09 10:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_id` varchar(200) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_id`, `role_name`, `date_created`) VALUES
(1, 'ef538a03-5045-11ee-9f3e-088fc30176f9', 'Administrator', '2023-09-11 03:52:42'),
(2, 'ef539711-5045-11ee-9f3e-088fc30176f9', 'Customer', '2023-09-11 03:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `gcash_acc_name` varchar(100) NOT NULL,
  `gcash_acc_no` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `gcash_acc_name`, `gcash_acc_no`) VALUES
(1, 'Ke**ie R.', '09322550100');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_bottom_measurement`
--
ALTER TABLE `order_bottom_measurement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_top_measurement`
--
ALTER TABLE `order_top_measurement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_bottom_measurement`
--
ALTER TABLE `order_bottom_measurement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_top_measurement`
--
ALTER TABLE `order_top_measurement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
