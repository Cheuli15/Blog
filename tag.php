<?php require_once __DIR__ . '/includes/header.php';
$tag = $_GET['tag'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE FIND_IN_SET(?, tags)");
$stmt->execute([$tag]);
$posts = $stmt->fetchAll();
?>
<h2>Posts tagged: <?php echo htmlspecialchars($tag); ?></h2>
<div class="content">
<?php foreach($posts as $post): ?>
  <article class="post-card">
    <h2><a href="/post.php?slug=<?php echo urlencode($post['slug']); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
    <p><?php echo nl2br(htmlspecialchars(substr($post['content'],0,200))); ?>...</p>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>