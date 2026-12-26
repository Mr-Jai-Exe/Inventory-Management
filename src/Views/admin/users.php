<?php $isAdminSelf = (int) ($_SESSION['user_id'] ?? 0); ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Administration</div>
    <h1 class="page-title">Users</h1>
    <p class="page-lede">Accounts, roles, and password administration.</p>
  </div>
  <div class="page-actions">
    <a href="/admin/codes" class="btn-ghost"><i class="bi bi-key"></i> Admin codes</a>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-error"><i class="bi bi-x-circle"></i><div><?= htmlspecialchars($error) ?></div></div>
<?php endif; ?>
<?php if (!empty($success)): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i><div><?= htmlspecialchars($success) ?></div></div>
<?php endif; ?>

<div class="card" style="padding:20px; margin-bottom:16px;">
  <h2 class="card-title" style="margin-bottom:14px;">Add a user</h2>
  <form method="POST" action="/admin/users">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
      <div class="md:col-span-3">
        <label class="form-label" for="admin-fullname">Full name</label>
        <input id="admin-fullname" name="fullname" type="text" class="form-input" autocomplete="name">
      </div>
      <div class="md:col-span-3">
        <label class="form-label" for="admin-email">Email</label>
        <input id="admin-email" name="email" type="email" class="form-input" autocomplete="email">
      </div>
      <div class="md:col-span-2">
        <label class="form-label" for="admin-username">Username <span class="req">*</span></label>
        <input id="admin-username" name="username" type="text" required class="form-input" autocomplete="username">
      </div>
      <div class="md:col-span-2">
        <label class="form-label" for="admin-password">Password <span class="req">*</span></label>
        <input id="admin-password" name="password" type="password" required class="form-input" autocomplete="new-password">
      </div>
      <div class="md:col-span-2 flex gap-2 items-end">
        <div style="flex:1;">
          <label class="form-label" for="admin-role">Role</label>
          <select id="admin-role" name="role" class="form-select" autocomplete="off">
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <button type="submit" class="btn-primary" style="white-space:nowrap;">Add</button>
      </div>
    </div>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="card-title">All accounts</h2>
    <span class="badge"><?= count($users) ?></span>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Full name</th>
          <th>Username</th>
          <th>Role</th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr class="table-row-hover">
            <td class="cell-id"><?= (int) $u['id'] ?></td>
            <td class="cell-strong"><?= htmlspecialchars($u['fullname'] ?? '—') ?></td>
            <td class="cell-num"><?= htmlspecialchars($u['username']) ?></td>
            <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-disbursed' : '' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
            <td>
              <div class="flex items-center justify-end gap-1.5" style="flex-wrap:wrap;">
                <form method="POST" action="/admin/users/password" class="inline flex items-center gap-1.5" onsubmit="return confirm('Change password for this user?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                  <input name="password" type="password" placeholder="New password" class="input-inline" style="width:130px;" autocomplete="new-password">
                  <button type="submit" class="btn-ghost btn-sm">Change</button>
                </form>
                <?php if ((int) $u['id'] !== $isAdminSelf): ?>
                  <form method="POST" action="/admin/users/delete" class="inline" onsubmit="return confirm('Delete this user? This cannot be undone.')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn-danger-outline btn-sm">Delete</button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="5">
              <div class="empty-state">
                <i class="bi bi-people"></i>
                <p class="empty-state-title">No users</p>
                <p class="empty-state-hint">Add the first account with the form above.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
