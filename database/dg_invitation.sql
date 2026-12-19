-- ============================================================================
-- DG Invitation (DG.theabka) — XAMPP MySQL 8 / MariaDB Schema + Starter Seed
-- Import directly via phpMyAdmin (http://localhost/phpmyadmin)
-- Encoding: utf8mb4_unicode_ci (100% Khmer script & Emoji safe)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS dg_invitation
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dg_invitation;

CREATE TABLE IF NOT EXISTS users (
  id VARCHAR(40) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS templates (
  id VARCHAR(40) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  category VARCHAR(60) NOT NULL DEFAULT 'Wedding',
  layout_key VARCHAR(60) NOT NULL DEFAULT 'khmer-royal',
  description TEXT NULL,
  ui_config JSON NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  deleted_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
  id VARCHAR(40) PRIMARY KEY,
  user_id VARCHAR(40) NOT NULL,
  template_id VARCHAR(40) NOT NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  event_type VARCHAR(50) NOT NULL DEFAULT 'Wedding',
  host_line VARCHAR(150) NOT NULL,
  event_date VARCHAR(40) NOT NULL,
  venue_name VARCHAR(255) NOT NULL,
  venue_address VARCHAR(255) NULL,
  map_url VARCHAR(500) NULL,
  greeting_text TEXT NULL,
  message_template TEXT NULL,
  schedule_json JSON NULL,
  khqr_gift_json JSON NULL,
  status ENUM('draft', 'published') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_events_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_events_template FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS guests (
  id VARCHAR(40) PRIMARY KEY,
  event_id VARCHAR(40) NOT NULL,
  prefix VARCHAR(60) NULL,
  full_name VARCHAR(150) NOT NULL,
  group_name VARCHAR(60) NOT NULL DEFAULT 'General',
  phone VARCHAR(30) NULL,
  max_pax TINYINT UNSIGNED NOT NULL DEFAULT 1,
  invite_token VARCHAR(32) NOT NULL UNIQUE,
  send_status ENUM('not_sent', 'sent') NOT NULL DEFAULT 'not_sent',
  sent_at TIMESTAMP NULL,
  opened_at TIMESTAMP NULL,
  open_count INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_guests_event_status (event_id, send_status),
  CONSTRAINT fk_guests_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rsvps (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  guest_id VARCHAR(40) NOT NULL UNIQUE,
  attendance ENUM('attending', 'declined') NOT NULL,
  guests_count TINYINT UNSIGNED NOT NULL DEFAULT 1,
  wish_message TEXT NULL,
  responded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rsvps_guest FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
