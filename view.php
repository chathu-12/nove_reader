<?php
include 'header.php';
require_once 'includes/dbh.inc.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: browse.php'); exit(); }

$stmt = mysqli_prepare($conn, 'SELECT * FROM content_items WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$item) { echo "<div class='container'><p>Item not found.</p></div>"; include 'footer.php'; exit(); }

?>

<div class="page">
  <div class="detail">
    <div class="detail-header">
      <h1><?php echo htmlspecialchars($item['title']); ?></h1>
      <p class="muted"><?php echo htmlspecialchars($item['type']); ?><?php if ($item['subgenre']) echo ' · ' . htmlspecialchars($item['subgenre']); ?></p>
      <div class="actions">
        <a class="btn" href="download.php?id=<?php echo (int)$item['id']; ?>">Download</a>
      </div>
    </div>
    <div class="detail-content">
      <?php if (preg_match('/\\.(jpg|jpeg|png|gif|webp)$/i', $item['file_path'])): ?>
        <div class="image-zoom">
          <img id="zoomImg" src="<?php echo htmlspecialchars($item['file_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
          <div class="zoom-controls">
            <button type="button" onclick="zoom(1.1)">+</button>
            <button type="button" onclick="zoom(0.9)">-</button>
          </div>
        </div>
      <?php else: ?>
        <iframe class="pdf-viewer" src="<?php echo htmlspecialchars($item['file_path']); ?>#toolbar=0" width="100%" height="600"></iframe>
        <div class="zoom-controls">
          <button type="button" onclick="pdfZoom(10)">+</button>
          <button type="button" onclick="pdfZoom(-10)">-</button>
        </div>
      <?php endif; ?>
      <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
    </div>

    <div class="comments">
      <h3>Comments</h3>
      <?php
        $cs = mysqli_prepare($conn, 'SELECT cm.*, u.usersName FROM comments cm JOIN users u ON u.usersId = cm.user_id WHERE cm.content_id = ? ORDER BY cm.created_at DESC');
        mysqli_stmt_bind_param($cs, 'i', $id);
        mysqli_stmt_execute($cs);
        $cr = mysqli_stmt_get_result($cs);
        while ($c = mysqli_fetch_assoc($cr)) {
          echo '<div class="comment"><strong>' . htmlspecialchars($c['usersName']) . '</strong><p>' . nl2br(htmlspecialchars($c['body'])) . '</p><span class="muted">' . htmlspecialchars($c['created_at']) . '</span></div>';
        }
        mysqli_stmt_close($cs);
      ?>

      <?php if (isset($_SESSION['userid'])): ?>
      <form class="form comment-form" method="post" action="includes/comment.inc.php">
        <input type="hidden" name="content_id" value="<?php echo (int)$id; ?>">
        <div class="form-group">
          <textarea id="commentBody" name="body" rows="4" placeholder="Write a comment..." maxlength="1000" required></textarea>
        </div>
        <div class="comment-actions">
          <span id="commentCounter" class="comment-counter">0/1000</span>
          <button id="commentSubmit" class="btn btn-primary" type="submit" name="submit">Post comment</button>
        </div>
      </form>
      <?php else: ?>
        <p><a href="login.php">Login</a> to comment.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
let scale = 1;
function zoom(mult){
  scale *= mult;
  document.getElementById('zoomImg').style.transform = 'scale(' + scale + ')';
}
function pdfZoom(delta){
  const frame = document.querySelector('.pdf-viewer');
  const url = new URL(frame.src);
  const current = parseInt(url.searchParams.get('zoom')||'100',10);
  const next = Math.min(200, Math.max(50, current + delta));
  url.searchParams.set('zoom', next);
  frame.src = url.toString();
}

// Comment form UX
document.addEventListener('DOMContentLoaded', function(){
  var body = document.getElementById('commentBody');
  var counter = document.getElementById('commentCounter');
  var submit = document.getElementById('commentSubmit');
  if (!body || !counter || !submit) return;
  function update(){
    var len = body.value.trim().length;
    counter.textContent = len + '/1000';
    submit.disabled = len === 0 || len > 1000;
  }
  body.addEventListener('input', update);
  update();
});
</script>

<?php include 'footer.php'; ?>





