<h2 style="margin-top:0;">Register</h2>
<form method="POST" action="/register">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Full name</label>
  <input name="fullname" required>
  <label>Email</label>
  <input name="email" type="email" required>
  <label>Username</label>
  <input name="username" required>
  <label>Password (min 6 chars)</label>
  <input name="password" type="password" required>
  <label>Confirm password</label>
  <input name="confirm_password" type="password" required>
  <label>Admin code</label>
  <input name="admin_code" required placeholder="Ask an admin for the current code">
  <p class="small">Admin code regenerates every 5 minutes at <a href="/admin/codegen">Admin &rarr; Codegen</a>.</p>
  <button class="btn" type="submit">Create account</button>
</form>
<p class="small"><a href="/login">Already have an account? Log in</a></p>
