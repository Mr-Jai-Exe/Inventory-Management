<div class="max-w-md mx-auto py-12 sm:px-6 lg:px-8">
  <div class="card max-w-md mx-auto">
    <div class="p-8 sm:p-10">
      <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center mx-auto mb-4 text-white shadow-xl shadow-indigo-200">
          <i class="bi bi-key text-xl"></i>
        </div>
        <h2 class="text-2xl font-display font-bold text-gray-900">Reset Password</h1>
        <p class="text-gray-600 text-sm mt-2">Enter your username and an admin code</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/forgot-password">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="space-y-5">
          <div>
            <label class="form-label" for="forgot-username">Username</label>
            <input id="forgot-username" name="username" type="text" required placeholder="Enter your username" class="form-input" autocomplete="username">
          </div>
          <div>
            <label class="form-label" for="forgot-admin-code">Admin Code</label>
            <input id="forgot-admin-code" name="admin_code" type="text" required placeholder="Get a code from an admin" class="form-input text-uppercase" autocomplete="off">
            <p class="text-xs text-gray-500 mt-1">Each admin code can be used once and expires after 1 hour.</p>
          </div>
          <div>
            <label class="form-label" for="forgot-new-password">New Password</label>
            <input id="forgot-new-password" name="new_password" type="password" required minlength="6" placeholder="At least 6 characters" class="form-input" autocomplete="new-password">
          </div>
        </div>
        <div class="mt-8">
          <button type="submit" class="btn-primary w-full py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Reset Password
          </button>
        </div>
      </form>
      <p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
        Remember your password? <a href="/login" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Sign in</a>
      </p>
    </div>
  </div>
</div>
