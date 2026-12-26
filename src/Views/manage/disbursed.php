<div class="page-head">
  <div>
    <div class="eyebrow">Assets · Register</div>
    <h1 class="page-title">Disbursed Items</h1>
    <p class="page-lede">Assets that left department custody — recorded with who signed the disbursement.</p>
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
          <th>Disbursed at</th>
          <th>Disbursed by</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($history as $h): ?>
          <tr class="table-row-hover">
            <td class="cell-strong"><?= htmlspecialchars($h['asset_name'] ?? '—') ?></td>
            <td class="cell-num"><?= htmlspecialchars($h['serial_number'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['department_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['room_name'] ?? '—') ?></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($h['disbursed_at'] ?? '—') ?></td>
            <td><?= htmlspecialchars($h['disbursed_by_name'] ?? '—') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <i class="bi bi-box-arrow-up-right"></i>
                <p class="empty-state-title">No disbursed items</p>
                <p class="empty-state-hint">Disbursements are recorded here once assets are signed out of custody.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
