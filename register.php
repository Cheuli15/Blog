<?php require_once __DIR__ . '/includes/header.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
  $stmt->execute([$name,$email,$pass]);
  header('Location: /login.php'); exit;
}
?>
<form method="post">
  <input name="name" placeholder="Full name" required>
  <input name="email" placeholder="Email" required type="email">
  <input name="password" placeholder="Password" required type="password">
  <button>Create account</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>