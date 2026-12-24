<div class="max-w-md mx-auto py-8 sm:px-6 lg:px-8">
  <div class="card">
    <div class="p-6">
      <div class="text-center mb-6">
        <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center mx-auto mb-3 text-white shadow-md shadow-indigo-200">
          <i class="bi bi-box-seam"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
        <p class="text-gray-600 text-sm">Sign in to your inventory account</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="space-y-4">
          <div>
            <label class="form-label" for="login-username">Username</label>
            <input id="login-username" name="username" type="text" required placeholder="Enter your username" class="form-input" autocomplete="username">
          </div>
          <div>
            <label class="form-label" for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required placeholder="Enter your password" class="form-input" autocomplete="current-password">
          </div>
        </div>
        <div class="mt-6">
          <button type="submit" class="btn-primary w-full py-2.5 rounded-lg text-sm font-medium shadow-md shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Sign in
          </button>
        </div>
        <p class="mt-4 text-sm text-center text-gray-500">
          Default admin: <code class="text-indigo-600">admin</code> / <code class="text-indigo-600">admin123</code>
        </p>
        <p class="mt-2 text-sm text-center">
          New user? <a href="/register" class="font-medium text-indigo-600 hover:text-indigo-500">Create an account</a> (requires an admin code).
        </p>
        <p class="mt-2 text-sm text-center">
          Forgot password? <a href="/forgot-password" class="font-medium text-indigo-600 hover:text-indigo-500">Reset password</a> (requires an admin code).
        </p>
      </form>
    </div>
  </div>
</div>
