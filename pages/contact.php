<?php
require_once __DIR__ . '/../db.php';

$success = null; $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || $email === '' || $message === '') {
    $error = 'Semua field wajib diisi.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Format email tidak valid.';
  } else {
    try {
      $stmt = db()->prepare("INSERT INTO messages(name,email,message) VALUES(?,?,?)");
      $stmt->execute([$name, $email, $message]);
      $success = 'Pesan berhasil dikirim.';
    } catch (Throwable $e) {
      $error = 'Gagal menyimpan pesan: '.$e->getMessage();
    }
  }
}
?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Contact</h1>

        <?php if ($success): ?>
          <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="vstack gap-3">
          <div>
            <label class="form-label">Name</label>
            <input name="name" class="form-control" required>
          </div>
          <div>
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div>
            <label class="form-label">Message</label>
            <textarea name="message" rows="4" class="form-control" required></textarea>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary">Send</button>
            <a class="btn btn-outline-secondary" href="?page=messages">Lihat Pesan</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
