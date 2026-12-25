<form method="POST" action="/forgot-password">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="forgot-username">Username</label>
            <input id="forgot-username" name="username" type="text" required placeholder="Enter your username" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="forgot-admin-code">Admin Code</label>
            <input id="forgot-admin-code" name="admin_code" type="text" required placeholder="Get a code from an admin" class="auth-form-input text-uppercase" autocomplete="off">
            <p class="text-xs text-gray-500 mt-1">Each admin code can be used once and expires after 1 hour.</p>
        </div>
        <div>
            <label class="auth-form-label" for="forgot-new-password">New Password</label>
            <input id="forgot-new-password" name="new_password" type="password" required minlength="6" placeholder="At least 6 characters" class="auth-form-input" autocomplete="new-password">
        </div>
    </div>
    <div class="mt-8">
        <button type="submit" class="auth-btn-primary">
            Reset Password
        </button>
    </div>
</form>
<p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
    Remember your password? <a href="/login" class="auth-btn-text">Sign in</a>
</p>
