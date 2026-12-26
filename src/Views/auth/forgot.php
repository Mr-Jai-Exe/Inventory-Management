<form method="POST" action="/forgot-password">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="forgot-username">Username</label>
            <input id="forgot-username" name="username" type="text" required placeholder="Your username" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="forgot-admin-code">Admin Code</label>
            <input id="forgot-admin-code" name="admin_code" type="text" required placeholder="One-time code from an administrator" class="auth-form-input text-uppercase" autocomplete="off" style="font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;">
            <p class="form-hint">Each code works once and expires after 1 hour.</p>
        </div>
        <div>
            <label class="auth-form-label" for="forgot-new-password">New Password</label>
            <input id="forgot-new-password" name="new_password" type="password" required minlength="6" placeholder="At least 6 characters" class="auth-form-input" autocomplete="new-password">
        </div>
    </div>
    <div class="mt-7">
        <button type="submit" class="auth-btn-primary">Reset password</button>
    </div>
    <p class="auth-foot">
        Remembered it? <a href="/login" class="auth-btn-text">Sign in</a>
    </p>
</form>
