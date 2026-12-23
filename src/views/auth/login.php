<h2 style="margin-top:0;">Login</h2>
<form method="POST" action="/login">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Username</label>
  <input name="username" required autocomplete="username">
  <label>Password</label>
  <input name="password" type="password" required autocomplete="current-password">
  <p class="small">Default admin: <b>admin</b> / <b>admin123</b></p>
  <button class="btn" type="submit">Sign in</button>
</form>
<p class="small">New? <a href="/register">Create an account</a> (requires an admin code).</p>
<p class="small">Forgot password? <a href="/forgot-password">Reset</a> (requires an admin code).</p>
