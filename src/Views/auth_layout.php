<?php
declare(strict_types=1);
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
<meta name="theme-color" content="#20231D">
<title><?= htmlspecialchars($pageTitle ?? 'Stockline') ?></title>
<script>
// Apply theme before first paint to avoid a flash of the wrong scheme.
(function () {
  var t = null;
  try { t = localStorage.getItem('stockline-theme'); } catch (e) {}
  if (t !== 'dark' && t !== 'light') {
    t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  document.documentElement.setAttribute('data-theme', t);
})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/assets/app.css">
<style>
.auth-shell {
  min-height: 100vh;
  display: grid;
  grid-template-columns: minmax(0, 5fr) minmax(0, 4fr);
}
@media (max-width: 860px) {
  .auth-shell { grid-template-columns: 1fr; }
  .auth-side { display: none; }
}

/* Left — ink brand panel */
.auth-side {
  background: var(--side-bg);
  color: var(--side-text);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 40px 48px;
}
.auth-side-brand {
  font-size: 18px;
  font-weight: 600;
  letter-spacing: -0.01em;
  color: #F3F2ED;
  display: flex;
  align-items: center;
  gap: 10px;
}
.auth-side-rule { width: 20px; height: 2px; background: #6E9B7E; flex-shrink: 0; }
.auth-side-sub {
  margin-top: 6px;
  font-family: 'IBM Plex Mono', monospace;
  font-size: 10px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--side-muted);
}

.auth-ledger {
  border-top: 1px solid var(--side-line);
  font-family: 'IBM Plex Mono', monospace;
  font-size: 12px;
  line-height: 2.1;
  color: var(--side-muted);
}
.auth-ledger .row {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  border-bottom: 1px dashed var(--side-line);
  padding: 2px 0;
}
.auth-ledger .row .k { letter-spacing: 0.08em; text-transform: uppercase; font-size: 10px; padding-top: 5px; }
.auth-ledger .row .v { color: #C9C8BF; }

.auth-side-foot {
  font-size: 11.5px;
  color: var(--side-muted);
  max-width: 40ch;
}

/* Right — paper form */
.auth-main {
  background: var(--paper);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 24px;
}
.auth-card {
  width: 100%;
  max-width: 400px;
}
.auth-mobile-brand { display: none; }
@media (max-width: 860px) {
  .auth-mobile-brand { display: flex; }
}

.auth-card .card {
  padding: 28px 28px 24px;
}

.auth-title {
  font-size: 20px;
  font-weight: 600;
  letter-spacing: -0.015em;
  color: var(--ink);
  margin: 0;
}
.auth-subtitle { margin-top: 4px; font-size: 13px; color: var(--ink-2); }

.auth-alert {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  border: 1px solid var(--line);
  border-left-width: 3px;
  border-radius: var(--radius-s);
  background: var(--surface);
  padding: 10px 14px;
  font-size: 13px;
  color: var(--ink-2);
}
.auth-alert + .auth-alert { margin-top: 8px; }
.auth-alert-error { border-left-color: var(--brick); }
.auth-alert-success { border-left-color: var(--accent); }

.auth-form-label {
  display: block;
  font-size: 12.5px;
  font-weight: 500;
  color: var(--ink-2);
  margin-bottom: 5px;
}
.auth-form-input,
.auth-form-select {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid var(--line-strong);
  border-radius: var(--radius-s);
  font-family: inherit;
  font-size: 14px;
  color: var(--ink);
  background: var(--surface);
  transition: border-color 120ms ease, box-shadow 120ms ease;
}
.auth-form-input:focus,
.auth-form-select:focus {
  border-color: var(--accent);
  outline: none;
  box-shadow: 0 0 0 3px rgba(44, 94, 63, 0.12);
}

.auth-btn-primary {
  width: 100%;
  padding: 9px 16px;
  background: var(--ink);
  color: var(--paper);
  border: 1px solid var(--ink);
  border-radius: var(--radius-s);
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 120ms ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}
.auth-btn-primary:hover {
  background: #2A2D26;
  background: color-mix(in srgb, var(--ink) 88%, var(--paper));
}

.auth-btn-text {
  background: none;
  border: none;
  padding: 0;
  color: var(--accent);
  font-family: inherit;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
}
.auth-btn-text:hover { color: var(--accent-dark); text-decoration: underline; }

.auth-foot {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid var(--line);
  text-align: center;
  font-size: 13px;
  color: var(--ink-2);
}
</style>
</head>
<body>
<div class="auth-shell">
  <div class="auth-side">
    <div>
      <div class="auth-side-brand"><span class="auth-side-rule"></span>Stockline</div>
      <div class="auth-side-sub">Inventory Ledger</div>
    </div>

    <div class="auth-ledger">
      <div class="row"><span class="k">Fixed assets</span><span class="v">tagged &amp; traced</span></div>
      <div class="row"><span class="k">Consumables</span><span class="v">counted by unit</span></div>
      <div class="row"><span class="k">Movements</span><span class="v">signed to ledger</span></div>
      <div class="row"><span class="k">Departments</span><span class="v">rooms &amp; custody</span></div>
    </div>

    <p class="auth-side-foot">Sign in to receive stock, distribute units to departments, and keep the asset ledger current.</p>
  </div>

  <div class="auth-main">
    <div class="auth-card">
      <div class="auth-mobile-brand" style="align-items:center;gap:10px;margin-bottom:20px;color:var(--ink);">
        <span class="auth-side-rule" style="background:var(--accent);"></span>
        <span style="font-size:17px;font-weight:600;">Stockline</span>
      </div>

      <div class="card">
        <h1 class="auth-title"><?= htmlspecialchars($pageTitle ?? 'Sign in') ?></h1>
        <p class="auth-subtitle"><?= htmlspecialchars($pageSubtitle ?? 'Access the inventory ledger') ?></p>

        <?php if ($flashError): ?>
          <div class="auth-alert auth-alert-error" style="margin-top:16px;"><i class="bi bi-x-circle"></i><div><?= htmlspecialchars($flashError) ?></div></div>
        <?php endif; ?>
        <?php if ($flashSuccess): ?>
          <div class="auth-alert auth-alert-success" style="margin-top:16px;"><i class="bi bi-check-circle"></i><div><?= htmlspecialchars($flashSuccess) ?></div></div>
        <?php endif; ?>

        <div style="margin-top:20px;">
          <?= $content ?>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
