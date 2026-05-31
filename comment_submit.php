<?php require_once __DIR__ . '/includes/config.php';
$post_id = $_POST['post_id'] ?? null;
$name = $_POST['user_name'] ?? 'Anonymous';
$content = $_POST['content'] ?? '';
if($post_id && $content){
  $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_name, content) VALUES (?,?,?)");
  $stmt->execute([$post_id, $name, $content]);
}
header('Location: /post.php?slug=' . urlencode($_SERVER['HTTP_REFERER'] ?? ''));