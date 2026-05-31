<?php require_once __DIR__ . '/includes/header.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ?");
$stmt->execute([$slug]);
$post = $stmt->fetch();
if(!$post){ echo '<p>Post not found</p>'; require_once __DIR__ . '/includes/footer.php'; exit; }

// fetch comments
$comments = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY created_at DESC");
$comments->execute([$post['id']]);
$comments = $comments->fetchAll();

// register a quick visit server-side (basic)
$ip = $_SERVER['REMOTE_ADDR'];
$insert = $pdo->prepare("INSERT INTO post_views (post_id, ip) VALUES (?,?)");
$insert->execute([$post['id'], $ip]);

?>
<article class="single-post">
  <h1><?php echo htmlspecialchars($post['title']); ?></h1>
  <?php if($post['featured_image']): ?><img src="/uploads/<?php echo htmlspecialchars($post['featured_image']); ?>" alt=""><?php endif; ?>
  <div class="post-body"><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
</article>

<section class="comments">
  <h3>Comments</h3>
  <?php foreach($comments as $c): ?>
    <div class="comment"><strong><?php echo htmlspecialchars($c['user_name']); ?></strong> said:<p><?php echo nl2br(htmlspecialchars($c['content'])); ?></p></div>
  <?php endforeach; ?>

  <form method="post" action="/comment_submit.php">
    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
    <input name="user_name" placeholder="Your name" required>
    <textarea name="content" placeholder="Comment" required></textarea>
    <button>Send comment</button>
  </form>
</section>

<script>
// optional: send region using free ip API (client-side) to record a nicer visitors.region
fetch('https://ipapi.co/json/').then(r=>r.json()).then(data => {
  fetch('/visitor_ping.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ post_id: <?php echo (int)$post['id']; ?>, region: data.region || data.country_name || 'Unknown' })
  });
}).catch(()=>{});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>