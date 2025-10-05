<?php
if (!isset($_POST['submit'])) {
    header('Location: ../forgot-password.php');
    exit();
}

require_once 'dbh.inc.php';

$email = trim($_POST['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../forgot-password.php?error=Invalid+email');
    exit();
}

// Ensure table exists
$createSql = "CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL,
  selector CHAR(16) NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  INDEX (email),
  INDEX (selector)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
mysqli_query($conn, $createSql);

// Clean old tokens for this email
$del = mysqli_prepare($conn, 'DELETE FROM password_resets WHERE email = ?');
mysqli_stmt_bind_param($del, 's', $email);
mysqli_stmt_execute($del);
mysqli_stmt_close($del);

// Generate selector and token
$selector = bin2hex(random_bytes(8));
$token = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', hex2bin($token));
$expires = date('Y-m-d H:i:s', time() + 60 * 60); // 1 hour

$ins = mysqli_prepare($conn, 'INSERT INTO password_resets (email, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($ins, 'ssss', $email, $selector, $tokenHash, $expires);
mysqli_stmt_execute($ins);
mysqli_stmt_close($ins);

// Build base URL correctly
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptDir = dirname($_SERVER['SCRIPT_NAME']); // e.g., /project_01_updated/includes
$baseDir = dirname($scriptDir); // e.g., /project_01_updated
$baseUrl = $protocol . '://' . $host . $baseDir;
$resetUrl = $baseUrl . '/reset-password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($token);

// TODO: send mail. For now, store dev link in session for manual testing.
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['dev_last_reset_link'] = $resetUrl;

header('Location: ../forgot-password.php?status=sent');
exit();
?>







