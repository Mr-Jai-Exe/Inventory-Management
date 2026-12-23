<?php
declare(strict_types=1);
$role = $_SESSION['role'] ?? 'user';
$username = $_SESSION['username'] ?? '';
$flashError = $_SESSION['flash']['error'] ?? null;
$flashSuccess = $_SESSION['flash']['success'] ?? null;
unset($_SESSION['flash']['error'], $_SESSION['flash']['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Management</title>
<link rel="stylesheet" href="/assets/app.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
* { box-sizing: border-box; }
body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; background: #f4f5f7; color: #222; }
a { color: #2563eb; text-decoration: none; }
a:hover { text-decoration: underline; }
.bar { display: flex; align-items: center; justify-content: space-between; padding: 10px 16px; background: #1f2937; color: #fff; }
.bar .brand { font-weight: 700; font-size: 1.1rem; }
.bar .user { font-size: 0.9rem; opacity: .9; }
.wrap { display: flex; height: calc(100vh - 52px); }
aside { width: 220px; background: #374151; color: #fff; flex-shrink: 0; padding: 12px; overflow: auto; }
aside a { display: block; padding: 7px 10px; color: #d1d5db; border-radius: 6px; margin-bottom: 4px; text-decoration: none; font-size: 0.9rem; }
aside a:hover { background: #4b5563; color: #fff; }
aside a.active { background: #2563eb; color: #fff; }
aside .sep { font-size: 0.7rem; opacity: .6; margin: 10px 4px 6px; text-transform: uppercase; letter-spacing: .06em; }
main { flex: 1; overflow: auto; padding: 16px; }
.flash { padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
.flash.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
.flash.success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.btn { display: inline-block; padding: 7px 14px; border-radius: 6px; border: 1px solid #2563eb; background: #2563eb; color: #fff; font-size: 0.9rem; cursor: pointer; text-decoration: none; }
.btn.ghost { background: transparent; color: #2563eb; }
.btn:disabled { opacity: .6; cursor: not-allowed; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 6px; overflow: hidden; }
th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #e5e7bb; font-size: 0.9rem; }
th { background: #f3f4f6; font-weight: 600; color: #374151; }
tr:hover { background: #f9fafb; }
form { background: #fff; padding: 16px; border-radius: 6px; max-width: 420px; }
label { display: block; font-size: 0.85rem; font-weight: 600; margin: 10px 0 4px; color: #374151; }
input, select { width: 100%; padding: 7px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.9rem; }
input[type="file"] { padding: 4px 0; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; }
.card { background: #fff; border: 1px solid #e5e7bb; border-radius: 8px; padding: 14px; }
.card h4 { margin: 0 0 8px; font-size: 0.9rem; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; }
.card .big { font-size: 1.75rem; font-weight: 700; color: #111827; }
.small { font-size: 0.8rem; color: #6b7280; }
ul.list { list-style: none; padding: 0; margin: 0; }
ul.list li { padding: 7px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; }
label input[type="checkbox"] { width: auto; }
</style>
</head>
<body>
<div class="bar">
  <div class="brand">Inventory Management</div>
  <div class="user"><?= htmlspecialchars($username) ?> (<?= htmlspecialchars($role) ?>)</div>
</div>
<div class="wrap">
<aside>
  <?php if ($role === 'admin'): ?>
    <a href="/admin/users"><i class="bi bi-gear"></i> Admin</a>
    <div class="sep">Reference</div>
  <?php endif; ?>
  <a href="/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="/category"><i class="bi bi-tags"></i> Categories</a>
  <a href="/inventory"><i class="bi bi-box-seam"></i> Inventory</a>
  <a href="/receive"><i class="bi bi-box-arrow-in-right"></i> Receive</a>
  <a href="/manage"><i class="bi bi-arrow-repeat"></i> Manage</a>
  <a href="/transactions"><i class="bi bi-clock-history"></i> Transactions</a>
  <div class="sep">Session</div>
  <a href="/logout" style="color:#f87171;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>
<main>
  <?php if ($flashError): ?>
    <div class="flash error"><?= htmlspecialchars($flashError) ?></div>
  <?php endif; ?>
  <?php if ($flashSuccess): ?>
    <div class="flash success"><?= htmlspecialchars($flashSuccess) ?></div>
  <?php endif; ?>
  <?= $content ?>
</main>
</div>
</body>
</html>
