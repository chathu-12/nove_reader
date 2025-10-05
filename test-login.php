<?php
// test-login.php - Test the login process
include 'includes/dbh.inc.php';
include 'includes/functions.inc.php';

echo "<h2>Testing Login System</h2>";

// Test with a known user
$testUsername = "admin"; // Change to a username you know exists
$testPassword = "admin123"; // Change to the correct password

echo "<p>Testing login for: " . $testUsername . "</p>";

// Check if user exists
$user = uidExists($conn, $testUsername, $testUsername);
if ($user) {
    echo "<p>User found in database:</p>";
    echo "<pre>" . print_r($user, true) . "</pre>";
    
    // Test password verification
    $passwordMatch = password_verify($testPassword, $user['usersPwd']);
    echo "<p>Password verification: " . ($passwordMatch ? "SUCCESS" : "FAILED") . "</p>";
    
    if ($passwordMatch) {
        // Test login function
        $result = loginUser($conn, $testUsername, $testPassword);
        echo "<p>Login function result: " . $result . "</p>";
        
        if ($result === "success") {
            echo "<p>Session variables:</p>";
            echo "<pre>" . print_r($_SESSION, true) . "</pre>";
        }
    }
} else {
    echo "<p>User not found in database.</p>";
    echo "<p>Available users:</p>";
    
    $result = mysqli_query($conn, "SELECT usersId, usersName, usersUid, usersEmail FROM users");
    if ($result) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['usersId'] . "</td>";
            echo "<td>" . $row['usersName'] . "</td>";
            echo "<td>" . $row['usersUid'] . "</td>";
            echo "<td>" . $row['usersEmail'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

mysqli_close($conn);
?>