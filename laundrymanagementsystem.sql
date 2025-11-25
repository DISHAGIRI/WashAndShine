-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2021 at 09:49 AM
-- Server version: 10.1.39-MariaDB
-- PHP Version: 7.3.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laundrymanagementsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `address1` varchar(50) NOT NULL,
  `address2` varchar(50) NOT NULL,
  `pin` int(7) NOT NULL,
  `landmark` varchar(50) NOT NULL,
  `email_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `phone`, `address1`, `address2`, `pin`, `landmark`, `email_id`) VALUES
(1, '8147325119', 'Near Vitobha Temple\r\nV.T Road \r\nDhanwantri Nagar', 'carstreet,Manglore', 575001, 'carstreet', 'Ankithanayak@gmail.com'),
(2, '6361723830', 'PAWAN 1ST FLOOR\r\nBHANDARY PACIFIC', 'KALAKUNJ MANGLORE', 575003, 'EXPERT COLLEGE', 'Harishreekbail@gmail.com'),
(3, '7975922659', 'PVS Kalakunj Rd, opp. Sharada Vidyalaya, Kodailbai', 'VRGR+J5 Mangalore, Karnataka', 575003, 'Near Natural icecream', 'Mary12@gmail.com'),
(4, '7338209150', 'SH 101, Paduperar Proper, Karnataka 574144', 'XWP8+9Q Paduperar Proper, Karnataka', 574144, 'Bajpe Airport', 'Sannidhi@gmail.com'),
(5, '8088953989', 'Gurupura, Mangalore, Karnataka 574151', 'WWQH+M7 Mangalore, Karnataka', 574151, 'Near Sathyadevatha temple', 'Prajnakamath@gmail.com'),
(6, '9147483649', 'Kudroli Rd, Gandhinagar, Mangalore', ',Karnataka 575003', 575004, 'Kudla Kudru Parking', 'jillb@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `id` int(11) NOT NULL,
  `billno` int(11) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `service` varchar(100) NOT NULL,
  `quantity` float NOT NULL,
  `price` float NOT NULL,
  `total` float NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bill`
--

INSERT INTO `bill` (`id`, `billno`, `email_id`, `service`, `quantity`, `price`, `total`, `status`) VALUES
(2, 1, 'Ankithanayak@gmail.com', 'Wash and Fold', 2, 70, 140, 'Confirm'),
(3, 1, 'Ankithanayak@gmail.com', ' Bedcover single', 3, 120, 360, 'Confirm'),
(4, 1, 'Ankithanayak@gmail.com', 'Steam Press ', 2, 25, 50, 'Confirm'),
(5, 3, 'Harishreekbail@gmail.com', 'Wash and Fold', 3, 70, 210, 'Confirm'),
(6, 3, 'Harishreekbail@gmail.com', 'Dupatta With Work', 2, 140, 280, 'Confirm'),
(7, 3, 'Harishreekbail@gmail.com', 'Steam Press ', 2, 25, 50, 'Confirm'),
(8, 9, 'jillb@gmail.com', 'Bath towel light', 1, 50, 50, 'Confirm'),
(10, 2, 'Ankithanayak@gmail.com', 'Wash and Fold', 2, 70, 140, 'Confirm'),
(11, 2, 'Ankithanayak@gmail.com', 'Blanket single', 2, 260, 520, 'Confirm'),
(12, 8, 'Prajnakamath@gmail.com', 'Bath robe', 1, 90, 90, 'Confirm'),
(13, 5, 'Mary12@gmail.com', 'Wash and Fold', 3, 70, 210, 'Confirm'),
(14, 5, 'Mary12@gmail.com', 'Bedsheet single', 1, 90, 90, 'Confirm'),
(15, 5, 'Mary12@gmail.com', 'Steam Press ', 3, 25, 75, 'Confirm');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `email_id` varchar(30) NOT NULL,
  `b_date` date NOT NULL,
  `p_date` date NOT NULL,
  `p_time` varchar(20) NOT NULL,
  `quantity` varchar(10) NOT NULL,
  `service1` varchar(30) NOT NULL,
  `service2` varchar(30) NOT NULL,
  `service3` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `pay` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `email_id`, `b_date`, `p_date`, `p_time`, `quantity`, `service1`, `service2`, `service3`, `status`, `pay`) VALUES
(1, 'Ankithanayak@gmail.com', '2021-09-21', '2021-09-22', '10AM-12PM', '3', 'Wash And Fold', 'Dry Clean', 'Steam Press', 'billed', 'paid'),
(2, 'Ankithanayak@gmail.com', '2021-09-22', '2021-09-23', '2PM-4PM', '2', 'Wash And Fold', 'Dry Clean', ' ', 'billed', ''),
(3, 'Harishreekbail@gmail.com', '2021-09-21', '2021-09-22', '4PM-6PM', '5', 'Wash And Fold', 'Dry Clean', 'Steam Press', 'billed', 'paid'),
(4, 'Harishreekbail@gmail.com', '2021-09-24', '2021-09-25', '10AM-12PM', '6', 'Wash And Fold', ' ', 'Steam Press', 'pending', ''),
(5, 'Mary12@gmail.com', '2021-09-21', '2021-09-22', '2PM-4PM', '6', 'Wash And Fold', 'Dry Clean', 'Steam Press', 'billed', 'paid'),
(6, 'Sannidhi@gmail.com', '2021-09-26', '2021-09-28', '4PM-6PM', '4', 'Wash And Fold', 'Dry Clean', ' ', 'pending', ''),
(7, 'Sannidhi@gmail.com', '2021-09-21', '2021-09-22', '10AM-12PM', '1', ' ', 'Dry Clean', ' ', 'pending', ''),
(8, 'Prajnakamath@gmail.com', '2021-09-28', '2021-09-29', '4PM-6PM', '2', ' ', 'Dry Clean', ' ', 'billed', ''),
(9, 'jillb@gmail.com', '2021-09-23', '2021-09-24', '2PM-4PM', '3', ' ', 'Dry Clean', ' ', 'billed', 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `extbill`
--

CREATE TABLE `extbill` (
  `id` int(11) NOT NULL,
  `bno` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `date` varchar(10) NOT NULL,
  `service` varchar(50) NOT NULL,
  `qty` int(10) NOT NULL,
  `price` double NOT NULL,
  `total` double NOT NULL,
  `status` varchar(50) NOT NULL,
  `discount` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `extbill`
--

INSERT INTO `extbill` (`id`, `bno`, `name`, `phone`, `date`, `service`, `qty`, `price`, `total`, `status`, `discount`) VALUES
(1, 1, 'Arathi', '9448549270', '2021-09-21', 'Bath towel light', 1, 50, 50, 'Confirm', '2'),
(2, 1, 'Arathi', '9448549270', '2021-09-21', 'Blouse/Ghagra Top Slik', 2, 80, 160, 'Confirm', '2'),
(3, 1, 'Arathi', '9448549270', '2021-09-21', 'Dupatta Silk', 3, 80, 240, 'Confirm', '2'),
(4, 2, 'Laxminarayana', '9448696790', '2021-09-21', 'Steam Press ', 1, 25, 25, 'Confirm', '1'),
(5, 2, 'Laxminarayana', '9448696790', '2021-09-21', 'Wash and Fold', 2, 70, 140, 'Confirm', '1'),
(6, 3, 'Prajna', '8088953989', '2021-09-23', 'Bath towel heavy', 1, 70, 70, '', '1'),
(7, 3, 'Prajna', '8088953989', '2021-09-23', ' Bedcover single', 1, 120, 120, '', '1'),
(8, 4, 'harishree', '6147483649', '2021-09-25', 'Bath towel heavy', 1, 70, 70, '', ''),
(9, 5, 'jill', '6361723830', '2021-09-23', 'Blouse/Ghagra Top', 1, 60, 60, 'Confirm', '1');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `feedback` varchar(500) NOT NULL,
  `email_id` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `phone`, `feedback`, `email_id`) VALUES
(1, '8147325119', 'Good Service.', 'Ankithanayak@gmail.com'),
(2, '6361723830', 'One of the best service at affordable price.', 'Harishreekbail@gmail.com'),
(3, '7975922659', 'i liked wash and shive service.hygine is well maintained.', 'Mary12@gmail.com'),
(4, '7338209150', 'best Laundry service.pickup timmings is good.', 'Sannidhi@gmail.com'),
(5, '8088953989', 'Thanks for best service ever.', 'Prajnakamath@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `price`
--

CREATE TABLE `price` (
  `id` int(11) NOT NULL,
  `pno` varchar(20) NOT NULL,
  `pname` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `price`
--

INSERT INTO `price` (`id`, `pno`, `pname`, `price`) VALUES
(1, 'P81', 'T-shirt', '50'),
(2, 'P87', 'Top', '50'),
(3, 'P69', 'Shirt', '50'),
(4, 'P74', 'Silk Shirt', '70'),
(5, 'P58', 'Safari Shirt', '95'),
(6, 'P95', 'Trouser/Pant', '70'),
(7, 'P34', 'Jeans', '80'),
(8, 'P19', 'Denims', '80'),
(9, 'P57', 'Safari Pant', '125'),
(10, 'P11', 'Blazer/Coat', '190'),
(11, 'P53', 'Pullover/Sweater', '150'),
(12, 'P32', 'Jacket', '140'),
(13, 'P33', 'Jacket-Leather', '390'),
(14, 'P72', 'Shorts', '50'),
(15, 'P92', 'Track Pants', '60'),
(16, 'P54', 'Pyjama', '50'),
(17, 'P79', 'Suit-2 pc', '240'),
(18, 'P80', 'suit-3 pc', '290'),
(19, 'P96', 'Waistcoat', '70'),
(20, 'P97', 'Waistcoatsilk', '120'),
(21, 'P86', 'Tie', '50'),
(22, 'P37', 'Kurta', '75'),
(23, 'P38', 'Kurta Silk', '95'),
(24, 'P68', 'Shervani', '495'),
(25, 'P20', 'Dothi', '75'),
(26, 'P21', 'Dothi Silk', '125'),
(27, 'P62', 'Saree Cotton/Chiffon', '140'),
(28, 'P64', 'Saree silk', '240'),
(29, 'P63', 'Saree Embroidered', '340'),
(30, 'P65', 'Saree Stone Work...', '340'),
(31, 'P12', 'Blouse/Ghagra Top', '60'),
(32, 'P13', 'Blouse/Ghagra Top Slik', '80'),
(33, 'P14', 'Blouse/Ghagra Top(work)', '120'),
(34, 'P60', 'Salwar/Pyjama/Palazzo/Patiala', '50'),
(35, 'P61', 'Salwar/Pyjama/Palazzo/Patiala Silk', '80'),
(36, 'P59', 'Salwar Embroidered/Stone work...', '120'),
(37, 'P39', 'Kurti', '70'),
(38, 'P40', 'Kurti Silk', '90'),
(39, 'P35', 'Kameez', '70'),
(40, 'P36', 'Kameez Silk', '90'),
(41, 'P27', 'Ghagra', '190'),
(42, 'P29', 'Ghagra Silk', '290'),
(43, 'P28', 'Ghagra embroidered', '290'),
(44, 'P30', 'Ghagra wih work', '290'),
(45, 'P25', 'Dupatta/Stole', '50'),
(46, 'P23', 'Dupatta Silk', '80'),
(47, 'P24', 'Dupatta With Work', '140'),
(48, 'P66', 'Shawl', '80'),
(49, 'P67', 'Shawl woolen', '120'),
(50, 'P41', 'Ladies suit', '240'),
(51, 'P98', 'Weastern dress', '190'),
(52, 'P43', 'Long coat', '240'),
(53, 'P46', 'Long jacket', '240'),
(54, 'P22', 'Dress', '190'),
(55, 'P48', 'One piece', '190'),
(56, 'P44', 'Long gown/Maxi', '190'),
(57, 'P45', 'Long gownn with work', '240'),
(58, 'P75', 'Skirt', '60'),
(59, 'P50', 'Petticoat', '60'),
(60, 'P47', 'Night wear', '70'),
(61, 'P31', 'Hand towel', '30'),
(62, 'P4', 'Bath towel light', '50'),
(63, 'P3', 'Bath towel heavy', '70'),
(64, 'P2', 'Bath robe', '90'),
(65, 'P76', 'Sofa cover(per seat)', '80'),
(66, 'P83', 'Table cloth small', '50'),
(67, 'P82', 'Table Cloth big', '90'),
(68, 'P84', 'Table mat(single)', '40'),
(69, 'P85', 'Table napkin(single)', '40'),
(70, 'P7', 'Bedsheet single', '90'),
(71, 'P6', 'Bedsheet double', '120'),
(72, 'P8', 'Bedspread', '120'),
(73, 'P10', 'Blanket single', '260'),
(74, 'P9', 'Blanket double', '360'),
(75, 'P56', 'Quilt single', '260'),
(76, 'P55', 'Quilt double', '360'),
(77, 'P15', 'curtain-cotton per sq.ft', '8'),
(78, 'P16', 'Curtain-nlon/poly per sq.ft', '10'),
(79, 'P17', 'curtain-silk per sq.ft', '14'),
(80, 'P91', 'Toy small', '100'),
(81, 'P90', 'Toy medium ', '200'),
(82, 'P89', 'Toy large', '300'),
(83, 'P88', 'Toy Extra Large', '500'),
(84, 'P71', 'shirt/t-shirt/top/kurta', '50'),
(85, 'P73', 'Silk kurta', '90'),
(86, 'P70', 'Shirt/frock', '50'),
(87, 'P94', 'Trouser/jeans/pant', '50'),
(88, 'P26', 'Formal', '190'),
(89, 'P93', 'Trekking/Boots', '290'),
(90, 'P78', 'Suede shoes', '220'),
(91, 'P77', 'Sports shoes', '220'),
(92, 'P42', 'Loafers', '220'),
(93, 'P49', 'Others', '220'),
(94, 'P52', 'Pillow(single)', '140'),
(95, 'P51', 'Pillow cover(single)', '50'),
(96, 'P18', 'Cushion cover(single)', '50'),
(97, 'P5', 'Bedcover double', '160'),
(98, 'P1', ' Bedcover single', '120'),
(100, 'SP', 'Steam Press ', '25'),
(103, 'WF', 'Wash and Fold', '70');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email_id` varchar(100) NOT NULL,
  `question` varchar(50) NOT NULL,
  `answer` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `confirmpassword` varchar(50) NOT NULL,
  `filename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email_id`, `question`, `answer`, `password`, `confirmpassword`, `filename`) VALUES
(1, 'AnkithaNayak', 'Ankithanayak@gmail.com', 'What is the name of your first school?', 'canara', 'Ankitha123', 'Ankitha123', 'AnkithaNayakAnkithaNayakAnkitha Nayak.jpg'),
(2, 'Harishree', 'Harishreekbail@gmail.com', 'What is the name of your favorite pet?', 'cat', 'Harishree123@', 'Harishree123@', 'HarishreeHarishreeWhatsApp Image 2021-09-07 at 10.05.52 AM.jpeg'),
(3, 'Mary', 'Mary12@gmail.com', 'What high school did you attend?', 'Little Angles', 'Mary@@123', 'Mary@@123', 'MaryMaryFaina.jpg'),
(4, 'Sannidhi', 'Sannidhi@gmail.com', 'What is the name of your favorite pet?', 'dog', 'Sannidhi123@', 'Sannidhi123@', 'SannidhiSannidhiWhatsApp Image 2021-09-07 at 12.04.14 PM.jpeg'),
(5, 'Prajna', 'Prajnakamath@gmail.com', 'What is your best friend name?', 'anusha', 'PrajnaKamath1', 'PrajnaKamath1', 'PrajnaPrajnaIMG-20201227-WA0009.jpg'),
(7, 'Jill B', 'jillb@gmail.com', 'What is the name of your favorite pet?', 'Kitten', 'Jillb@123', 'Jillb@123', 'Jill Bjill.gif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extbill`
--
ALTER TABLE `extbill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `price`
--
ALTER TABLE `price`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `extbill`
--
ALTER TABLE `extbill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `price`
--
ALTER TABLE `price`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
