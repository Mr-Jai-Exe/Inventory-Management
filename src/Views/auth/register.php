<form method="POST" action="/register">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="reg-fullname">Full Name</label>
            <input id="reg-fullname" name="fullname" type="text" required placeholder="e.g. Maria Santos" class="auth-form-input" autocomplete="name">
        </div>
        <div>
            <label class="auth-form-label" for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email" required placeholder="name@company.com" class="auth-form-input" autocomplete="email">
        </div>
        <div>
            <label class="auth-form-label" for="reg-username">Username</label>
            <input id="reg-username" name="username" type="text" required placeholder="Lowercase, no spaces" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="reg-password">Password</label>
            <input id="reg-password" name="password" type="password" required minlength="6" placeholder="At least 6 characters" class="auth-form-input" autocomplete="new-password">
        </div>
        <div>
            <label class="auth-form-label" for="reg-confirm-password">Confirm Password</label>
            <input id="reg-confirm-password" name="confirm_password" type="password" required minlength="6" placeholder="Repeat password" class="auth-form-input" autocomplete="new-password">
        </div>
        <div>
            <label class="auth-form-label" for="reg-admin-code">Admin Code</label>
            <input id="reg-admin-code" name="admin_code" type="text" required placeholder="One-time code from an administrator" class="auth-form-input text-uppercase" autocomplete="off" style="font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;">
            <p class="form-hint">Each code works once and expires after 1 hour.</p>
        </div>
    </div>
    <div class="mt-7">
        <button type="submit" class="auth-btn-primary">Create account</button>
    </div>
    <p class="auth-foot">
        Already registered? <a href="/login" class="auth-btn-text">Sign in</a>
    </p>
</form>
