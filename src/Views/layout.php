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

$renderNav = function (array $sections, bool $withScriptClose) use ($isActive): void {
    foreach ($sections as $label => $links) {
        echo '<div class="nav-section">' . htmlspecialchars($label) . '</div>';
        foreach ($links as [$href, $icon, $text]) {
            $active = $isActive($href) ? ' active' : '';
            $close = $withScriptClose ? ' onclick="toggleDrawer()"' : '';
            echo '<a href="' . htmlspecialchars($href) . '" class="sidebar-link' . $active . '"' . $close . '>'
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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/assets/app.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  corePlugins: { preflight: false },
  theme: {
    extend: {
      fontFamily: {
        sans: ['IBM Plex Sans', 'system-ui', 'sans-serif'],
        mono: ['IBM Plex Mono', 'ui-monospace', 'monospace'],
      },
      colors: {
        paper: '#F3F2ED',
        wash: '#FAF9F4',
        ink: { DEFAULT: '#1D1F1A', 2: '#4A4D44', 3: '#82857A' },
        line: { DEFAULT: '#E4E2D9', strong: '#D2D0C4' },
        accent: { DEFAULT: '#2C5E3F', dark: '#22492F', wash: '#EDF3EE', border: '#C9DCCD' },
        brick: { DEFAULT: '#A03A2A', wash: '#F8EDEA', border: '#E5C8BF' },
        ochre: { DEFAULT: '#8A6413', wash: '#F6F0DF', border: '#E3D7B2' },
      },
    },
  },
}
</script>
</head>
<body>
<noscript><div class="alert alert-error" style="margin:16px;">JavaScript is required for the best experience.</div></noscript>

<div class="toast-container" id="toastContainer"></div>

<div class="shell">
  <aside class="sidebar">
    <a class="brand" href="/dashboard">
      <span class="brand-mark"><span class="brand-rule"></span>Stockline</span>
      <span class="brand-sub">Inventory Ledger</span>
    </a>
    <nav class="nav">
      <?php $renderNav($navSections, false); ?>
    </nav>
    <div class="userblock">
      <span class="userblock-avatar"><?= htmlspecialchars($initial) ?></span>
      <div style="min-width:0;">
        <div class="userblock-name"><?= htmlspecialchars($username) ?></div>
        <div class="userblock-role"><?= htmlspecialchars($role) ?></div>
      </div>
      <a class="userblock-exit" href="/logout" title="Sign out" aria-label="Sign out"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </aside>

  <div class="drawer-overlay" id="drawerOverlay" onclick="toggleDrawer()"></div>
  <button class="menu-btn" style="position:fixed;top:12px;left:12px;z-index:45;" onclick="toggleDrawer()" aria-label="Open menu">
    <i class="bi bi-list"></i>
  </button>

  <div class="drawer" id="drawer">
    <a class="brand" href="/dashboard" onclick="toggleDrawer()">
      <span class="brand-mark"><span class="brand-rule"></span>Stockline</span>
      <span class="brand-sub">Inventory Ledger</span>
    </a>
    <nav class="nav">
      <?php $renderNav($navSections, true); ?>
      <div class="nav-section">Session</div>
      <a href="/logout" class="sidebar-link danger" onclick="toggleDrawer()">
        <i class="bi bi-box-arrow-right"></i><span>Sign out</span>
      </a>
    </nav>
    <div class="userblock">
      <span class="userblock-avatar"><?= htmlspecialchars($initial) ?></span>
      <div style="min-width:0;">
        <div class="userblock-name"><?= htmlspecialchars($username) ?></div>
        <div class="userblock-role"><?= htmlspecialchars($role) ?></div>
      </div>
    </div>
  </div>

  <main class="canvas">
    <div class="canvas-inner">
      <?php if ($flashError): ?>
        <div class="alert alert-error"><i class="bi bi-x-circle"></i><div><?= htmlspecialchars($flashError) ?></div></div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle"></i><div><?= htmlspecialchars($flashSuccess) ?></div></div>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </main>
</div>

<script>
function toggleDrawer() {
  const drawer = document.getElementById('drawer');
  const overlay = document.getElementById('drawerOverlay');
  const open = drawer.classList.toggle('open');
  overlay.classList.toggle('open', open);
}

document.addEventListener('DOMContentLoaded', function () {
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => el.remove());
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
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 200ms ease';
    setTimeout(() => toast.remove(), 220);
  }, 4000);
};
</script>
</body>
</html>
