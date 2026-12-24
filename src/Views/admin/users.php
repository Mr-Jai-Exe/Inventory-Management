<div class="max-w-4xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">User Management</h1>
      <p class="text-gray-600">Manage system users and roles.</p>
    </div>
    <a href="/admin/codes" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-key"></i> Admin Codes
    </a>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <div class="alert alert-success mb-6"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/admin/users">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
          <div class="space-y-2">
            <label class="form-label" for="admin-fullname">Full Name</label>
            <input id="admin-fullname" name="fullname" type="text" class="form-input" autocomplete="name">
          </div>
          <div class="space-y-2">
            <label class="form-label" for="admin-email">Email</label>
            <input id="admin-email" name="email" type="email" class="form-input" autocomplete="email">
          </div>
          <div class="space-y-2">
            <label class="form-label" for="admin-username">Username <span class="text-red-500">*</span></label>
            <input id="admin-username" name="username" type="text" required class="form-input" autocomplete="username">
          </div>
          <div class="space-y-2">
            <label class="form-label" for="admin-password">Password <span class="text-red-500">*</span></label>
            <input id="admin-password" name="password" type="password" required class="form-input" autocomplete="new-password">
          </div>
          <div class="space-y-2">
            <label class="form-label" for="admin-role">Role</label>
            <select id="admin-role" name="role" class="form-select" autocomplete="off">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Add User
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card overflow-hidden mt-6">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">ID</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Full Name</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Username</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Role</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($users as $u): ?>
            <tr class="table-row-hover">
              <td class="py-3 px-4 text-gray-600 font-mono text-sm">#<?= (int) $u['id'] ?></td>
              <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($u['fullname'] ?? '-') ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($u['username']) ?></td>
              <td class="py-3 px-4">
                <span class="badge <?= $u['role'] === 'admin' ? 'badge-assigned' : 'badge-used' ?>">
                  <?= htmlspecialchars(ucfirst($u['role'])) ?>
                </span>
              </td>
              <td class="py-3 px-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="/admin/users/password" class="inline" onsubmit="return confirm('Change password for this user?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <input name="password" type="password" placeholder="New password" class="form-input text-xs p-1.5 border border-gray-200 rounded-lg w-36" autocomplete="new-password">
                    <button type="submit" class="btn-primary px-3 py-1.5 rounded-xl text-xs font-medium transition-all ml-1">Change</button>
                  </form>
                  <?php if ((int) $u['id'] !== $_SESSION['user_id']): ?>
                    <form method="POST" action="/admin/users/delete" class="inline" onsubmit="return confirm('Delete this user?')">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                      <button type="submit" class="btn-danger px-3 py-1.5 rounded-xl text-xs font-medium transition-all">
                        Delete
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="5" class="p-12 text-center text-gray-500">
                <i class="bi bi-people text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No users found.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
