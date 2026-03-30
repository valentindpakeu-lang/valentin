-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 30 mars 2026 à 16:26
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `airtel_tchad`
--

-- --------------------------------------------------------

--
-- Structure de la table `credit_transfers`
--

CREATE TABLE `credit_transfers` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_phone` varchar(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `ussd_code` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `recharge_codes`
--

CREATE TABLE `recharge_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_by` int(11) DEFAULT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `recharge_codes`
--

INSERT INTO `recharge_codes` (`id`, `code`, `amount`, `is_used`, `used_by`, `used_at`, `created_at`) VALUES
(1, 'AIR1000TEST1', 1000.00, 0, NULL, NULL, '2026-03-28 23:54:27'),
(2, 'AIR1000TEST2', 1000.00, 0, NULL, NULL, '2026-03-28 23:54:27'),
(3, 'AIR2000TEST1', 2000.00, 0, NULL, NULL, '2026-03-28 23:54:27'),
(4, 'AIR5000TEST1', 5000.00, 0, NULL, NULL, '2026-03-28 23:54:27');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` enum('recharge','internet','forfait') NOT NULL,
  `icon` varchar(50) DEFAULT 'fa-mobile-alt',
  `popular` tinyint(1) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `category`, `icon`, `popular`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Recharge Airtel 500 FCFA', 'Crédit communication valable 7 jours', 500.00, 'recharge', 'fa-mobile-alt', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(2, 'Recharge Airtel 1000 FCFA', 'Crédit communication valable 30 jours', 1000.00, 'recharge', 'fa-mobile-alt', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(3, 'Recharge Airtel 2000 FCFA', 'Crédit communication valable 30 jours', 2000.00, 'recharge', 'fa-mobile-alt', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(4, 'Recharge Airtel 5000 FCFA', 'Crédit communication valable 60 jours', 5000.00, 'recharge', 'fa-mobile-alt', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(5, 'Recharge Airtel 10000 FCFA', 'Crédit communication valable 90 jours', 10000.00, 'recharge', 'fa-mobile-alt', 0, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(6, 'Forfait Internet 500 Mo', '500 Mo valable 7 jours', 1000.00, 'internet', 'fa-wifi', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(7, 'Forfait Internet 1 Go', '1 Go valable 7 jours', 1500.00, 'internet', 'fa-wifi', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(8, 'Forfait Internet 2 Go', '2 Go valable 15 jours', 2500.00, 'internet', 'fa-wifi', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(9, 'Forfait Internet 5 Go', '5 Go valable 30 jours', 5000.00, 'internet', 'fa-wifi', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(10, 'Forfait Internet 10 Go', '10 Go valable 30 jours', 10000.00, 'internet', 'fa-wifi', 0, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(11, 'Forfait Social 24h', 'Appels et SMS illimités vers Airtel 24h', 200.00, 'forfait', 'fa-users', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(12, 'Forfait Semaine', 'Appels et SMS illimités vers Airtel 7 jours', 1000.00, 'forfait', 'fa-calendar-week', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(13, 'Forfait Mois', 'Appels et SMS illimités vers Airtel 30 jours', 3500.00, 'forfait', 'fa-calendar-alt', 1, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(14, 'Pack Famille', 'Appels illimités vers 5 numéros Airtel', 5000.00, 'forfait', 'fa-heart', 0, 1, '2026-03-28 22:12:02', '2026-03-28 22:12:02'),
(15, 'administrateur', '', 10000.00, 'recharge', 'fa-mobile-alt', 1, 1, '2026-03-29 17:40:13', '2026-03-29 17:40:13');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `data` text DEFAULT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','textarea','number','boolean','json') DEFAULT 'text',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `updated_at`) VALUES
(1, 'site_name', 'Point Airtel Tchad', 'text', '2026-03-28 22:12:05'),
(2, 'site_phone', '+235 60 34 95 94', 'text', '2026-03-29 09:56:57'),
(3, 'site_whatsapp', '+235 60 34 95 94', 'text', '2026-03-29 09:56:57'),
(4, 'site_email', 'contact@airteltchad.com', 'text', '2026-03-28 22:12:05'),
(5, 'site_address', 'N\'Djamena, Tchad', 'text', '2026-03-28 22:12:05'),
(6, 'site_hours', 'Lundi - Vendredi: 8h - 20h, Samedi: 9h - 18h, Dimanche: 10h - 14h', 'textarea', '2026-03-28 22:12:05'),
(7, 'site_logo', 'assets/images/logo.png', 'text', '2026-03-28 22:12:05'),
(8, 'maintenance_mode', '0', 'boolean', '2026-03-28 22:12:05'),
(9, 'airtel_money_active', '1', 'boolean', '2026-03-28 22:12:05');

-- --------------------------------------------------------

--
-- Structure de la table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `text` text NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonials`
--

INSERT INTO `testimonials` (`id`, `user_id`, `name`, `position`, `text`, `rating`, `approved`, `created_at`) VALUES
(1, NULL, 'Moussa Ali', 'Client depuis 2023', 'Service rapide et fiable. Les recharges sont instantanées. Je recommande vivement !', 5, 1, '2026-03-28 22:12:06'),
(2, NULL, 'Fatima Mahamat', 'Cliente régulière', 'Très satisfaite du service. Les codes sont toujours valides et le support est excellent.', 5, 1, '2026-03-28 22:12:06'),
(3, NULL, 'Adam Hassan', 'Entrepreneur', 'Je gère toutes mes recharges Airtel ici. Simple, rapide et sécurisé.', 4, 1, '2026-03-28 22:12:06');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `items` text NOT NULL,
  `method` enum('airtel_money','cash') NOT NULL,
  `recharge_code` varchar(50) DEFAULT NULL,
  `ussd_code` varchar(50) DEFAULT NULL,
  `credit_code` varchar(50) DEFAULT NULL,
  `status` enum('pending','completed','failed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `phone`, `name`, `total`, `items`, `method`, `recharge_code`, `ussd_code`, `credit_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', '1WV0M211QC', '1WV0M211QC', NULL, 'completed', '2026-03-29 00:36:33', '2026-03-29 00:36:33'),
(2, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', 'TGJZKALFGZ', 'TGJZKALFGZ', NULL, 'completed', '2026-03-29 00:36:33', '2026-03-29 00:36:33'),
(3, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', 'TFAPWLQTRP', 'TFAPWLQTRP', NULL, 'completed', '2026-03-29 00:36:34', '2026-03-29 00:36:34'),
(4, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', '2ZBVYMSAAP', '2ZBVYMSAAP', NULL, 'completed', '2026-03-29 00:36:34', '2026-03-29 00:36:34'),
(5, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', 'DDS8QAB5CA', 'DDS8QAB5CA', NULL, 'completed', '2026-03-29 00:36:34', '2026-03-29 00:36:34'),
(6, 2, '60349594', 'valentin', 500.00, '[{\"name\":\"Recharge Airtel\",\"amount\":500,\"quantity\":1}]', '', 'Z8FTTFQSVS', 'Z8FTTFQSVS', NULL, 'completed', '2026-03-29 00:36:36', '2026-03-29 00:36:36'),
(7, 2, '60349594', 'valentin', 1000.00, '[{\"name\":\"Recharge Airtel\",\"amount\":1000,\"quantity\":1}]', '', 'B0SJFCF7QX', 'B0SJFCF7QX', NULL, 'completed', '2026-03-29 00:39:36', '2026-03-29 00:39:36'),
(8, 2, '60349594', 'valentin', 1000.00, '[{\"name\":\"Recharge Airtel\",\"amount\":1000,\"quantity\":1}]', '', 'LPSKUE1FUT', 'LPSKUE1FUT', NULL, 'completed', '2026-03-29 00:39:36', '2026-03-29 00:39:36'),
(9, 2, '60349594', 'valentin', 3000.00, '[{\"id\":2,\"name\":\"Recharge Airtel 1000 FCFA\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":3,\"name\":\"Recharge Airtel 2000 FCFA\",\"price\":\"2000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"}]', 'airtel_money', 'AIRE4A90294', NULL, NULL, 'completed', '2026-03-29 09:18:03', '2026-03-29 09:18:03'),
(10, 2, '60349594', 'valentin', 15000.00, '[{\"id\":4,\"name\":\"Recharge Airtel 5000 FCFA\",\"price\":\"5000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":5,\"name\":\"Recharge Airtel 10000 FCFA\",\"price\":\"10000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"}]', 'cash', 'CMD-20260329-8304', NULL, NULL, 'completed', '2026-03-29 09:19:39', '2026-03-29 10:23:47'),
(11, 2, '60349594', 'valentin', 16000.00, '[{\"id\":2,\"name\":\"Recharge Airtel 1000 FCFA\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":5,\"name\":\"Recharge Airtel 10000 FCFA\",\"price\":\"10000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":4,\"name\":\"Recharge Airtel 5000 FCFA\",\"price\":\"5000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"}]', 'airtel_money', 'AIR125D9546', NULL, NULL, 'completed', '2026-03-29 09:30:13', '2026-03-29 09:30:13'),
(12, NULL, '60123456', 'ali', 1200.00, '[{\"id\":12,\"name\":\"Forfait Semaine\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-calendar-week\"},{\"id\":11,\"name\":\"Forfait Social 24h\",\"price\":\"200.00\",\"quantity\":1,\"icon\":\"fa-users\"}]', 'airtel_money', 'AIRADF73CA7', NULL, NULL, 'completed', '2026-03-29 11:19:59', '2026-03-29 11:19:59'),
(13, 4, '60123456', 'ali', 3500.00, '[{\"id\":2,\"name\":\"Recharge Airtel 1000 FCFA\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":1,\"name\":\"Recharge Airtel 500 FCFA\",\"price\":\"500.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":3,\"name\":\"Recharge Airtel 2000 FCFA\",\"price\":\"2000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"}]', 'airtel_money', 'AIRB6D70FFA', NULL, NULL, 'completed', '2026-03-29 11:22:21', '2026-03-29 11:22:21'),
(14, 3, '60000000', 'Administrateur', 10000.00, '[{\"name\":\"Recharge Airtel\",\"amount\":10000,\"quantity\":1}]', '', 'KM1C57T8GU', 'KM1C57T8GU', NULL, 'completed', '2026-03-29 18:16:02', '2026-03-29 18:16:02'),
(15, 3, '60349594', 'valentin', 4000.00, '[{\"id\":2,\"name\":\"Recharge Airtel 1000 FCFA\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":3,\"name\":\"Recharge Airtel 2000 FCFA\",\"price\":\"2000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":1,\"name\":\"Recharge Airtel 500 FCFA\",\"price\":\"500.00\",\"quantity\":2,\"icon\":\"fa-mobile-alt\"}]', 'airtel_money', 'AIRFCF5858D', NULL, NULL, 'completed', '2026-03-30 12:42:55', '2026-03-30 12:42:55'),
(16, 2, '60349594', 'valentin', 5000.00, '[{\"name\":\"Recharge Airtel\",\"amount\":5000,\"quantity\":1}]', '', 'CUUS7C0QC3', 'CUUS7C0QC3', NULL, 'completed', '2026-03-30 13:26:14', '2026-03-30 13:26:14'),
(17, NULL, '60349594', 'valentin', 3500.00, '[{\"id\":2,\"name\":\"Recharge Airtel 1000 FCFA\",\"price\":\"1000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":3,\"name\":\"Recharge Airtel 2000 FCFA\",\"price\":\"2000.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"},{\"id\":1,\"name\":\"Recharge Airtel 500 FCFA\",\"price\":\"500.00\",\"quantity\":1,\"icon\":\"fa-mobile-alt\"}]', 'airtel_money', 'AIR624D34D0', NULL, NULL, 'completed', '2026-03-30 14:18:12', '2026-03-30 14:18:12');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `wallet_balance` decimal(10,2) DEFAULT 0.00,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `secret_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `wallet_balance`, `password`, `role`, `created_at`, `updated_at`, `secret_code`) VALUES
(2, 'valentin', NULL, '60349594', 2000000.00, NULL, 'user', '2026-03-28 23:15:25', '2026-03-30 14:26:13', NULL),
(3, 'Administrateur', 'admin@airteltchad.com', '60000000', 1000000.00, '$2y$10$xmNI/9Uuq2X3cX7m5YBxRuzFin/hSxeq0pATc9dbYsXBCmTlAgXDe', 'admin', '2026-03-29 09:56:01', '2026-03-30 14:24:32', '123456'),
(4, 'ali', NULL, '60123456', 0.00, NULL, 'user', '2026-03-29 11:20:47', '2026-03-29 11:20:47', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `credit_transfers`
--
ALTER TABLE `credit_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_receiver` (`receiver_phone`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`);

--
-- Index pour la table `recharge_codes`
--
ALTER TABLE `recharge_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_code` (`code`),
  ADD KEY `idx_used` (`is_used`),
  ADD KEY `used_by` (`used_by`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_popular` (`popular`),
  ADD KEY `idx_active` (`active`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_expires` (`expires_at`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Index pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_approved` (`approved`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `recharge_code` (`recharge_code`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `credit_transfers`
--
ALTER TABLE `credit_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `recharge_codes`
--
ALTER TABLE `recharge_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `credit_transfers`
--
ALTER TABLE `credit_transfers`
  ADD CONSTRAINT `credit_transfers_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `recharge_codes`
--
ALTER TABLE `recharge_codes`
  ADD CONSTRAINT `recharge_codes_ibfk_1` FOREIGN KEY (`used_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
