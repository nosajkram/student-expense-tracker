-- ============================================================
-- Student Expense Tracker - Database Schema
-- File: database.sql
-- Description: Creates all tables for the expense tracking system
-- ============================================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS student_expense_tracker
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_expense_tracker;

-- ============================================================
-- TABLE: transactions
-- Stores all income and expense records
-- ============================================================
CREATE TABLE IF NOT EXISTS transactions (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type        ENUM('income', 'expense') NOT NULL,
    amount      DECIMAL(10, 2) UNSIGNED NOT NULL,
    category    VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    date        DATE NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: budgets
-- Stores monthly budget allocations per category
-- ============================================================
CREATE TABLE IF NOT EXISTS budgets (
    id         INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    month      TINYINT(2) UNSIGNED NOT NULL COMMENT '1=Jan, 12=Dec',
    year       YEAR NOT NULL,
    category   VARCHAR(50) NOT NULL,
    amount     DECIMAL(10, 2) UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_budget (month, year, category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: savings_goals
-- Stores student savings targets with deadlines
-- ============================================================
CREATE TABLE IF NOT EXISTS savings_goals (
    id            INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(100) NOT NULL,
    target_amount DECIMAL(10, 2) UNSIGNED NOT NULL,
    saved_amount  DECIMAL(10, 2) UNSIGNED NOT NULL DEFAULT 0.00,
    deadline      DATE NOT NULL,
    description   VARCHAR(255),
    status        ENUM('active', 'completed', 'paused') NOT NULL DEFAULT 'active',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SAMPLE DATA - Transactions
-- ============================================================
INSERT INTO transactions (type, amount, category, description, date) VALUES
('income',  5000.00, 'Allowance',  'Monthly allowance from parents',    '2025-04-01'),
('expense',  350.00, 'Food',       'Lunch and snacks for the week',     '2025-04-02'),
('expense',  120.00, 'Transport',  'Jeepney/bus fare for school week',  '2025-04-03'),
('expense',  500.00, 'School',     'Photocopies, printed readings',     '2025-04-04'),
('income',   800.00, 'Part-time',  'Freelance design gig',              '2025-04-05'),
('expense',  250.00, 'Utilities',  'Shared dorm utilities',             '2025-04-06'),
('expense',  180.00, 'Food',       'Dinner with blockmates',            '2025-04-07'),
('expense',  950.00, 'School',     'Reference books',                   '2025-04-08'),
('income',  1200.00, 'Scholarship','Academic performance incentive',    '2025-04-09'),
('expense',   75.00, 'Personal',   'Toiletries and hygiene',            '2025-04-10');

-- ============================================================
-- SAMPLE DATA - Budgets (April 2025)
-- ============================================================
INSERT INTO budgets (month, year, category, amount) VALUES
(4, 2025, 'Food',      2000.00),
(4, 2025, 'Transport',  600.00),
(4, 2025, 'School',    1500.00),
(4, 2025, 'Personal',   500.00),
(4, 2025, 'Utilities',  300.00);

-- ============================================================
-- SAMPLE DATA - Savings Goals
-- ============================================================
INSERT INTO savings_goals (title, target_amount, saved_amount, deadline, description, status) VALUES
('Laptop Fund',      15000.00,  4500.00, '2025-08-31', 'Save up for a new laptop for school',       'active'),
('Tuition Next Sem', 20000.00,  8000.00, '2025-06-15', 'Tuition fee for next semester',             'active'),
('Emergency Fund',    5000.00,  5000.00, '2025-03-31', 'Emergency safety net',                      'completed'),
('Summer Trip',       8000.00,  1200.00, '2025-05-01', 'Trip with friends after finals',            'active');