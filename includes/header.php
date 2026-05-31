<?php require_once __DIR__ . '/functions.php';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Muslim Blog</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <h1><a href="/">Muslim Blog</a></h1>
    <nav>
      <a href="/">Home</a>
      <?php if($user): ?>
        <?php if($user['is_admin']): ?>
          <a href="/admin">Admin</a>
        <?php endif; ?>
        <a href="/logout.php">Logout (<?php echo htmlspecialchars($user['name']); ?>)</a>
      <?php else: ?>
        <a href="/login.php">Login</a>
        <a href="/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="wrap">