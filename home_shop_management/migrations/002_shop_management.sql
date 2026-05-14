-- Migration 002: Shop Management Tables

-- Employees
CREATE TABLE IF NOT EXISTS `employees` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_code` VARCHAR(20) UNIQUE NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(150),
    `address` TEXT,
    `position` VARCHAR(100) NOT NULL,
    `department` VARCHAR(100),
    `join_date` DATE NOT NULL,
    `base_salary` DECIMAL(10,2) NOT NULL,
    `salary_type` ENUM('monthly','daily','hourly') DEFAULT 'monthly',
    `daily_rate` DECIMAL(8,2) DEFAULT 0.00 COMMENT 'For daily wage workers',
    `ot_rate_per_hour` DECIMAL(8,2) DEFAULT 0.00,
    `bank_name` VARCHAR(100),
    `bank_account` VARCHAR(50),
    `nic` VARCHAR(30),
    `status` ENUM('active','inactive','terminated') DEFAULT 'active',
    `photo` VARCHAR(255),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance
CREATE TABLE IF NOT EXISTS `attendance` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `attendance_date` DATE NOT NULL,
    `check_in` TIME,
    `check_out` TIME,
    `status` ENUM('present','absent','half_day','leave','holiday') DEFAULT 'present',
    `ot_hours` DECIMAL(4,2) DEFAULT 0.00 COMMENT 'Overtime hours',
    `notes` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_attendance` (`employee_id`, `attendance_date`),
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Salary Records
CREATE TABLE IF NOT EXISTS `salary_records` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `salary_month` DATE NOT NULL COMMENT 'First day of the salary month',
    `working_days` INT DEFAULT 0,
    `present_days` INT DEFAULT 0,
    `absent_days` INT DEFAULT 0,
    `half_days` INT DEFAULT 0,
    `leave_days` INT DEFAULT 0,
    `ot_hours` DECIMAL(6,2) DEFAULT 0.00,
    `base_salary` DECIMAL(10,2) NOT NULL,
    `ot_amount` DECIMAL(10,2) DEFAULT 0.00,
    `allowances` DECIMAL(10,2) DEFAULT 0.00,
    `deductions` DECIMAL(10,2) DEFAULT 0.00,
    `net_salary` DECIMAL(10,2) NOT NULL,
    `paid_date` DATE,
    `payment_method` ENUM('cash','bank_transfer','cheque') DEFAULT 'cash',
    `status` ENUM('pending','paid') DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_salary` (`employee_id`, `salary_month`),
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Loans
CREATE TABLE IF NOT EXISTS `shop_loans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `loan_name` VARCHAR(150) NOT NULL,
    `lender_name` VARCHAR(150) NOT NULL,
    `principal_amount` DECIMAL(12,2) NOT NULL,
    `interest_rate` DECIMAL(5,2) NOT NULL,
    `loan_term_months` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `monthly_installment` DECIMAL(10,2) NOT NULL,
    `total_paid` DECIMAL(12,2) DEFAULT 0.00,
    `remaining_balance` DECIMAL(12,2) NOT NULL,
    `purpose` VARCHAR(255),
    `status` ENUM('active','completed','defaulted') DEFAULT 'active',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Loan Payments
CREATE TABLE IF NOT EXISTS `shop_loan_payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `loan_id` INT UNSIGNED NOT NULL,
    `payment_date` DATE NOT NULL,
    `amount_paid` DECIMAL(10,2) NOT NULL,
    `principal_portion` DECIMAL(10,2) DEFAULT 0.00,
    `interest_portion` DECIMAL(10,2) DEFAULT 0.00,
    `remaining_balance` DECIMAL(12,2) NOT NULL,
    `receipt_no` VARCHAR(100),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`loan_id`) REFERENCES `shop_loans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Bills (Electricity, etc.)
CREATE TABLE IF NOT EXISTS `shop_bills` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `bill_type` ENUM('electricity','water','internet','rent','telephone','other') NOT NULL,
    `bill_month` DATE NOT NULL,
    `bill_amount` DECIMAL(10,2) NOT NULL,
    `due_date` DATE NOT NULL,
    `paid_date` DATE,
    `paid_amount` DECIMAL(10,2),
    `account_number` VARCHAR(100),
    `status` ENUM('pending','paid','overdue') DEFAULT 'pending',
    `meter_reading_start` DECIMAL(10,2),
    `meter_reading_end` DECIMAL(10,2),
    `units_consumed` DECIMAL(10,2),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Income
CREATE TABLE IF NOT EXISTS `shop_income` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category` VARCHAR(100) NOT NULL COMMENT 'e.g. Sales, Service, Rental',
    `description` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `income_date` DATE NOT NULL,
    `payment_method` ENUM('cash','bank_transfer','card','cheque') DEFAULT 'cash',
    `reference_no` VARCHAR(100),
    `customer_name` VARCHAR(150),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Expenses / Outcomes
CREATE TABLE IF NOT EXISTS `shop_expenses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category` VARCHAR(100) NOT NULL COMMENT 'e.g. Stock Purchase, Maintenance',
    `description` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `expense_date` DATE NOT NULL,
    `payment_method` ENUM('cash','bank_transfer','card','cheque') DEFAULT 'cash',
    `supplier_name` VARCHAR(150),
    `invoice_no` VARCHAR(100),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Income Categories
CREATE TABLE IF NOT EXISTS `shop_income_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(50) DEFAULT '💰',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop Expense Categories
CREATE TABLE IF NOT EXISTS `shop_expense_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(50) DEFAULT '💸',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed income categories
INSERT IGNORE INTO `shop_income_categories` (`name`, `icon`) VALUES
('Sales', '🛒'),
('Service', '🔧'),
('Rental', '🏠'),
('Commission', '💼'),
('Other', '📦');

-- Seed expense categories
INSERT IGNORE INTO `shop_expense_categories` (`name`, `icon`) VALUES
('Stock Purchase', '📦'),
('Maintenance', '🔧'),
('Marketing', '📢'),
('Packaging', '🎁'),
('Transport', '🚗'),
('Office Supplies', '🖊️'),
('Other', '💸')
