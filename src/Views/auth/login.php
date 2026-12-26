<form method="POST" action="/login">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="space-y-5">
        <div>
            <label class="auth-form-label" for="login-username">Username</label>
            <input id="login-username" name="username" type="text" required placeholder="Your username" class="auth-form-input" autocomplete="username">
        </div>
        <div>
            <label class="auth-form-label" for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required placeholder="Your password" class="auth-form-input" autocomplete="current-password">
        </div>
    </div>
    <div class="mt-7">
        <button type="submit" class="auth-btn-primary">
            Sign in <i class="bi bi-arrow-right"></i>
        </button>
    </div>
    <p class="auth-foot">
        First time here? An administrator issues one-time codes — <a href="/register" class="auth-btn-text">create an account</a>.
    </p>
</form>
