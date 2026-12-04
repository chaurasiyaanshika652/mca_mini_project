-- Smart Library Management System Database
-- Database Name: smart_library_db

CREATE DATABASE IF NOT EXISTS `smart_library_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smart_library_db`;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Admin (Username: admin, Password: admin123)
INSERT INTO `admins` (`name`, `username`, `password`) VALUES
('Library Admin', 'admin', '$2y$12$qGdhaEIVCJUJ2billXpvsOxryVGcdEkVfhbS/Gg17GYbKlSEgo4D6');

-- 2. Books Table
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `isbn` VARCHAR(50) NOT NULL UNIQUE,
  `total_copies` INT(11) NOT NULL DEFAULT 1,
  `available_copies` INT(11) NOT NULL DEFAULT 1,
  `shelf_location` VARCHAR(50) DEFAULT NULL,
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `books` (`title`, `author`, `category`, `isbn`, `total_copies`, `available_copies`, `shelf_location`) VALUES
('Database System Concepts', 'Abraham Silberschatz', 'Database', '978-0078022159', 5, 4, 'Rack A-1'),
('Clean Code', 'Robert C. Martin', 'Programming', '978-0132350884', 4, 3, 'Rack B-2'),
('Operating System Concepts', 'Abraham Silberschatz', 'Operating Systems', '978-1118063330', 6, 6, 'Rack A-3'),
('Introduction to Algorithms', 'Thomas H. Cormen', 'Algorithms', '978-0262033848', 3, 3, 'Rack C-1'),
('Head First PHP & MySQL', 'Lynn Beighley', 'Web Development', '978-0596006303', 5, 5, 'Rack B-4'),
('Computer Networks', 'Andrew S. Tanenbaum', 'Networking', '978-0132126953', 4, 4, 'Rack D-2');

-- 3. Members Table
CREATE TABLE IF NOT EXISTS `members` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `member_code` VARCHAR(30) NOT NULL UNIQUE,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `members` (`member_code`, `full_name`, `email`, `phone`, `department`, `status`) VALUES
('STU-101', 'Rahul Sharma', 'rahul@college.edu', '9876543210', 'MCA', 'active'),
('STU-102', 'Priya Verma', 'priya@college.edu', '9876543211', 'MCA', 'active'),
('STU-103', 'Amit Kumar', 'amit@college.edu', '9876543212', 'BCA', 'active'),
('STU-104', 'Sneha Patel', 'sneha@college.edu', '9876543213', 'B.Tech CSE', 'active');

-- 4. Book Issues & Returns Table
CREATE TABLE IF NOT EXISTS `book_issues` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `book_id` INT(11) NOT NULL,
  `member_id` INT(11) NOT NULL,
  `issue_date` DATE NOT NULL,
  `due_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `fine_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `fine_paid` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('issued', 'returned') NOT NULL DEFAULT 'issued',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_issue_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_issue_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Issue Records (1 active on-time, 1 overdue, 1 returned)
INSERT INTO `book_issues` (`book_id`, `member_id`, `issue_date`, `due_date`, `return_date`, `fine_amount`, `fine_paid`, `status`) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), NULL, 0.00, 0, 'issued'),
(2, 2, DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL, 0.00, 0, 'issued'),
(3, 3, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 13 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 30.00, 1, 'returned');

-- 5. eBooks Table
CREATE TABLE IF NOT EXISTS `ebooks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `pdf_file` VARCHAR(255) NOT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `library_name` VARCHAR(150) NOT NULL DEFAULT 'Smart Library',
  `fine_per_day` DECIMAL(10,2) NOT NULL DEFAULT 10.00,
  `default_issue_days` INT(11) NOT NULL DEFAULT 7,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`id`, `library_name`, `fine_per_day`, `default_issue_days`) VALUES
(1, 'Smart Library', 10.00, 7)
ON DUPLICATE KEY UPDATE `library_name` = VALUES(`library_name`);




