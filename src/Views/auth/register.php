<form method="POST" action="/register">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="reg-fullname">Full Name</label>
            <input id="reg-fullname" name="fullname" type="text" required placeholder="John Doe" class="auth-form-input" autocomplete="name">
        </div>
        <div>
            <label class="auth-form-label" for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email" required placeholder="john@company.com" class="auth-form-input" autocomplete="email">
        </div>
        <div>
            <label class="auth-form-label" for="reg-username">Username</label>
            <input id="reg-username" name="username" type="text" required placeholder="jdoe" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="reg-password">Password</label>
            <input id="reg-password" name="password" type="password" required minlength="6" placeholder="At least 6 characters" class="auth-form-input" autocomplete="new-password">
        </div>
        <div>
            <label class="auth-form-label" for="reg-confirm-password">Confirm Password</label>
            <input id="reg-confirm-password" name="confirm_password" type="password" required minlength="6" placeholder="Confirm your password" class="auth-form-input" autocomplete="new-password">
        </div>
        <div>
            <label class="auth-form-label" for="reg-admin-code">Admin Code</label>
            <input id="reg-admin-code" name="admin_code" type="text" required placeholder="Get a code from an admin" class="auth-form-input text-uppercase" autocomplete="off">
            <p class="text-xs text-gray-500 mt-1">Each admin code can be used once and expires after 1 hour.</p>
        </div>
    </div>
    <div class="mt-8">
        <button type="submit" class="auth-btn-primary">
            Create Account
        </button>
    </div>
</form>
<p class="mt-6 text-sm text-center text-gray-500 border-t pt-6">
    Already have an account? <a href="/login" class="auth-btn-text">Sign in</a>
</p>
