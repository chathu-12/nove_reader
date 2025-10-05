<?php
if (isset($_POST['submit'])) {
    $username = trim($_POST['uid']);
    $pwd = $_POST['pwd'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Debug: Check if we're reaching this point
    error_log("Login attempt for username: " . $username);

    if (emptyInputLogin($username, $pwd)) {
        error_log("Empty input detected");
        header("Location: ../login.php?error=emptyinput");
        exit();
    }

    $loginResult = loginUser($conn, $username, $pwd);
    
    error_log("Login result: " . $loginResult);
    
    if ($loginResult === "success") {
        error_log("Login successful, redirecting to dashboard");
        header("Location: ../dashboard.php");
        exit();
    } else if ($loginResult === "wronglogin") {
        error_log("Wrong login - user not found");
        header("Location: ../login.php?error=wronglogin");
        exit();
    } else if ($loginResult === "wrongpassword") {
        error_log("Wrong password");
        header("Location: ../login.php?error=wrongpassword");
        exit();
    } else {
        error_log("Statement failed or other error");
        header("Location: ../login.php?error=stmtfailed");
        exit();
    }
} else {
    error_log("Submit not set - direct access to login.inc.php");
    header("Location: ../login.php");
    exit();
}