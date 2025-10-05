<?php
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['uid']);
    $pwd = $_POST['pwd'];
    $pwdRepeat = $_POST['pwdrepeat'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Input validation
    if (emptyInputSignup($name, $email, $username, $pwd, $pwdRepeat)) {
        header("Location: ../signup.php?error=emptyinput");
        exit();
    }
    if (invalidUid($username)) {
        header("Location: ../signup.php?error=invaliduid");
        exit();
    }
    if (invalidEmail($email)) {
        header("Location: ../signup.php?error=invalidemail");
        exit();
    }
    if (pwdMatch($pwd, $pwdRepeat)) {
        header("Location: ../signup.php?error=passwordsdontmatch");
        exit();
    }
    if (pwdStrength($pwd)) {
        header("Location: ../signup.php?error=weakpassword");
        exit();
    }
    if (uidExists($conn, $username, $email)) {
        header("Location: ../signup.php?error=usernametaken");
        exit();
    }

    // Create user
    if (createUser($conn, $name, $email, $username, $pwd)) {
        header("Location: ../login.php?error=none");
        exit();
    } else {
        header("Location: ../signup.php?error=stmtfailed");
        exit();
    }
} else {
    header("Location: ../signup.php");
    exit();
}