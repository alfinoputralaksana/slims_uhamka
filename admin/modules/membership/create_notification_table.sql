-- SQL untuk membuat tabel tracking email notification
-- Jalankan query ini di database SLiMS Anda

CREATE TABLE IF NOT EXISTS `duedate_notification_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` varchar(20) NOT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `item_code` varchar(20) DEFAULT NULL,
  `notification_date` date NOT NULL,
  `notification_time` datetime NOT NULL,
  `status` enum('sent','failed','skipped') DEFAULT 'sent',
  `error_message` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `notification_date` (`notification_date`),
  KEY `loan_id` (`loan_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

