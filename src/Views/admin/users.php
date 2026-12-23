<h2 style="margin-top:0;">Admin &mdash; Users</h2>
<form method="POST" action="/admin/users" style="max-width:560px; margin-bottom:14px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Full name</label>
  <input name="fullname">
  <label style="margin-top:8px;">Email</label>
  <input name="email" type="email">
  <label style="margin-top:8px;">Username</label>
  <input name="username" required>
  <label style="margin-top:8px;">Password</label>
  <input name="password" type="password" required>
  <label style="margin-top:8px;">Role</label>
  <select name="role">
    <option value="user">User</option>
    <option value="admin">Admin</option>
  </select>
  <button class="btn" type="submit" style="margin-top:8px;">Add user</button>
</form>
<table>
  <thead>
    <tr><th>#</th><th>Full name</th><th>Username</th><th>Role</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= (int) $u['id'] ?></td>
        <td><?= htmlspecialchars($u['fullname'] ?? '-') ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td>
          <form method="POST" action="/admin/users/password" style="display:inline;" onsubmit="return confirm('Change password for this user?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <input name="password" type="password" placeholder="New password" style="font-size:.8rem;">
            <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem;">Password</button>
          </form>
          <?php if ((int) $u['id'] !== $_SESSION['user_id']): ?>
            <form method="POST" action="/admin/users/delete" style="display:inline;margin-left:4px;" onsubmit="return confirm('Delete this user?')">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
              <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem; color:#dc2626;">Delete</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($users)): ?>
      <tr><td colspan="5">No users.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<p class="small"><a href="/admin/codegen">Generate admin code</a> (for registration / password reset)</p>
