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
  <input name="admin_code" required placeholder="Get a code from an admin at Admin &rarr; Admin Codes">
  <p class="small">Each admin code can be used once and expires after 1 hour.</p>
  <button class="btn" type="submit">Create account</button>
</form>
<p class="small"><a href="/login">Already have an account? Log in</a></p>
