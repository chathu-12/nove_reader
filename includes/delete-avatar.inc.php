<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['userid'])) {
    header('Location: ../login.php');
    exit();
}

require_once 'dbh.inc.php';

$id = (int)$_SESSION['userid'];

// Get current avatar
$s = mysqli_prepare($conn, 'SELECT usersAvatar FROM users WHERE usersId = ?');
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$r = mysqli_stmt_get_result($s);
$row = mysqli_fetch_assoc($r);
mysqli_stmt_close($s);

if ($row && !empty($row['usersAvatar'])) {
    $path = dirname(__DIR__) . '/' . $row['usersAvatar'];
    if (is_file($path)) { @unlink($path); }

    $u = mysqli_prepare($conn, 'UPDATE users SET usersAvatar = NULL WHERE usersId = ?');
    mysqli_stmt_bind_param($u, 'i', $id);
    mysqli_stmt_execute($u);
    mysqli_stmt_close($u);

    unset($_SESSION['useravatar']);
}

header('Location: ../profile.php?avatar=deleted');
exit();
?>







