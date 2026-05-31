<?php require_once __DIR__ . '/includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
  $stmt->execute([$email]);
  $u = $stmt->fetch();
  if($u && password_verify($pass, $u['password'])){
    $_SESSION['user_id'] = $u['id'];
    header('Location: /'); exit;
  } else {
    $error = 'Invalid credentials';
  }
}
?>
<form method="post">
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <input name="email" placeholder="Email" required>
  <input name="password" placeholder="Password" required type="password">
  <button>Login</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>