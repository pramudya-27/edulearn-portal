<?php
require_once __DIR__ . '/config.php';

try {
  // Koneksi root sementara untuk buat DB & user
  $root = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);

  $root->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
  // Catatan: lewat PHP ini kita *tidak* bikin user (butuh hak khusus). 
  // Pastikan user & grant sudah dibuat manual via init.sql atau mysql_secure_installation.

  $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);

  $pdo->exec("
    CREATE TABLE IF NOT EXISTS messages (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      email VARCHAR(120) NOT NULL,
      message TEXT NOT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
  ");

  echo "Migration OK. Database & tabel siap.\n";
} catch (Throwable $e) {
  http_response_code(500);
  echo "Migration error: ".$e->getMessage();
}
