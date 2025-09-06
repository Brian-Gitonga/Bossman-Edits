-- Bossman Edits Database Schema
-- Created for PHP backend integration with AI capabilities
-- Version: 2.0.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Database creation
CREATE DATABASE IF NOT EXISTS `bossman_edits` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bossman_edits`;

-- =============================================
-- USERS AND AUTHENTICATION TABLES
-- =============================================

-- Admin users table
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('super_admin','admin','moderator') NOT NULL DEFAULT 'admin',
  `permissions` json DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DJ users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `dj_name` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `subscription_type` enum('free','premium','pro') NOT NULL DEFAULT 'free',
  `subscription_expires` timestamp NULL DEFAULT NULL,
  `credits` int(11) DEFAULT 0,
  `total_downloads` int(11) DEFAULT 0,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by` int(11) DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `email_verification_token` varchar(100) DEFAULT NULL,
  `password_reset_token` varchar(100) DEFAULT NULL,
  `password_reset_expires` timestamp NULL DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `ai_preferences` json DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `referral_code` (`referral_code`),
  KEY `idx_subscription` (`subscription_type`),
  KEY `idx_active` (`is_active`),
  KEY `idx_referred_by` (`referred_by`),
  CONSTRAINT `fk_users_referred_by` FOREIGN KEY (`referred_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SONGS AND MUSIC TABLES
-- =============================================

-- Songs table
CREATE TABLE `songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `artist` varchar(200) NOT NULL,
  `featured_artists` json DEFAULT NULL,
  `album` varchar(200) DEFAULT NULL,
  `genre` varchar(50) NOT NULL,
  `subgenre` varchar(50) DEFAULT NULL,
  `bpm` int(11) DEFAULT NULL,
  `musical_key` varchar(10) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL, -- in seconds
  `release_date` date DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `spotify_url` varchar(255) DEFAULT NULL,
  `apple_music_url` varchar(255) DEFAULT NULL,
  `monetization_status` enum('monetizable','limited','blocked') NOT NULL DEFAULT 'monetizable',
  `copyright_info` text DEFAULT NULL,
  `lyrics` longtext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `total_downloads` int(11) DEFAULT 0,
  `total_plays` int(11) DEFAULT 0,
  `rating_avg` decimal(3,2) DEFAULT 0.00,
  `rating_count` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `ai_generated_tags` json DEFAULT NULL,
  `ai_mood_analysis` json DEFAULT NULL,
  `ai_similarity_score` json DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_genre` (`genre`),
  KEY `idx_artist` (`artist`),
  KEY `idx_monetization` (`monetization_status`),
  KEY `idx_featured` (`is_featured`),
  KEY `idx_trending` (`is_trending`),
  KEY `idx_active` (`is_active`),
  KEY `idx_created_by` (`created_by`),
  FULLTEXT KEY `ft_search` (`title`,`artist`,`album`),
  CONSTRAINT `fk_songs_created_by` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Song files table (for different versions)
CREATE TABLE `song_files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `song_id` int(11) NOT NULL,
  `file_type` enum('original','acapella','instrumental','extended','radio_edit','clean','explicit') NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_url` varchar(500) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `file_format` varchar(10) DEFAULT NULL,
  `bitrate` int(11) DEFAULT NULL,
  `sample_rate` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `download_count` int(11) DEFAULT 0,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_song_id` (`song_id`),
  KEY `idx_file_type` (`file_type`),
  KEY `idx_available` (`is_available`),
  CONSTRAINT `fk_song_files_song_id` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- MARKETPLACE TABLES
-- =============================================

-- Marketplace products table
CREATE TABLE `marketplace_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `category` enum('lower-thirds','logos','drops','templates','graphics','presets') NOT NULL,
  `subcategory` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) DEFAULT 'KSH',
  `image` varchar(255) DEFAULT NULL,
  `gallery_images` json DEFAULT NULL,
  `preview_files` json DEFAULT NULL,
  `download_files` json DEFAULT NULL,
  `features` json DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `total_sales` int(11) DEFAULT 0,
  `total_revenue` decimal(10,2) DEFAULT 0.00,
  `rating_avg` decimal(3,2) DEFAULT 0.00,
  `rating_count` int(11) DEFAULT 0,
  `status` enum('active','inactive','draft') NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) DEFAULT 0,
  `ai_generated_tags` json DEFAULT NULL,
  `ai_category_suggestions` json DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_status` (`status`),
  KEY `idx_featured` (`is_featured`),
  KEY `idx_created_by` (`created_by`),
  FULLTEXT KEY `ft_search` (`name`,`description`),
  CONSTRAINT `fk_marketplace_products_created_by` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- ORDERS AND TRANSACTIONS TABLES
-- =============================================

-- Orders table
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_type` enum('subscription','marketplace','credits') NOT NULL,
  `status` enum('pending','processing','completed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'KSH',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `billing_info` json DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_order_type` (`order_type`),
  KEY `idx_status` (`status`),
  KEY `idx_payment_status` (`payment_status`),
  CONSTRAINT `fk_orders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order items table
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `item_type` enum('song','marketplace_product','subscription','credits') NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) NOT NULL,
  `item_description` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_item_type` (`item_type`),
  KEY `idx_item_id` (`item_id`),
  CONSTRAINT `fk_order_items_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DOWNLOADS AND ACTIVITY TABLES
-- =============================================

-- Downloads table
CREATE TABLE `downloads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `file_id` int(11) NOT NULL,
  `download_type` enum('free','premium','purchased') NOT NULL,
  `credits_used` int(11) DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `download_url` varchar(500) DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `downloaded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_song_id` (`song_id`),
  KEY `idx_file_id` (`file_id`),
  KEY `idx_download_type` (`download_type`),
  CONSTRAINT `fk_downloads_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_downloads_song_id` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_downloads_file_id` FOREIGN KEY (`file_id`) REFERENCES `song_files` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity logs table
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `activity_type` enum('login','logout','download','purchase','subscription','profile_update','password_change','admin_action') NOT NULL,
  `description` varchar(500) NOT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_activity_type` (`activity_type`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_activity_logs_admin_id` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- AI AND ANALYTICS TABLES
-- =============================================

-- AI playlists table
CREATE TABLE `ai_playlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `playlist_name` varchar(200) NOT NULL,
  `prompt` text NOT NULL,
  `playlist_type` varchar(50) DEFAULT NULL,
  `mood` varchar(50) DEFAULT NULL,
  `genre_preferences` json DEFAULT NULL,
  `generated_songs` json NOT NULL,
  `ai_model_used` varchar(50) DEFAULT NULL,
  `ai_confidence_score` decimal(3,2) DEFAULT NULL,
  `user_feedback` enum('positive','negative','neutral') DEFAULT NULL,
  `feedback_notes` text DEFAULT NULL,
  `is_saved` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_playlist_type` (`playlist_type`),
  KEY `idx_is_saved` (`is_saved`),
  CONSTRAINT `fk_ai_playlists_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- AI training data table
CREATE TABLE `ai_training_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `data_type` enum('user_preference','playlist_feedback','song_interaction','search_query') NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `input_data` json NOT NULL,
  `output_data` json DEFAULT NULL,
  `feedback_score` decimal(3,2) DEFAULT NULL,
  `is_processed` tinyint(1) DEFAULT 0,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_data_type` (`data_type`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_processed` (`is_processed`),
  CONSTRAINT `fk_ai_training_data_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Analytics events table
CREATE TABLE `analytics_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_type` varchar(50) NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `page_url` varchar(500) DEFAULT NULL,
  `referrer` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_event_name` (`event_name`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_analytics_events_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SYSTEM AND CONFIGURATION TABLES
-- =============================================

-- System settings table
CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_type` enum('string','integer','boolean','json','text') NOT NULL DEFAULT 'string',
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `idx_category` (`category`),
  KEY `idx_is_public` (`is_public`),
  CONSTRAINT `fk_system_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notifications table
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `type` enum('info','success','warning','error','system') NOT NULL DEFAULT 'info',
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `action_url` varchar(500) DEFAULT NULL,
  `action_text` varchar(100) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `is_global` tinyint(1) DEFAULT 0,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_type` (`type`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_is_global` (`is_global`),
  CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notifications_admin_id` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SAMPLE DATA INSERTS
-- =============================================

-- Insert default admin user (password: admin123)
INSERT INTO `admin_users` (`username`, `email`, `password_hash`, `full_name`, `role`, `permissions`) VALUES
('admin', 'admin@bossmanedits.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin', '["all"]'),
('moderator', 'mod@bossmanedits.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Content Moderator', 'moderator', '["songs", "users"]');

-- Insert sample DJ users
INSERT INTO `users` (`username`, `email`, `password_hash`, `dj_name`, `full_name`, `subscription_type`, `credits`, `country`, `city`) VALUES
('djmaestro', 'djmaestro@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DJ Maestro', 'John Maestro', 'premium', 150, 'Kenya', 'Nairobi'),
('djpulse', 'djpulse@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DJ Pulse', 'Sarah Pulse', 'pro', 500, 'Kenya', 'Mombasa'),
('djkenzo', 'djkenzo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DJ Kenzo', 'Kevin Kenzo', 'free', 10, 'Tanzania', 'Dar es Salaam'),
('djvibe', 'djvibe@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DJ Vibe', 'Michael Vibe', 'premium', 75, 'Uganda', 'Kampala');

-- Insert sample songs
INSERT INTO `songs` (`title`, `artist`, `genre`, `bpm`, `musical_key`, `cover_image`, `youtube_url`, `monetization_status`, `total_downloads`, `is_featured`, `created_by`) VALUES
('Midnight Vibes (DJ Remix)', 'DJ Kenzo ft. Sauti Sol', 'afrobeat', 128, 'Am', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'monetizable', 234, 1, 1),
('Afrobeat Fusion', 'DJ Maphorisa x Kabza De Small', 'afrobeat', 112, 'Gm', 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=300&fit=crop', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'limited', 189, 0, 1),
('Bongo Beats Extended', 'Diamond Platnumz', 'bongo', 140, 'Dm', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'monetizable', 156, 1, 1),
('Kenyan Vibes Mix', 'Ethic Entertainment', 'gengetone', 136, 'Gm', 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=300&fit=crop', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'monetizable', 143, 0, 1),
('Electronic Dreams', 'DJ Pulse', 'electronic', 128, 'Em', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop', '', 'blocked', 67, 0, 1);

-- Insert sample song files
INSERT INTO `song_files` (`song_id`, `file_type`, `file_path`, `file_format`, `bitrate`, `is_available`) VALUES
(1, 'original', '/uploads/songs/1/midnight_vibes_original.mp3', 'mp3', 320, 1),
(1, 'acapella', '/uploads/songs/1/midnight_vibes_acapella.mp3', 'mp3', 320, 1),
(1, 'instrumental', '/uploads/songs/1/midnight_vibes_instrumental.mp3', 'mp3', 320, 1),
(1, 'extended', '/uploads/songs/1/midnight_vibes_extended.mp3', 'mp3', 320, 1),
(2, 'original', '/uploads/songs/2/afrobeat_fusion_original.mp3', 'mp3', 320, 1),
(2, 'instrumental', '/uploads/songs/2/afrobeat_fusion_instrumental.mp3', 'mp3', 320, 1),
(2, 'extended', '/uploads/songs/2/afrobeat_fusion_extended.mp3', 'mp3', 320, 1);

-- Insert sample marketplace products
INSERT INTO `marketplace_products` (`name`, `description`, `category`, `price`, `image`, `features`, `total_sales`, `status`, `is_featured`, `created_by`) VALUES
('Professional DJ Logo Pack', 'High-quality logo designs for DJs with multiple variations and formats', 'logos', 2600.00, 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop', '["5 logo variations", "Vector formats included", "High resolution PNG", "Commercial license"]', 45, 'active', 1, 1),
('Animated Lower Thirds Bundle', 'Professional animated lower thirds for DJ videos and streams', 'lower-thirds', 3900.00, 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=300&h=300&fit=crop', '["10 animated templates", "After Effects project files", "4K resolution", "Easy customization"]', 32, 'active', 1, 1),
('DJ Audio Drop Collection', 'Professional audio drops and sound effects for DJ sets', 'drops', 1950.00, 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop', '["20 audio drops", "High quality WAV files", "Various styles", "Royalty free"]', 67, 'active', 0, 1),
('Social Media Template Pack', 'Instagram and Facebook post templates for DJs', 'templates', 1300.00, 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?w=300&h=300&fit=crop', '["15 templates", "Photoshop files", "Instagram & Facebook sizes", "Easy to edit"]', 23, 'inactive', 0, 1);

-- Insert sample orders
INSERT INTO `orders` (`order_number`, `user_id`, `order_type`, `status`, `total_amount`, `payment_status`) VALUES
('ORD-2024-001', 1, 'subscription', 'completed', 2600.00, 'paid'),
('ORD-2024-002', 2, 'marketplace', 'completed', 3900.00, 'paid'),
('ORD-2024-003', 3, 'marketplace', 'completed', 1950.00, 'paid'),
('ORD-2024-004', 4, 'subscription', 'pending', 2600.00, 'pending');

-- Insert sample order items
INSERT INTO `order_items` (`order_id`, `item_type`, `item_id`, `item_name`, `unit_price`, `total_price`) VALUES
(1, 'subscription', NULL, 'Premium Monthly Subscription', 2600.00, 2600.00),
(2, 'marketplace_product', 2, 'Animated Lower Thirds Bundle', 3900.00, 3900.00),
(3, 'marketplace_product', 3, 'DJ Audio Drop Collection', 1950.00, 1950.00),
(4, 'subscription', NULL, 'Premium Monthly Subscription', 2600.00, 2600.00);

-- Insert sample activity logs
INSERT INTO `activity_logs` (`user_id`, `activity_type`, `description`) VALUES
(1, 'login', 'DJ Maestro logged in'),
(2, 'download', 'Downloaded Midnight Vibes - Instrumental'),
(1, 'purchase', 'Purchased Premium subscription'),
(3, 'login', 'DJ Kenzo logged in'),
(2, 'subscription', 'Upgraded to Pro subscription');

-- Insert system settings
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `category`, `description`) VALUES
('site_name', 'Bossman Edits', 'string', 'general', 'Website name'),
('site_description', 'Premium DJ music downloads and marketplace', 'string', 'general', 'Website description'),
('credits_per_download', '10', 'integer', 'downloads', 'Credits required per download'),
('max_downloads_per_day', '50', 'integer', 'downloads', 'Maximum downloads per day for free users'),
('ai_playlist_enabled', 'true', 'boolean', 'ai', 'Enable AI playlist generation'),
('openrouter_api_key', '', 'string', 'ai', 'OpenRouter API key for AI features'),
('default_ai_model', 'anthropic/claude-3-sonnet', 'string', 'ai', 'Default AI model for playlist generation');

-- =============================================
-- ADDITIONAL INDEXES FOR PERFORMANCE
-- =============================================

-- Performance indexes
CREATE INDEX idx_songs_genre_status ON songs(genre, monetization_status);
CREATE INDEX idx_songs_featured_active ON songs(is_featured, is_active);
CREATE INDEX idx_users_subscription_active ON users(subscription_type, is_active);
CREATE INDEX idx_orders_user_status ON orders(user_id, status);
CREATE INDEX idx_downloads_user_song ON downloads(user_id, song_id);
CREATE INDEX idx_activity_logs_user_type ON activity_logs(user_id, activity_type);

COMMIT;
