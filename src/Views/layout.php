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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1e293b">
<title><?= htmlspecialchars($pageTitle ?? 'InventoryHub') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/assets/app.css">
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        display: ['Space Grotesk', 'system-ui', 'sans-serif'],
      },
      colors: {
        inv: {
          50: '#f0f9ff',
          100: '#e0f2fe',
          500: '#0ea5e9',
          600: '#0284c7',
          900: '#0c4a6e',
        },
      },
      animation: {
        'fade-in': 'fadeIn 0.3s ease-out',
        'slide-up': 'slideUp 0.4s ease-out',
      },
      keyframes: {
        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
        slideUp: { '0%': { transform: 'translateY(20px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } },
      },
    },
  },
}
</script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap');

body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }

/* Glass card */
.glass {
  background: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Gradient text */
.text-gradient {
  background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Sidebar link */
.sidebar-link {
  transition: all 0.2s ease;
}
.sidebar-link:hover {
  background: rgba(99, 102, 241, 0.08);
  color: #4f46e5;
  transform: translateX(4px);
}
.sidebar-link.active {
  background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
  color: #fff;
}
.sidebar-link.active .bi {
  color: #fff;
}

/* Table rows */
.table-row-hover {
  transition: all 0.15s ease;
}
.table-row-hover:hover {
  background: #f8fafc;
}

/* Badges */
.badge {
  display: inline-flex;
  align-items: center;
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.25rem 0.625rem;
  border-radius: 9999px;
}
.badge-available { background: #dcfce7; color: #166534; }
.badge-used { background: #fecaca; color: #991b1b; }
.badge-expired { background: #fef3c7; color: #92400e; }
.badge-assigned { background: #dbeafe; color: #1e40af; }
.badge-disbursed { background: #fce7f3; color: #be185d; }
.badge-received { background: #e0f2fe; color: #0c4a6e; }

/* Alerts */
.alert {
  border-left: 4px solid;
  padding: 0.875rem 1rem;
  border-radius: 0.375rem;
  animation: slideIn 0.3s ease;
}
.alert-error { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
.alert-success { border-color: #22c55e; background: #f0fdf4; color: #166534; }
.alert-info { border-color: #3b82f6; background: #eff6ff; color: #1e40af; }

/* Empty state */
.empty-state {
  text-align: center;
  padding: 4rem 1rem;
  color: #6b7280;
  animation: fadeIn 0.4s ease;
}
.empty-state .bi {
  font-size: 3.5rem;
  margin-bottom: 1rem;
  opacity: 0.25;
  display: block;
}

/* Form */
.form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.375rem;
}
.form-input {
  width: 100%;
  padding: 0.5625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 0.95rem;
  background: #fff;
  transition: all 0.2s ease;
}
.form-input:focus {
  border-color: #4f46e5;
  outline: none;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.form-select {
  width: 100%;
  padding: 0.5625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 0.95rem;
  background: #fff;
  transition: all 0.2s ease;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 1rem;
}
.form-select:focus {
  border-color: #4f46e5;
  outline: none;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

/* Buttons */
.btn-primary {
  background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
  color: #fff;
  transition: all 0.2s ease;
}
.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
}
.btn-ghost {
  background: transparent;
  border: 1px solid #e2e8f0;
  color: #374151;
  transition: all 0.2s ease;
}
.btn-ghost:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
  transform: translateY(-1px);
}
.btn-danger {
  background: #ef4444;
  color: #fff;
  transition: all 0.2s ease;
}
.btn-danger:hover {
  background: #dc2626;
  transform: translateY(-1px);
}
.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.875rem;
}

/* Card */
.card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
  transition: all 0.2s ease;
}
.card:hover {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}
.card-header {
  padding: 1.25rem 1.5rem;
  border-bottom: 1px solid #f1f5f9;
}

/* Stat cards */
.stat-card {
  background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
  padding: 1.5rem;
  position: relative;
  overflow: hidden;
  transition: all 0.2s ease;
}
.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #4f46e5, #0ea5e9);
}
.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
}
.stat-value {
  font-size: 2.25rem;
  font-weight: 700;
  color: #0f172a;
  font-family: 'Space Grotesk', sans-serif;
}
.stat-label {
  font-size: 0.75rem;
  font-weight: 600;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}
.stat-icon {
  width: 3rem;
  height: 3rem;
  border-radius: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
}
.stat-icon-blue { background: #dbeafe; color: #2563eb; }
.stat-icon-green { background: #dcfce7; color: #16a34a; }
.stat-icon-yellow { background: #fef3c7; color: #d97706; }
.stat-icon-red { background: #fee2e2; color: #dc2626; }
.stat-icon-purple { background: #f3e8ff; color: #a855f7; }

/* Form section */
.form-section {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
}
.form-section-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 1.25rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid #f1f5f9;
}
.form-section-title {
  font-size: 0.875rem;
  font-weight: 700;
  color: #374151;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.45);
  backdrop-filter: blur(8px);
  z-index: 50;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 1rem;
}
.modal-overlay.open {
  display: flex;
  animation: fadeIn 0.2s ease;
}
.modal {
  background: #fff;
  border-radius: 1rem;
  width: 90%;
  max-width: 640px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
  animation: slideUp 0.3s ease;
}
.modal-header {
  padding: 1.25rem 1.5rem;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.modal-title {
  font-size: 1.125rem;
  font-weight: 700;
  color: #0f172a;
}
.modal-body {
  padding: 1.25rem 1.5rem;
}
.modal-footer {
  padding: 1rem 1.5rem;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
}

/* Toast */
.toast-container {
  position: fixed;
  top: 1.25rem;
  right: 1.25rem;
  z-index: 60;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  pointer-events: none;
}
.toast {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-left: 4px solid #4f46e5;
  border-radius: 0.5rem;
  padding: 0.875rem 1rem;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  pointer-events: auto;
  min-width: 320px;
  animation: slideIn 0.3s ease;
}
.toast-title {
  font-weight: 600;
  font-size: 0.875rem;
  color: #0f172a;
}
.toast-message {
  font-size: 0.8125rem;
  color: #475569;
  margin-top: 0.125rem;
}

/* Scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}
::-webkit-scrollbar-track {
  background: #f1f5f9;
}
::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

@keyframes slideIn {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}
</style>
</head>
<body class="bg-gray-50 min-h-screen">
<noscript><div class="alert alert-error p-4 max-w-md mx-auto mt-4">JavaScript is required for the best experience.</div></noscript>

<div class="toast-container" id="toastContainer"></div>

<nav class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center text-white shadow-lg shadow-indigo-200">
          <i class="bi bi-box-seam"></i>
        </div>
        <span class="font-display font-bold text-gray-900 tracking-tight">Inventory<span class="text-indigo-600">Hub</span></span>
      </div>
      <div class="flex items-center gap-4">
        <div class="hidden md:flex items-center gap-4 text-sm text-gray-600">
          <span class="font-medium"><?= htmlspecialchars($username) ?></span>
          <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold border border-indigo-100"><?= htmlspecialchars(ucfirst($role)) ?></span>
        </div>
        <div class="flex items-center gap-2">
          <button class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all" onclick="document.getElementById('userMenu').classList.toggle('hidden')">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($username) ?>&background=4f46e5&color=fff&size=32&bold=true" alt="avatar" class="w-9 h-9 rounded-full border border-gray-200 shadow-sm">
            <i class="bi bi-chevron-down ml-1 text-[10px]"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
  <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-xl py-2 z-50">
    <a href="/profile" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition-colors rounded-lg"><i class="bi bi-person w-5 mr-2"></i>Profile</a>
    <a href="/settings" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition-colors rounded-lg"><i class="bi bi-gear w-5 mr-2"></i>Settings</a>
    <hr class="my-1 border-gray-100">
    <a href="/logout" class="block px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors rounded-lg"><i class="bi bi-box-arrow-right w-5 mr-2"></i>Sign out</a>
  </div>
</nav>

<div class="flex min-h-[calc(100vh-4rem)] overflow-y-auto">
  <aside class="w-64 bg-white border-r border-gray-200 flex flex-col z-20 hidden md:block">
    <div class="p-6 border-b border-gray-100">
      <div class="flex items-center gap-2">
        <div class="w-5 h-5 rounded-lg bg-indigo-600 flex items-center justify-center text-white">
          <i class="bi bi-box-seam"></i>
        </div>
        <span class="font-semibold text-gray-900 text-sm tracking-tight">InventoryHub</span>
      </div>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-0.5">
      <?php if ($role === 'admin'): ?>
        <div class="px-3 mb-1">
          <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Administration</span>
        </div>
        <a href="/admin/users" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/users') ? 'active' : ''; ?>">
          <i class="bi bi-gear w-5"></i> <span>Admin Panel</span>
        </a>
        <a href="/admin/codes" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/admin/codes') ? 'active' : ''; ?>">
          <i class="bi bi-key w-5"></i> <span>Admin Codes</span>
        </a>
        <div class="px-3 mb-2 mt-3">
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
      <a href="/distribute" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/distribute') ? 'active' : ''; ?>">
        <i class="bi bi-box w-5"></i> <span>Distribute</span>
      </a>
      <a href="/manage" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/manage') ? 'active' : ''; ?>">
        <i class="bi bi-arrow-repeat w-5"></i> <span>Manage Assets</span>
      </a>
      <a href="/transactions" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/transactions') ? 'active' : ''; ?>">
        <i class="bi bi-clock-history w-5"></i> <span>Transactions</span>
      </a>
      <div class="px-3 mb-2 mt-4">
        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Session</span>
      </div>
      <a href="/logout" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700">
        <i class="bi bi-box-arrow-right w-5"></i> <span>Sign out</span>
      </a>
    </nav>
  </aside>

  <div class="fixed inset-0 bg-black/40 z-30 hidden md:hidden" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
  <button class="fixed top-4 left-4 z-50 md:hidden p-2.5 rounded-xl bg-white border border-gray-200 shadow-lg" onclick="toggleMobileMenu()">
    <i class="bi bi-list text-gray-700"></i>
  </button>

  <div class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 z-40 transform -translate-x-full transition-transform duration-300 md:hidden" id="mobileSidebar">
    <div class="flex items-center justify-between p-4 border-b border-gray-100">
      <span class="font-semibold text-gray-900">Menu</span>
      <button onclick="toggleMobileMenu()" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-0.5">
      <a href="/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/dashboard') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-speedometer2 w-5"></i> <span>Dashboard</span>
      </a>
      <a href="/inventory" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/inventory') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-box-seam w-5"></i> <span>Inventory</span>
      </a>
      <a href="/receive" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/receive') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-box-arrow-in-right w-5"></i> <span>Receive Items</span>
      </a>
      <a href="/distribute" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-600 <?php echo $isActive('/distribute') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">
        <i class="bi bi-box w-5"></i> <span>Distribute</span>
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

document.addEventListener('DOMContentLoaded', function() {
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
      alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-10px)';
      setTimeout(() => alert.remove(), 300);
    });
  }, 5000);
});

window.showToast = function(type, title, message) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = 'toast';
  const iconMap = { success: 'bi-check-circle-fill text-green-500', error: 'bi-x-circle-fill text-red-500', info: 'bi-info-circle-fill text-blue-500' };
  const icon = iconMap[type] ?? iconMap.info;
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
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(20px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
};
</script>
</body>
</html>
