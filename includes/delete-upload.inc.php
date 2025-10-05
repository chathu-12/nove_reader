<?php
session_start();
if (!isset($_SESSION['userid'])) { header('Location: ../login.php'); exit(); }
require_once 'dbh.inc.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: ../profile.php'); exit(); }

// Verify ownership and delete
$s = mysqli_prepare($conn, 'SELECT file_path FROM content_items WHERE id = ? AND user_id = ?');
mysqli_stmt_bind_param($s, 'ii', $id, $_SESSION['userid']);
mysqli_stmt_execute($s);
$r = mysqli_stmt_get_result($s);
$row = mysqli_fetch_assoc($r);
mysqli_stmt_close($s);

if ($row) {
    $path = dirname(__DIR__) . '/' . $row['file_path'];
    $d = mysqli_prepare($conn, 'DELETE FROM content_items WHERE id = ?');
    mysqli_stmt_bind_param($d, 'i', $id);
    mysqli_stmt_execute($d);
    mysqli_stmt_close($d);
    if (is_file($path)) { @unlink($path); }
}

header('Location: ../profile.php');
exit();
?>







