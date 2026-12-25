<div class="max-w-2xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Profile</h1>
      <p class="text-gray-600">Manage your account profile information.</p>
    </div>
    <a href="/dashboard" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6">
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center text-white shadow-lg shadow-indigo-200 mb-2 md:mb-0">
            <span class="text-2xl font-bold font-display">
              <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
            </span>
          </div>
          <div>
            <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($user['fullname'] ?? 'User') ?></h2>
            <p class="text-sm text-gray-500"><?= htmlspecialchars($user['username'] ?? '') ?></p>
          </div>
        </div>
        <span class="badge badge-assigned px-3 py-1.5 text-sm font-medium">
          <?= htmlspecialchars(ucfirst($_SESSION['role'] ?? 'user')) ?>
        </span>
      </div>

      <div class="space-y-4">
        <div>
          <label class="form-label">Username</label>
          <input type="text" value="<?= htmlspecialchars($user['username'] ?? '') ?>" readonly class="form-input bg-gray-50" autocomplete="off">
        </div>
        <div>
          <label class="form-label">Email</label>
          <input type="email" value="<?= htmlspecialchars($user['email'] ?? 'Not set') ?>" readonly class="form-input bg-gray-50" autocomplete="off">
        </div>
        <div>
          <label class="form-label">Full Name</label>
          <input type="text" value="<?= htmlspecialchars($user['fullname'] ?? 'Not set') ?>" readonly class="form-input bg-gray-50" autocomplete="off">
        </div>
        <div>
          <label class="form-label">Member Since</label>
          <input type="text" value="<?= htmlspecialchars($user['created_at'] ?? 'Not set') ?>" readonly class="form-input bg-gray-50" autocomplete="off">
        </div>
      </div>

      <div class="mt-8 pt-6 border-t border-gray-100">
        <a href="/settings" class="btn-ghost px-6 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 w-full md:w-auto">
          <i class="bi bi-gear"></i> Account Settings
        </a>
      </div>
    </div>
  </div>
</div>
