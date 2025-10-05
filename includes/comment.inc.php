<?php
session_start();
if (!isset($_POST['submit']) || !isset($_SESSION['userid'])) {
    header('Location: ../login.php');
    exit();
}

require_once 'dbh.inc.php';

$contentId = (int)($_POST['content_id'] ?? 0);
$body = trim($_POST['body'] ?? '');
if ($contentId <= 0 || $body === '') {
    header('Location: ../browse.php');
    exit();
}

// Insert comment
$stmt = mysqli_prepare($conn, 'INSERT INTO comments (content_id, user_id, body) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'iis', $contentId, $_SESSION['userid'], $body);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Notify uploader
$own = mysqli_prepare($conn, 'SELECT user_id, title FROM content_items WHERE id = ?');
mysqli_stmt_bind_param($own, 'i', $contentId);
mysqli_stmt_execute($own);
$res = mysqli_stmt_get_result($own);
$item = mysqli_fetch_assoc($res);
mysqli_stmt_close($own);

if ($item) {
    $message = 'New comment on your upload: ' . $item['title'];
    $ns = mysqli_prepare($conn, 'INSERT INTO notifications (user_id, message) VALUES (?, ?)');
    mysqli_stmt_bind_param($ns, 'is', $item['user_id'], $message);
    mysqli_stmt_execute($ns);
    mysqli_stmt_close($ns);
}

header('Location: ../view.php?id=' . $contentId);
exit();
?>







