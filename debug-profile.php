<?php
// debug-profile.php
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

echo "<h2>Debugging Profile Page</h2>";

// Check if function exists
if (function_exists('getUserById')) {
    echo "<p style='color: green;'>✓ getUserById function exists</p>";
} else {
    echo "<p style='color: red;'>✗ getUserById function does NOT exist</p>";
}

// Check session variables
echo "<h3>Session Variables:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test the function directly
require_once 'includes/dbh.inc.php';
require_once 'includes/functions.inc.php';

if (isset($_SESSION["userid"])) {
    echo "<h3>Testing getUserById function:</h3>";
    $user = getUserById($conn, $_SESSION["userid"]);
    
    if ($user) {
        echo "<p style='color: green;'>✓ Function returned user data</p>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>✗ Function returned false - no user found</p>";
    }
} else {
    echo "<p style='color: red;'>✗ No userid in session</p>";
}

include 'footer.php';
?>