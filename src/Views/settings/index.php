<div class="max-w-lg mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Account</div>
      <h1 class="page-title">Settings</h1>
      <p class="page-lede">Change the password for your own account.</p>
    </div>
    <div class="page-actions">
      <a href="/dashboard" class="btn-ghost"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <h2 class="card-title" style="margin-bottom:4px;">Change password</h2>
    <p class="form-hint" style="margin-bottom:16px;">You will stay signed in on this device.</p>
    <form method="POST" action="/admin/users/password">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="id" value="<?= (int) ($user['id'] ?? 0) ?>">
      <div class="space-y-4">
        <div>
          <label class="form-label" for="set-current">Current password</label>
          <input id="set-current" type="password" name="current_password" required placeholder="Enter current password" class="form-input" autocomplete="current-password">
        </div>
        <div>
          <label class="form-label" for="set-new">New password</label>
          <input id="set-new" type="password" name="password" required minlength="6" placeholder="At least 6 characters" class="form-input" autocomplete="new-password">
        </div>
        <div>
          <label class="form-label" for="set-confirm">Confirm new password</label>
          <input id="set-confirm" type="password" name="confirm_password" required minlength="6" placeholder="Repeat new password" class="form-input" autocomplete="new-password">
        </div>
      </div>
      <button type="submit" class="btn-primary" style="margin-top:18px;">Update password</button>
    </form>
  </div>
</div>
