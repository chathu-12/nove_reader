<?php
session_start();
if (!isset($_POST['submit']) || !isset($_SESSION['userid'])) {
    header('Location: ../upload.php');
    exit();
}

require_once 'dbh.inc.php';

$type = $_POST['type'] ?? '';
$subgenre = $_POST['subgenre'] ?? null;
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($type === 'novel' || $type === 'short story') {
    if (!in_array($subgenre, ['romance','mystery','science fiction','fantasy','historical fiction'])) {
        $subgenre = null;
    }
} else {
    $subgenre = null;
}

if ($title === '') {
    header('Location: ../upload.php?error=Title+required');
    exit();
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ../upload.php?error=File+upload+failed');
    exit();
}

$allowedMime = ['application/pdf','image/jpeg','image/png','image/gif','image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES['file']['tmp_name']);
finfo_close($finfo);
if (!in_array($mime, $allowedMime)) {
    header('Location: ../upload.php?error=Only+PDF+or+image+allowed');
    exit();
}

$uploadsDir = dirname(__DIR__) . '/uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0775, true);
}

$ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
$basename = bin2hex(random_bytes(8)) . '.' . $ext;
$dest = $uploadsDir . '/' . $basename;

if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
    header('Location: ../upload.php?error=Failed+to+save+file');
    exit();
}

$relPath = 'uploads/' . $basename;

$stmt = mysqli_prepare($conn, 'INSERT INTO content_items (user_id, type, subgenre, title, author, description, file_path) VALUES (?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'issssss', $_SESSION['userid'], $type, $subgenre, $title, $author, $description, $relPath);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: ../browse.php?uploaded=1');
exit();
?>







