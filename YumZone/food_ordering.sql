SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `gcash_settings` (
  `id` int(11) NOT NULL,
  `gcash_number` varchar(20) NOT NULL,
  `qr_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `gcash_settings` (`id`, `gcash_number`, `qr_image`) VALUES
(1, '09756614570', 'uploads/gcash_qr.png');

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  `category` varchar(50) NOT NULL DEFAULT 'Uncategorized'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `image`, `status`, `category`) VALUES
(5, 'pancit', 'pampa haba ng buhay pero hindi ng relasyon niyo!', 80.00, 'uploads/1757202249_d.jpg', 'available', 'Uncategorized'),
(6, 'spaghetti', 'pababa pababa ng pababa', 100.00, 'uploads/1757202549_c.avif', 'available', 'Uncategorized'),
(7, 'milk tea', 'malamig', 75.00, 'uploads/1757205735_b.webp', 'available', 'Uncategorized'),
(8, 'coca cola', 'colder than you', 15.00, 'uploads/1757513350_b.webp', 'available', 'Drinks'),
(9, 'juice', 'hehe', 15.00, 'uploads/1757513405_a.webp', 'available', 'Drinks'),
(10, 'milk', 'wow', 20.00, 'uploads/1757513436_c.jpg', 'available', 'Drinks'),
(11, 'burger', 'yummy', 45.00, 'uploads/1757513503_e.jpg', 'available', 'Main Dish');

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment` varchar(20) DEFAULT NULL,
  `ref_number` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_method` varchar(50) DEFAULT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('active','blocked') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `status`) VALUES
(1, 'admin', 'admin@example.com', '0192023a7bbd73250516f069df18b500', 'admin', 'active');

ALTER TABLE `gcash_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `gcash_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

COMMIT;
