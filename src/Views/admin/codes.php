<div class="page-head">
  <div>
    <div class="eyebrow">Administration</div>
    <h1 class="page-title">Admin Codes</h1>
    <p class="page-lede">One-time codes that let people register or reset a password. Codes expire after one hour.</p>
  </div>
  <div class="page-actions">
    <a href="/admin/users" class="btn-ghost"><i class="bi bi-arrow-left"></i> Users</a>
    <form method="POST" action="/admin/codes/generate" class="inline">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <button type="submit" class="btn-primary"><i class="bi bi-plus-lg"></i> Generate code</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="card-title">Issued codes</h2>
    <span class="badge"><?= count($codes) ?></span>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Status</th>
          <th>Created</th>
          <th>Expires</th>
          <th>Used by</th>
          <th style="text-align:right;"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($codes as $c): ?>
          <tr class="table-row-hover">
            <td class="cell-num" style="font-size:13px;letter-spacing:0.08em;"><?= htmlspecialchars($c['code']) ?></td>
            <td><span class="badge badge-<?= htmlspecialchars($c['status']) ?>"><?= htmlspecialchars($c['status']) ?></span></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($c['created_at'] ?? '—') ?></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($c['expires_at'] ?? '—') ?></td>
            <td><?= htmlspecialchars($c['used_by_name'] ?? '—') ?></td>
            <td style="text-align:right;">
              <form method="POST" action="/admin/codes/delete" class="inline" onsubmit="return confirm('Delete this code?')">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                <button type="submit" class="btn-danger-outline btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($codes)): ?>
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <i class="bi bi-key"></i>
                <p class="empty-state-title">No codes issued</p>
                <p class="empty-state-hint">Generate a code to invite a new user or allow a password reset.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
