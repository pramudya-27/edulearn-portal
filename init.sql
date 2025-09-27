CREATE DATABASE IF NOT EXISTS edulearn_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'edulearn_user'@'localhost' IDENTIFIED BY 'edulearn_pass';
GRANT ALL PRIVILEGES ON edulearn_portal.* TO 'edulearn_user'@'localhost';
FLUSH PRIVILEGES;

USE edulearn_portal;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
