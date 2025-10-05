<?php
include 'header.php';
if (!isset($_SESSION['userid'])) { header('Location: login.php'); exit(); }
require_once 'includes/dbh.inc.php';

if (isset($_POST['mark_all'])) {
  $upd = mysqli_prepare($conn, 'UPDATE notifications SET is_read = 1 WHERE user_id = ?');
  mysqli_stmt_bind_param($upd, 'i', $_SESSION['userid']);
  mysqli_stmt_execute($upd);
  mysqli_stmt_close($upd);
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 200');
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['userid']);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$rows = [];
while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; }
mysqli_stmt_close($stmt);
?>

<div class="page">
  <div class="page-header">
    <h1>Notifications</h1>
    <form method="post"><button class="btn" name="mark_all" value="1">Mark all as read</button></form>
  </div>
  <ul class="list">
    <?php foreach ($rows as $n): ?>
      <li class="list-item <?php echo $n['is_read'] ? 'read' : 'unread'; ?>">
        <span><?php echo htmlspecialchars($n['message']); ?></span>
        <time class="muted"><?php echo htmlspecialchars($n['created_at']); ?></time>
      </li>
    <?php endforeach; ?>
    <?php if (empty($rows)): ?><li>No notifications.</li><?php endif; ?>
  </ul>
</div>

<?php include 'footer.php'; ?>







