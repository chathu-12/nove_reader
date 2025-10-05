<?php
session_start();
require_once __DIR__ . '/dbh.inc.php';
require_once __DIR__ . '/functions.inc.php';

if (!isset($_SESSION['username']) || ($_SESSION['userrole'] ?? 'user') !== 'admin') {
	header('Location: ../index.php');
	exit();
}

// CSRF check
if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf'])) {
	$_SESSION['admin_flash'] = 'Invalid request token.';
	header('Location: ../admin.php');
	exit();
}

$action = $_POST['action'] ?? '';
$userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if ($userId <= 0) {
	$_SESSION['admin_flash'] = 'Invalid user id.';
	header('Location: ../admin.php');
	exit();
}

// Prevent self-demotion/deletion
if ($userId === intval($_SESSION['userid'])) {
	$_SESSION['admin_flash'] = 'You cannot modify your own account here.';
	header('Location: ../admin.php');
	exit();
}

switch ($action) {
	case 'promote':
		$ok = setUserRole($conn, $userId, 'admin');
		$_SESSION['admin_flash'] = $ok ? 'User promoted to admin.' : 'Failed to promote user.';
		break;
	case 'demote':
		$ok = setUserRole($conn, $userId, 'user');
		$_SESSION['admin_flash'] = $ok ? 'User demoted to user.' : 'Failed to demote user.';
		break;
	case 'delete':
		$ok = deleteUser($conn, $userId);
		$_SESSION['admin_flash'] = $ok ? 'User deleted.' : 'Failed to delete user.';
		break;
	default:
		$_SESSION['admin_flash'] = 'Unknown action.';
}

header('Location: ../admin.php');
exit();
?>



