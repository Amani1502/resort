
CREATE DATABASE IF NOT EXISTS blue_horizon
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE blue_horizon;

CREATE TABLE IF NOT EXISTS booking_enquiries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_code VARCHAR(32) NOT NULL UNIQUE,
    guest_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    checkin DATE NOT NULL,
    checkout DATE NOT NULL,
    guests VARCHAR(10) NOT NULL DEFAULT '2',
    room_type VARCHAR(80) NOT NULL,
    special_requests VARCHAR(1500) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_phone (phone),
    INDEX idx_checkin (checkin)
);
