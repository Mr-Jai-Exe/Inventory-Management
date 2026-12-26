<?php $current = $type ?? ''; $isAdmin = ($_SESSION['role'] ?? '') === 'admin'; ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Audit</div>
    <h1 class="page-title">Movement Ledger</h1>
    <p class="page-lede">Every receipt, disbursement, transfer, and write-off — who did it and when.</p>
  </div>
  <div class="page-actions">
    <a href="/transactions/export?action_type=<?= urlencode($current) ?>" class="btn-ghost"><i class="bi bi-download"></i> CSV</a>
  </div>
</div>

<div class="tabrow" style="margin-bottom:16px;">
  <a href="/transactions" class="tab <?= $current === '' ? 'on' : '' ?>">All movements</a>
  <a href="/transactions?action_type=Received" class="tab <?= $current === 'Received' ? 'on' : '' ?>">Received</a>
  <a href="/transactions?action_type=Disbursed" class="tab <?= $current === 'Disbursed' ? 'on' : '' ?>">Disbursed</a>
  <a href="/transactions?action_type=Reassigned" class="tab <?= $current === 'Reassigned' ? 'on' : '' ?>">Reassigned</a>
  <a href="/transactions?action_type=Condemned" class="tab <?= $current === 'Condemned' ? 'on' : '' ?>">Condemned</a>
</div>

<div class="card">
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <?php if ($isAdmin): ?><th>ID</th><?php endif; ?>
          <th>Item</th>
          <th>Serial</th>
          <th>Action</th>
          <th style="text-align:right;">Qty</th>
          <th>Recorded</th>
          <th>By</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transactions as $t): ?>
          <tr class="table-row-hover">
            <?php if ($isAdmin): ?><td class="cell-id"><?= (int) $t['trans_id'] ?></td><?php endif; ?>
            <td class="cell-strong"><?= htmlspecialchars($t['item_name'] ?? '—') ?></td>
            <td class="cell-num"><?= htmlspecialchars($t['serial_number'] ?? '—') ?></td>
            <td><span class="badge badge-<?= strtolower(htmlspecialchars($t['action_type'])) ?>"><?= htmlspecialchars($t['action_type']) ?></span></td>
            <td class="cell-num" style="text-align:right;"><?= (int) $t['quantity'] ?></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($t['action_date']) ?></td>
            <td><?= htmlspecialchars($t['username'] ?? '—') ?></td>
            <td class="cell-truncate cell-muted" title="<?= htmlspecialchars($t['notes'] ?? '') ?>"><?= htmlspecialchars($t['notes'] ?? '—') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($transactions)): ?>
          <tr>
            <td colspan="<?= $isAdmin ? 8 : 7 ?>">
              <div class="empty-state">
                <i class="bi bi-journal-x"></i>
                <p class="empty-state-title">No movements on record</p>
                <p class="empty-state-hint">The ledger fills as stock is received and distributed.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
