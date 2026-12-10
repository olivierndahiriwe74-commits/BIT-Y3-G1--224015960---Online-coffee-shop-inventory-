<?php
$flashMessage = get_flash();
$stats = ($page === 'dashboard') ? DashboardController::stats() : [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php if ($page === 'home' && !is_logged_in()): ?>
<?php include $contentFile; ?>
<?php elseif (is_logged_in() && !in_array($page,['login','register'],true)): ?>
<div class="app-shell">
<aside class="sidebar">
  <a class="brand" href="index.php?page=dashboard"><span class="brand-icon">☕</span><span>BrewStock<small>COFFEE INVENTORY</small></span></a>
  <div class="nav-label">WORKSPACE</div>
  <nav>
    <a class="<?= $page==='dashboard'?'active':'' ?>" href="index.php?page=dashboard">▦ <span>Dashboard</span></a>
    <a class="<?= $page==='products'?'active':'' ?>" href="index.php?page=products">▤ <span>Products</span></a>
    <a class="<?= $page==='suppliers'?'active':'' ?>" href="index.php?page=suppliers">♧ <span>Suppliers</span></a>
    <a class="<?= $page==='stock'?'active':'' ?>" href="index.php?page=stock">⇅ <span>Stock movements</span></a>
    <?php if (current_user()['role']==='admin'): ?><a class="<?= $page==='users'?'active':'' ?>" href="index.php?page=users">♙ <span>Users</span></a><?php endif; ?>
  </nav>
  <div class="sidebar-bottom"><div class="user-mini"><span class="avatar"><?= e(strtoupper(substr(current_user()['username'],0,1))) ?></span><span><?= e(current_user()['username']) ?><small><?= e(current_user()['role']) ?></small></span></div>
  <form method="post" action="index.php"><input type="hidden" name="action" value="logout"><?= csrf_field() ?><button class="logout" type="submit">↪ Sign out</button></form></div>
</aside>
<main class="main">
<header class="topbar"><div><span class="eyebrow">COFFEE SHOP MANAGEMENT</span><h1><?= e(ucwords(str_replace('_',' ',$page))) ?></h1></div><div class="top-user">Hello, <strong><?= e(current_user()['username']) ?></strong></div></header>
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
<section class="page-content"><?php include $contentFile; ?></section>
<footer class="footer">BrewStock · Online Coffee Shop Inventory</footer>
</main></div>
<?php else: ?>
<?php if ($flashMessage): ?><div class="auth-alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
<?php include $contentFile; ?>
<?php endif; ?>
<script src="js/app.js"></script>
</body></html>
