-- =============================================================
--  Notes Share — database schema (MySQL / XAMPP)
--  Run this in phpMyAdmin (Import) or:  mysql -u root < notes_share.sql
-- =============================================================

CREATE DATABASE IF NOT EXISTS notes_share
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE notes_share;

-- ------------------------------------------------------------
-- 1. users: one row per student
--    Column is called password_hash (never store plain passwords)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  login_id      VARCHAR(50)  NOT NULL UNIQUE,   -- unique login ID
  password_hash VARCHAR(255) NOT NULL,           -- from password_hash()
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. notes: one row per uploaded note
--    stored_name  = random name on disk (uploads/folder)
--    original_name = the name the student uploaded
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,                     -- owner
  title         VARCHAR(150) NOT NULL,
  subject       VARCHAR(100) NOT NULL,
  stored_name   VARCHAR(150) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_ext      VARCHAR(10)  NOT NULL,            -- pdf | docx | jpg | png
  file_size     INT UNSIGNED NOT NULL,             -- bytes
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. shares: who has been given access to a note
--    UNIQUE (note_id, share_to) stops duplicate sharing
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS shares (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  note_id   INT NOT NULL,
  share_to  VARCHAR(50) NOT NULL,                 -- receiver's login_id
  shared_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_note_receiver (note_id, share_to),
  FOREIGN KEY (note_id) REFERENCES notes(id) ON DELETE CASCADE
) ENGINE=InnoDB;
