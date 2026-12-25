<form method="POST" action="/login">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="login-username">Username</label>
            <input id="login-username" name="username" type="text" required placeholder="Enter your username" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required placeholder="Enter your password" class="auth-form-input" autocomplete="current-password">
        </div>
    </div>
    <div class="mt-8">
        <button type="submit" class="auth-btn-primary">
            Sign in
        </button>
    </div>
    <p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
        Default admin: <span class="text-indigo-600 font-mono text-xs">admin</span> / <span class="text-indigo-600 font-mono text-xs">admin123</span>
    </p>
    <div class="mt-4 text-sm text-center space-y-2">
        <p class="text-gray-500">New user? <a href="/register" class="auth-btn-text">Create an account</a> (requires an admin code).</p>
        <p class="text-gray-500">Forgot password? <a href="/forgot-password" class="auth-btn-text">Reset password</a> (requires an admin code).</p>
    </div>
</form>
