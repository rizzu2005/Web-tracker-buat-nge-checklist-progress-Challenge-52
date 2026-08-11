-- =========================================
-- JALANIN FILE INI DI phpMyAdmin (Import) ATAU TAB SQL
-- =========================================

CREATE DATABASE IF NOT EXISTS challenge52_db;
USE challenge52_db;

-- Tabel data 52 minggu challenge
CREATE TABLE IF NOT EXISTS weeks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    week_number INT NOT NULL UNIQUE,
    month_number INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

-- Tabel checklist tiap minggu (7 item per minggu)
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    week_number INT NOT NULL,
    task_text VARCHAR(255) NOT NULL,
    is_checked TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (week_number) REFERENCES weeks(week_number) ON DELETE CASCADE
);
