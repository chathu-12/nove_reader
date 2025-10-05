<?php
if (!isset($_POST['submit'])) {
    header('Location: ../change-password.php');
    exit();
}

session_start();
if (!isset($_SESSION['userid'])) {
    header('Location: ../login.php');
    exit();
}

require_once 'dbh.inc.php';
require_once 'functions.inc.php';

$userId = (int)$_SESSION['userid'];
$current = $_POST['current_pwd'] ?? '';
$new = $_POST['new_pwd'] ?? '';
$repeat = $_POST['new_pwd_repeat'] ?? '';

// Basic validations
if (empty($current) || empty($new) || empty($repeat)) {
    header('Location: ../change-password.php?error=emptyinput');
    exit();
}

if (pwdMatch($new, $repeat)) { // returns true when mismatch per existing helper
    header('Location: ../change-password.php?error=pwdmismatch');
    exit();
}

if (pwdStrength($new)) { // returns true when weak per existing helper
    header('Location: ../change-password.php?error=weakpassword');
    exit();
}

// Fetch current user and verify current password
$sql = 'SELECT usersPwd FROM users WHERE usersId = ? LIMIT 1';
$stmt = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($stmt, $sql)) {
    header('Location: ../change-password.php?error=stmtfailed');
    exit();
}
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row || !isset($row['usersPwd'])) {
    header('Location: ../change-password.php?error=stmtfailed');
    exit();
}

if (!password_verify($current, $row['usersPwd'])) {
    header('Location: ../change-password.php?error=wrongcurrent');
    exit();
}

// Hash and update new password
$newHash = password_hash($new, PASSWORD_DEFAULT);
$usql = 'UPDATE users SET usersPwd = ? WHERE usersId = ?';
$ustmt = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($ustmt, $usql)) {
    header('Location: ../change-password.php?error=stmtfailed');
    exit();
}
mysqli_stmt_bind_param($ustmt, 'si', $newHash, $userId);
$ok = mysqli_stmt_execute($ustmt);
mysqli_stmt_close($ustmt);

if (!$ok) {
    header('Location: ../change-password.php?error=stmtfailed');
    exit();
}

// Optional: regenerate session ID after sensitive change
session_regenerate_id(true);

header('Location: ../change-password.php?error=none');
exit();
