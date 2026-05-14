-- Migration 001: Home Management Tables
-- Home Loans
CREATE TABLE IF NOT EXISTS `home_loans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `loan_name` VARCHAR(150) NOT NULL COMMENT 'e.g. Bank of Ceylon Home Loan',
    `lender_name` VARCHAR(150) NOT NULL,
    `principal_amount` DECIMAL(12,2) NOT NULL,
    `interest_rate` DECIMAL(5,2) NOT NULL COMMENT 'Annual interest rate %',
    `loan_term_months` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `monthly_installment` DECIMAL(10,2) NOT NULL,
    `total_paid` DECIMAL(12,2) DEFAULT 0.00,
    `remaining_balance` DECIMAL(12,2) NOT NULL,
    `status` ENUM('active','completed','defaulted') DEFAULT 'active',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Home Loan Payments
CREATE TABLE IF NOT EXISTS `home_loan_payments` (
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
    FOREIGN KEY (`loan_id`) REFERENCES `home_loans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Home Utility Bills (Light, Water, etc.)
CREATE TABLE IF NOT EXISTS `home_bills` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `bill_type` ENUM('electricity','water','internet','gas','telephone','other') NOT NULL,
    `bill_month` DATE NOT NULL COMMENT 'Year-month of the bill',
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

-- Home Other Expenses
CREATE TABLE IF NOT EXISTS `home_expenses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category` VARCHAR(100) NOT NULL COMMENT 'e.g. Groceries, Medical, Education',
    `description` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `expense_date` DATE NOT NULL,
    `payment_method` ENUM('cash','bank_transfer','card','cheque') DEFAULT 'cash',
    `receipt_no` VARCHAR(100),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Home Expense Categories (for future extensibility)
CREATE TABLE IF NOT EXISTS `home_expense_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(50) DEFAULT '💰',
    `color` VARCHAR(20) DEFAULT '#6366f1',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default home expense categories
INSERT IGNORE INTO `home_expense_categories` (`name`, `icon`, `color`) VALUES
('Groceries', '🛒', '#10b981'),
('Medical', '🏥', '#ef4444'),
('Education', '📚', '#3b82f6'),
('Transport', '🚗', '#f59e0b'),
('Entertainment', '🎬', '#8b5cf6'),
('Maintenance', '🔧', '#6366f1'),
('Clothing', '👗', '#ec4899'),
('Other', '📦', '#94a3b8')
