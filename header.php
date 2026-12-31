<?php $count = (int)(row('SELECT COALESCE(SUM(quantity),0) n FROM cart_details WHERE cart_key=?', [$_SESSION['cart_key']])['n']); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Shop') ?> | <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <a class="logo" href="index.php">🧺 <?= e(SITE_NAME) ?></a>
  <form class="search" action="index.php"><input name="q" placeholder="Search products" value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>"><button>Search</button></form>
  <nav>
    <a href="cart.php">Cart (<?= $count ?>)</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="account.php">Hi, <?= e($_SESSION['username']) ?></a>
      <form method="post" action="logout.php" class="inline"><?= csrf() ?><button class="link">Logout</button></form>
    <?php else: ?>
      <a href="login.php">Login</a><a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= e($m) ?></p><?php endif; ?>
