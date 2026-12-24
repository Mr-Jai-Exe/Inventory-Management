<?php
declare(strict_types=1);
$role = $_SESSION['role'] ?? 'user';
$username = $_SESSION['username'] ?? '';
$flashError = $_SESSION['flash']['error'] ?? null;
$flashSuccess = $_SESSION['flash']['success'] ?? null;
unset($_SESSION['flash']['error'], $_SESSION['flash']['success']);

// Determine active section for sidebar highlighting
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rtrim($uri, '/');
if ($uri === '') $uri = '/';
$isActive = function (string $route) use ($uri): bool {
    return $uri === $route || str_starts_with($uri, $route . '/');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1e293b">
<title><?= htmlspecialchars($pageTitle ?? 'Inventory Management') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/cdn@3.4.17/dist/tailwind.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/assets/app.css">
<style>
/* Custom polish beyond Tailwind */
body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
.sidebar-link { transition: all 0.2s ease; }
.sidebar-link:hover { background: rgba(99, 102, 241, 0.1); color: #4f46e5; }
.sidebar-link.active { background: #4f46e5; color: #fff; }
.sidebar-link.active .bi { color: #fff; }
.table-row-hover:hover { background: #f8fafc; }
.btn-primary { background: #4f46e5; color: #fff; }
.btn-primary:hover { background: #4338ca; }
.btn-ghost { background: transparent; border: 1px solid #e2e8f0; color: #374151; }
.btn-ghost:hover { background: #f1f5f9; border-color: #cbd5e1; }
.btn-danger { background: #ef4444; color: #fff; }
.btn-danger:hover { background: #dc2626; }
.btn-sm { padding: 0.375rem 0.75rem; font-size: 0.875rem; }
.alert { border-left: 4px solid; padding: 0.875rem 1rem; border-radius: 0.375rem; }
.alert-error { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
.alert-success { border-color: #22c55e; background: #f0fdf4; color: #166534; }
.alert-info { border-color: #3b82f6; background: #eff6ff; color: #1e40af; }
.badge { display: inline-flex; align-items: center; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.625rem; border-radius: 9999px; }
.badge-available { background: #dcfce7; color: #166534; }
.badge-used { background: #fecaca; color: #991b1b; }
.badge-expired { background: #fef3c7; color: #92400e; }
.badge-assigned { background: #dbeafe; color: #1e40af; }
.badge-disbursed { background: #fce7f3; color: #be185d; }
.empty-state { text-align: center; padding: 3rem 1rem; color: #6b7280; }
.empty-state .bi { font-size: 3rem; margin-bottom: 1rem; opacity: 0.3; }
.form-label { display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.375rem; }
.form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 0.95rem; }
.form-input:focus { border-color: #4f46e5; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
.form-select { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 0.95rem; background: #fff; }
.form-select:focus { border-color: #4f46e5; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
.card { background: #fff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; }
.card-header { margin-bottom: 1rem; }
.stat-card { background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; }
.stat-value { font-size: 2rem; font-weight: 700; color: #0f172a; }
.stat-label { font-size: 0.875rem; font-weight: 500; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; }
.stat-icon { width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
.stat-icon-blue { background: #dbeafe; color: #2563eb; }
.stat-icon-green { background: #dcfce7; color: #16a34a; }
.stat-icon-yellow { background: #fef3c7; color: #d97706; }
.stat-icon-red { background: #fee2e2; color: #dc2626; }
.modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); z-index: 50; display: none; align-items: center; justify-content: center; }
.modal-overlay.open { display: flex; }
.modal { background: #fff; border-radius: 1rem; width: 90%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
.modal-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.modal-title { font-size: 1.125rem; font-weight: 600; color: #0f172a; }
.modal-body { padding: 1.25rem 1.5rem; }
.modal-footer { padding: 1rem 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 0.75rem; }
.toast-container { position: fixed; top: 1rem; right: 1rem; z-index: 60; display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none; }
.toast { background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #4f46e5; border-radius: 0.5rem; padding: 0.75rem 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); pointer-events: auto; min-width: 300px; animation: slideIn 0.3s ease; }
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
.toast-title { font-weight: 600; font-size: 0.875rem; color: #0f172a; }
.toast-message { font-size: 0.8125rem; color: #475569; margin-top: 0.125rem; }
</style>
</head>
<body class="bg-gray-50 min-h-screen">
<noscript><div class="alert alert-error">JavaScript is required for the best experience.</div></noscript>

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Top navigation -->
<nav class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-md shadow-indigo-200">
          <i class="bi bi-box-seam"></i>
        </div>
        <span class="font-semibold text-gray-900 tracking-tight">Inventory<span class="text-indigo-600">Hub</span></span>
      </div>
      <div class="flex items-center gap-4">
        <div class="hidden md:flex items-center gap-4 text-sm text-gray-600">
          <span class="font-medium"><?= htmlspecialchars($username) ?></span>
          <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-600 text-xs font-semibold"><?= htmlspecialchars(ucfirst($role)) ?></span>
        </div>
        <div class="flex items-center gap-2">
          <button class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors" onclick="document.getElementById('userMenu').classList.toggle('hidden')">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($username) ?>&background=4f46e5&color=fff&size=32" alt="avatar" class="w-8 h-8 rounded-full border border-gray-200">
            <i class="bi bi-chevron-down ml-1 text-xs"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
  <!-- User dropdown -->
  <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-2 z-50">
    <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600"><i class="bi bi-person w-5 mr-2"></i>Profile</a>
    <a href="/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600"><i class="bi bi-gear w-5 mr-2"></i>Settings</a>
    <hr class="my-1 border-gray-100">
    <a href="/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700"><i class="bi bi-box-arrow-right w-5 mr-2"></i>Sign out</a>
  </div>
</nav>

<!-- Main layout -->
<div class="flex h-[calc(100vh-4rem)] overflow-hidden">
  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-gray-200 flex flex-col z-20 hidden md:block">
    <div class="p-6 border-b border-gray-100">
      <div class="flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-indigo-600 flex items-center justify-center text-white">
          <i class="bi bi-box-seam"></i>
        </div>
        <span class="font-semibold text-gray-900 text-sm">InventoryHub</span>
      </div>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
      <?php if ($role === 'admin'): ?>
        <div class="px-3 mb-2">
          <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Administration</span>
        </div>
        <a href="/admin/users" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/users') ? 'active' : ''; ?>">
          <i class="bi bi-gear w-5"></i> <span>Admin Panel</span>
        </a>
        <a href="/admin/codes" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/codes') ? 'active' : ''; ?>">
          <i class="bi bi-key w-5"></i> <span>Admin Codes</span>
        </a>
        <div class="px-3 mb-2 mt-4">
          <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Inventory</span>
        </div>
      <?php else: ?>
        <div class="px-3 mb-2">
          <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Inventory</span>
        </div>
      <?php endif; ?>
      <a href="/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/dashboard') ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2 w-5"></i> <span>Dashboard</span>
      </a>
      <a href="/category" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/category') ? 'active' : ''; ?>">
        <i class="bi bi-tags w-5"></i> <span>Categories</span>
      </a>
      <a href="/inventory" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/inventory') ? 'active' : ''; ?>">
        <i class="bi bi-box-seam w-5"></i> <span>Inventory</span>
      </a>
      <a href="/receive" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/receive') ? 'active' : ''; ?>">
        <i class="bi bi-box-arrow-in-right w-5"></i> <span>Receive Items</span>
      </a>
      <a href="/manage" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/manage') ? 'active' : ''; ?>">
        <i class="bi bi-arrow-repeat w-5"></i> <span>Manage Assets</span>
      </a>
      <a href="/distribute" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/distribute') ? 'active' : ''; ?>">
        <i class="bi bi-box w-5"></i> <span>Distribute</span>
      </a>
      <a href="/transactions" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/transactions') ? 'active' : ''; ?>">
        <i class="bi bi-clock-history w-5"></i> <span>Transactions</span>
      </a>
      <div class="px-3 mb-2 mt-6">
        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Session</span>
      </div>
      <a href="/logout" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700">
        <i class="bi bi-box-arrow-right w-5"></i> <span>Sign out</span>
      </a>
    </nav>
  </aside>

  <!-- Mobile overlay for sidebar -->
  <div class="fixed inset-0 bg-black/50 z-30 hidden md:hidden" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
  <button class="fixed top-4 left-4 z-50 md:hidden p-2 rounded-lg bg-white border border-gray-200 shadow-lg" onclick="toggleMobileMenu()">
    <i class="bi bi-list text-gray-700"></i>
  </button>

  <!-- Mobile sidebar -->
  <div class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 z-40 transform -translate-x-full transition-transform duration-300 md:hidden" id="mobileSidebar">
    <div class="flex items-center justify-between p-4 border-b border-gray-100">
      <span class="font-semibold text-gray-900">Menu</span>
      <button onclick="toggleMobileMenu()" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
      <a href="/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/dashboard') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-speedometer2 w-5"></i> <span>Dashboard</span>
      </a>
      <a href="/inventory" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/inventory') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-box-seam w-5"></i> <span>Inventory</span>
      </a>
      <a href="/receive" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/receive') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-box-arrow-in-right w-5"></i> <span>Receive Items</span>
      </a>
      <a href="/manage" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/manage') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-arrow-repeat w-5"></i> <span>Manage Assets</span>
      </a>
      <a href="/transactions" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/transactions') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-clock-history w-5"></i> <span>Transactions</span>
      </a>
      <?php if ($role === 'admin'): ?>
        <a href="/admin/users" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/users') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
          <i class="bi bi-gear w-5"></i> <span>Admin Panel</span>
        </a>
        <a href="/admin/codes" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/codes') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
          <i class="bi bi-key w-5"></i> <span>Admin Codes</span>
        </a>
      <?php endif; ?>
      <a href="/logout" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700" onclick="toggleMobileMenu()">
        <i class="bi bi-box-arrow-right w-5"></i> <span>Sign out</span>
      </a>
    </nav>
  </div>

  <!-- Content -->
  <main class="flex-1 overflow-y-auto bg-gray-50 p-6 lg:p-8">
    <?php if ($flashError): ?>
      <div class="alert alert-error mb-6"><?= htmlspecialchars($flashError) ?></div>
    <?php endif; ?>
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success mb-6"><?= htmlspecialchars($flashSuccess) ?></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>

<script>
// Mobile menu toggle
function toggleMobileMenu() {
  const sidebar = document.getElementById('mobileSidebar');
  const overlay = document.getElementById('mobileOverlay');
  const isOpen = !sidebar.classList.contains('-translate-x-full');
  if (isOpen) {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  } else {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
  }
}

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
      alert.style.transition = 'opacity 0.3s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 300);
    });
  }, 5000);
});

// Toast helper
window.showToast = function(type, title, message) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = 'toast';
  const icon = type === 'success' ? 'bi-check-circle-fill text-green-500' : (type === 'error' ? 'bi-x-circle-fill text-red-500' : 'bi-info-circle-fill text-blue-500');
  toast.innerHTML = `
    <div class="flex items-start gap-2">
      <i class="bi ${icon} mt-0.5"></i>
      <div>
        <div class="toast-title">${title}</div>
        <div class="toast-message">${message}</div>
      </div>
    </div>
  `;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 4000);
};
</script>
</body>
</html>
