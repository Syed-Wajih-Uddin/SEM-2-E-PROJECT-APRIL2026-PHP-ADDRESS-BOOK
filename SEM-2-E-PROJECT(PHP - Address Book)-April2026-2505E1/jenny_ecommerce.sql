-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2026 at 09:01 PM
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
-- Database: `jenny_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Makeup', '2026-04-10 16:10:58'),
(2, 'Skincare', '2026-04-10 16:10:58'),
(3, 'Imitation Jewelry', '2026-04-10 16:10:58'),
(4, 'Fragrances', '2026-04-10 16:10:58'),
(5, 'Hair Care', '2026-04-10 16:10:58');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `work_phone` varchar(20) DEFAULT NULL,
  `cell_phone` varchar(20) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `address`, `email`, `work_phone`, `cell_phone`, `date_of_birth`, `category`, `remarks`, `registered_at`) VALUES
(1, 'Demo User', '123 Beauty Street, Fashion District', 'demo@email.com', '1234567890', '9876543210', '1990-01-01', 'Regular', 'Test account for demonstration', '2026-04-10 16:10:58'),
(2, 'harry', 'hyderabad', 'harry@gmail.com', '12456', '789546', '2026-04-11', 'VIP', '', '2026-04-11 13:42:48'),
(3, 'Maria', 'latifabad,unit:9', 'maria124@gmail.com', '123456789', '789456123', '2026-04-12', 'VIP', 'Leave at front door, no plastic bags, gift wrap', '2026-04-12 17:39:45');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `client_id`, `order_date`, `total_amount`, `status`) VALUES
(1, 2, '2026-04-11 13:42:48', 339.86, 'pending'),
(2, 2, '2026-04-11 13:49:47', 36.98, 'pending'),
(3, 3, '2026-04-12 17:39:45', 467.64, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 23, 12, 24.99),
(2, 1, 35, 2, 19.99),
(3, 2, 34, 1, 16.99),
(4, 2, 35, 1, 19.99),
(5, 3, 1, 15, 12.99),
(6, 3, 2, 1, 24.99),
(7, 3, 4, 4, 21.99),
(8, 3, 8, 16, 9.99);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `description`, `stock`, `created_at`, `image`) VALUES
(1, 1, 'Matte Ruby Lipstick', 12.99, 'Long-lasting matte finish, highly pigmented', 50, '2026-04-11 07:37:56', '69db7332a2d1d.png'),
(2, 1, 'Liquid Silk Foundation', 24.99, 'Natural coverage, all day wear, SPF 15', 40, '2026-04-11 07:37:56', '69db72fbc6011.png'),
(3, 1, 'Velvet Eyeshadow Palette', 19.99, '12 vibrant shades for any occasion', 35, '2026-04-11 07:37:56', '69db75cf89bbb.png'),
(4, 1, 'Rose Gold Highlighter', 21.99, 'Luxury baked highlighter with gold flakes', 40, '2026-04-11 07:37:56', '69db74abe7536.png'),
(5, 1, 'Cream Blush Stick', 16.99, 'Cream blush with rose extract, natural flush', 55, '2026-04-11 07:37:56', '69db70accff1a.png'),
(6, 1, 'Gel Eyeliner Pencil', 12.99, 'Waterproof gel eyeliner, smudge-proof 24h', 60, '2026-04-11 07:37:56', '69db715317f88.png'),
(7, 1, 'Lip Gloss Set', 14.99, 'Set of 3 shiny lip glosses with fruit extracts', 70, '2026-04-11 07:37:56', '69db72c811bf8.png'),
(8, 1, 'Matte Setting Spray', 9.99, 'Long‑lasting setting spray with rose water', 80, '2026-04-11 07:37:56', '69db7356bb02c.png'),
(9, 2, 'Snail Repair Cream', 32.99, 'Contains 92% snail mucin for anti-aging', 45, '2026-04-11 07:37:56', '69db74fb5e3c2.png'),
(10, 2, 'Thermal Spring Mist', 15.99, 'Soothing mineral spray from French Alps', 80, '2026-04-11 07:37:56', '69db7570e383d.png'),
(12, 2, 'Rice Enzyme Wash', 18.99, 'Gentle exfoliating powder with fermented rice', 60, '2026-04-11 07:37:56', '69db7456efe24.png'),
(13, 2, 'Hyaluronic Acid Ampoule', 27.99, 'Concentrated HA for intense moisture', 50, '2026-04-11 07:37:56', '69db71a8bd998.png'),
(14, 2, 'Niacinamide Toner Mist', 14.99, 'pH-balancing toner with 5% niacinamide', 75, '2026-04-11 07:37:56', '69db73f7ed12f.png'),
(15, 2, 'Retinol Night Cream', 28.99, 'Encapsulated retinol for fine lines', 40, '2026-04-11 07:37:56', '69db743193bee.png'),
(16, 2, 'Tea Tree Treatment', 11.99, 'Natural tea tree oil, fast-acting on blemishes', 100, '2026-04-11 07:37:56', '69dbd50ab2c19.png'),
(17, 3, 'Gold Plated Earrings', 19.99, 'Elegant imitation jewelry, hypoallergenic', 100, '2026-04-11 07:37:56', '69db7175755c6.png'),
(18, 3, 'Pearl Necklace Set', 29.99, 'Beautiful faux pearls with silver chain', 75, '2026-04-11 07:37:56', '69db741ad5f0b.png'),
(19, 3, 'Crystal Bracelet Charm', 14.99, 'Shimmering crystals, adjustable size', 120, '2026-04-11 07:37:56', '69db70be615de.png'),
(20, 3, 'Venice Bead Necklace', 34.99, 'Handmade Murano glass beads from Venice', 30, '2026-04-11 07:37:56', '69db75f13b729.jpeg'),
(21, 3, 'Istanbul Gold Cuff', 29.99, 'Turkish-inspired bangle with intricate filigree', 45, '2026-04-11 07:37:56', '69db71e6d3c2e.jfif'),
(22, 3, 'Jaipur Kundan Earrings', 39.99, 'Indian kundan and polki imitation jewelry', 25, '2026-04-11 07:37:56', '69db71fe2f2fc.jfif'),
(23, 3, 'Bali Silver Pendant', 24.99, 'Sterling silver-plated pendant with moonstone', 60, '2026-04-11 07:37:56', '69db703f8dccb.jfif'),
(24, 3, 'MorocGlow', 19.99, 'Colorful enamel bangle with Berber patterns', 70, '2026-04-11 07:37:56', '69db73b54c1fd.jfif'),
(25, 4, 'Rose Perfume Oil', 39.99, 'Romantic floral scent, long-lasting', 25, '2026-04-11 07:37:56', '69db74d87c17c.jfif'),
(26, 4, 'Vanilla Body Mist', 24.99, 'Sweet and warm fragrance, daily wear', 40, '2026-04-11 07:37:56', '69dbd567d4798.png'),
(27, 4, 'Grasse Jasmine Perfume', 49.99, 'Floral fragrance from the perfume capital', 25, '2026-04-11 07:37:56', '69db7190ae89a.jfif'),
(28, 4, 'Florence Leather EDP', 54.99, 'Italian luxury scent with leather notes', 20, '2026-04-11 07:37:56', '69db713b7af95.jfif'),
(29, 4, 'Dubai Oudh Musk', 64.99, 'Traditional Arabian attar with agarwood', 15, '2026-04-11 07:37:56', '69db70f16bf06.jfif'),
(30, 4, 'Tokyo Cherry Blossom', 28.99, 'Light, floral body spray inspired by Sakura', 60, '2026-04-11 07:37:56', '69db758be539b.jfif'),
(31, 4, 'London Rain EDT', 37.99, 'Fresh, ozonic scent evoking London drizzle', 40, '2026-04-11 07:37:56', '69db7314838c1.jfif'),
(32, 4, 'Rio Carnival Splash', 24.99, 'Tropical fruity splash with passionfruit', 70, '2026-04-11 07:37:56', '69db748723439.jfif'),
(33, 5, 'Argan Oil Shampoo', 18.99, 'Nourishing and smoothing, sulfate-free', 60, '2026-04-11 07:37:56', '69db70263ea67.jfif'),
(34, 5, 'CocoCare', 16.99, 'Hydrating and detangling for all hair', 55, '2026-04-11 07:37:56', '69db707881e3a.jfif'),
(35, 5, 'Brazilian Keratin Shampoo', 19.99, 'Smoothing shampoo with keratin butter', 55, '2026-04-11 07:37:56', '69db705c8f622.jfif'),
(36, 5, 'Moroccan Argan Mask', 24.99, 'Deep repair mask with organic argan', 40, '2026-04-11 07:37:56', '69db738ddf563.jfif'),
(37, 5, 'Japanese Camellia Oil', 21.99, 'Lightweight oil for shine and frizz', 60, '2026-04-11 07:37:56', '69db721ad59ee.jfif'),
(38, 5, 'Indian Amla Powder', 12.99, 'Traditional Ayurvedic hair wash, natural', 80, '2026-04-11 07:37:56', '69db71c538424.jfif'),
(39, 5, 'Coconut Curl Cream', 17.99, 'Defines curls without crunch, sulfate-free', 65, '2026-04-11 07:37:56', '69db70948a2c6.jfif'),
(40, 5, 'Korean Rice Rinse', 14.49, 'Fermented rice water for strength', 75, '2026-04-11 07:37:56', '69db723f0b28d.jfif'),
(43, 2, 'Vitamin C Serum', 39.99, 'High potency vitamin C + ferulic acid', 30, '2026-04-12 16:12:36', '69dbc474b9da5.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
