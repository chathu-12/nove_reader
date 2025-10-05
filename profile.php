<?php
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

// Get current user data
require_once 'includes/dbh.inc.php';
require_once 'includes/functions.inc.php';

// Debug: Check if function exists
if (!function_exists('getUserById')) {
    die("Error: getUserById function not found!");
}

$user = getUserById($conn, $_SESSION["userid"]);

$sql = "SELECT * FROM users WHERE usersId = ?;";
$stmt = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($stmt, $sql)) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $_SESSION["userid"]);
mysqli_stmt_execute($stmt);
$resultData = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($resultData);

if (!$user) {
    die("Error: User not found with ID: " . $_SESSION["userid"]);
}
?>

<div class="profile-page">
    <div class="profile-header">
        <h1>Profile Settings</h1>
        <p>Manage your account information and preferences</p>
    </div>
    
    <div class="profile-content">
        <div class="profile-form">
            <h2>Edit Profile</h2>
            <form action="includes/update-profile.inc.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['usersName']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['usersEmail']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="uid">Username</label>
                    <input type="text" id="uid" name="uid" value="<?php echo htmlspecialchars($user['usersUid']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="avatar">Profile Photo (optional)</label>
                    <input type="file" id="avatar" name="avatar" accept="image/*">
                </div>
                <div class="form-group">
                    <button type="submit" name="submit" class="btn">Update Profile</button>
                    <a href="includes/delete-avatar.inc.php" class="btn btn-secondary" onclick="return confirm('Remove your profile photo?')">Remove Photo</a>
                </div>
            </form>
            
            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "emptyinput") {
                    echo "<div class='error-message'>Fill in all fields!</div>";
                } else if ($_GET["error"] == "invaliduid") {
                    echo "<div class='error-message'>Choose a proper username!</div>";
                } else if ($_GET["error"] == "invalidemail") {
                    echo "<div class='error-message'>Choose a proper email!</div>";
                } else if ($_GET["error"] == "usernametaken") {
                    echo "<div class='error-message'>Username or Email already taken!</div>";
                } else if ($_GET["error"] == "stmtfailed") {
                    echo "<div class='error-message'>Something went wrong, try again!</div>";
                } else if ($_GET["error"] == "none") {
                    echo "<div class='success-message'>Profile updated successfully!</div>";
                }
            }
            ?>
        </div>
        
        <div class="profile-sidebar">
            <div class="profile-card">
                <div class="avatar">
                    <?php if (!empty($user['usersAvatar'])): ?>
                        <img src="<?php echo htmlspecialchars($user['usersAvatar']); ?>" alt="avatar" style="width:64px;height:64px;border-radius:999px;object-fit:cover;">
                    <?php else: ?>
                        <?php echo strtoupper(substr($user['usersName'], 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <h3><?php echo htmlspecialchars($user['usersName']); ?></h3>
                <p><?php echo htmlspecialchars($user['usersEmail']); ?></p>
                <p class="role-badge"><?php echo htmlspecialchars($user['usersRole']); ?></p>
            </div>

            <div class="profile-card">
                <h3>Your uploads</h3>
                <?php
                $us = mysqli_prepare($conn, 'SELECT id, title FROM content_items WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
                mysqli_stmt_bind_param($us, 'i', $_SESSION['userid']);
                mysqli_stmt_execute($us);
                $ur = mysqli_stmt_get_result($us);
                while ($urow = mysqli_fetch_assoc($ur)) {
                    echo '<div class="list-item"><span>' . htmlspecialchars($urow['title']) . '</span>';
                    echo '<span><a class="btn-sm" href="view.php?id='.(int)$urow['id'].'">Open</a> ';
                    echo '<a class="btn-sm" href="includes/delete-upload.inc.php?id='.(int)$urow['id'].'" onclick="return confirm(\'Delete this upload?\')">Delete</a></span></div>';
                }
                mysqli_stmt_close($us);
                ?>
            </div>
            
            <div class="security-card">
                <h3>Security</h3>
                <a href="change-password.php" class="btn-secondary">Change Password</a>
                <a href="includes/logout.inc.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>