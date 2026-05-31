<?php require_once __DIR__ . '/../includes/functions.php';
require_admin();
require_once __DIR__ . '/../includes/header.php';

// visitors today
$today = date('Y-m-d') . ' 00:00:00';
$visitorsToday = $pdo->prepare("SELECT COUNT(*) as cnt FROM visitors WHERE created_at >= ?");
$visitorsToday->execute([$today]);
$visitorsToday = $visitorsToday->fetch()['cnt'];

// top 10 posts by views today (uses post_views)
$topPosts = $pdo->prepare("SELECT p.id, p.title, COUNT(v.id) as views FROM posts p
  LEFT JOIN post_views v ON v.post_id = p.id AND v.created_at >= ?
  GROUP BY p.id ORDER BY views DESC LIMIT 10");
$topPosts->execute([$today]);
$topPosts = $topPosts->fetchAll();

// top 5 regions
$topRegions = $pdo->prepare("SELECT region, COUNT(*) as cnt FROM visitors WHERE created_at >= ? GROUP BY region ORDER BY cnt DESC LIMIT 5");
$topRegions->execute([$today]);
$topRegions = $topRegions->fetchAll();

?>
<div class="admin-grid">
  <div class="card">
    <h3>Visitors Today</h3>
    <p class="big"><?php echo $visitorsToday; ?></p>
  </div>
  <div class="card">
    <h3>Top 10 Posts (Today)</h3>
    <ol>
      <?php foreach($topPosts as $p): ?>
        <li><?php echo htmlspecialchars($p['title']); ?> — <?php echo $p['views']; ?></li>
      <?php endforeach; ?>
    </ol>
  </div>
  <div class="card">
    <h3>Top 5 Regions (Today)</h3>
    <ul>
      <?php foreach($topRegions as $r): ?>
        <li><?php echo htmlspecialchars($r['region']); ?> — <?php echo $r['cnt']; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>