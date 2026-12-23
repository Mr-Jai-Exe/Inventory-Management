<h2 style="margin-top:0;">Admin Codes</h2>
<p class="small">One-time codes for user registration and password reset. Codes expire after 1 hour.</p>

<form method="POST" action="/admin/codes/generate" style="display:inline-block; margin-bottom:14px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <button class="btn" type="submit">Generate new code</button>
</form>
<p class="small" style="margin-top:6px;">Each code can be used once.</p>

<table>
  <thead>
    <tr><th>Code</th><th>Status</th><th>Created</th><th>Expires</th><th>Used by</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php foreach ($codes as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['code']) ?></td>
        <td><?= htmlspecialchars($c['status']) ?></td>
        <td><?= htmlspecialchars($c['created_at'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['expires_at'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['used_by_name'] ?? '-') ?></td>
        <td>
          <form method="POST" action="/admin/codes/delete" style="display:inline;" onsubmit="return confirm('Delete this code?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem; color:#dc2626;">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($codes)): ?>
      <tr><td colspan="6">No admin codes.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<p class="small"><a href="/admin/users">&larr; Back to users</a></p>
