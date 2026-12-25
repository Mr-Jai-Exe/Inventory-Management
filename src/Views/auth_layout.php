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
        'slide-in-right': 'slideInRight 0.4s ease-out',
        'fade-in': 'fadeIn 0.3s ease-out',
      },
      keyframes: {
        slideInRight: {
          '0%': { transform: 'translateX(100%)', opacity: '0' },
          '100%': { transform: 'translateX(0)', opacity: '1' },
        },
        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
      },
    },
  },
}
</script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap');

body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }

.auth-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
}

.auth-panel {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 1.5rem;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
  width: 100%;
  max-width: 440px;
  animation: slideInRight 0.4s ease-out, fadeIn 0.3s ease-out;
  overflow: hidden;
}

.auth-header {
  padding: 2rem 2rem 1.5rem;
  text-align: center;
}

.auth-brand {
  width: 10rem;
  height: 3rem;
  margin: 0 auto 1rem;
  background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 1.25rem;
  box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
}

.auth-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.5rem;
  letter-spacing: -0.025em;
}

.auth-subtitle {
  color: #64748b;
  font-size: 0.95rem;
}

.auth-body {
  padding: 1.5rem 2rem;
}

.auth-footer {
  padding: 1.5rem 2rem;
  border-top: 1px solid #f1f5f9;
  text-align: center;
}

.auth-alert {
  border-left: 4px solid;
  padding: 0.875rem 1rem;
  border-radius: 0.75rem;
  margin-bottom: 1.5rem;
  animation: slideInRight 0.3s ease-out;
}
.auth-alert-error { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
.auth-alert-success { border-color: #22c55e; background: #f0fdf4; color: #166534; }

.auth-form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.375rem;
}
.auth-form-input {
  width: 100%;
  padding: 0.625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.75rem;
  font-size: 0.95rem;
  background: #fff;
  transition: all 0.2s ease;
}
.auth-form-input:focus {
  border-color: #4f46e5;
  outline: none;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.auth-form-select {
  width: 100%;
  padding: 0.625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.75rem;
  font-size: 0.95rem;
  background: #fff;
  transition: all 0.2s ease;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.875rem center;
  background-size: 1rem;
}
.auth-form-select:focus {
  border-color: #4f46e5;
  outline: none;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.auth-btn-primary {
  background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
  color: #fff;
  width: 100%;
  padding: 0.75rem 1rem;
  border-radius: 0.75rem;
  font-size: 0.95rem;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
}
.auth-btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
}
.auth-btn-primary:active {
  transform: translateY(0);
}

.auth-btn-text {
  background: none;
  border: none;
  color: #4f46e5;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  padding: 0.25rem 0.5rem;
  border-radius: 0.5rem;
  transition: all 0.15s ease;
}
.auth-btn-text:hover {
  background: #f1f5f9;
  color: #1e3a8a;
  text-decoration: underline;
}

::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
::-webkit-scrollbar-track {
  background: #f1f5f9;
}
::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}
</style>
</head>
<body class="bg-gray-50">
<div class="auth-container">
  <div class="auth-panel">
    <div class="auth-header">
      <div class="auth-brand">
        <i class="bi bi-box-seam"></i> InventoryHub
      </div>
      <h1 class="auth-title"><?= htmlspecialchars($pageTitle ?? 'Sign In') ?></h1>
      <p class="auth-subtitle"><?= htmlspecialchars($pageSubtitle ?? '') ?></p>
    </div>
    <div class="auth-body">
      <?php if ($flashError): ?>
        <div class="auth-alert auth-alert-error"><?= htmlspecialchars($flashError) ?></div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="auth-alert auth-alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
      <?php endif; ?>
      <?= $content ?>
    </div>
    <div class="auth-footer">
      <p class="text-sm text-gray-600">
        Don't have an account? <a href="/register" class="auth-btn-text">Create one</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
