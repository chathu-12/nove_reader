<?php
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<div class="dashboard">
    <div class="welcome-section">
        <h1>Welcome to Your Dashboard, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
        <p>This is your personal space where you can manage your account and access exclusive features.</p>
    </div>
    
    <div class="dashboard-cards">
        <div class="card">
            <h3>Profile Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION["useruid"]); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION["useremail"]); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION["userrole"]); ?></p>
            <a href="profile.php" class="btn">Edit Profile</a>
        
        <div class="card">
            <h3>Quick Actions</h3>
            <ul class="action-list">
                <li><a href="profile.php">Update Profile</a></li>
                <li><a href="change-password.php">Change Password</a></li>
                <?php if ($_SESSION["userrole"] === "admin"): ?>
                    <li><a href="admin.php">Admin Panel</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
            <h3>Account Statistics</h3>
            <p>Member since: <?php echo date("F Y"); ?></p>
            <p>Last login: Today</p>
            <p>Status: Active</p>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>