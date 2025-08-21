-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 21, 2025 at 04:04 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vk_media_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `category_url`) VALUES
(1, 'Computer and Laptops', 'computer-and-laptops'),
(2, 'Mobile', 'mobile'),
(3, 'Fashion', 'fashion');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(100) DEFAULT NULL,
  `product_pic` varchar(200) DEFAULT NULL,
  `product_name` varchar(200) DEFAULT NULL,
  `product_description` mediumtext,
  `product_quantity` varchar(200) DEFAULT NULL,
  `product_amount` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `category`, `product_pic`, `product_name`, `product_description`, `product_quantity`, `product_amount`) VALUES
(1, 'mobile', 'p1.jpg', 'Vivo Y200e 5g', '<ul>\n<li>Display: 6.67-inch Full HD+ AMOLED display with a 120Hz refresh rate</li>\n<li>Processor: Snapdragon 4 Gen 2</li>\n<li>RAM: 6GB/8GB</li>\n<li>Storage: 128GB (expandable via microSD card)</li>\n<li>Rear Camera: 50MP main + 2MP depth sensor</li>\n<li>Front Camera: 16MP</li>\n<li>Battery: 5000mAh with 44W fast charging</li>\n<li>Operating System: Android 14 with FunTouch OS 14</li>\n</ul>', '20', '17968'),
(2, 'mobile', 'p2.jpg', ' Infinix Hot 12', '<ul>\n  <li>Display: 6.82-inch HD+ IPS LCD display</li>\n  <li>Processor: MediaTek Helio G85</li>\n  <li>RAM: 4GB</li>\n  <li>Storage: 64GB (expandable)</li>\n  <li>Battery: 5000mAh</li>\n  <li>Camera: 13MP rear camera, 8MP front camera</li>\n</ul>', '25', '9499'),
(3, 'mobile', 'p3.jpg', 'Samsung S23 Ultra', '<ul>\n  <li>Display: 6.8-inch Dynamic AMOLED 2X display</li>\n  <li>Processor: Qualcomm Snapdragon 8 Gen 2</li>\n  <li>RAM: 12GB</li>\n  <li>Storage: 256GB, 512GB, 1TB</li>\n  <li>Battery: 5000mAh</li>\n  <li>Camera: 200MP main camera, 12MP ultrawide camera, 10MP telephoto camera, 10MP periscope telephoto camera</li>\n</ul>', '40', '71999'),
(4, 'mobile', 'p4.jpg', 'I phone 14 Pro max', '<ul>\r\n  <li>Display: 6.7-inch Super Retina XDR display with ProMotion (up to 1Hz-120Hz adaptive refresh rate)</li>\r\n  <li>Processor: Apple A16 Bionic chip</li>\r\n  <li>RAM: 6GB</li>\r\n  <li>Storage: 128GB, 256GB, 512GB, 1TB</li>\r\n  <li>Battery: Up to 29 hours of video playback</li>\r\n  <li>Camera: 48MP Main camera, 12MP Ultra Wide camera, 12MP Telephoto camera</li>\r\n</ul>', '45', '127999'),
(5, 'computer-and-laptops', 'l1.webp', 'Apple MacBook Air (M2, 2022)', '<ul>\r\n<li>Display: 13.6-inch Liquid Retina display</li>\r\n<li>Processor: Apple M2 chip</li>\r\n<li>RAM: 8GB</li>\r\n <li>Storage: 256GB SSD</li>\r\n <li>Battery: Up to 18 hours of battery life</li>\r\n</ul>', '10', '74990'),
(6, 'computer-and-laptops', 'l2.jpg', 'Dell Inspiron 15 (5410)', '<ul>\r\n<li>Display: 15.6-inch FHD display</li>\r\n<li>Processor: 11th Gen Intel Core i5</li>\r\n<li>RAM: 8GB</li>\r\n<li>Storage: 512GB SSD</li>\r\n<li>Battery: Up to 7 hours of battery life</li>\r\n</ul>', '22', '54700'),
(7, 'computer-and-laptops', 'l4.jpg', 'HP Pavilion 16 16-AF0028TU', '<ul>\r\n <li>Display: 16.1-inch FHD display</li>\r\n<li>Processor: 11th Gen Intel Core i5</li>\r\n<li>RAM: 8GB</li>\r\n<li>Storage: 512GB SSD</li>\r\n <li>Battery: Up to 8 hours of battery life</li>\r\n</ul>', '27', '84990'),
(8, 'computer-and-laptops', 'l3.png', ' Lenovo IdeaPad Slim 3', '<ul>\r\n<li>Display: 15.6-inch FHD display</li>\r\n<li>Processor: 11th Gen Intel Core i3</li>\r\n<li>RAM: 4GB</li>\r\n <li>Storage: 256GB SSD</li>\r\n<li>Battery: Up to 6 hours of battery life</li>\r\n</ul>', '31', '39490'),
(10, 'fashion', 'f4.jpg', 'Baggy parashut Cargo Trousers', '<ul>\r\n<li>Material Type: Polycotton</li>\r\n<li>Length: Standard Length </li>\r\n<li>Style: Cargo</li>\r\n<li>Occasion type: Weekend</li>\r\n</ul>', '11', '799'),
(11, 'fashion', 'f3.jpg', 'Baggy Jeans', '<ul>\r\n<li>Material Type: Polycotton</li>\r\n<li>Length: Standard Length </li>\r\n<li>Style: Jeans</li>\r\n<li>Occasion type: Weekend</li>\r\n</ul>', '23', '999'),
(12, 'fashion', 'f1.webp', 'Vintage Brown regular jacket', '<ul>\r\n<li>Material Type: PU</li>\r\n<li>Length: Standard Length </li>\r\n<li>Style: Regular</li>\r\n<li>Pattern: Solid</li>\r\n</ul>', '19', '5999'),
(19, 'mobile', 'oppo.webp', 'Oppo Find N', '  <ul>\r\n        <li><b>Display:</b> 7.1-inch Foldable AMOLED</li>\r\n        <li><b>Processor:</b> Snapdragon 8 Gen 1</li>\r\n        <li><b>RAM:</b> 12GB</li>\r\n        <li><b>Storage:</b> 256GB/512GB</li>\r\n        <li><b>Camera:</b> Triple rear camera (50MP + 50MP + 8MP), 32MP front camera</li>\r\n        <li><b>Battery:</b> 4500mAh</li>\r\n      </ul>', '10', '22220');

-- --------------------------------------------------------

--
-- Table structure for table `receive_order`
--

DROP TABLE IF EXISTS `receive_order`;
CREATE TABLE IF NOT EXISTS `receive_order` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_date` date DEFAULT NULL,
  `p_name` varchar(255) DEFAULT NULL,
  `p_pic` varchar(255) DEFAULT NULL,
  `p_amount` varchar(255) DEFAULT NULL,
  `tp_amount` varchar(255) DEFAULT NULL,
  `p_qty` varchar(255) DEFAULT NULL,
  `c_name` varchar(255) DEFAULT NULL,
  `c_mobile` varchar(255) DEFAULT NULL,
  `c_email` varchar(255) DEFAULT NULL,
  `c_address` varchar(255) DEFAULT NULL,
  `payment_mode` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL,
  `order_status` varchar(255) DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `receive_order`
--

INSERT INTO `receive_order` (`id`, `order_date`, `p_name`, `p_pic`, `p_amount`, `tp_amount`, `p_qty`, `c_name`, `c_mobile`, `c_email`, `c_address`, `payment_mode`, `payment_status`, `order_status`) VALUES
(1, '2025-01-28', 'Samsung S23 Ultra', 'p3.jpg', '71999', '71999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'completed', 'completed'),
(2, '2025-01-28', 'Apple MacBook Air (M2, 2022)', 'l1.webp', '74990', '74990', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(3, '2025-01-28', 'Dell Inspiron 15 (5410)', 'l2.jpg', '54700', '54700', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'completed', 'completed'),
(4, '2025-01-28', 'Baggy Jeans', 'f3.jpg', '999', '999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'completed'),
(5, '2025-01-28', 'Baggy parashut Cargo Trousers', 'f4.jpg', '799', '799', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(6, '2025-01-28', 'Vintage Brown regular jacket', 'f1.webp', '5999', '5999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'pending'),
(7, '2025-01-28', 'Vivo Y200e 5g', 'p1.jpg', '17968', '17968', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(8, '2025-01-28', ' Infinix Hot 12', 'p2.jpg', '9499', '9499', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(9, '2025-01-28', 'Vintage Brown regular jacket', 'f1.webp', '5999', '5999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'pending'),
(10, '2025-01-28', 'I phone 14 Pro max', 'p4.jpg', '127999', '127999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(11, '2025-01-28', 'Baggy parashut Cargo Trousers', 'f4.jpg', '799', '799', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'pending'),
(12, '2025-01-28', 'Baggy Jeans', 'f3.jpg', '999', '999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'pending'),
(13, '2025-01-28', 'Samsung S23 Ultra', 'p3.jpg', '71999', '71999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(14, '2025-01-30', 'Vivo Y200e 5g', 'p1.jpg', '17968', '17968', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(15, '2025-01-30', 'Samsung S23 Ultra', 'p3.jpg', '71999', '71999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(16, '2025-01-30', 'Baggy Jeans', 'f3.jpg', '999', '999', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(17, '2025-01-30', 'HP Pavilion 16 16-AF0028TU', 'l4.jpg', '84990', '84990', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'cod', 'pending', 'pending'),
(18, '2025-01-31', 'Vivo Y200e 5g', 'p1.jpg', '17968', '17968', '1', 'Vansh', '8755584214', 'vanshmalik@gmail.com', 'Bus Stand Baraut', 'online', 'completed', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

DROP TABLE IF EXISTS `register`;
CREATE TABLE IF NOT EXISTS `register` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) DEFAULT NULL,
  `mobile` varchar(100) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `address` mediumtext,
  `password` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `fullname`, `mobile`, `email`, `address`, `password`, `date`) VALUES
(1, 'Vansh Malik', '90123889889', 'vansh@gmail.com', 'Bus Stand Baraut 250611', '202cb962ac59075b964b07152d234b70', '2025-01-27'),
(2, 'Vansh', '8755590909', 'vanshmalik@gmail.com', 'Bus Stand Baraut', '202cb962ac59075b964b07152d234b70', '2025-01-28'),
(3, 'Vansh', '9999999999', 'v@gmail.com', 'Bus Stand', '202cb962ac59075b964b07152d234b70', '2025-01-30'),
(4, 'Vansh', '99009090909', 'vanshh@gmail.com', '123', '202cb962ac59075b964b07152d234b70', '2025-01-30'),
(6, 'alert(\"you are hacked\");', '90909090909', 'rohit@gmail.com', '1111bnbnbnb1', '202cb962ac59075b964b07152d234b70', '2025-02-01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
