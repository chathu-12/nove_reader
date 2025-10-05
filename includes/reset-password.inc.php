<?php
if (!isset($_POST['submit'])) {
    header('Location: ../login.php');
    exit();
}

require_once 'dbh.inc.php';
require_once 'functions.inc.php';

$selector = $_POST['selector'] ?? '';
$validator = $_POST['validator'] ?? '';
$pwd = $_POST['pwd'] ?? '';
$pwdRepeat = $_POST['pwdrepeat'] ?? '';

if (empty($selector) || empty($validator) || empty($pwd) || empty($pwdRepeat)) {
    header('Location: ../reset-password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($validator) . '&error=Missing+fields');
    exit();
}

if (pwdStrength($pwd) || pwdMatch($pwd, $pwdRepeat)) {
    header('Location: ../reset-password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($validator) . '&error=Password+invalid+or+does+not+match');
    exit();
}

if (!ctype_xdigit($selector) || !ctype_xdigit($validator)) {
    header('Location: ../login.php?error=Invalid+token');
    exit();
}

$selStmt = mysqli_prepare($conn, 'SELECT email, token_hash, expires_at FROM password_resets WHERE selector = ? LIMIT 1');
mysqli_stmt_bind_param($selStmt, 's', $selector);
mysqli_stmt_execute($selStmt);
$res = mysqli_stmt_get_result($selStmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($selStmt);

if (!$row) {
    header('Location: ../login.php?error=Invalid+or+expired+link');
    exit();
}

if (strtotime($row['expires_at']) < time()) {
    // Expired
    $del = mysqli_prepare($conn, 'DELETE FROM password_resets WHERE selector = ?');
    mysqli_stmt_bind_param($del, 's', $selector);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);
    header('Location: ../login.php?error=Link+expired');
    exit();
}

$calcHash = hash('sha256', hex2bin($validator));
if (!hash_equals($row['token_hash'], $calcHash)) {
    header('Location: ../login.php?error=Invalid+token');
    exit();
}

// Update user password
$email = $row['email'];
$hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

$upd = mysqli_prepare($conn, 'UPDATE users SET usersPwd = ? WHERE usersEmail = ?');
mysqli_stmt_bind_param($upd, 'ss', $hashedPwd, $email);
mysqli_stmt_execute($upd);
mysqli_stmt_close($upd);

// Delete used reset token(s)
$delAll = mysqli_prepare($conn, 'DELETE FROM password_resets WHERE email = ?');
mysqli_stmt_bind_param($delAll, 's', $email);
mysqli_stmt_execute($delAll);
mysqli_stmt_close($delAll);

header('Location: ../login.php?success=passwordreset');
exit();
?>







