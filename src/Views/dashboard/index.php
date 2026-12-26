<div class="page-head">
  <div>
    <div class="eyebrow">Overview</div>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-lede">Stock position at a glance — what is on hand, what is in custody, and what needs restocking.</p>
  </div>
  <div class="page-actions">
    <a href="/distribute" class="btn-ghost"><i class="bi bi-box-arrow-up-right"></i> Distribute</a>
    <a href="/receive" class="btn-primary"><i class="bi bi-box-arrow-in-down"></i> Receive stock</a>
  </div>
</div>

<!-- Position tiles -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
  <div class="metric">
    <div class="metric-label">Fixed assets</div>
    <div class="metric-value"><?= (int) $fixed ?></div>
    <div class="metric-foot"><a href="/inventory?type=Fixed+Asset">Browse stock &rarr;</a></div>
  </div>
  <div class="metric">
    <div class="metric-label">Consumables on hand</div>
    <div class="metric-value"><?= (int) $consumable ?></div>
    <div class="metric-foot"><a href="/inventory?type=Consumable">Browse stock &rarr;</a></div>
  </div>
  <div class="metric">
    <div class="metric-label">Assets in custody</div>
    <div class="metric-value"><?= (int) $assigned ?></div>
    <div class="metric-foot"><a href="/manage">Manage assignments &rarr;</a></div>
  </div>
  <div class="metric">
    <div class="metric-label">Below threshold</div>
    <div class="metric-value <?= count($lowStock) > 0 ? 'alerting' : '' ?>"><?= count($lowStock) ?></div>
    <div class="metric-foot"><a href="/transactions?action_type=Received">Check receipts &rarr;</a></div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
  <!-- Restock watchlist -->
  <div class="lg:col-span-1">
    <div class="card" style="height:100%;">
      <div class="card-header">
        <h2 class="card-title">Restock watchlist</h2>
        <span class="badge <?= empty($lowStock) ? 'badge-available' : 'badge-used' ?>"><?= count($lowStock) ?></span>
      </div>
      <?php if (empty($lowStock)): ?>
        <div class="empty-state">
          <i class="bi bi-check2"></i>
          <p class="empty-state-title">Everything above threshold</p>
          <p class="empty-state-hint">No consumables need restocking right now.</p>
        </div>
      <?php else: ?>
        <div>
          <?php foreach ($lowStock as $item): ?>
            <div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px;padding:11px 20px;border-bottom:1px solid var(--line);">
              <div style="min-width:0;">
                <div class="cell-strong" style="font-size:13px;"><?= htmlspecialchars($item['name']) ?></div>
                <div class="cell-muted" style="font-size:12px;"><?= htmlspecialchars($item['category_name']) ?></div>
              </div>
              <div style="text-align:right;white-space:nowrap;">
                <span class="cell-num" style="font-size:14px;color:var(--brick);"><?= (int) $item['quantity'] ?></span>
                <span class="cell-muted cell-num" style="font-size:11px;">/ min <?= (int) $item['min_threshold'] ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Recent movements -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Recent movements</h2>
        <a href="/transactions" class="btn-ghost btn-sm subtle">Full ledger</a>
      </div>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>Action</th>
              <th>Item</th>
              <th style="text-align:right;">Qty</th>
              <th>Recorded</th>
              <th>By</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recent)): ?>
              <tr>
                <td colspan="5">
                  <div class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    <p class="empty-state-title">No movements recorded yet</p>
                    <p class="empty-state-hint">Receive your first stock to start the ledger.</p>
                  </div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($recent as $t): ?>
                <tr class="table-row-hover">
                  <td><span class="badge badge-<?= strtolower(htmlspecialchars($t['action_type'])) ?>"><?= htmlspecialchars($t['action_type']) ?></span></td>
                  <td class="cell-strong"><?= htmlspecialchars($t['item_name'] ?? '—') ?></td>
                  <td class="cell-num" style="text-align:right;"><?= (int) $t['quantity'] ?></td>
                  <td class="cell-num cell-muted"><?= htmlspecialchars($t['action_date']) ?></td>
                  <td><?= htmlspecialchars($t['username'] ?? '—') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
