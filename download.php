<?php
require_once 'includes/dbh.inc.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(404); exit('Not found'); }

$stmt = mysqli_prepare($conn, 'SELECT file_path, title FROM content_items WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row) { http_response_code(404); exit('Not found'); }

$path = __DIR__ . '/' . $row['file_path'];
if (!is_file($path)) { http_response_code(404); exit('File missing'); }

$filename = preg_replace('/[^a-z0-9\._-]+/i', '_', $row['title']) . '.' . pathinfo($path, PATHINFO_EXTENSION);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
?>







