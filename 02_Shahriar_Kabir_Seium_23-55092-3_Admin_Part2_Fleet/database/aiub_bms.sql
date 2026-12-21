-- ============================================================================
-- AIUB Bus Management System — Complete MySQL Database Schema & Seed Data
-- Course: CSC 3215 Web Technologies (American International University-Bangladesh)
-- Import in phpMyAdmin OR simply open the project in XAMPP (auto-initializes!)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `aiub_bms`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `aiub_bms`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `feedback_sos`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `bus_passes`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `schedules`;
DROP TABLE IF EXISTS `pickup_points`;
DROP TABLE IF EXISTS `drivers`;
DROP TABLE IF EXISTS `routes`;
DROP TABLE IF EXISTS `buses`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. BUSES TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `buses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bus_number` VARCHAR(50) NOT NULL UNIQUE,
  `plate_number` VARCHAR(60) NOT NULL DEFAULT 'N/A',
  `seat_capacity` INT NOT NULL DEFAULT 40,
  `reserved_seats` INT NOT NULL DEFAULT 0,
  `status` ENUM('Active', 'Maintenance', 'Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 2. ROUTES TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `routes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `route_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(180) NOT NULL UNIQUE,
  `start_point` VARCHAR(80) NOT NULL,
  `end_point` VARCHAR(80) NOT NULL DEFAULT 'AIUB',
  `stops` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 3. DRIVERS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `drivers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `helper_phone` VARCHAR(30) NOT NULL DEFAULT '+880 1819-554210',
  `license_number` VARCHAR(60) NOT NULL UNIQUE,
  `bus_id` INT NULL,
  `assigned_bus` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_drivers_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 4. PICKUP POINTS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `pickup_points` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `route_id` INT NULL,
  `route_name` VARCHAR(180) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_pickup_route` FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 5. SCHEDULES TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `days_of_week` VARCHAR(60) NOT NULL DEFAULT 'Sunday - Thursday',
  `departure_time` VARCHAR(20) NOT NULL,
  `return_time` VARCHAR(20) NOT NULL DEFAULT '04:30 PM',
  `bus_id` INT NULL,
  `bus_number` VARCHAR(50) NOT NULL,
  `route_id` INT NULL,
  `route_name` VARCHAR(180) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_schedules_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_route` FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 6. USERS TABLE (Students, Parents/Guardians, Administrators)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role` ENUM('student', 'parent', 'admin') NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(60) NULL,
  `student_id` VARCHAR(20) NULL UNIQUE,
  `staff_id` VARCHAR(30) NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `phone` VARCHAR(30) NOT NULL,
  `department` VARCHAR(120) NULL,
  `blood_group` VARCHAR(10) NULL DEFAULT 'O+',
  `bus_id` INT NULL,
  `assigned_bus` VARCHAR(50) NULL,
  `pickup_point` VARCHAR(120) NULL,
  `default_shift` VARCHAR(30) NULL DEFAULT '07:15 AM',
  `seat_label` VARCHAR(30) NULL DEFAULT 'B-04 (Window)',
  `travel_status` VARCHAR(80) NULL DEFAULT 'Onboard · In Transit',
  `guardian_name` VARCHAR(120) NULL,
  `guardian_phone` VARCHAR(30) NULL,
  `relationship` VARCHAR(40) NULL,
  `linked_student_id` VARCHAR(20) NULL,
  `linked_student_name` VARCHAR(120) NULL,
  `address` VARCHAR(255) NULL,
  `designation` VARCHAR(120) NULL,
  `operations_hub` VARCHAR(120) NULL,
  `pin_hash` VARCHAR(255) NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `remember_token_hash` VARCHAR(255) NULL,
  `status` ENUM('Approved', 'Pending Approval', 'Deactivated') NOT NULL DEFAULT 'Approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 7. BUS PASSES TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `bus_passes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pass_code` VARCHAR(40) NOT NULL UNIQUE,
  `user_id` INT NULL,
  `student_id` VARCHAR(20) NULL,
  `student_email` VARCHAR(120) NOT NULL,
  `student_name` VARCHAR(120) NOT NULL,
  `bus_id` INT NULL,
  `bus_number` VARCHAR(50) NOT NULL,
  `pass_type` VARCHAR(80) NOT NULL,
  `valid_from` VARCHAR(30) NOT NULL,
  `valid_until` VARCHAR(30) NOT NULL,
  `trx_id` VARCHAR(80) NOT NULL,
  `price` VARCHAR(30) NOT NULL,
  `status` ENUM('Pending', 'Approved', 'Declined') NOT NULL DEFAULT 'Pending',
  `payment_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_passes_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_passes_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 8. BOOKINGS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `schedule_id` INT NULL,
  `student_id` VARCHAR(20) NOT NULL,
  `student_email` VARCHAR(120) NOT NULL,
  `booking_date` DATE NOT NULL,
  `route_name` VARCHAR(180) NOT NULL,
  `bus_number` VARCHAR(50) NOT NULL,
  `departure_time` VARCHAR(20) NOT NULL,
  `seat_number` VARCHAR(20) NOT NULL,
  `status` ENUM('Confirmed', 'Cancelled') NOT NULL DEFAULT 'Confirmed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `schedules`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 9. NOTIFICATIONS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `created_by` INT NULL,
  `title` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `audience` VARCHAR(140) NOT NULL,
  `alert_type` VARCHAR(50) NOT NULL DEFAULT 'Announcement',
  `sent_time` VARCHAR(60) NOT NULL,
  `delivery_status` VARCHAR(140) NOT NULL,
  `is_unread` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notifications_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- 10. FEEDBACK & SOS ALERTS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `feedback_sos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `bus_id` INT NULL,
  `submitted_by_name` VARCHAR(120) NOT NULL,
  `submitted_by_email` VARCHAR(120) NOT NULL,
  `category` ENUM('SOS Emergency', 'Complaint', 'Feedback') NOT NULL DEFAULT 'Feedback',
  `bus_number` VARCHAR(50) NOT NULL,
  `location` VARCHAR(140) NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('Urgent', 'In Review', 'Resolved') NOT NULL DEFAULT 'In Review',
  `resolution_note` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_feedback_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- SEED DATA
-- Default Credentials:
--   Admin   : admin.transport@aiub.edu (or username: admin) | Password: admin1234 | PIN: 4303
--   Student : 23-54334-3 (or 23-54334-3@student.aiub.edu)   | Password: student123
--   Student : 23-54613-3                                    | Password: student123
--   Student : 23-54310-3                                    | Password: student123
--   Parent  : 01711-234567 (or habibur.guardian@example.com)| Linked ID: 23-54334-3 | Password: parent123
-- ============================================================================

INSERT INTO `buses` (`id`, `bus_number`, `plate_number`, `seat_capacity`, `reserved_seats`, `status`) VALUES
(1, 'Gazipur-01', 'DHAKA METRO-BA 14-8921', 40, 38, 'Active'),
(2, 'Gazipur-02', 'DHAKA METRO-BA 14-8922', 40, 36, 'Active'),
(3, 'Jatrabari-01', 'DHAKA METRO-BA 14-8923', 40, 39, 'Active'),
(4, 'Jatrabari-02', 'DHAKA METRO-BA 14-8924', 40, 35, 'Active'),
(5, 'Mirpur-01', 'DHAKA METRO-BA 14-8925', 40, 40, 'Active'),
(6, 'Mirpur-02', 'DHAKA METRO-BA 14-8926', 40, 34, 'Active'),
(7, 'Dhanmondi-01', 'DHAKA METRO-BA 14-8927', 40, 38, 'Active'),
(8, 'Dhanmondi-02', 'DHAKA METRO-BA 14-8928', 40, 36, 'Active');

INSERT INTO `routes` (`id`, `route_code`, `name`, `start_point`, `end_point`, `stops`) VALUES
(1, 'RT-01', 'Shibbari → Board Bazar → Tongi → Kuril → AIUB', 'Gazipur', 'AIUB', 'Shibbari, Board Bazar, Tongi, Kuril'),
(2, 'RT-02', 'Shibbari → Bypass → Purbachal 300 Feet → AIUB', 'Gazipur', 'AIUB', 'Shibbari, Bypass, Purbachal 300 Feet'),
(3, 'RT-03', 'Jatrabari → Sayedabad → Rampura → Badda → AIUB', 'Jatrabari', 'AIUB', 'Jatrabari, Sayedabad, Rampura, Badda'),
(4, 'RT-04', 'Jatrabari → Hanif Flyover → Hatirjheel → AIUB', 'Jatrabari', 'AIUB', 'Jatrabari, Hanif Flyover, Hatirjheel'),
(5, 'RT-05', 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB', 'Mirpur', 'AIUB', 'Mirpur 12, Agargaon, Mohakhali, Banani'),
(6, 'RT-06', 'Mirpur 1 → Cantonment → Kalshi → Kuril → AIUB', 'Mirpur', 'AIUB', 'Mirpur 1, Cantonment, Kalshi, Kuril'),
(7, 'RT-07', 'Dhanmondi 15 → Shahbag → Tejgaon → AIUB', 'Dhanmondi', 'AIUB', 'Dhanmondi 15, Shahbag, Tejgaon'),
(8, 'RT-08', 'Dhanmondi 27 → Farmgate → Kakoli → AIUB', 'Dhanmondi', 'AIUB', 'Dhanmondi 27, Farmgate, Kakoli');

INSERT INTO `drivers` (`id`, `full_name`, `phone`, `helper_phone`, `license_number`, `bus_id`, `assigned_bus`) VALUES
(1, 'Md. Rafiqul Islam', '+880 1712-458920', '+880 1819-554210', 'DL-DHK-2019-88412', 1, 'Gazipur-01'),
(2, 'Abdul Karim Mia', '+880 1819-339104', '+880 1819-554211', 'DL-DHK-2020-55301', 2, 'Gazipur-02'),
(3, 'Md. Mizanur Rahman', '+880 1911-772819', '+880 1819-554212', 'DL-DHK-2018-41209', 3, 'Jatrabari-01'),
(4, 'Shahidul Alam', '+880 1675-883410', '+880 1819-554213', 'DL-DHK-2021-90415', 5, 'Mirpur-01'),
(5, 'Kamrul Hasan', '+880 1755-609123', '+880 1819-554214', 'DL-DHK-2019-74108', 7, 'Dhanmondi-01'),
(6, 'Md. Jahangir Alam', '+880 1722-419802', '+880 1819-554215', 'DL-DHK-2020-66421', 8, 'Dhanmondi-02'),
(7, 'Nazmul Haque', '+880 1833-512094', '+880 1819-554216', 'DL-DHK-2019-33817', 6, 'Mirpur-02'),
(8, 'Sohel Rana', '+880 1944-620183', '+880 1819-554217', 'DL-DHK-2021-51904', 4, 'Jatrabari-02');

INSERT INTO `pickup_points` (`id`, `name`, `description`, `route_id`, `route_name`) VALUES
(1, 'Shibbari Intersection', 'Main Bus Stand beside BRTC Counter', 1, 'Shibbari → Board Bazar → Tongi → Kuril → AIUB'),
(2, 'Tongi Station Road', 'Footbridge East Side Passenger Bay', 1, 'Shibbari → Board Bazar → Tongi → Kuril → AIUB'),
(3, 'Jatrabari Ideal School Gate', 'Front of Ideal School & College Main Gate', 3, 'Jatrabari → Sayedabad → Rampura → Badda → AIUB'),
(4, 'Mirpur 12 Metro Station', 'Exit Gate 02 near Pallabi Police Box', 5, 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB'),
(5, 'Dhanmondi 27 Rapa Plaza', 'Mirpur Road Northbound Pickup Stop', 8, 'Dhanmondi 27 → Farmgate → Kakoli → AIUB');

INSERT INTO `schedules` (`id`, `days_of_week`, `departure_time`, `return_time`, `bus_id`, `bus_number`, `route_id`, `route_name`) VALUES
(1, 'Sunday - Thursday', '06:00:00', '04:30 PM', 1, 'Gazipur-01', 1, 'Shibbari → Board Bazar → Tongi → Kuril → AIUB'),
(2, 'Sunday - Thursday', '09:00:00', '05:15 PM', 2, 'Gazipur-02', 2, 'Shibbari → Bypass → Purbachal 300 Feet → AIUB'),
(3, 'Sunday - Thursday', '06:00:00', '04:30 PM', 3, 'Jatrabari-01', 3, 'Jatrabari → Sayedabad → Rampura → Badda → AIUB'),
(4, 'Sunday - Thursday', '09:00:00', '05:15 PM', 4, 'Jatrabari-02', 4, 'Jatrabari → Hanif Flyover → Hatirjheel → AIUB'),
(5, 'Sunday - Thursday', '06:00:00', '04:30 PM', 5, 'Mirpur-01', 5, 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB'),
(6, 'Sunday - Thursday', '09:00:00', '05:15 PM', 6, 'Mirpur-02', 6, 'Mirpur 1 → Cantonment → Kalshi → Kuril → AIUB'),
(7, 'Sunday - Thursday', '06:00:00', '04:30 PM', 7, 'Dhanmondi-01', 7, 'Dhanmondi 15 → Shahbag → Tejgaon → AIUB'),
(8, 'Sunday - Thursday', '09:00:00', '05:15 PM', 8, 'Dhanmondi-02', 8, 'Dhanmondi 27 → Farmgate → Kakoli → AIUB');

INSERT INTO `users` (
  `id`, `role`, `full_name`, `username`, `student_id`, `staff_id`, `email`, `phone`,
  `department`, `blood_group`, `bus_id`, `assigned_bus`, `pickup_point`, `default_shift`,
  `seat_label`, `travel_status`, `guardian_name`, `guardian_phone`,
  `relationship`, `linked_student_id`, `linked_student_name`, `address`,
  `designation`, `operations_hub`, `pin_hash`, `password_hash`, `status`
) VALUES
(
  1, 'admin', 'Tanvir Ahmed', 'admin', NULL, 'ADM-2026-03', 'admin.transport@aiub.edu', '01844-115000',
  NULL, 'O+', NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  'Chief Transport Administrator', 'Kuril Permanent Campus',
  '$2y$10$GP4lUWczNnmW/dfX8bHkJOMOQrafiFjH5/rdWr0.jXr3gh45pi6dO',
  '$2y$10$NMgJIiZUUIDE7dNgg6jH.OBmxQVcZQFYvJ1DHZrvoEBpMWbgaylDO',
  'Approved'
),
(
  2, 'student', 'Md. Tahmidur Rahman Khan', NULL, '23-54334-3', NULL, '23-54334-3@student.aiub.edu', '01711-543343',
  'Dept. of Computer Science', 'O+', 5, 'Mirpur-01', 'Mirpur 12 Metro Station', '06:00 AM',
  'B-04 (Window)', 'Onboard · In Transit', 'Md. Habibur Rahman Khan', '+880 1711-234567',
  NULL, NULL, NULL, NULL,
  NULL, NULL, NULL,
  '$2y$10$cBDfCuIV9RSmUImnz/veJ.JhVLOWSPIgjHZp/TVG0IvVmz//CkH..',
  'Approved'
),
(
  3, 'student', 'Arnob Saha', NULL, '23-54613-3', NULL, '23-54613-3@student.aiub.edu', '01817-998812',
  'Dept. of Computer Science', 'B+', 3, 'Jatrabari-01', 'Jatrabari Ideal School Gate', '06:00 AM',
  'C-02 (Aisle)', 'Onboard · In Transit', 'Ashok Kumar Saha', '+880 1817-998812',
  NULL, NULL, NULL, NULL,
  NULL, NULL, NULL,
  '$2y$10$cBDfCuIV9RSmUImnz/veJ.JhVLOWSPIgjHZp/TVG0IvVmz//CkH..',
  'Approved'
),
(
  4, 'student', 'Aritra Mallick Joy', NULL, '23-54310-3', NULL, '23-54310-3@student.aiub.edu', '01914-552019',
  'Dept. of Computer Science', 'A+', 8, 'Dhanmondi-02', 'Dhanmondi 27 Rapa Plaza', '09:00 AM',
  'A-03 (Window)', 'Arrived at AIUB Campus', 'Subrata Mallick', '+880 1914-552019',
  NULL, NULL, NULL, NULL,
  NULL, NULL, NULL,
  '$2y$10$cBDfCuIV9RSmUImnz/veJ.JhVLOWSPIgjHZp/TVG0IvVmz//CkH..',
  'Approved'
),
(
  5, 'student', 'Md. Shahriar Kabir Seium', NULL, '23-55092-3', NULL, '23-55092-3@student.aiub.edu', '01715-663201',
  'Dept. of Computer Science', 'AB+', 1, 'Gazipur-01', 'Shibbari Intersection', '06:00 AM',
  'D-01 (Window)', 'Awaiting Verification', 'Md. Humayun Kabir', '+880 1715-663201',
  NULL, NULL, NULL, NULL,
  NULL, NULL, NULL,
  '$2y$10$cBDfCuIV9RSmUImnz/veJ.JhVLOWSPIgjHZp/TVG0IvVmz//CkH..',
  'Pending Approval'
),
(
  6, 'parent', 'Md. Habibur Rahman Khan', NULL, NULL, NULL, 'habibur.guardian@example.com', '01711-234567',
  NULL, NULL, NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  'Father', '23-54334-3', 'Md. Tahmidur Rahman Khan', 'Mirpur-12, Dhaka-1216',
  NULL, NULL, NULL,
  '$2y$10$Ic8zAqnDKilVaYsPg2lKIezuYIYEO4uLbGaywAtdq3RGkVZbWwDW6',
  'Approved'
),
(
  7, 'parent', 'Ashok Kumar Saha', NULL, NULL, NULL, 'ashok.saha@example.com', '01817-998812',
  NULL, NULL, NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  'Father', '23-54613-3', 'Arnob Saha', 'Jatrabari, Dhaka-1204',
  NULL, NULL, NULL,
  '$2y$10$Ic8zAqnDKilVaYsPg2lKIezuYIYEO4uLbGaywAtdq3RGkVZbWwDW6',
  'Approved'
),
(
  8, 'parent', 'Subrata Mallick', NULL, NULL, NULL, 'subrata.mallick@example.com', '01914-552019',
  NULL, NULL, NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  'Father', '23-54310-3', 'Aritra Mallick Joy', 'Dhanmondi 27, Dhaka-1209',
  NULL, NULL, NULL,
  '$2y$10$Ic8zAqnDKilVaYsPg2lKIezuYIYEO4uLbGaywAtdq3RGkVZbWwDW6',
  'Approved'
),
(
  9, 'parent', 'Md. Humayun Kabir', NULL, NULL, NULL, 'humayun.kabir@example.com', '01715-663201',
  NULL, NULL, NULL, NULL, NULL, NULL,
  NULL, NULL, NULL, NULL,
  'Father', '23-55092-3', 'Md. Shahriar Kabir Seium', 'Shibbari, Gazipur-1700',
  NULL, NULL, NULL,
  '$2y$10$Ic8zAqnDKilVaYsPg2lKIezuYIYEO4uLbGaywAtdq3RGkVZbWwDW6',
  'Approved'
);

INSERT INTO `bus_passes` (
  `id`, `pass_code`, `user_id`, `student_id`, `student_email`, `student_name`,
  `bus_id`, `bus_number`, `pass_type`, `valid_from`, `valid_until`,
  `trx_id`, `price`, `status`, `payment_verified`
) VALUES
(1, 'AIUB-PASS-2026-1041', 2, '23-54334-3', '23-54334-3@student.aiub.edu', 'Md. Tahmidur Rahman Khan', 5, 'Mirpur-01', 'Monthly Pass (Two-Way)', '01 Dec 2026', '31 Dec 2026', 'bKash (BKX9948210)', '2,200 BDT', 'Approved', 1),
(2, 'AIUB-PASS-2026-1042', 3, '23-54613-3', '23-54613-3@student.aiub.edu', 'Arnob Saha', 3, 'Jatrabari-01', 'Monthly Pass (Two-Way)', '01 Dec 2026', '31 Dec 2026', 'Nagad (NGD7741209)', '2,200 BDT', 'Pending', 1),
(3, 'AIUB-PASS-2026-1043', 5, '23-55092-3', '23-55092-3@student.aiub.edu', 'Md. Shahriar Kabir Seium', 1, 'Gazipur-01', 'Monthly Pass (Two-Way)', '01 Dec 2026', '31 Dec 2026', 'bKash (BKX3310944)', '2,200 BDT', 'Pending', 0),
(4, 'AIUB-PASS-2026-1044', 4, '23-54310-3', '23-54310-3@student.aiub.edu', 'Aritra Mallick Joy', 8, 'Dhanmondi-02', 'Monthly Pass (Morning Only)', '01 Dec 2026', '31 Dec 2026', 'SSLCommerz (SSL5510921)', '1,400 BDT', 'Approved', 1);

INSERT INTO `bookings` (
  `id`, `user_id`, `schedule_id`, `student_id`, `student_email`,
  `booking_date`, `route_name`, `bus_number`, `departure_time`, `seat_number`, `status`
) VALUES
(1, 2, 5, '23-54334-3', '23-54334-3@student.aiub.edu', '2026-12-15', 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB', 'Mirpur-01', '06:00:00', 'B-04', 'Confirmed'),
(2, 2, 5, '23-54334-3', '23-54334-3@student.aiub.edu', '2026-12-16', 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB', 'Mirpur-01', '06:00:00', 'B-04', 'Confirmed'),
(3, 4, 8, '23-54310-3', '23-54310-3@student.aiub.edu', '2026-12-15', 'Dhanmondi 27 → Farmgate → Kakoli → AIUB', 'Dhanmondi-02', '09:00:00', 'A-03', 'Confirmed');

INSERT INTO `notifications` (
  `id`, `created_by`, `title`, `message`, `audience`, `alert_type`, `sent_time`, `delivery_status`, `is_unread`
) VALUES
(1, 1, 'Mirpur-01 Morning Bus Departed', 'Bus Mirpur-01 departed Mirpur 12 on schedule at 06:00 AM.', 'Students & Linked Parents (Mirpur-01)', 'Departure Alert', 'Today, 06:02 AM', 'Delivered to 40 Students & 40 Parents', 1),
(2, 1, 'Gazipur-01 Arrived at AIUB Campus', 'All 38 reserved students safely arrived at Kuril AIUB Gate.', 'Students & Linked Parents (Gazipur-01)', 'Arrival Alert', 'Today, 07:40 AM', 'Delivered to 38 Students & 38 Parents', 1),
(3, 1, 'December 2026 Monthly Pass Renewal Open', 'Students can renew their monthly bus pass through the Student Panel.', 'All Registered Students & Parents', 'Announcement', 'Dec 01, 2026', 'Delivered to 312 Students & 312 Parents', 0);

INSERT INTO `feedback_sos` (
  `id`, `user_id`, `bus_id`, `submitted_by_name`, `submitted_by_email`,
  `category`, `bus_number`, `location`, `description`, `status`, `resolution_note`
) VALUES
(1, 5, 1, 'Md. Shahriar Kabir Seium', '23-55092-3@student.aiub.edu', 'SOS Emergency', 'Gazipur-01', 'Near Tongi Flyover', 'Bus engine overheated in heavy traffic; requesting backup bus support.', 'Urgent', 'Backup bus Gazipur-02 dispatched to Tongi Flyover; all students transferred safely.'),
(2, 2, 5, 'Md. Tahmidur Rahman Khan', '23-54334-3@student.aiub.edu', 'Complaint', 'Mirpur-01', 'Agargaon Pickup Point', 'AC cooling in the rear rows was low during the morning trip.', 'In Review', ''),
(3, 3, 3, 'Arnob Saha', '23-54613-3@student.aiub.edu', 'Complaint', 'Jatrabari-01', 'Rampura Bridge Stop', 'Bus arrived 12 minutes late at Rampura pickup point due to roadblock.', 'In Review', ''),
(4, 4, 8, 'Aritra Mallick Joy', '23-54310-3@student.aiub.edu', 'Feedback', 'Dhanmondi-02', 'Dhanmondi 27 Stop', 'Live GPS tracking and seat reservation worked smoothly this morning.', 'Resolved', 'Logged positive feedback with transport operations.');
