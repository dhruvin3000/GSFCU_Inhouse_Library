-- ════════════════════════════════════════════════════
--  GSFC University Inhouse Library — Database Schema
--  Run this in phpMyAdmin or MySQL CLI to set up tables
-- ════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS inhouse_library
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inhouse_library;

-- ── Users (login accounts) ────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    email        VARCHAR(100) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,         -- bcrypt hash
    role         ENUM('student','faculty','admin') DEFAULT 'student',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin account (password: Admin@123 — change after first login)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@gsfcuniversity.ac.in',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin')
ON DUPLICATE KEY UPDATE id = id;

-- ── Book Requests ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS book_requests (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_name      VARCHAR(100) NOT NULL,
    enrollment_number VARCHAR(20)  NOT NULL,
    branch            VARCHAR(100) NOT NULL,
    course            VARCHAR(100) NOT NULL,
    subject           VARCHAR(100) NOT NULL,
    book_name         VARCHAR(200) NOT NULL,
    edition           VARCHAR(50),
    author            VARCHAR(100),
    status            ENUM('pending','approved','rejected') DEFAULT 'pending',
    submitted_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Contact / Feedback ────────────────────────────────
CREATE TABLE IF NOT EXISTS feedback (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(100),
    message      TEXT         NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
