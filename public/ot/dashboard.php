<?php
require_once __DIR__ . '/../../functions/auth.php';
require_role('pharmacy');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Pharmacy Dashboard</title></head><body>
<h1>Pharmacy Dashboard</h1>
<p>Welcome, <?= htmlentities($_SESSION['username']) ?> (<strong><?= htmlentities($_SESSION['role']) ?></strong>)</p>
<ul>
  <li><a href="/logout.php">Logout</a></li>
</ul>
</body></html>
