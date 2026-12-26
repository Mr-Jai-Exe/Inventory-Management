<?php
declare(strict_types=1);
$role = $_SESSION['role'] ?? 'user';
$username = $_SESSION['username'] ?? '';
$flashError = $_SESSION['flash']['error'] ?? null;
$flashSuccess = $_SESSION['flash']['success'] ?? null;
unset($_SESSION['flash']['error'], $_SESSION['flash']['success']);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rtrim($uri, '/');
if ($uri === '') $uri = '/';
$isActive = function (string $route) use ($uri): bool {
    return $uri === $route || str_starts_with($uri, $route . '/');
};

$initial = strtoupper(substr($username !== '' ? $username : 'U', 0, 1));

$navSections = [];
if ($role === 'admin') {
    $navSections['Administration'] = [
        ['/admin/users', 'bi-people', 'Users'],
        ['/admin/codes', 'bi-key', 'Admin Codes'],
    ];
}
$navSections['Inventory'] = [
    ['/dashboard', 'bi-grid-1x2', 'Dashboard'],
    ['/category', 'bi-tags', 'Categories'],
    ['/inventory', 'bi-box-seam', 'Stock Items'],
    ['/receive', 'bi-box-arrow-in-down', 'Receive'],
    ['/distribute', 'bi-box-arrow-up-right', 'Distribute'],
];
$navSections['Assets'] = [
    ['/manage', 'bi-arrow-left-right', 'Manage'],
    ['/transactions', 'bi-list-columns-reverse', 'Ledger'],
];
$navSections['Support'] = [
    ['/help', 'bi-question-circle', 'Help & FAQ'],
    ['/credits', 'bi-award', 'Credits'],
];

$renderNav = function (array $sections) use ($isActive): void {
    foreach ($sections as $label => $links) {
        echo '<div class="nav-section">' . htmlspecialchars($label) . '</div>';
        foreach ($links as [$href, $icon, $text]) {
            $active = $isActive($href) ? ' active' : '';
            echo '<a href="' . htmlspecialchars($href) . '" class="sidebar-link' . $active . '">'
                . '<i class="bi ' . htmlspecialchars($icon) . '"></i><span>' . htmlspecialchars($text) . '</span></a>';
        }
    }
};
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
</head>
<body>

<div class="toast-container" id="toastContainer"></div>

<div class="shell" id="shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="/dashboard">
      <span class="brand-mark"><span class="brand-rule"></span>Stockline</span>
      <span class="brand-sub">Inventory Ledger</span>
    </a>
    <nav class="nav">
      <?php $renderNav($navSections); ?>
    </nav>
    <div class="userblock">
      <span class="userblock-avatar"><?= htmlspecialchars($initial) ?></span>
      <div style="min-width:0;">
        <div class="userblock-name"><?= htmlspecialchars($username) ?></div>
        <div class="userblock-role"><?= htmlspecialchars($role) ?></div>
      </div>
      <a class="userblock-exit" href="/logout" title="Sign out" aria-label="Sign out"><i class="bi bi-box-arrow-right"></i></a>
    </div>
    <div class="side-tools">
      <button type="button" class="tool-btn" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark mode">
        <i class="bi bi-moon-stars" id="themeIcon"></i>
      </button>
    </div>
  </aside>

  <div class="scrim" id="scrim" onclick="toggleNav()"></div>

  <button type="button" class="menu-btn" style="position:fixed;top:12px;left:12px;z-index:45;" onclick="toggleNav()" aria-label="Open menu">
    <i class="bi bi-list"></i>
  </button>

  <main class="canvas">
    <div class="canvas-inner">
      <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert"><i class="bi bi-x-circle"></i><div><?= htmlspecialchars($flashError) ?></div></div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="status"><i class="bi bi-check-circle"></i><div><?= htmlspecialchars($flashSuccess) ?></div></div>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </main>
</div>

<script>
function toggleNav() {
  document.getElementById('shell').classList.toggle('nav-open');
}

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') document.getElementById('shell').classList.remove('nav-open');
});

// Close the off-canvas nav after navigating (mobile).
document.querySelectorAll('.sidebar-link').forEach(function (a) {
  a.addEventListener('click', function () {
    document.getElementById('shell').classList.remove('nav-open');
  });
});

// Keep the nav's scroll position across page loads (every page re-renders
// the layout) and make sure the active link is in view — e.g. scroll down
// to "Condemned", click Manage, and the nav stays where you left it.
(function () {
  var nav = document.querySelector('.sidebar .nav');
  if (!nav) return;
  var KEY = 'stockline-nav-scroll';

  function save() {
    try { sessionStorage.setItem(KEY, String(nav.scrollTop)); } catch (e) {}
  }

  var saved = 0;
  try { saved = parseInt(sessionStorage.getItem(KEY) || '0', 10) || 0; } catch (e) {}
  if (saved > 0) nav.scrollTop = saved;

  var active = nav.querySelector('.sidebar-link.active');
  if (active && active.scrollIntoView) active.scrollIntoView({ block: 'nearest' });

  var timer = null;
  nav.addEventListener('scroll', function () {
    if (timer) return;
    timer = window.setTimeout(function () { timer = null; save(); }, 120);
  });
  // Flush before navigation — the throttle may not have fired yet.
  window.addEventListener('pagehide', save);
})();

(function () {
  var root = document.documentElement;
  var icon = document.getElementById('themeIcon');

  function paint() {
    var dark = root.getAttribute('data-theme') === 'dark';
    icon.className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
  }

  paint();

  document.getElementById('themeToggle').addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('stockline-theme', next); } catch (e) {}
    paint();
  });
})();

// Auto-dismiss flash alerts after 6s.
document.addEventListener('DOMContentLoaded', function () {
  setTimeout(function () {
    document.querySelectorAll('.alert').forEach(function (el) { el.remove(); });
  }, 6000);
});

window.showToast = function (type, title, message) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.dataset.type = type;
  const titleEl = document.createElement('div');
  titleEl.className = 'toast-title';
  titleEl.textContent = title;
  const msgEl = document.createElement('div');
  msgEl.className = 'toast-message';
  msgEl.textContent = message;
  toast.append(titleEl, msgEl);
  container.appendChild(toast);
  setTimeout(function () {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 200ms ease';
    setTimeout(function () { toast.remove(); }, 220);
  }, 4000);
};
</script>
</body>
</html>
