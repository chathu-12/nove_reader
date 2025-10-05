<?php
include 'header.php';

// Redirect if not admin
if (!isset($_SESSION["username"]) || $_SESSION["userrole"] !== "admin") {
	header("Location: index.php");
	exit();
}

require_once 'includes/dbh.inc.php';
require_once 'includes/functions.inc.php';

// Simple CSRF token for admin actions
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$users = getAllUsers($conn);
?>

<div class="admin-page">
    <div class="admin-header">
        <h1>Admin Panel</h1>
        <p>Manage users and system settings</p>
    </div>
    
    <div class="admin-content">
    	<?php if (!empty($_SESSION['admin_flash'])): ?>
    		<div class="success-message"><?php echo htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
    	<?php endif; ?>
        <div class="admin-stats">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p class="stat-number"><?php echo count($users); ?></p>
            </div>
            <div class="stat-card">
                <h3>Admins</h3>
                <p class="stat-number">
                    <?php 
                    $adminCount = 0;
                    foreach ($users as $user) {
                        if ($user['usersRole'] === 'admin') $adminCount++;
                    }
                    echo $adminCount;
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>Regular Users</h3>
                <p class="stat-number">
                    <?php 
                    $userCount = 0;
                    foreach ($users as $user) {
                        if ($user['usersRole'] === 'user') $userCount++;
                    }
                    echo $userCount;
                    ?>
                </p>
            </div>
        </div>
        
        <div class="users-table-container">
            <h2>User Management</h2>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['usersId']; ?></td>
                        <td><?php echo htmlspecialchars($user['usersName']); ?></td>
                        <td><?php echo htmlspecialchars($user['usersUid']); ?></td>
                        <td><?php echo htmlspecialchars($user['usersEmail']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $user['usersRole']; ?>">
                                <?php echo $user['usersRole']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if (intval($user['usersId']) !== intval($_SESSION['userid'])): ?>
                            <form action="includes/admin.inc.php" method="post" style="display:inline-block;margin-right:6px;">
                            	<input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf_token']; ?>">
                            	<input type="hidden" name="user_id" value="<?php echo intval($user['usersId']); ?>">
                            	<?php if ($user['usersRole'] === 'admin'): ?>
                            		<input type="hidden" name="action" value="demote">
                            		<button type="submit" class="btn-small">Demote to User</button>
                            	<?php else: ?>
                            		<input type="hidden" name="action" value="promote">
                            		<button type="submit" class="btn-small">Promote to Admin</button>
                            	<?php endif; ?>
                            </form>
                            <form action="includes/admin.inc.php" method="post" style="display:inline-block;" onsubmit="return confirm('Delete this user?');">
                            	<input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf_token']; ?>">
                            	<input type="hidden" name="user_id" value="<?php echo intval($user['usersId']); ?>">
                            	<input type="hidden" name="action" value="delete">
                            	<button type="submit" class="btn-small btn-danger">Delete</button>
                            </form>
                            <?php else: ?>
                            <span class="muted">Current account</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>