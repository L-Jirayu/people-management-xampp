<?php
require_once __DIR__ . '/config.php';

try {
  $pdo = new PDO("mysql:host=".DB_HOST.";charset=utf8mb4", DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
  $pdo->exec("USE `".DB_NAME."`;");
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS employees (
      id INT AUTO_INCREMENT PRIMARY KEY,
      emp_code VARCHAR(20) NOT NULL UNIQUE,
      first_name VARCHAR(100) NOT NULL,
      last_name VARCHAR(100) NOT NULL,
      email VARCHAR(150) NOT NULL UNIQUE,
      phone VARCHAR(30),
      position VARCHAR(100),
      salary DECIMAL(12,2) DEFAULT 0.00,
      hired_date DATE,
      status ENUM('active','inactive') DEFAULT 'active',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ");
  $cnt = (int)$pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
  if ($cnt===0){
    $pdo->exec("
      INSERT INTO employees (emp_code, first_name, last_name, email, phone, position, salary, hired_date, status) VALUES
      ('E001','Alice','Wong','alice@example.com','080-111-1111','HR',30000,'2023-01-10','active'),
      ('E002','Bob','Chan','bob@example.com','080-222-2222','Engineer',45000,'2024-03-15','active');
    ");
  }
  echo "✅ Initialized DB `".h(DB_NAME)."` แล้ว ไปที่ /hr-system/login.php";
} catch (Throwable $e) {
  http_response_code(500);
  echo "❌ Init failed: ".h($e->getMessage());
}
