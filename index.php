<?php require_once __DIR__ . '/includes/header.php';
// fetch posts
$page = max(1, (int)($_GET['p'] ?? 1));
$per = 6;
$offset = ($page - 1) * $per;
$stmt = $pdo->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $per, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
$total = $pdo->query("SELECT FOUND_ROWS() as cnt")->fetch()['cnt'];
$pages = ceil($total / $per);

// fetch tags (simple split)
$allTags = [];
foreach($pdo->query("SELECT tags FROM posts WHERE tags IS NOT NULL") as $r){
  foreach(array_filter(array_map('trim', explode(',', $r['tags']))) as $t) $allTags[$t] = ($allTags[$t] ?? 0) + 1;
}
?>

<div class="sidebar">
  <h3>Tags</h3>
  <ul class="tags">
    <?php foreach($allTags as $tag => $count): ?>
      <li><a href="/tag.php?tag=<?php echo urlencode($tag); ?>"><?php echo htmlspecialchars($tag); ?> (<?php echo $count; ?>)</a></li>
    <?php endforeach; ?>
  </ul>
</div>

<div class="content">
  <?php foreach($posts as $post): ?>
    <article class="post-card">
      <h2><a href="/post.php?slug=<?php echo urlencode($post['slug']); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
      <?php if($post['featured_image']): ?>
        <img src="/uploads/<?php echo htmlspecialchars($post['featured_image']); ?>" alt="">
      <?php endif; ?>
      <p><?php echo nl2br(htmlspecialchars(substr($post['content'],0,300))); ?>...</p>
      <p class="meta">Tags: <?php echo htmlspecialchars($post['tags']); ?></p>
    </article>
  <?php endforeach; ?>

  <div class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <a href="/?p=<?php echo $i; ?>"<?php if($i==$page) echo ' class="active"'; ?>><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>