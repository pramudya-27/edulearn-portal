<?php
require_once __DIR__ . '/config.php';

$page = $_GET['page'] ?? 'home';
$allowed = ['home','contact','messages','status'];
if (!in_array($page, $allowed)) { $page = 'home'; }

function navActive($p) {
  global $page;
  return $page===$p ? 'active' : '';
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars(APP_NAME) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="?page=home"><?= htmlspecialchars(APP_NAME) ?></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= navActive('home') ?>" href="?page=home">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= navActive('contact') ?>" href="?page=contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link <?= navActive('messages') ?>" href="?page=messages">Messages</a></li>
        <li class="nav-item"><a class="nav-link <?= navActive('status') ?>" href="?page=status">Status</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  <?php include __DIR__."/pages/{$page}.php"; ?>
</main>

<footer class="text-center text-muted py-4">
  <small>© <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?> — LAMP Study Case</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
