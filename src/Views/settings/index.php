<div class="max-w-2xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Settings</h1>
      <p class="text-gray-600">Manage your account settings.</p>
    </div>
    <a href="/dashboard" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <div class="space-y-6">
        <div>
          <h2 class="text-lg font-bold text-gray-900 mb-4">Change Password</h2>
          <form method="POST" action="/admin/users/password">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) ($user['id'] ?? 0) ?>">
            <div class="space-y-4">
              <div>
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" required placeholder="Enter current password" class="form-input" autocomplete="current-password">
              </div>
              <div>
                <label class="form-label">New Password</label>
                <input type="password" name="password" required minlength="6" placeholder="New password" class="form-input" autocomplete="new-password">
              </div>
              <div>
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" required minlength="6" placeholder="Confirm new password" class="form-input" autocomplete="new-password">
              </div>
            </div>
            <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium shadow-md shadow-indigo-200 hover:shadow-indigo-300 transition-all">
              Change Password
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
