<?php
require_once __DIR__ . '/../db.php';

try {
  $rows = db()->query("SELECT id,name,email,message,created_at FROM messages ORDER BY id DESC")->fetchAll();
} catch (Throwable $e) {
  $rows = [];
  $err = $e->getMessage();
}
?>

<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h4 mb-3">Messages</h1>
    <?php if (!empty($err)): ?>
      <div class="alert alert-danger">DB Error: <?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <?php if (!$rows): ?>
      <p class="text-muted mb-0">Belum ada pesan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>#</th><th>Name</th><th>Email</th><th>Message</th><th>Created</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><a href="mailto:<?= htmlspecialchars($r['email']) ?>"><?= htmlspecialchars($r['email']) ?></a></td>
                <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
