-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2025 at 06:37 AM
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
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `billing_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `billing_address` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `payment_status` enum('Paid','Unpaid') DEFAULT 'Unpaid',
  `billing_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing`
--

INSERT INTO `billing` (`billing_id`, `user_id`, `order_id`, `billing_address`, `city`, `postal_code`, `country`, `payment_status`, `billing_date`) VALUES
(1, 2, 11, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-06 02:46:16'),
(2, 2, 12, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-15 02:56:37'),
(3, 2, 13, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-15 02:58:24'),
(4, 2, 15, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-15 03:05:27'),
(5, 2, 16, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-22 02:21:30'),
(6, 2, 17, 'Panaon', NULL, NULL, 'Philippines', 'Paid', '2025-05-22 02:29:20');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'Dark'),
(2, 'White'),
(3, 'Milk'),
(4, 'Bittersweet'),
(5, 'Semi Sweet'),
(6, 'Ruby'),
(7, 'Unsweetened'),
(8, 'Vegan');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Completed','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `shipping_address` text DEFAULT NULL,
  `shipping_method` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_price`, `status`, `order_date`, `shipping_address`, `shipping_method`, `updated_at`) VALUES
(3, 1, 80.00, 'Pending', '2025-05-05 13:04:59', ', , ', NULL, '2025-05-05 13:04:59'),
(4, 1, 80.00, 'Pending', '2025-05-05 13:05:03', ', , ', NULL, '2025-05-05 13:05:03'),
(5, 1, 80.00, 'Pending', '2025-05-05 13:05:28', ', , ', NULL, '2025-05-05 13:05:28'),
(6, 1, 80.00, 'Pending', '2025-05-05 13:05:58', ', , ', NULL, '2025-05-05 13:05:58'),
(7, 1, 80.00, 'Pending', '2025-05-06 01:36:20', ', , ', NULL, '2025-05-06 01:36:20'),
(8, 1, 80.00, 'Pending', '2025-05-06 01:38:11', ', , ', NULL, '2025-05-06 01:38:11'),
(9, 1, 0.00, 'Pending', '2025-05-06 01:55:08', ', , ', NULL, '2025-05-06 01:55:08'),
(10, 1, 80.00, 'Pending', '2025-05-06 01:58:23', ', , , , ', NULL, '2025-05-06 01:58:23'),
(11, 2, 290.00, 'Pending', '2025-05-06 02:46:16', 'Panaon, Philippines', NULL, '2025-05-06 02:46:16'),
(12, 2, 246.00, 'Pending', '2025-05-15 02:56:37', 'Panaon, Philippines', NULL, '2025-05-15 02:56:37'),
(13, 2, 246.00, 'Pending', '2025-05-15 02:58:24', 'Panaon, Philippines', NULL, '2025-05-15 02:58:24'),
(14, 2, 148.00, 'Pending', '2025-05-15 03:04:28', 'Panaon, Philippines', NULL, '2025-05-15 03:04:28'),
(15, 2, 148.00, 'Pending', '2025-05-15 03:05:27', 'Panaon, Philippines', NULL, '2025-05-15 03:05:27'),
(16, 2, 120.00, 'Pending', '2025-05-22 02:21:30', 'Panaon, Philippines', NULL, '2025-05-22 02:21:30'),
(17, 2, 1430.00, 'Pending', '2025-05-22 02:29:20', 'Panaon, Philippines', NULL, '2025-05-22 02:29:20');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price_per_unit` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price_per_unit`) VALUES
(7, 9, 33, 1, 0.00),
(8, 10, 33, 1, 80.00),
(9, 11, 33, 2, 120.00),
(10, 12, 44, 2, 98.00),
(11, 13, 44, 2, 98.00),
(12, 15, 44, 1, 98.00),
(13, 16, 55, 1, 70.00),
(14, 17, 58, 6, 80.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(100) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `price`, `category_id`, `stock_quantity`, `created_at`, `image_path`) VALUES
(33, 'Amul Dark Chocolate', 'Rich & Intense Flavor of Dark chocolate boasts a deep, complex taste with a perfect balance of bitterness and subtle sweetness. Its rich cocoa notes linger on the palate, making it a favorite for true chocolate connoisseurs.', 120.00, 1, 98, '2025-04-28 08:08:56', 'chocolate/amuldc.jpg'),
(34, 'Baker\'s Bittersweet Chocolate', 'Deep & Bold Flavor – Bittersweet chocolate has a rich, intense cocoa taste with a slight hint of sweetness. Its high cocoa content, usually 60% or more, creates a complex flavor profile that balances deep chocolatey richness with a subtle bitterness.', 90.00, 4, 100, '2025-04-28 08:08:56', 'chocolate/bakerbsc.jpg'),
(35, 'Baker\'s Semisweet Chocolate', 'Versatile for Baking & Snacking – A favorite among bakers, semisweet chocolate is ideal for cookies, brownies, and ganaches. Its balanced flavor makes it suitable for both desserts and standalone treats.', 95.00, 5, 100, '2025-04-28 08:08:56', 'chocolate/bakerssc.jpg'),
(36, 'Baker\'s Unsweetened Chocolate', 'Pure & Intense Cocoa Flavor – Unsweetened chocolate is made from 100% cocoa solids, delivering a deep, bold, and slightly bitter taste. Without added sugar, it showcases the raw, unfiltered essence of chocolate.', 98.00, 7, 100, '2025-04-28 08:08:56', 'chocolate/bakerunsc.jpg'),
(37, 'Beryl Bittersweet Chocolate', 'Perfect for Baking & Cooking – With its lower sugar content, bittersweet chocolate is a favorite among bakers and chefs. It enhances desserts, ganaches, and savory dishes with its sophisticated, slightly bitter edge.', 89.00, 4, 100, '2025-04-28 08:08:56', 'chocolate/berylbsc.jpg'),
(38, 'Beryl Semisweet Chocolate', 'Balanced Sweetness & Rich Cocoa Flavor – Semisweet chocolate offers a perfect harmony between deep cocoa richness and moderate sweetness. With a cocoa content typically ranging from 50% to 60%, it provides a smooth yet slightly bitter taste that appeals to a wide range of chocolate lovers.', 99.00, 5, 100, '2025-04-28 08:08:56', 'chocolate/berylssc.jpg'),
(39, 'Cadbury Dark Chocolate', 'Health Benefits of Dark Chocolate packed with antioxidants and minerals, dark chocolate supports heart health, brain function, and mood enhancement. Its high cocoa content makes it a guilt-free indulgence with potential wellness benefits.', 80.00, 1, 50, '2025-04-28 08:08:56', 'chocolate/cadburydarc.jpg'),
(40, 'Cadbury Milk Chocolate', 'Creamy & Sweet Flavor – Milk chocolate is known for its smooth, velvety texture and balanced sweetness. The addition of milk gives it a mild, creamy taste that melts effortlessly on the tongue, making it a delightful treat for all ages.', 82.00, 3, 70, '2025-04-28 08:10:44', 'chocolate/cadburymc.jpg'),
(41, 'Callebaut Ruby Chocolate', 'Unique Berry-Like Flavor – Ruby chocolate offers a distinctive taste profile with natural berry notes and a subtle tanginess. Unlike other chocolates, it requires no added flavors or colors to achieve its fruity character and rosy hue.', 110.00, 6, 40, '2025-04-28 08:10:45', 'chocolate/callebautrac.jpg'),
(42, 'Choceur White Chocolate', 'Sweet & Creamy Flavor – White chocolate is rich and indulgently sweet, with a smooth, buttery taste. Made from cocoa butter, sugar, and milk solids, it lacks cocoa solids, giving it a distinctively mild yet decadent flavor.', 107.00, 2, 70, '2025-04-28 08:10:45', 'chocolate/choceurwhc.jpg'),
(43, 'Dutch Bittersweet Chocolate', 'Smooth Yet Intense Texture – Bittersweet chocolate melts smoothly on the tongue while delivering a full-bodied cocoa experience. Its firm texture makes it ideal for eating alone or adding depth to gourmet confections.', 99.00, 4, 60, '2025-04-28 08:10:45', 'chocolate/ghirarbsc.jpg'),
(44, 'Dutch Dark Chocolate', 'Silky & Smooth Texture, Depending on its cocoa percentage, dark chocolate can range from velvety smooth to slightly grainy, offering a luxurious melt-in-your-mouth experience that pairs well with coffee, wine, or nuts.', 98.00, 1, 73, '2025-04-28 08:10:45', 'chocolate/dutchedc.png'),
(45, 'Dutch Unsweetened Chocolate', 'Essential for Baking & Cooking – A staple in baking, unsweetened chocolate is perfect for recipes where sugar is added separately. It provides a strong chocolate foundation for brownies, cakes, and savory dishes like mole sauce.', 89.00, 7, 100, '2025-04-28 08:10:45', 'chocolate/dutcheunsc.jpg'),
(46, 'Galaxy Vegan Chocolate', 'Galaxy Vegan chocolate is made without any animal products, using plant-based ingredients like cocoa butter, coconut milk, or almond milk for a creamy and indulgent experience. It\'s perfect for those following a vegan or lactose-free lifestyle.', 120.00, 8, 40, '2025-04-28 08:10:45', 'chocolate/galaxyvec.jpg'),
(47, 'Ghirardelli Bittersweet Chocolate', 'Antioxidant-Rich & Satisfying – Packed with antioxidants and flavonoids, bittersweet chocolate offers potential health benefits while delivering a satisfying, less sugary alternative to milk chocolate. It\'s a guilt-free indulgence for those who appreciate dark, refined flavors.', 85.00, 4, 65, '2025-04-28 08:10:45', 'chocolate/ghirardellibsc.jpg'),
(48, 'Ghirardelli Semisweet Chocolate', 'Smooth & Satisfying Texture – With a creamy yet firm consistency, semisweet chocolate melts beautifully in the mouth or when used in recipes. Its silky texture enhances the indulgent chocolate experience.', 70.00, 5, 40, '2025-04-28 08:10:45', 'chocolate/ghirardellisisc.jpg'),
(49, 'Ghirardelli Unsweetened Chocolate', 'Rich & Velvety Texture – Despite its bitterness, unsweetened chocolate has a smooth, melt-in-your-mouth consistency, making it ideal for creating creamy ganaches, frostings, and decadent desserts.', 83.00, 7, 40, '2025-04-28 08:10:45', 'chocolate/ghirarusc.jpg'),
(50, 'Helbert White Chocolate', 'Velvety & Smooth Texture – With its high cocoa butter content, white chocolate has a luxurious, melt-in-your-mouth texture. Its creamy consistency makes it perfect for both snacking and baking.', 120.00, 2, 85, '2025-04-28 08:10:45', 'chocolate/helbertwc.jpg'),
(51, 'Hershey\'s Dark Chocolate', 'Versatile & Gourmet, from artisanal bars to decadent desserts, dark chocolate elevates any treat. Its bold taste complements everything from fruity to spicy flavors, making it a staple in both sweet and savory culinary creations.', 89.00, 1, 70, '2025-04-28 08:10:45', 'chocolate/hersheysdarc.png'),
(52, 'Hershey\'s Milk Chocolate', 'Indulgent & Comforting – With its rich and satisfying consistency, milk chocolate is the ultimate comfort food. Its perfect blend of cocoa, milk, and sugar creates a soothing and irresistible experience.', 90.00, 3, 70, '2025-04-28 08:10:45', 'chocolate/hersheysmc.png'),
(53, 'Kisses Milk Chocolate', 'Smooth & Buttery Texture – The presence of milk solids gives milk chocolate a soft, luscious texture that melts quickly in the mouth, providing a silky and enjoyable sensation with every bite.', 90.00, 3, 50, '2025-04-28 08:10:45', 'chocolate/kissesmic.jpg'),
(54, 'KitKat Ruby Chocolate', 'Naturally Pink Hue – Made from specially processed ruby cocoa beans, this chocolate\'s stunning pink color is completely natural, without any added dyes or flavors, making it as visually striking as it is delicious.', 85.00, 6, 30, '2025-04-28 08:10:45', 'chocolate/kitkatrc.jpg'),
(55, 'KitKat Vegan Chocolate', 'Rich & Pure Cocoa Flavor – Crafted from high-quality cocoa beans, vegan chocolate delivers an intense, deep chocolate taste without compromising on flavor. Whether dark, milk-style, or infused with plant-based flavors, it satisfies any chocolate craving.', 70.00, 8, 59, '2025-04-28 08:10:45', 'chocolate/kitkatvc.jpg'),
(56, 'Lindt Milk Chocolate', 'Versatile & Crowd-Pleasing – From chocolate bars to desserts, milk chocolate is a staple in confections. Its mild yet delicious flavor pairs beautifully with caramel, nuts, and fruits, making it a favorite in candies and baked goods.', 102.00, 3, 100, '2025-04-28 08:10:45', 'chocolate/milkamc.jpg'),
(57, 'Lindt Unsweetened Chocolate', 'Packed with Antioxidants & Nutrients – With no added sugar or dairy, unsweetened chocolate is rich in antioxidants, fiber, and essential minerals like iron and magnesium, offering potential health benefits for those who enjoy its pure cocoa intensity.', 105.00, 7, 50, '2025-04-28 08:10:45', 'chocolate/lindtunsc.jpg'),
(58, 'Lindt Vegan Chocolate', 'Smooth & Guilt-Free Indulgence – With a silky texture and natural sweetness from ingredients like coconut sugar or maple syrup, vegan chocolate offers a deliciously smooth melt while being free from artificial additives and animal byproducts.', 80.00, 8, 77, '2025-04-28 08:11:12', 'chocolate/lindtvc.jpg'),
(59, 'Magnum Ruby Chocolate', 'Smooth & Velvety Texture – With a creamy and luscious consistency, ruby chocolate melts effortlessly in the mouth, offering a luxurious chocolate experience with a hint of fruitiness.', 120.00, 6, 30, '2025-04-28 08:11:12', 'chocolate/magnumrac.jpg'),
(60, 'Milka White Chocolate', 'Delicate & Indulgent – Unlike dark or milk chocolate, white chocolate offers a delicate sweetness without bitterness. Its rich, milky profile makes it a favorite for those who enjoy a softer, more comforting chocolate experience.', 90.00, 2, 80, '2025-04-28 08:11:12', 'chocolate/milkawc.jpg'),
(61, 'Roughly Semi Sweet Chocolate', 'Less Sugar, More Cocoa Goodness – Compared to milk chocolate, semisweet chocolate contains less sugar and more cocoa, offering a richer taste with potential health benefits from antioxidants and flavonoids.', 109.00, 5, 29, '2025-04-28 08:11:12', 'chocolate/roughlychoppedssc.jpg'),
(62, 'Rhythm Vegan Chocolate', 'Sustainable & Ethical Choice – Often made with ethically sourced cocoa and eco-friendly ingredients, vegan chocolate supports sustainable farming and fair trade practices, making it a conscious treat for both chocolate lovers and the planet.', 123.00, 8, 30, '2025-04-28 08:11:12', 'chocolate/nomovec.jpg'),
(63, 'Toffifee White Chocolate', 'Versatile & Gourmet – White chocolate pairs beautifully with fruits, nuts, and spices like vanilla or cinnamon. Whether drizzled over desserts, blended into drinks, or enjoyed on its own, it adds a touch of elegance to any treat.', 131.00, 2, 60, '2025-04-28 08:11:13', 'chocolate/toffifeewhic.jpg'),
(64, 'XOXOX Ruby Chocolate', 'Innovative & Versatile – A modern addition to the chocolate world, ruby chocolate is perfect for gourmet desserts, confections, and pairing with fruit, nuts, or sparkling wine for an elegant twist', 121.00, 6, 30, '2025-04-28 08:11:13', 'chocolate/xoxoxrac.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('Paid','Failed','Pending') DEFAULT 'Pending',
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `order_id`, `payment_method`, `payment_status`, `transaction_date`) VALUES
(1, 9, 'Cash on Delivery', 'Pending', '2025-05-06 01:55:08'),
(2, 10, 'Cash on Delivery', 'Pending', '2025-05-06 01:58:23'),
(3, 11, 'MasterCard ending in 6789', 'Paid', '2025-05-06 02:46:16'),
(4, 12, 'Visa ending in 7788', 'Paid', '2025-05-15 02:56:37'),
(5, 13, 'Visa ending in 7788', 'Paid', '2025-05-15 02:58:24'),
(6, 15, 'Visa ending in 7788', 'Paid', '2025-05-15 03:05:27'),
(7, 16, 'MasterCard ending in 7788', 'Paid', '2025-05-22 02:21:30'),
(8, 17, 'Visa ending in 7788', 'Paid', '2025-05-22 02:29:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'guest', 'guest@example.com', 'guestpassword', 'customer', '2025-05-05 13:04:59'),
(2, 'DM', 'empasdm7@gmail.com', 'empas123', 'admin', '2025-05-06 02:46:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`billing_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_items_order_fk` (`order_id`),
  ADD KEY `order_items_product_fk` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `product-category` (`category_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `billing_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `billing`
--
ALTER TABLE `billing`
  ADD CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `billing_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `product-category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
