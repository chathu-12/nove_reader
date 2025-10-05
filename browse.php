<?php
include 'header.php';
require_once 'includes/dbh.inc.php';

$type = isset($_GET['type']) ? $_GET['type'] : '';
$subgenre = isset($_GET['subgenre']) ? $_GET['subgenre'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date';

$where = [];
$params = [];
$types = '';

if ($type !== '') { $where[] = 'type = ?'; $params[] = $type; $types .= 's'; }
if ($subgenre !== '') { $where[] = 'subgenre = ?'; $params[] = $subgenre; $types .= 's'; }

$orderBy = $sort === 'az' ? 'title ASC' : 'created_at DESC';

$sql = 'SELECT c.*, (SELECT COUNT(*) FROM comments cm WHERE cm.content_id = c.id) AS comment_count FROM content_items c';
if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY ' . $orderBy . ' LIMIT 100';

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) { mysqli_stmt_bind_param($stmt, $types, ...$params); }
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$items = [];
while ($row = mysqli_fetch_assoc($res)) { $items[] = $row; }
mysqli_stmt_close($stmt);
?>

<div class="page">
  <div class="page-header">
    <h1>Browse</h1>
    <div class="filters">
      <form method="get">
        <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
        <select name="subgenre" class="custom-select" <?php echo ($type==='novel' || $type==='short story') ? '' : 'disabled'; ?>>
          <option value="">All subgenres</option>
          <?php foreach (['romance','mystery','science fiction','fantasy','historical fiction'] as $sg): ?>
            <option value="<?php echo $sg; ?>" <?php echo $subgenre===$sg?'selected':''; ?>><?php echo ucfirst($sg); ?></option>
          <?php endforeach; ?>
        </select>
        <select name="sort" class="custom-select">
          <option value="date" <?php echo $sort==='date'?'selected':''; ?>>Newest</option>
          <option value="az" <?php echo $sort==='az'?'selected':''; ?>>A-Z</option>
        </select>
        <button class="btn" type="submit">Apply</button>
      </form>
    </div>
  </div>

  <div class="cards">
    <?php foreach ($items as $it): ?>
      <div class="card">
        <div class="card-cover">
            <?php if (preg_match('/\\.(jpg|jpeg|png|gif|webp)$/i', $it['file_path'])): ?>
              <img src="<?php echo htmlspecialchars($it['file_path']); ?>" alt="<?php echo htmlspecialchars($it['title']); ?>">
            <?php else: ?>
              <div class="pdf-icon">PDF</div>
            <?php endif; ?>
        </div>
        <div class="card-body">
          <h3><?php echo htmlspecialchars($it['title']); ?></h3>
          <p><?php echo htmlspecialchars($it['author']); ?></p>
          <p class="muted"><?php echo htmlspecialchars($it['type']); ?><?php if ($it['subgenre']) echo ' · ' . htmlspecialchars($it['subgenre']); ?></p>
          <div class="card-actions">
            <a class="btn-sm" href="view.php?id=<?php echo (int)$it['id']; ?>">Read more</a>
            <a class="btn-sm" href="download.php?id=<?php echo (int)$it['id']; ?>">Download</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($items)): ?>
      <p>No items found.</p>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>


