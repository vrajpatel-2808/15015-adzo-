-- ============================================================
-- Adzo - On-Demand Local Advertisement Distribution
-- Database Schema & Seed Data
-- Compatible with MySQL 5.7+ / MariaDB 10.2+
-- ============================================================

-- Create database
CREATE DATABASE IF NOT EXISTS `adzo` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `adzo`;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- Table: users
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `role` ENUM('business','worker','admin') NOT NULL DEFAULT 'business',
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(15) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_email` (`email`),
    UNIQUE KEY `uniq_phone` (`phone`),
    KEY `idx_role` (`role`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: business_profiles
-- ============================================================
DROP TABLE IF EXISTS `business_profiles`;
CREATE TABLE `business_profiles` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `business_name` VARCHAR(150) NOT NULL,
    `business_type` VARCHAR(50) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `address` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    CONSTRAINT `fk_bp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: worker_profiles
-- ============================================================
DROP TABLE IF EXISTS `worker_profiles`;
CREATE TABLE `worker_profiles` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `age` INT(11) UNSIGNED NOT NULL,
    `preferred_areas` TEXT DEFAULT NULL,
    `id_proof_type` VARCHAR(20) DEFAULT NULL,
    `id_proof_number` VARCHAR(50) DEFAULT NULL,
    `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `is_online` TINYINT(1) NOT NULL DEFAULT 0,
    `rating` DECIMAL(2,1) NOT NULL DEFAULT 0.0,
    `jobs_done` INT(11) UNSIGNED NOT NULL DEFAULT 0,
    `price_per_piece` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `speed` VARCHAR(20) DEFAULT NULL,
    `areas_json` TEXT DEFAULT NULL,
    `categories_json` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_city` (`city`),
    CONSTRAINT `fk_wp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: jobs
-- ============================================================
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` INT(11) UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `quantity` INT(11) UNSIGNED NOT NULL,
    `delivery_date` DATE NOT NULL,
    `time_slot` VARCHAR(20) NOT NULL,
    `urgency` VARCHAR(20) NOT NULL DEFAULT 'normal',
    `target_areas` TEXT NOT NULL,
    `instructions` TEXT DEFAULT NULL,
    `file_path` VARCHAR(255) DEFAULT NULL,
    `base_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `urgency_surcharge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `platform_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending','active','completed','cancelled') NOT NULL DEFAULT 'pending',
    `progress` INT(11) UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_business` (`business_id`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_job_business` FOREIGN KEY (`business_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: job_workers
-- Maps workers to jobs (many-to-many)
-- ============================================================
DROP TABLE IF EXISTS `job_workers`;
CREATE TABLE `job_workers` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `job_id` INT(11) UNSIGNED NOT NULL,
    `worker_id` INT(11) UNSIGNED NOT NULL,
    `assigned_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('assigned','accepted','in_progress','completed','declined') NOT NULL DEFAULT 'assigned',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_job_worker` (`job_id`,`worker_id`),
    KEY `idx_job` (`job_id`),
    KEY `idx_worker` (`worker_id`),
    CONSTRAINT `fk_jw_job` FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_jw_worker` FOREIGN KEY (`worker_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: notifications
-- ============================================================
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `type` VARCHAR(30) NOT NULL DEFAULT 'info',
    `message` VARCHAR(500) NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_read` (`is_read`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Demo business account
-- Email: business@adzo.com
-- Password: password123
INSERT INTO `users` (`id`, `role`, `full_name`, `email`, `phone`, `password`, `avatar`, `status`) VALUES
(1, 'business', 'Rahul Sharma', 'business@adzo.com', '9876543210', '$2b$10$TGIpk76p9mZZ.a8XpfMK1.gcGVmNhSSpbOAd2w9mz/30hysYbr8g2', 'https://picsum.photos/seed/adzo-biz-avatar/80/80.jpg', 'active');

INSERT INTO `business_profiles` (`user_id`, `business_name`, `business_type`, `city`, `address`) VALUES
(1, 'Sharma Electronics', 'retail', 'Jaipur', 'Vaishali Nagar, Jaipur, Rajasthan');

-- Demo worker accounts (12 workers matching dashboard.html)
-- All workers share password: worker123 (bcrypt hash: $2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K)
-- (password hash below is for 'worker123')
INSERT INTO `users` (`id`, `role`, `full_name`, `email`, `phone`, `password`, `avatar`, `status`) VALUES
(2,  'worker', 'Ramesh Kumar',       'ramesh@adzo.com',   '9000000001', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w1/96/96.jpg', 'active'),
(3,  'worker', 'Suresh Prajapat',    'suresh@adzo.com',   '9000000002', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w2/96/96.jpg', 'active'),
(4,  'worker', 'Anita Sharma',       'anita@adzo.com',    '9000000003', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w3/96/96.jpg', 'active'),
(5,  'worker', 'Mohan Lal Meena',    'mohan@adzo.com',    '9000000004', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w4/96/96.jpg', 'active'),
(6,  'worker', 'Priya Yadav',        'priya@adzo.com',    '9000000005', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w5/96/96.jpg', 'active'),
(7,  'worker', 'Vijay Singh',        'vijay@adzo.com',    '9000000006', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w6/96/96.jpg', 'active'),
(8,  'worker', 'Kavita Joshi',       'kavita@adzo.com',   '9000000007', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w7/96/96.jpg', 'active'),
(9,  'worker', 'Raju Khandelwal',    'raju@adzo.com',     '9000000008', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w8/96/96.jpg', 'active'),
(10, 'worker', 'Deepak Verma',       'deepak@adzo.com',   '9000000009', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w9/96/96.jpg', 'active'),
(11, 'worker', 'Sunita Bairwa',      'sunita@adzo.com',   '9000000010', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w10/96/96.jpg', 'active'),
(12, 'worker', 'Gopal Sharma',       'gopal@adzo.com',    '9000000011', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w11/96/96.jpg', 'active'),
(13, 'worker', 'Meena Devi',         'meena@adzo.com',    '9000000012', '$2b$10$lwaHiHqu0OXpZt5B5F1DWeWX3gzna.pE99EbCGvjmh03h9GP0Ib3K', 'https://picsum.photos/seed/adzo-w12/96/96.jpg', 'active');

INSERT INTO `worker_profiles` (`user_id`, `city`, `age`, `preferred_areas`, `id_proof_type`, `is_verified`, `is_online`, `rating`, `jobs_done`, `price_per_piece`, `speed`, `areas_json`, `categories_json`) VALUES
(2,  'Jaipur', 28, 'Vaishali Nagar, Shyam Nagar',                          'aadhaar', 1, 1, 4.9, 312, 1.75, '2-3 hrs', '["Vaishali Nagar","Shyam Nagar"]',                                 '["pamphlet","flyer","brochure"]'),
(3,  'Jaipur', 25, 'Mansarovar, Sanganer',                                  'aadhaar', 1, 1, 4.8, 248, 1.50, '3-4 hrs', '["Mansarovar","Sanganer"]',                                       '["pamphlet","flyer","doorhanger"]'),
(4,  'Jaipur', 30, 'Malviya Nagar, Jawahar Nagar',                          'pan',     1, 1, 4.9, 189, 1.80, '2-3 hrs', '["Malviya Nagar","Jawahar Nagar"]',                               '["pamphlet","sampler","brochure"]'),
(5,  'Jaipur', 32, 'Vaishali Nagar, Sector 5, Pratap Nagar',                'aadhaar', 1, 0, 4.7, 421, 1.40, '3-5 hrs', '["Vaishali Nagar","Sector 5","Pratap Nagar"]',                    '["pamphlet","flyer","newspaper","poster"]'),
(6,  'Jaipur', 24, 'Malviya Nagar, Durgapura',                              'voter',   1, 1, 4.8, 156, 1.60, '2-4 hrs', '["Malviya Nagar","Durgapura"]',                                   '["pamphlet","doorhanger","sampler"]'),
(7,  'Jaipur', 35, 'Mansarovar, Jagatpura',                                 'aadhaar', 1, 0, 4.6, 287, 1.35, '4-5 hrs', '["Mansarovar","Jagatpura"]',                                      '["pamphlet","newspaper","poster","standee"]'),
(8,  'Jaipur', 27, 'Vaishali Nagar, C-Scheme',                              'pan',     1, 1, 4.9, 134, 1.85, '2-3 hrs', '["Vaishali Nagar","C-Scheme"]',                                   '["pamphlet","flyer","brochure","sampler"]'),
(9,  'Jaipur', 29, 'Sanganer, Sitapura, Tonk Road',                         'driving', 0, 1, 4.5, 503, 1.25, '4-6 hrs', '["Sanganer","Sitapura","Tonk Road"]',                             '["pamphlet","newspaper","poster","standee","doorhanger"]'),
(10, 'Jaipur', 26, 'Malviya Nagar, Raja Park',                              'aadhaar', 1, 0, 4.7, 198, 1.55, '3-4 hrs', '["Malviya Nagar","Raja Park"]',                                   '["pamphlet","flyer","brochure"]'),
(11, 'Jaipur', 31, 'Vaishali Nagar, Shyam Nagar, Jhotwara',                 'voter',   1, 1, 4.8, 167, 1.65, '2-4 hrs', '["Vaishali Nagar","Shyam Nagar","Jhotwara"]',                     '["pamphlet","sampler","doorhanger"]'),
(12, 'Jaipur', 33, 'Mansarovar, Pratap Nagar, Sodala',                      'aadhaar', 1, 1, 4.6, 345, 1.30, '3-5 hrs', '["Mansarovar","Pratap Nagar","Sodala"]',                          '["newspaper","poster","standee","pamphlet"]'),
(13, 'Jaipur', 23, 'C-Scheme, Ashram Marg, Bani Park',                      'pan',     1, 1, 4.9,  98, 1.90, '2-3 hrs', '["C-Scheme","Ashram Marg","Bani Park"]',                          '["pamphlet","brochure","sampler","flyer"]');

-- Demo jobs for the business user
INSERT INTO `jobs` (`id`, `business_id`, `title`, `quantity`, `delivery_date`, `time_slot`, `urgency`, `target_areas`, `instructions`, `file_path`, `base_cost`, `urgency_surcharge`, `platform_fee`, `total_cost`, `status`, `progress`) VALUES
(1042, 1, 'Restaurant Menu Cards — Vaishali Nagar',        500,  CURDATE(),                     'evening',   'normal',   'Vaishali Nagar', 'Focus on houses only, avoid shops.', NULL, 875.00,  0.00,   43.75,  918.75,  'active',    65),
(1039, 1, 'Clinic Opening Pamphlets — Malviya Nagar',      1000, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'morning', 'normal',   'Malviya Nagar', 'Distribute near residential gates.', NULL, 1800.00, 0.00,   90.00,  1890.00, 'pending',   10),
(1035, 1, 'Gym Offer Flyers — Mansarovar',                 300,  CURDATE(),                     'evening',   'normal',   'Mansarovar', 'Avoid apartments with No Ad boards.', NULL, 540.00,  0.00,   27.00,  567.00,  'active',    40),
(1030, 1, 'Salon Pamphlets — Shyam Nagar',                 800,  DATE_ADD(CURDATE(), INTERVAL -2 DAY), 'afternoon', 'normal', 'Shyam Nagar', 'All residential blocks.', NULL, 1440.00, 0.00, 72.00, 1512.00, 'completed', 100),
(1025, 1, 'School Admissions Flyer — Pratap Nagar',        1200, DATE_ADD(CURDATE(), INTERVAL -5 DAY), 'morning', 'express', 'Pratap Nagar', 'Houses with school kids.', NULL, 2160.00, 648.00, 140.40, 2948.40, 'completed', 100);

-- Assign workers to jobs
INSERT INTO `job_workers` (`job_id`, `worker_id`, `status`) VALUES
(1042, 2, 'in_progress'),
(1039, 4, 'assigned'),
(1035, 3, 'in_progress'),
(1030, 6, 'completed'),
(1025, 5, 'completed');

-- Notifications for the business user
INSERT INTO `notifications` (`user_id`, `type`, `message`, `is_read`, `created_at`) VALUES
(1, 'job_picked', 'Your job #1042 has been picked up by Ramesh K.', 0, DATE_SUB(NOW(), INTERVAL 2 MINUTE)),
(1, 'job_done',   'Job #1039 completed! 500 pamphlets delivered in Malviya Nagar.', 0, DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(1, 'payment',    'Payment of Rs.875 processed for Job #1035.', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'new_worker', 'New workers available in your area. Check them out!', 1, DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ============================================================
-- Demo login credentials:
-- Business: business@adzo.com / password123
-- Worker:   ramesh@adzo.com   / worker123  (any worker email works)
-- ============================================================
