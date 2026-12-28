<?php require_once 'session_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle ?? 'Learning platform') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">STUDY<span>NEST</span></a>

      <ul class="nav-links">
        <li><a href="index.php#courses">Courses</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="add.php">Add course</a></li>
          <li><a href="logout.php">Logout (<?= h($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#contact">Contact</a></li>
      </ul>
    </nav>
  </header>