<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_POST['submit'])) {
    $id = $_SESSION["userid"];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['uid']);

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Input validation
    if (empty($name) || empty($email) || empty($username)) {
        header("Location: ../profile.php?error=emptyinput");
        exit();
    }
    if (invalidUid($username)) {
        header("Location: ../profile.php?error=invaliduid");
        exit();
    }
    if (invalidEmail($email)) {
        header("Location: ../profile.php?error=invalidemail");
        exit();
    }

    // Check if username or email already exists (excluding current user)
    $sql = "SELECT * FROM users WHERE (usersUid = ? OR usersEmail = ?) AND usersId != ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: ../profile.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "ssi", $username, $email, $id);
    mysqli_stmt_execute($stmt);
    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        header("Location: ../profile.php?error=usernametaken");
        exit();
    }

    // Handle avatar upload (robust)
    $avatarPath = null;
    if (isset($_FILES['avatar']) && is_array($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $dir = dirname(__DIR__) . '/uploads/avatars';
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        $originalName = $_FILES['avatar']['name'] ?? 'avatar.png';
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg','jpeg','png','gif','webp'];
        $okExt = in_array($ext, $allowedExt, true) ? $ext : 'jpg';
        // Try MIME validation but do not block if it fails
        $isImage = true;
        if (function_exists('finfo_open')) {
            $f = finfo_open(FILEINFO_MIME_TYPE);
            if ($f) {
                $mime = finfo_file($f, $_FILES['avatar']['tmp_name']);
                finfo_close($f);
                $isImage = in_array($mime, ['image/jpeg','image/png','image/gif','image/webp']);
            }
        }
        if ($isImage || in_array($okExt, $allowedExt, true)) {
            $file = 'avatar_' . $id . '_' . bin2hex(random_bytes(4)) . '.' . $okExt;
            $dest = $dir . '/' . $file;
            if (@move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
                $avatarPath = 'uploads/avatars/' . $file;
            }
        }
    }

    // Update profile
    if (updateUserProfile($conn, $id, $name, $email, $username)) {
        if ($avatarPath) {
            $as = mysqli_prepare($conn, 'UPDATE users SET usersAvatar = ? WHERE usersId = ?');
            mysqli_stmt_bind_param($as, 'si', $avatarPath, $id);
            mysqli_stmt_execute($as);
            mysqli_stmt_close($as);
            $_SESSION['useravatar'] = $avatarPath;
        }
        header("Location: ../profile.php?error=none" . ($avatarPath ? "&avatar=1" : ""));
        exit();
    } else {
        header("Location: ../profile.php?error=stmtfailed");
        exit();
    }
} else {
    header("Location: ../profile.php");
    exit();
}