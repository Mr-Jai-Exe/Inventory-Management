<div class="page-head">
  <div>
    <div class="eyebrow">Assets · Register</div>
    <h1 class="page-title">Condemned Assets</h1>
    <p class="page-lede">Written-off assets with the reason and approving officer on record.</p>
  </div>
  <div class="page-actions">
    <a href="/manage" class="btn-ghost"><i class="bi bi-arrow-left"></i> Custody register</a>
  </div>
</div>

<div class="card">
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Asset</th>
          <th>Serial</th>
          <th>Department</th>
          <th>Room</th>
          <th>Date</th>
          <th>Reason</th>
          <th>Permitted by</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($history as $h): ?>
          <tr class="table-row-hover">
            <td class="cell-strong"><?= htmlspecialchars($h['asset_name'] ?? '—') ?></td>
            <td class="cell-num"><?= htmlspecialchars($h['serial_number'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['department_id'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['room_id'] ?? '—') ?></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($h['condemn_date'] ?? '—') ?></td>
            <td class="cell-truncate" title="<?= htmlspecialchars($h['reason'] ?? '') ?>"><?= htmlspecialchars($h['reason'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['permitted_by'] ?? '—') ?></td>
            <td><span class="badge badge-used"><?= htmlspecialchars($h['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <i class="bi bi-archive"></i>
                <p class="empty-state-title">No condemned assets</p>
                <p class="empty-state-hint">Write-offs appear here once condemned from the custody register.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
