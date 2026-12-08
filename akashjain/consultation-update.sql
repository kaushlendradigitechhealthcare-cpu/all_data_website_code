-- Online Consultation: run once in phpMyAdmin > SQL (optional - the site also creates this table automatically on first use).


CREATE TABLE IF NOT EXISTS `consultations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_ref` varchar(24) NOT NULL,
  `access_token` varchar(64) NOT NULL,
  `patient_name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `age` smallint(5) unsigned DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `consult_mode` varchar(30) NOT NULL DEFAULT 'video',
  `concern` text DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` varchar(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(5) NOT NULL DEFAULT 'INR',
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `booking_status` enum('pending_payment','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `razorpay_order_id` varchar(64) DEFAULT NULL,
  `razorpay_payment_id` varchar(64) DEFAULT NULL,
  `razorpay_signature` varchar(128) DEFAULT NULL,
  `meeting_link` varchar(500) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `notify_log` text DEFAULT NULL,
  `notified_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`),
  KEY `razorpay_order_id` (`razorpay_order_id`),
  KEY `slot_lookup` (`preferred_date`,`preferred_time`),
  KEY `payment_status` (`payment_status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


