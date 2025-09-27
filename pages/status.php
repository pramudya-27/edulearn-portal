<?php
require_once __DIR__ . '/../db.php';

$phpVersion = PHP_VERSION;
$dbStatus = 'UNKNOWN';
$dbError = null;

try {
  db()->query('SELECT 1');
  $dbStatus = 'CONNECTED';
} catch (Throwable $e) {
  $dbStatus = 'ERROR';
  $dbError = $e->getMessage();
}
?>
<div class="row g-4">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5">Server Status</h2>
        <ul class="mb-0">
          <li>PHP Version: <b><?= htmlspecialchars($phpVersion) ?></b></li>
          <li>DB Connection: 
            <?php if ($dbStatus === 'CONNECTED'): ?>
              <span class="badge bg-success">CONNECTED</span>
            <?php else: ?>
              <span class="badge bg-danger">ERROR</span>
              <div class="text-danger small mt-2"><?= htmlspecialchars($dbError) ?></div>
            <?php endif; ?>
          </li>
        </ul>
        <hr>
        <p class="mb-0 text-muted">Gunakan halaman ini saat troubleshooting (cek PHP & koneksi DB).</p>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5">Apache Controls (Tips)</h2>
        <pre class="mb-0"><code>sudo systemctl status apache2
sudo systemctl stop apache2
sudo systemctl start apache2
sudo systemctl restart apache2
sudo systemctl enable apache2
</code></pre>
      </div>
    </div>
  </div>
</div>
