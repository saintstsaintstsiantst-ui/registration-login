-- =========================================================
-- Registration / Login demo — database schema
-- Run this once in MySQL before using the PHP app.
--   mysql -u root -p < database.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS auth_demo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE auth_demo;

CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_username (username),
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB;
