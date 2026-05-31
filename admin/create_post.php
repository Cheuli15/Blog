<?php require_once __DIR__ . '/../includes/functions.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = $_POST['title'];
  $content = $_POST['content'];
  $tags = $_POST['tags'];
  $slug = slugify($title) . '-' . time();
  $imgName = null;
  if(!empty($_FILES['featured_image']['name'])){
    $imgName = time() . '_' . basename($_FILES['featured_image']['name']);
    move_uploaded_file($_FILES['featured_image']['tmp_name'], __DIR__ . '/../uploads/' . $imgName);
  }
  $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, tags, featured_image, created_by) VALUES (?,?,?,?,?,?)");
  $stmt->execute([$title,$slug,$content,$tags,$imgName,$_SESSION['user_id']]);
  header('Location: /admin'); exit;
}
require_once __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data">
  <input name="title" placeholder="Title" required>
  <input name="tags" placeholder="tag1, tag2">
  <input type="file" name="featured_image">
  <textarea name="content" placeholder="content"></textarea>
  <button>Create post</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>