<?php
// Create minimal tables if they don't exist yet. Safe to include repeatedly.
require_once __DIR__ . '/dbh.inc.php';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS content_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type ENUM('novel','short story','magazine','poetry','other') NOT NULL,
  subgenre ENUM('romance','mystery','science fiction','fantasy','historical fiction') NULL,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NULL,
  description TEXT NULL,
  file_path VARCHAR(512) NOT NULL,
  cover_path VARCHAR(512) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX(type), INDEX(subgenre), INDEX(title), INDEX(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content_id INT NOT NULL,
  user_id INT NOT NULL,
  body TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX(content_id), INDEX(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message VARCHAR(512) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id), INDEX(is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Helpers
$columnExists = function($table, $column) use ($conn) {
  $q = mysqli_prepare($conn, "SELECT COUNT(*) c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
  mysqli_stmt_bind_param($q, 'ss', $table, $column);
  mysqli_stmt_execute($q);
  $r = mysqli_stmt_get_result($q);
  $row = mysqli_fetch_assoc($r);
  mysqli_stmt_close($q);
  return (int)($row['c'] ?? 0) > 0;
};

$hasUniqueOn = function($table, $column) use ($conn) {
  $q = mysqli_prepare($conn, "SELECT COUNT(*) c FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND NON_UNIQUE = 0");
  mysqli_stmt_bind_param($q, 'ss', $table, $column);
  mysqli_stmt_execute($q);
  $r = mysqli_stmt_get_result($q);
  $row = mysqli_fetch_assoc($r);
  mysqli_stmt_close($q);
  return (int)($row['c'] ?? 0) > 0;
};

// Ensure users table has avatar column
if (!$columnExists('users', 'usersAvatar')) {
  @mysqli_query($conn, "ALTER TABLE users ADD COLUMN usersAvatar VARCHAR(512) NULL");
}

// Ensure unique indexes on username and email (skip if any unique index already exists on the column)
if (!$hasUniqueOn('users', 'usersUid')) {
  @mysqli_query($conn, "CREATE UNIQUE INDEX uniq_users_uid ON users(usersUid)");
}
if (!$hasUniqueOn('users', 'usersEmail')) {
  @mysqli_query($conn, "CREATE UNIQUE INDEX uniq_users_email ON users(usersEmail)");
}
?>


