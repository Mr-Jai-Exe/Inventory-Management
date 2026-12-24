<div class="max-w-md mx-auto py-12 sm:px-6 lg:px-8">
  <div class="card max-w-md mx-auto">
    <div class="p-8 sm:p-10">
      <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center mx-auto mb-4 text-white shadow-xl shadow-indigo-200">
          <i class="bi bi-box-seam text-xl"></i>
        </div>
        <h2 class="text-2xl font-display font-bold text-gray-900">Welcome back</h1>
        <p class="text-gray-600 text-sm mt-2">Sign in to your inventory account</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="space-y-5">
          <div>
            <label class="form-label" for="login-username">Username</label>
            <input id="login-username" name="username" type="text" required placeholder="Enter your username" class="form-input" autocomplete="username">
          </div>
          <div>
            <label class="form-label" for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required placeholder="Enter your password" class="form-input" autocomplete="current-password">
          </div>
        </div>
        <div class="mt-8">
          <button type="submit" class="btn-primary w-full py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Sign in
          </button>
        </div>
        <p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
          Default admin: <span class="text-indigo-600 font-mono text-xs">admin</span> / <span class="text-indigo-600 font-mono text-xs">admin123</span>
        </p>
        <div class="mt-4 text-sm text-center space-y-2">
          <p class="text-gray-500">New user? <a href="/register" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Create an account</a> (requires an admin code).</p>
          <p class="text-gray-500">Forgot password? <a href="/forgot-password" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Reset password</a> (requires an admin code).</p>
        </div>
      </form>
    </div>
  </div>
</div>
