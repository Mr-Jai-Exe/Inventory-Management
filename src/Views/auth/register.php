<div class="max-w-md mx-auto py-12 sm:px-6 lg:px-8">
  <div class="card max-w-md mx-auto">
    <div class="p-8 sm:p-10">
      <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center mx-auto mb-4 text-white shadow-xl shadow-indigo-200">
          <i class="bi bi-person-plus text-xl"></i>
        </div>
        <h2 class="text-2xl font-display font-bold text-gray-900">Create Account</h1>
        <p class="text-gray-600 text-sm mt-2">Join the inventory management system</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/register">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="space-y-5">
          <div>
            <label class="form-label" for="reg-fullname">Full Name</label>
            <input id="reg-fullname" name="fullname" type="text" required placeholder="John Doe" class="form-input" autocomplete="name">
          </div>
          <div>
            <label class="form-label" for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email" required placeholder="john@company.com" class="form-input" autocomplete="email">
          </div>
          <div>
            <label class="form-label" for="reg-username">Username</label>
            <input id="reg-username" name="username" type="text" required placeholder="jdoe" class="form-input" autocomplete="username">
          </div>
          <div>
            <label class="form-label" for="reg-password">Password</label>
            <input id="reg-password" name="password" type="password" required minlength="6" placeholder="At least 6 characters" class="form-input" autocomplete="new-password">
          </div>
          <div>
            <label class="form-label" for="reg-confirm-password">Confirm Password</label>
            <input id="reg-confirm-password" name="confirm_password" type="password" required minlength="6" placeholder="Confirm your password" class="form-input" autocomplete="new-password">
          </div>
          <div>
            <label class="form-label" for="reg-admin-code">Admin Code</label>
            <input id="reg-admin-code" name="admin_code" type="text" required placeholder="Get a code from an admin" class="form-input text-uppercase" autocomplete="off">
            <p class="text-xs text-gray-500 mt-1">Each admin code can be used once and expires after 1 hour.</p>
          </div>
        </div>
        <div class="mt-8">
          <button type="submit" class="btn-primary w-full py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Create Account
          </button>
        </div>
      </form>
      <p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
        Already have an account? <a href="/login" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Sign in</a>
      </p>
    </div>
  </div>
</div>
