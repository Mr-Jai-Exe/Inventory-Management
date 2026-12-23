<h2 style="margin-top:0;">Forgot Password</h2>
<form method="POST" action="/forgot-password">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Username</label>
  <input name="username" required>
  <label>Admin code</label>
  <input name="admin_code" required>
  <label>New password (min 6 chars)</label>
  <input name="new_password" type="password" required>
  <p class="small">Admin code regenerates every 5 minutes at <a href="/admin/codegen">Admin &rarr; Codegen</a>.</p>
  <button class="btn" type="submit">Reset password</button>
</form>
<p class="small"><a href="/login">Back to login</a></p>
